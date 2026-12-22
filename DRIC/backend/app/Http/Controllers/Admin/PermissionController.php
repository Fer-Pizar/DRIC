<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminPermissionCatalog;
use App\Models\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    public function index(): View
    {
        $this->authorizeAdmin();

        $systemPermissions = array_keys(AdminPermissionCatalog::flatPermissions());

        $permissions = Permission::query()
            ->withCount('roles')
            ->orderBy('name')
            ->get();

        return view('admin.permissions.index', [
            'permissions' => $permissions,
            'permissionLabels' => AdminPermissionCatalog::flatPermissions(),
            'systemPermissions' => $systemPermissions,
        ]);
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('admin.permissions.create', ['pages' => Page::query()->where('page_type', 'guided')->with('translations.language')->orderBy('slug')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        if (is_string($request->input('name'))) {
            $request->merge(['name' => strtolower(trim($request->input('name')))]);
        }

        $data = $request->validate([
            'name' => [
                'bail',
                'required',
                'string',
                'max:255',
                'regex:/\A[a-z][a-z0-9]*(?:[_.-][a-z0-9]+)*\z/',
                Rule::unique('permissions', 'name')->where('guard_name', 'web'),
            ],
            'page_id' => ['bail', 'nullable', 'integer', Rule::exists('pages', 'id')->where('page_type', 'guided')],
        ], $this->messages());

        if (!empty($data['page_id']) && !str_starts_with($data['name'], 'editar.')) {
            throw ValidationException::withMessages(['name' => 'Para editar una página, el nombre debe comenzar con editar. Ejemplo: editar.navidad.']);
        }

        DB::transaction(function () use ($data, $request): void {
            $page = !empty($data['page_id']) ? Page::query()->whereKey($data['page_id'])->where('page_type', 'guided')->lockForUpdate()->firstOrFail() : null;
            $section = $page?->sections()->where('section_key', 'guided.content')->lockForUpdate()->first();
            if ($page && !$section) {
                throw ValidationException::withMessages(['page_id' => 'Esta página no tiene contenido editable disponible.']);
            }
            $permission = Permission::create(['name' => $data['name'], 'guard_name' => 'web']);
            if ($section) {
                $settings = $section->settings ?? [];
                $settings['editor_permission'] = $permission->name;
                $section->update(['settings' => $settings]);
                $page->update(['updated_by' => $request->user()->id]);
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', !empty($data['page_id']) ? 'Permiso creado y vinculado a la página. Asígnalo a un rol para habilitar la edición a sus usuarios.' : 'Permiso creado correctamente. Ya puedes asignarlo a un rol.');
    }

    public function destroy(Request $request, Permission $permission): RedirectResponse
    {
        $this->authorizeAdmin();

        if (array_key_exists($permission->name, AdminPermissionCatalog::flatPermissions())) {
            return redirect()
                ->route('admin.permissions.index')
                ->with('success', 'Los permisos del sistema no se pueden eliminar.');
        }

        if (Page::query()->where('page_type', 'guided')->whereHas('sections', fn ($query) => $query->where('section_key', 'guided.content')->where('settings->editor_permission', $permission->name))->exists()) {
            return redirect()->route('admin.permissions.index')->with('error', 'Este permiso está vinculado a una página. Selecciona otro permiso en su equipo editor antes de eliminarlo.');
        }

        $permission->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', 'Permiso eliminado correctamente.');
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('Admin'), 403, 'Solo el administrador puede gestionar permisos.');
    }

    private function messages(): array
    {
        return [
            'name.required' => 'El nombre del permiso es obligatorio.',
            'name.regex' => 'Usa solo minúsculas, números, punto, guion o guion bajo. Ejemplo: editar.contenido_especial.',
            'name.unique' => 'Este permiso ya existe.',
            'name.string' => 'Ingresa un nombre válido para el permiso.',
            'name.max' => 'El nombre del permiso no debe superar los 255 caracteres.',
            'page_id.integer' => 'Selecciona una página válida.',
            'page_id.exists' => 'Solo puedes vincular permisos a las páginas nuevas creadas desde el panel.',
        ];
    }
}

<?php

namespace App\Support;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Permission;

class PagePermissionMap
{
    public static function editablePermissions(): array
    {
        $labels = AdminPermissionCatalog::flatPermissions();

        return Permission::query()->where('guard_name', 'web')->where('name', 'like', 'editar.%')->orderBy('name')->pluck('name')
            ->mapWithKeys(fn ($name) => [$name => $labels[$name] ?? 'Editar '.str($name)->after('editar.')->replace(['_', '-', '.'], ' ')->title()])->all();
    }

    public static function pagePermissions(): array
    {
        return [
            'convenios' => 'editar.convenios',
            'noticias' => 'editar.noticias',
            'normativas' => 'editar.normativas',
            'proyectos' => 'editar.proyectos',
            'proyectos-apoyo-financiero' => 'editar.proyectos',
            'becas-movilidad' => 'editar.becas_movilidad',
            'becas' => 'editar.becas_movilidad',
            'movilidad-pasantias' => 'editar.becas_movilidad',
            'premios-eventos-cursos-concursos' => 'editar.becas_movilidad',
            'informacion-nacionales-extranjeros' => 'editar.becas_movilidad',
            'internacionalizacion' => 'editar.internacionalizacion',
            'membresias' => 'editar.membresias',
            'inicio' => 'editar.inicio',
            'presentacion' => 'editar.presentacion',
            'informes-gestion' => 'editar.informes_gestion',
            'validar-certificado' => 'editar.validar_certificado',
            'contacto' => 'editar.contacto',
            'campus-life' => 'editar.campus_life',
        ];
    }

    public static function permissionForPage(Page $page): ?string
    {
        if ($page->page_type === 'guided') {
            return $page->sections()->where('section_key', 'guided.content')->first()?->settings['editor_permission'] ?? null;
        }

        return self::pagePermissions()[$page->slug] ?? null;
    }

    public static function canEditPage(User $user, Page $page): bool
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        $permission = self::permissionForPage($page);

        return $permission !== null && $user->can($permission);
    }

    public static function scopeVisibleToUser(Builder $query, User $user): Builder
    {
        if ($user->hasRole('Admin')) {
            return $query;
        }

        $allowedSlugs = collect(self::pagePermissions())
            ->filter(fn (string $permission) => $user->can($permission))
            ->keys()
            ->all();

        $permissions = $user->getAllPermissions()->where('guard_name', 'web')->pluck('name')->all();

        return $query->where(fn ($visible) => $visible->whereIn('slug', $allowedSlugs)
            ->orWhere(fn ($guided) => $guided->where('page_type', 'guided')->whereHas('sections', fn ($section) => $section->where('section_key', 'guided.content')->whereIn('settings->editor_permission', $permissions))));
    }
}

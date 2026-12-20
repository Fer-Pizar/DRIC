<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuidedPageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use App\Support\PagePermissionMap;
use App\Support\GuidedPageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()
            ->with(['parent.translations.language', 'translations.language', 'creator', 'updater'])
            ->tap(fn ($query) => PagePermissionMap::scopeVisibleToUser($query, auth()->user()))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.pages.index', [
            'pages' => $pages,
            'isAdmin' => auth()->user()->hasRole('Admin'),
        ]);
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('admin.pages.guided-editor');
    }

    public function store(GuidedPageRequest $request, GuidedPageContent $content): RedirectResponse
    {
        $this->authorizeAdmin();

        $page = $content->save($request);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('guided_created', true)
            ->with('success', 'Página creada correctamente.');
    }

    public function show(Page $page): RedirectResponse
    {
        return redirect()->route('admin.pages.edit', $page);
    }

    public function edit(Page $page): View
    {
        $this->authorizePageAccess($page);

        if ($page->page_type === 'guided') {
            return view('admin.pages.guided-editor', ['page' => $page, 'content' => $page->sections()->where('section_key', 'guided.content')->first()?->settings ?? []]);
        }

        $parentPages = Page::query()
            ->where('id', '!=', $page->id)
            ->orderBy('sort_order')
            ->orderBy('slug')
            ->get(['id', 'slug']);

        return view('admin.pages.edit', compact('page', 'parentPages'));
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $this->authorizePageAccess($page);
        abort_if($page->page_type === 'guided', 404);

        $data = $request->validated();

        $data['updated_by'] = $request->user()->id;

        if ($data['status'] !== 'published') {
            $data['published_at'] = null;
        } elseif (empty($data['published_at']) && empty($page->published_at)) {
            $data['published_at'] = now();
        }

        $page->update($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Página actualizada correctamente.');
    }

    public function destroy(Request $request, Page $page, GuidedPageContent $content): RedirectResponse
    {
        $this->authorizeAdmin();
        abort_unless($page->page_type === 'guided', 403, 'Las páginas base del sitio no se pueden eliminar.');
        $content->delete($page);
        $listPage = min(max(1, (int) ceil(Page::count() / 15)), max(1, $request->integer('list_page', 1)));

        return redirect()
            ->route('admin.pages.index', ['page' => $listPage])
            ->with('success', 'Página eliminada correctamente. Ya no está disponible en el sitio público.');
    }

    public function updatePublication(Request $request, Page $page): RedirectResponse
    {
        $this->authorizeAdmin();
        abort_unless($page->page_type === 'guided', 403);
        $data = $request->validate(['status' => ['required', Rule::in(['draft', 'published', 'archived'])]], ['status.required' => 'Selecciona el estado de la página.', 'status.in' => 'Selecciona un estado válido.']);
        $page->update(['status' => $data['status'], 'published_at' => $data['status'] === 'published' ? now() : null, 'updated_by' => $request->user()->id]);
        $message = match ($data['status']) {
            'published' => 'Página publicada. Ya está disponible en español e inglés.',
            'archived' => 'Página archivada. Ya no está disponible en el sitio público.',
            default => 'Página guardada como borrador. Su contenido se conserva y no está visible al público.',
        };

        return redirect()->to(route('admin.pages.index', ['page' => max(1, $request->integer('list_page', 1))]).'#page-'.$page->id)->with('success', $message);
    }

    public function updateGuided(GuidedPageRequest $request, Page $page, GuidedPageContent $content): RedirectResponse
    {
        abort_unless($page->page_type === 'guided', 404);
        $this->authorizePageAccess($page);
        $content->save($request, $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Página actualizada correctamente.');
    }

    private function authorizePageAccess(Page $page): void
    {
        abort_unless(
            PagePermissionMap::canEditPage(auth()->user(), $page),
            403,
            'No tienes permiso para editar esta página.'
        );
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('Admin'), 403, 'Solo el administrador puede crear páginas.');
    }
}

<?php

namespace App\Support;

use App\Http\Requests\Admin\GuidedPageRequest;
use App\Models\Language;
use App\Models\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GuidedPageContent
{
    public function delete(Page $page): void
    {
        $paths = DB::transaction(function () use ($page): array {
            $page = Page::query()->whereKey($page->id)->where('page_type', 'guided')->lockForUpdate()->firstOrFail();
            $settings = $page->sections()->where('section_key', 'guided.content')->first()?->settings ?? [];
            $paths = collect([$settings['hero_image'] ?? null])
                ->merge(collect($settings['cards'] ?? [])->pluck('image'))
                ->merge(collect($settings['gallery'] ?? [])->pluck('image'))
                ->filter(fn ($path) => is_string($path) && str_starts_with($path, '/storage/guided-pages/'))
                ->map(fn ($path) => substr($path, strlen('/storage/')))->unique()->values()->all();
            $page->delete();

            return $paths;
        });
        try {
            Storage::disk('public')->delete($paths);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    public function save(GuidedPageRequest $request, ?Page $page = null): Page
    {
        $createdPaths = [];
        try {
            return DB::transaction(function () use ($request, $page, &$createdPaths): Page {
                $data = $request->validated();
                if ($page) {
                    $page = Page::query()->whereKey($page->id)->lockForUpdate()->firstOrFail();
                }
                $existing = $page?->sections()->where('section_key', 'guided.content')->first()?->settings ?? [];
                $isAdmin = $request->user()->hasRole('Admin');
                $status = $isAdmin ? $data['status'] : $page->status;
                $publishedAt = $isAdmin ? ($data['status'] === 'published' ? ($data['published_at'] ?? now()) : null) : $page->published_at;
                if ($page && $isAdmin && !isset($data['original_status'])) {
                    $status = $page->status;
                    $publishedAt = $page->published_at;
                }
                if ($page && $isAdmin && isset($data['original_status'])) {
                    $originalDate = $data['original_published_at'] ?? null;
                    $unchanged = $data['status'] === $data['original_status'] && ($data['published_at'] ?? null) === $originalDate;
                    if ($unchanged) {
                        $status = $page->status;
                        $publishedAt = $page->published_at;
                    } elseif ($page->status !== $data['original_status'] || $page->published_at?->format('Y-m-d\TH:i') !== $originalDate) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['status' => 'El estado de publicación cambió desde que abriste esta página. Conserva tus textos y recarga el editor antes de cambiar su publicación.']);
                    }
                }
                $page ??= new Page(['created_by' => $request->user()->id]);
                $page->fill([
                    'slug' => $data['slug'], 'page_type' => 'guided', 'updated_by' => $request->user()->id,
                    'status' => $status,
                    'sort_order' => $isAdmin ? $data['sort_order'] : $page->sort_order,
                    'published_at' => $publishedAt,
                ])->save();
                $settings = [
                    'template' => $data['template'], 'copy' => $data['copy'], 'cta_url' => $data['cta_url'] ?? null,
                    'show_in_menu' => $isAdmin ? (bool) $data['show_in_menu'] : ($existing['show_in_menu'] ?? false),
                    'editor_permission' => $isAdmin ? ($data['editor_permission'] ?? null) : ($existing['editor_permission'] ?? null),
                    'hero_image' => $this->image($request, 'hero_image', $existing['hero_image'] ?? null, (bool) ($data['remove_hero'] ?? false), $createdPaths),
                ];
                foreach (['cards', 'gallery'] as $group) {
                    $old = collect($existing[$group] ?? [])->keyBy('id');
                    $settings[$group] = [];
                    foreach ($data[$group] ?? [] as $index => $item) {
                        unset($item['image']);
                        $item['image'] = $this->image($request, "$group.$index.image", $old->get($item['id'])['image'] ?? null, (bool) ($item['remove_image'] ?? false), $createdPaths);
                        if ($group === 'gallery' && !$item['image']) {
                            throw \Illuminate\Validation\ValidationException::withMessages(["gallery.$index.image" => 'Selecciona una imagen para la galería o elimina este elemento.']);
                        }
                        unset($item['remove_image']);
                        $settings[$group][] = $item;
                    }
                }
                $page->sections()->updateOrCreate(['section_key' => 'guided.content'], ['section_type' => 'guided', 'is_active' => true, 'sort_order' => 0, 'settings' => $settings]);
                foreach (['es' => 'Español', 'en' => 'English'] as $locale => $name) {
                    $language = Language::firstOrCreate(['code' => $locale], ['name' => $name]);
                    $page->translations()->updateOrCreate(['language_id' => $language->id], [
                        'title' => $data['copy'][$locale]['title'], 'menu_title' => $data['copy'][$locale]['menu_label'],
                        'summary' => $data['copy'][$locale]['description'], 'body' => $data['copy'][$locale]['body'] ?? null,
                    ]);
                }

                return $page;
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($createdPaths);
            throw $exception;
        }
    }

    private function image(GuidedPageRequest $request, string $key, ?string $old, bool $remove, array &$createdPaths): ?string
    {
        if ($request->hasFile($key)) {
            $path = $request->file($key)->store('guided-pages', 'public');
            $createdPaths[] = $path;

            return '/storage/'.$path;
        }

        return $remove ? null : $old;
    }
}

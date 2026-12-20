<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $locale = $request->query('locale', 'es');

        $page = Page::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where(fn ($query) => $query->where('page_type', '!=', 'guided')->orWhere(fn ($guided) => $guided->whereNull('published_at')->orWhere('published_at', '<=', now())))
            ->with([
                'translations.language',
                'seo',
                'sections' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order'),
                'sections.translations.language',
                'sections.contentBlocks' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order'),
                'sections.contentBlocks.translations.language',
                'sections.contentBlocks.mediaAsset',
                'sections.contentBlocks.mediaAsset.translations',
            ])
            ->firstOrFail();

        return new PageResource($page);
    }
}

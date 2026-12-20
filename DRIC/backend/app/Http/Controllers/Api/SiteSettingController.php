<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function show(): JsonResponse
    {
        $logoPath = SiteSetting::value('topbar_logo_path');
        $footerSettings = SiteSetting::footerSettings();
        $mobileMenuSettings = SiteSetting::mobileMenuSettings();
        $pages = Page::query()->where('page_type', 'guided')
            ->with(['translations.language', 'sections'])->orderBy('sort_order')->orderBy('id')->get();
        foreach (['es', 'en'] as $locale) {
            foreach ($pages as $page) {
                $mobileMenuSettings[$locale]['items'] = array_values(array_filter($mobileMenuSettings[$locale]['items'], fn ($item) => trim($item['href'], '/') !== $page->slug && trim($item['href'], '/') !== "$locale/{$page->slug}"));
                $settings = $page->sections->firstWhere('section_key', 'guided.content')?->settings ?? [];
                if ($page->status !== 'published' || $page->published_at?->isFuture() || !($settings['show_in_menu'] ?? false)) {
                    continue;
                }
                $translation = $page->translations->firstWhere('language.code', $locale);
                $mobileMenuSettings[$locale]['items'][] = ['label' => $translation?->menu_title ?? $translation?->title ?? $page->slug, 'description' => \Illuminate\Support\Str::limit($translation?->summary ?? '', 100), 'href' => $page->slug];
            }
        }

        return response()->json([
            'topbar_logo_url' => $logoPath ? Storage::disk('public')->url($logoPath) : null,
            'footer' => [
                'title' => $footerSettings['footer_title'],
                'title_en' => $footerSettings['footer_title_en'],
                'address_line_1' => $footerSettings['footer_address_line_1'],
                'address_line_1_en' => $footerSettings['footer_address_line_1_en'],
                'address_line_2' => $footerSettings['footer_address_line_2'],
                'address_line_2_en' => $footerSettings['footer_address_line_2_en'],
                'umss_url' => $footerSettings['footer_umss_url'],
                'social_links' => [
                    'linkedin' => $footerSettings['footer_social_linkedin_url'],
                    'facebook' => $footerSettings['footer_social_facebook_url'],
                    'x' => $footerSettings['footer_social_x_url'],
                    'instagram' => $footerSettings['footer_social_instagram_url'],
                    'youtube' => $footerSettings['footer_social_youtube_url'],
                ],
            ],
            'mobile_menu' => $mobileMenuSettings,
        ]);
    }
}

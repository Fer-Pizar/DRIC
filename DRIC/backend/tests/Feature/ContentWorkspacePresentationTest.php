<?php

namespace Tests\Feature;

use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\Section;
use App\Models\User;
use App\Support\PagePermissionMap;
use Database\Seeders\LanguageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Tests\TestCase;

class ContentWorkspacePresentationTest extends TestCase
{
    private array $pages = [];
    private array $blocks = [];

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'dric.admin.email' => null]);
        $paths = array_filter(glob(database_path('migrations/*.php')), fn ($path) =>
            !str_contains($path, 'expand_content_block_translation_title')
            && !str_contains($path, 'backfill_agreement_archive_documents'));
        $this->artisan('migrate', ['--path' => array_values($paths), '--realpath' => true])->assertSuccessful();
        $this->seed([LanguageSeeder::class, RolePermissionSeeder::class]);
        foreach (array_keys(PagePermissionMap::pagePermissions()) as $slug) {
            $this->pages[$slug] = Page::create(['slug' => $slug, 'status' => 'published']);
        }
        foreach (['news' => ['noticias', 'news.list', 'news_item'], 'scholarship' => ['becas', 'scholarships.countries', 'country'], 'mobility' => ['movilidad-pasantias', 'mobility.programs', 'mobility_program']] as $key => [$slug, $sectionKey, $type]) {
            $section = Section::create(['page_id' => $this->pages[$slug]->id, 'section_key' => $sectionKey, 'section_type' => 'list', 'is_active' => true]);
            $this->blocks[$key] = ContentBlock::create(['section_id' => $section->id, 'block_type' => $type, 'link_url' => 'test.'.$key, 'is_active' => true]);
        }
    }

    private function visitEditor(string $url): string
    {
        $response = $this->get($url);
        $response->assertOk()->assertSee('id="dashboard-sidebar"', false)
            ->assertSee('id="admin-shared-logout-form"', false)
            ->assertSee('form="admin-shared-logout-form"', false)
            ->assertSee('id="dashboard-content"', false)
            ->assertSee('href="'.route('admin.pages.index').'"  aria-current="page"', false);
        preg_match('/<form\b[^>]*>/i', $response->getContent(), $firstForm);
        $this->assertNotEmpty($firstForm);
        $this->assertStringNotContainsString('admin-shared-logout-form', $firstForm[0]);
        $this->assertStringNotContainsString(route('admin.logout'), $firstForm[0]);
        $this->assertSame(1, substr_count($response->getContent(), 'action="'.route('admin.logout').'"'));
        return $response->original->name();
    }

    public function test_admin_navigation_is_present_on_every_content_editor_and_nested_editor(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $views = [];
        $routes = [
            'admin.pages.home.edit' => 'inicio',
            'admin.home-testimonials.edit' => 'inicio',
            'admin.pages.presentation.edit' => 'presentacion',
            'admin.pages.agreements.edit' => 'convenios',
            'admin.pages.projects.edit' => 'proyectos',
            'admin.pages.memberships.edit' => 'membresias',
            'admin.pages.news.edit' => 'noticias',
            'admin.pages.normatives.edit' => 'normativas',
            'admin.pages.reports.edit' => 'informes-gestion',
            'admin.pages.certificates.edit' => 'validar-certificado',
            'admin.pages.contact.edit' => 'contacto',
            'admin.pages.campus-life.edit' => 'campus-life',
            'admin.pages.scholarship-hub.edit' => 'becas-movilidad',
            'admin.pages.scholarship-becas.edit' => 'becas',
            'admin.pages.mobility-pasantias.edit' => 'movilidad-pasantias',
            'admin.pages.awards-opportunities.edit' => 'premios-eventos-cursos-concursos',
            'admin.pages.national-foreign-info.edit' => 'informacion-nacionales-extranjeros',
            'admin.pages.internationalization.edit' => 'internacionalizacion',
        ];
        foreach ($routes as $name => $slug) {
            $views[] = $this->visitEditor(route($name, $this->pages[$slug]));
        }
        foreach (['otros', 'ceub-gobierno'] as $list) {
            $views[] = $this->visitEditor(route('admin.agreement-lists.edit', $list));
        }
        foreach ([
            route('admin.project-funding.edit'),
            route('admin.pages.create'),
            route('admin.pages.edit', $this->pages['inicio']),
            route('admin.news.detail.edit', $this->blocks['news']),
            route('admin.scholarship-items.detail.edit', $this->blocks['scholarship']),
            route('admin.mobility-programs.detail.edit', $this->blocks['mobility']),
        ] as $url) {
            $views[] = $this->visitEditor($url);
        }
        $this->assertCount(25, array_unique($views));
    }

    public function test_each_editor_keeps_only_their_allowed_content_and_navigation(): void
    {
        $cases = [
            ['Editor_Convenios', route('admin.news.detail.edit', $this->blocks['news']), route('admin.pages.projects.edit', $this->pages['proyectos'])],
            ['Editor_Internacionalizacion', route('admin.mobility-programs.detail.edit', $this->blocks['mobility']), route('admin.pages.home.edit', $this->pages['inicio'])],
            ['Editor_Media', route('admin.home-testimonials.edit', $this->pages['inicio']), route('admin.scholarship-items.detail.edit', $this->blocks['scholarship'])],
        ];
        foreach ($cases as [$role, $allowed, $forbidden]) {
            $user = User::factory()->create();
            $user->assignRole($role);
            $this->actingAs($user);
            $this->visitEditor($allowed);
            $this->get($allowed)->assertDontSee('href="'.route('admin.users.index').'"', false)
                ->assertDontSee('href="'.route('admin.roles.index').'"', false)
                ->assertDontSee('href="'.route('admin.permissions.index').'"', false);
            $this->get($forbidden)->assertForbidden();
        }
    }

    public function test_requested_content_editors_enable_the_guard_with_their_own_save_destination(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $destinations = [
            [route('admin.pages.home.edit', $this->pages['inicio']), '#home-form'],
            [route('admin.home-testimonials.edit', $this->pages['inicio']), '#testimonials-form'],
            [route('admin.pages.presentation.edit', $this->pages['presentacion']), '.admin-content-shell > form'],
            [route('admin.pages.agreements.edit', $this->pages['convenios']), '#agreement-form'],
            [route('admin.agreement-lists.edit', 'otros'), '.admin-content-shell > form'],
            [route('admin.agreement-lists.edit', 'ceub-gobierno'), '.admin-content-shell > form'],
            [route('admin.pages.projects.edit', $this->pages['proyectos']), '.admin-content-shell > form'],
            [route('admin.project-funding.edit'), '.admin-content-shell > form'],
            [route('admin.pages.scholarship-hub.edit', $this->pages['becas-movilidad']), '.admin-content-shell > form'],
            [route('admin.pages.scholarship-becas.edit', $this->pages['becas']), '.admin-content-shell > form'],
            [route('admin.scholarship-items.detail.edit', $this->blocks['scholarship']), '.admin-content-shell > form'],
            [route('admin.pages.mobility-pasantias.edit', $this->pages['movilidad-pasantias']), '.admin-content-shell > form'],
            [route('admin.pages.awards-opportunities.edit', $this->pages['premios-eventos-cursos-concursos']), '.admin-content-shell > form'],
            [route('admin.pages.national-foreign-info.edit', $this->pages['informacion-nacionales-extranjeros']), '.admin-content-shell > form'],
            [route('admin.mobility-programs.detail.edit', $this->blocks['mobility']), '.admin-content-shell > form'],
            [route('admin.pages.internationalization.edit', $this->pages['internacionalizacion']), '.admin-content-shell > form'],
            [route('admin.pages.memberships.edit', $this->pages['membresias']), '.admin-content-shell > form'],
            [route('admin.pages.news.edit', $this->pages['noticias']), '.admin-content-shell > form'],
            [route('admin.news.detail.edit', $this->blocks['news']), '.admin-content-shell > form'],
            [route('admin.pages.normatives.edit', $this->pages['normativas']), '.admin-content-shell > form'],
            [route('admin.pages.reports.edit', $this->pages['informes-gestion']), '.admin-content-shell > form'],
            [route('admin.pages.contact.edit', $this->pages['contacto']), '.admin-content-shell > form'],
            [route('admin.pages.certificates.edit', $this->pages['validar-certificado']), '.admin-content-shell > form'],
            [route('admin.pages.campus-life.edit', $this->pages['campus-life']), '.admin-content-shell > form'],
        ];
        foreach ($destinations as [$url, $expectedSelector]) {
            $response = $this->get($url)->assertOk();
            preg_match('/const selector = (.+);/', $response->getContent(), $selector);
            preg_match('/const savedUrl = (.+);/', $response->getContent(), $savedUrl);
            $this->assertSame($expectedSelector, json_decode($selector[1], true));
            $this->assertSame($url, json_decode($savedUrl[1], true));
            $this->assertSame(1, substr_count($response->getContent(), '<dialog id="admin-unsaved-dialog"'));
            $response->assertSee('const saveTogether = false;', false);
        }
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Media');
        $this->actingAs($editor)->get(route('admin.pages.home.edit', $this->pages['inicio']))
            ->assertOk()->assertSee('const selector = "#home-form";', false);
        $this->actingAs($editor)->get(route('admin.agreement-lists.edit', 'otros'))->assertForbidden();
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Convenios');
        $this->actingAs($editor)->get(route('admin.agreement-lists.edit', 'otros'))->assertOk()
            ->assertSee('const saveTogether = false;', false);
        $this->actingAs($editor)->get(route('admin.pages.home.edit', $this->pages['inicio']))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.pages.edit', $this->pages['inicio']))->assertOk()
            ->assertSee('const selector = null;', false);
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Internacionalizacion');
        $this->actingAs($editor)->get(route('admin.pages.projects.edit', $this->pages['proyectos']))
            ->assertOk()->assertDontSee('href="'.route('admin.users.index').'"', false);
        $this->get(route('admin.project-funding.edit'))->assertOk()->assertSee('const saveTogether = false;', false);
        $this->get(route('admin.pages.home.edit', $this->pages['inicio']))->assertForbidden();
    }

    public function test_each_scholarship_detail_uses_its_own_save_destination_and_editor_permissions(): void
    {
        $first = $this->blocks['scholarship'];
        $second = ContentBlock::create([
            'section_id' => $first->section_id,
            'block_type' => 'country',
            'link_url' => 'second.scholarship',
            'is_active' => true,
        ]);
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Internacionalizacion');
        $this->actingAs($editor);
        foreach ([$first, $second] as $block) {
            $url = route('admin.scholarship-items.detail.edit', $block);
            $response = $this->get($url)->assertOk()
                ->assertDontSee('href="'.route('admin.users.index').'"', false);
            preg_match('/const savedUrl = (.+);/', $response->getContent(), $savedUrl);
            $this->assertSame($url, json_decode($savedUrl[1], true));
            preg_match('/<form\b[^>]*>/i', $response->getContent(), $firstForm);
            $this->assertStringContainsString(route('admin.scholarship-items.detail.update', $block), $firstForm[0]);
        }
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Media');
        $this->actingAs($editor)->get(route('admin.scholarship-items.detail.edit', $second))->assertForbidden();
    }

    public function test_mobility_details_and_internationalization_forms_keep_their_own_save_destination(): void
    {
        $first = $this->blocks['mobility'];
        $second = ContentBlock::create([
            'section_id' => $first->section_id,
            'block_type' => 'mobility_program',
            'link_url' => 'second.mobility',
            'is_active' => true,
        ]);
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Internacionalizacion');
        $this->actingAs($editor);
        $destinations = [
            [route('admin.mobility-programs.detail.edit', $first), route('admin.mobility-programs.detail.update', $first)],
            [route('admin.mobility-programs.detail.edit', $second), route('admin.mobility-programs.detail.update', $second)],
            [route('admin.pages.internationalization.edit', $this->pages['internacionalizacion']), route('admin.pages.internationalization.update', $this->pages['internacionalizacion'])],
            [route('admin.pages.memberships.edit', $this->pages['membresias']), route('admin.pages.memberships.update', $this->pages['membresias'])],
        ];
        foreach ($destinations as [$url, $action]) {
            $response = $this->get($url)->assertOk()
                ->assertDontSee('href="'.route('admin.users.index').'"', false);
            preg_match('/const savedUrl = (.+);/', $response->getContent(), $savedUrl);
            $this->assertSame($url, json_decode($savedUrl[1], true));
            preg_match('/<form\b[^>]*>/i', $response->getContent(), $firstForm);
            $this->assertStringContainsString($action, $firstForm[0]);
        }
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Media');
        $this->actingAs($editor);
        foreach ($destinations as [$url]) $this->get($url)->assertForbidden();
    }

    public function test_news_details_normatives_and_reports_keep_their_save_routes_and_permissions(): void
    {
        $first = $this->blocks['news'];
        $second = ContentBlock::create(['section_id' => $first->section_id, 'block_type' => 'news_item', 'link_url' => 'second.news', 'is_active' => true]);
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Convenios');
        $this->actingAs($editor);
        foreach ([$first, $second] as $news) {
            $url = route('admin.news.detail.edit', $news);
            $response = $this->get($url)->assertOk()->assertSee('contenteditable="true"', false);
            preg_match('/const savedUrl = (.+);/', $response->getContent(), $savedUrl);
            $this->assertSame($url, json_decode($savedUrl[1], true));
            preg_match('/<form\b[^>]*>/i', $response->getContent(), $firstForm);
            $this->assertStringContainsString(route('admin.news.detail.update', $news), $firstForm[0]);
            $this->assertStringContainsString('multipart/form-data', $firstForm[0]);
        }
        $this->get(route('admin.pages.normatives.edit', $this->pages['normativas']))->assertOk()
            ->assertSee('const saveTogether = false;', false);
        $this->get(route('admin.pages.reports.edit', $this->pages['informes-gestion']))->assertForbidden();
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Media');
        $this->actingAs($editor);
        $url = route('admin.pages.reports.edit', $this->pages['informes-gestion']);
        $response = $this->get($url)->assertOk();
        preg_match('/const savedUrl = (.+);/', $response->getContent(), $savedUrl);
        $this->assertSame($url, json_decode($savedUrl[1], true));
        $this->get(route('admin.news.detail.edit', $first))->assertForbidden();
    }

    public function test_contact_certificates_and_campus_life_keep_media_editor_access_and_save_routes(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Media');
        $this->actingAs($editor);
        $destinations = [];
        foreach (['contact' => 'contacto', 'certificates' => 'validar-certificado', 'campus-life' => 'campus-life'] as $section => $slug) {
            $url = route('admin.pages.'.$section.'.edit', $this->pages[$slug]);
            $destinations[] = $url;
            $response = $this->get($url)->assertOk()
                ->assertDontSee('href="'.route('admin.users.index').'"', false);
            preg_match('/const savedUrl = (.+);/', $response->getContent(), $savedUrl);
            $this->assertSame($url, json_decode($savedUrl[1], true));
            preg_match('/<form\b[^>]*>/i', $response->getContent(), $firstForm);
            $this->assertStringContainsString(route('admin.pages.'.$section.'.update', $this->pages[$slug]), $firstForm[0]);
            if ($section === 'campus-life') $this->assertStringContainsString('multipart/form-data', $firstForm[0]);
        }
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Internacionalizacion');
        $this->actingAs($editor);
        foreach ($destinations as $url) $this->get($url)->assertForbidden();
    }
}

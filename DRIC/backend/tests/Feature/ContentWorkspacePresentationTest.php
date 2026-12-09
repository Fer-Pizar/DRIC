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
}

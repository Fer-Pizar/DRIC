<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Tests\TestCase;

class PageIndexPresentationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        $paths = array_filter(glob(database_path('migrations/*.php')), fn ($path) =>
            !str_contains($path, 'expand_content_block_translation_title')
            && !str_contains($path, 'backfill_agreement_archive_documents'));
        $this->artisan('migrate', ['--path' => array_values($paths), '--realpath' => true])->assertSuccessful();
        config(['dric.admin.email' => null]);
        $this->seed(RolePermissionSeeder::class);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        return $user;
    }

    public function test_admin_has_active_pages_navigation_and_working_section_destinations(): void
    {
        $admin = $this->userWithRole('Admin');
        $parent = Page::create(['slug' => 'becas-movilidad', 'status' => 'published', 'sort_order' => 1]);
        $child = Page::create(['slug' => 'becas', 'parent_id' => $parent->id, 'status' => 'draft', 'sort_order' => 2]);
        $response = $this->actingAs($admin)->get(route('admin.pages.index'));

        $response->assertOk()->assertSee('id="dashboard-sidebar"', false)
            ->assertSee('href="'.route('admin.pages.index').'"  aria-current="page"', false)
            ->assertSee('href="'.route('admin.pages.create').'"', false)
            ->assertSee('href="'.route('admin.users.index').'"', false)
            ->assertSee('href="'.route('admin.roles.index').'"', false)
            ->assertSee('href="'.route('admin.dashboard').'#footer-settings-title"', false)
            ->assertSee('href="'.route('admin.dashboard').'#mobile-menu-title"', false)
            ->assertSee('href="'.route('admin.pages.scholarship-hub.edit', $parent).'"', false)
            ->assertSee('href="'.route('admin.pages.scholarship-becas.edit', $child).'"', false)
            ->assertSee('id="pages-group-0"', false)->assertSee('href="#pages-group-0"', false)
            ->assertSee('id="pages-group-1"', false)->assertSee('href="#pages-group-1"', false);
        $this->assertSame(2, $response->viewData('pages')->total());
    }

    public function test_editor_keeps_only_assigned_pages_and_content_links(): void
    {
        $editor = $this->userWithRole('Editor_Convenios');
        $allowed = Page::create(['slug' => 'convenios', 'status' => 'published']);
        Page::create(['slug' => 'proyectos', 'status' => 'published']);
        $response = $this->actingAs($editor)->get(route('admin.pages.index'));

        $response->assertOk()->assertSee('id="dashboard-sidebar"', false)
            ->assertSee('href="'.route('admin.profile.edit').'"', false)
            ->assertSee('href="'.route('admin.pages.agreements.edit', $allowed).'"', false)
            ->assertDontSee('href="'.route('admin.pages.create').'"', false)
            ->assertDontSee('href="'.route('admin.users.index').'"', false)
            ->assertDontSee('href="'.route('admin.roles.index').'"', false)
            ->assertDontSee('href="'.route('admin.permissions.index').'"', false)
            ->assertDontSee('Contenido de Proyectos')
            ->assertDontSee('#footer-settings-title');
        $this->assertSame([$allowed->id], $response->viewData('pages')->pluck('id')->all());
        $this->assertSame(1, substr_count($response->getContent(), 'action="'.route('admin.logout').'"'));
    }

    public function test_pagination_and_empty_editor_view_keep_existing_behavior(): void
    {
        for ($index = 1; $index <= 16; $index++) {
            Page::create(['slug' => 'test-page-'.$index, 'status' => 'draft', 'sort_order' => $index]);
        }
        $admin = $this->userWithRole('Admin');
        $first = $this->actingAs($admin)->get(route('admin.pages.index'));
        $first->assertOk()->assertSee('rel="next"', false);
        $this->assertCount(15, $first->viewData('pages')->items());
        $second = $this->get(route('admin.pages.index', ['page' => 2]));
        $second->assertOk()->assertSee('test-page-16');
        $this->assertCount(1, $second->viewData('pages')->items());

        $editor = $this->userWithRole('Editor_Convenios');
        $this->actingAs($editor)->get(route('admin.pages.index'))->assertOk()
            ->assertSee('Todavia no hay paginas registradas.')
            ->assertDontSee('href="#pages-group-0"', false);
    }
}

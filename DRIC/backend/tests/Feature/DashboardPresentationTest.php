<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Tests\TestCase;

class DashboardPresentationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        $this->artisan('migrate', ['--path' => [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_03_03_193129_create_permission_tables.php',
            'database/migrations/2026_09_23_000000_create_site_settings_table.php',
        ]])->assertSuccessful();
        config(['dric.admin.email' => null]);
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_keeps_navigation_settings_and_original_form_actions(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()->assertSee('id="dashboard-sidebar"', false)
            ->assertSee('Páginas y secciones')->assertSee('Roles y permisos')
            ->assertSee('href="'.route('admin.users.index').'"', false)
            ->assertSee('href="'.route('admin.roles.index').'"', false)
            ->assertSee('href="'.route('admin.permissions.index').'"', false)
            ->assertSee('href="'.route('admin.users.edit', $admin).'"', false)
            ->assertSee('action="'.route('admin.settings.topbar-logo.update').'"', false)
            ->assertSee('action="'.route('admin.settings.footer.update').'"', false)
            ->assertSee('action="'.route('admin.settings.mobile-menu.update').'"', false)
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('id="logo-media-editor"', false);
        $response->assertSee('const selector = ".site-configuration form";', false)
            ->assertSee('const saveTogether = true;', false)
            ->assertSee('id="admin-shared-logout-form"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'action="'.route('admin.logout').'"'));
    }

    public function test_editor_sees_only_existing_editor_tools_and_no_admin_settings(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('Editor_Convenios');
        $response = $this->actingAs($editor)->get(route('admin.dashboard'));

        $response->assertOk()->assertSee('id="dashboard-sidebar"', false)
            ->assertSee('Páginas y secciones')
            ->assertSee('href="'.route('admin.pages.index').'"', false)
            ->assertSee('href="'.route('admin.profile.edit').'"', false)
            ->assertDontSee('href="'.route('admin.users.index').'"', false)
            ->assertDontSee('href="'.route('admin.roles.index').'"', false)
            ->assertDontSee('href="'.route('admin.permissions.index').'"', false)
            ->assertDontSee('action="'.route('admin.settings.topbar-logo.update').'"', false)
            ->assertDontSee('action="'.route('admin.settings.footer.update').'"', false)
            ->assertDontSee('action="'.route('admin.settings.mobile-menu.update').'"', false)
            ->assertDontSee('href="#footer-settings-title"', false)
            ->assertDontSee('href="#mobile-menu-title"', false);
        $response->assertDontSee('id="admin-unsaved-dialog"', false);

        $this->assertTrue($editor->can('editar.convenios'));
        $this->assertFalse($editor->can('editar.proyectos'));
        $this->assertSame(1, substr_count($response->getContent(), 'action="'.route('admin.logout').'"'));
    }

    public function test_each_editor_profile_has_sidebar_and_keeps_photo_and_update_form(): void
    {
        foreach (['Editor_Convenios', 'Editor_Internacionalizacion', 'Editor_Media'] as $role) {
            $editor = User::factory()->create();
            $editor->assignRole($role);
            $response = $this->actingAs($editor)->get(route('admin.profile.edit'));
            $response->assertOk()->assertSee('id="dashboard-sidebar"', false)
                ->assertSee('action="'.route('admin.profile.update').'"', false)
                ->assertSee('enctype="multipart/form-data"', false)
                ->assertSee('name="profile_photo"', false)
                ->assertSee('form="profile-form"', false)
                ->assertSee('id="crop-modal"', false)
                ->assertDontSee('href="'.route('admin.users.index').'"', false)
                ->assertDontSee('href="'.route('admin.roles.index').'"', false);
            preg_match('/<form\b[^>]*>/i', $response->getContent(), $firstForm);
            $this->assertStringContainsString('id="profile-form"', $firstForm[0]);
            $this->assertSame(1, substr_count($response->getContent(), 'function scheduleMessageDismissal()'));
        }
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin)->get(route('admin.profile.edit'))->assertForbidden();
    }
}

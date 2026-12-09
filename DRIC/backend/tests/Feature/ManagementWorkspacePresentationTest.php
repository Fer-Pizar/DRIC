<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ManagementWorkspacePresentationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'dric.admin.email' => null]);
        $this->artisan('migrate', ['--path' => [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_03_03_193129_create_permission_tables.php',
            'database/migrations/2026_09_23_000000_create_site_settings_table.php',
        ]])->assertSuccessful();
        $this->seed(RolePermissionSeeder::class);
    }

    private function destinations(User $target): array
    {
        return [
            ['permissions', route('admin.permissions.index')],
            ['permissions', route('admin.permissions.create')],
            ['roles', route('admin.roles.index')],
            ['roles', route('admin.roles.create')],
            ['roles', route('admin.roles.edit', Role::findByName('Editor_Convenios'))],
            ['users', route('admin.users.index')],
            ['users', route('admin.users.create')],
            ['users', route('admin.users.edit', $target)],
        ];
    }

    public function test_all_management_screens_have_the_matching_navigation_and_single_message_timer(): void
    {
        $admin = User::factory()->create(['name' => 'Current Administrator']);
        $admin->assignRole('Admin');
        $target = User::factory()->create(['name' => 'Target Editor']);
        $target->assignRole('Editor_Convenios');
        $this->actingAs($admin);

        foreach ($this->destinations($target) as [$section, $url]) {
            $response = $this->get($url);
            $response->assertOk()->assertSee('id="dashboard-sidebar"', false)
                ->assertSee('href="'.route('admin.'.$section.'.index').'"  aria-current="page"', false)
                ->assertSee('id="admin-shared-logout-form"', false)
                ->assertSee('form="admin-shared-logout-form"', false);
            $this->assertSame(1, substr_count($response->getContent(), 'function scheduleMessageDismissal()'));
            $this->assertSame(1, substr_count($response->getContent(), 'action="'.route('admin.logout').'"'));
        }

        $response = $this->get(route('admin.users.edit', $target));
        $response->assertSee('action="'.route('admin.users.update', $target).'"', false)
            ->assertSee('value="Target Editor"', false)
            ->assertSee('name="_method" value="PUT"', false);
        preg_match('/<form\b[^>]*>/i', $response->getContent(), $firstForm);
        $this->assertStringContainsString(route('admin.users.update', $target), $firstForm[0]);
        $this->get(route('admin.roles.edit', Role::findByName('Admin')))->assertForbidden();
    }

    public function test_editors_remain_forbidden_from_management_pages_and_subpages(): void
    {
        $target = User::factory()->create();
        foreach (['Editor_Convenios', 'Editor_Internacionalizacion', 'Editor_Media'] as $role) {
            $editor = User::factory()->create();
            $editor->assignRole($role);
            $this->actingAs($editor);
            foreach ($this->destinations($target) as [$section, $url]) {
                $this->get($url)->assertForbidden();
            }
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UnsavedChangesPresentationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'dric.admin.email' => null]);
        $this->artisan('migrate', ['--path' => [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_03_03_193129_create_permission_tables.php',
        ]])->assertSuccessful();
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
    }

    public function test_editors_have_one_guard_and_the_destination_can_finish_the_navigation(): void
    {
        $target = User::factory()->create();
        $response = $this->get(route('admin.users.edit', $target))->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), '<dialog id="admin-unsaved-dialog"'));
        preg_match('/const selector = (.+);/', $response->getContent(), $selector);
        $this->assertSame('.admin-content-shell .container > form', json_decode($selector[1], true));
        $response->assertSee('¿Guardar los cambios antes de salir?');

        $this->get(route('admin.users.index'))->assertOk()
            ->assertSee('const selector = null;', false);
        foreach (['users', 'roles'] as $section) {
            $response = $this->get(route('admin.'.$section.'.create'))->assertOk();
            preg_match('/const selector = (.+);/', $response->getContent(), $selector);
            preg_match('/const savedUrl = (.+);/', $response->getContent(), $savedUrl);
            $this->assertSame('.admin-content-shell .container > form', json_decode($selector[1], true));
            $this->assertSame(route('admin.'.$section.'.index'), json_decode($savedUrl[1], true));
            $this->assertSame(1, substr_count($response->getContent(), '<dialog id="admin-unsaved-dialog"'));
            preg_match('/<form\b[^>]*>/i', $response->getContent(), $firstForm);
            $this->assertStringContainsString(route('admin.'.$section.'.store'), $firstForm[0]);
        }
    }

    public function test_save_only_reports_success_after_validation_and_keeps_existing_password(): void
    {
        $target = User::factory()->create();
        $password = $target->password;
        $this->from(route('admin.users.edit', $target))->put(route('admin.users.update', $target), [
            'name' => 'Updated Editor',
            'email' => 'invalid-address',
        ])->assertSessionHasErrors('email')->assertSessionMissing('success');
        $this->assertNotSame('Updated Editor', $target->fresh()->name);

        $this->put(route('admin.users.update', $target), [
            'name' => 'Updated Editor',
            'email' => $target->email,
        ])->assertRedirect(route('admin.users.index'))->assertSessionHas('success');
        $this->assertSame('Updated Editor', $target->fresh()->name);
        $this->assertSame($password, $target->fresh()->password);
        $this->get(route('admin.users.index'))->assertOk()->assertSee('const saved = true;', false);
    }

    public function test_role_edit_views_have_the_clean_groups_and_save_guard_for_every_editable_role(): void
    {
        foreach (Role::where('name', '!=', 'Admin')->get() as $role) {
            $response = $this->get(route('admin.roles.edit', $role))->assertOk()
                ->assertSee('class="permission-group"', false)
                ->assertSee('class="role-permissions-form"', false);
            preg_match('/const selector = (.+);/', $response->getContent(), $selector);
            preg_match('/const savedUrl = (.+);/', $response->getContent(), $savedUrl);
            $this->assertSame('.admin-content-shell .container > form', json_decode($selector[1], true));
            $this->assertSame(route('admin.roles.index'), json_decode($savedUrl[1], true));
        }
        $role = Role::findByName('Editor_Convenios');
        $before = $role->permissions->pluck('name')->sort()->values()->all();
        $this->from(route('admin.roles.edit', $role))->put(route('admin.roles.update', $role), ['permissions' => ['invalid.permission']])
            ->assertSessionHasErrors('permissions.0')->assertSessionMissing('success');
        $this->assertSame($before, $role->fresh()->permissions->pluck('name')->sort()->values()->all());
        $this->get(route('admin.roles.edit', $role))->assertOk();
        $this->put(route('admin.roles.update', $role), ['permissions' => ['ver.paginas']])
            ->assertRedirect(route('admin.roles.index'))->assertSessionHas('success');
        $this->get(route('admin.roles.index'))->assertOk()->assertSee('const saved = true;', false);
        $this->assertSame(['ver.paginas'], $role->fresh()->permissions->pluck('name')->all());
        $this->get(route('admin.roles.edit', Role::findByName('Admin')))->assertForbidden();
    }

    public function test_create_forms_report_success_only_after_valid_submission(): void
    {
        $this->from(route('admin.roles.create'))->post(route('admin.roles.store'), ['name' => 'Invalid!'])
            ->assertSessionHasErrors('name')->assertSessionMissing('success');
        $this->get(route('admin.roles.create'))->assertOk()->assertSee('const invalid = true;', false);
        $this->post(route('admin.roles.store'), ['name' => 'Editor Special', 'permissions' => []])
            ->assertRedirect(route('admin.roles.index'))->assertSessionHas('success');
        $this->get(route('admin.roles.index'))->assertOk()->assertSee('const saved = true;', false);

        $this->from(route('admin.users.create'))->post(route('admin.users.store'), ['name' => 'New Editor', 'email' => 'invalid'])
            ->assertSessionHasErrors(['email', 'password'])->assertSessionMissing('success');
        $this->get(route('admin.users.create'))->assertOk()->assertSee('const invalid = true;', false);
        $this->post(route('admin.users.store'), [
            'name' => 'New Editor',
            'email' => 'new-editor@example.test',
            'password' => 'Example-password!2026',
            'password_confirmation' => 'Example-password!2026',
            'roles' => ['Editor_Convenios'],
        ])->assertRedirect(route('admin.users.index'))->assertSessionHas('success');
        $this->get(route('admin.users.index'))->assertOk()->assertSee('const saved = true;', false);
        $this->assertTrue(User::where('email', 'new-editor@example.test')->firstOrFail()->hasRole('Editor_Convenios'));
    }
}

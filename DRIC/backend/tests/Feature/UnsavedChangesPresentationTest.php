<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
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
        $this->get(route('admin.users.create'))->assertOk()
            ->assertSee('const selector = null;', false);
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
}

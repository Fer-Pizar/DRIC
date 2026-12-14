<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LoginValidationTest extends TestCase
{
    public function test_invalid_email_addresses_use_the_same_plain_message(): void
    {
        $invalid = ['', 'invalid', 'visitor.example.test', 'visitor@@example.test', 'visitor@localhost',
            'visitor--tag@example.test', "visitor''tag@example.test", "' OR '1'='1'; --", str_repeat('a', 256).'@example.test', ['invalid']];
        foreach ($invalid as $index => $email) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.'.($index + 1)])
                ->postJson(route('admin.login.store'), ['email' => $email, 'password' => 'Example-password!'])
                ->assertUnprocessable()->assertJsonPath('errors.email.0', 'Ingresa un correo válido.');
            $this->assertGuest();
        }
    }

    public function test_valid_custom_email_and_existing_password_symbols_still_allow_login(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        $this->artisan('migrate', ['--path' => 'database/migrations/0001_01_01_000000_create_users_table.php'])->assertSuccessful();
        $password = "Valid-'example-password!2026";
        $user = User::factory()->create(['email' => 'fer+becas@mi-universidad.edu.bo', 'password' => $password]);
        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => $password])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_email_error_is_accessible_and_password_remains_required(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee('aria-describedby="login-email-error"', false)
            ->assertSee('id="login-email-error"', false)
            ->assertSee('id="admin-login-form" novalidate', false)
            ->assertSee('aria-describedby="login-password-error"', false)
            ->assertSee('id="login-password-error"', false);
        $this->postJson(route('admin.login.store'), ['email' => 'visitor@example.test', 'password' => ''])
            ->assertUnprocessable()->assertJsonPath('errors.password.0', 'Ingresa tu contraseña.');
    }

    public function test_wrong_credentials_use_a_generic_message_and_keep_password_out_of_old_input(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        $this->artisan('migrate', ['--path' => 'database/migrations/0001_01_01_000000_create_users_table.php'])->assertSuccessful();
        $user = User::factory()->create();
        $this->from(route('login'))->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'incorrect'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'El correo o la contraseña no coinciden con nuestros registros.']);
        $this->assertGuest();
        $this->assertNull(session()->getOldInput('password'));
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Mockery;
use Tests\TestCase;

class PasswordRecoveryValidationTest extends TestCase
{
    public function test_invalid_addresses_use_one_plain_message_and_never_request_a_reset(): void
    {
        Mail::fake();
        Password::shouldReceive('sendResetLink')->never();
        $invalid = ['', 'invalid', 'visitor.example.test', 'visitor@@example.test', 'visitor@localhost',
            'visitor--tag@example.test', "visitor''tag@example.test", "' OR '1'='1'; --", str_repeat('a', 256).'@example.test', ['invalid']];
        foreach ($invalid as $index => $email) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.'.($index + 1)])
                ->postJson(route('admin.password.email'), ['email' => $email])
                ->assertUnprocessable()->assertJsonPath('errors.email.0', 'Ingresa un correo válido.');
        }
        Mail::assertNothingSent();
    }

    public function test_custom_valid_addresses_keep_the_generic_recovery_response(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();
        Password::shouldReceive('sendResetLink')->once()
            ->with(['email' => 'fer+becas@mi-universidad.edu.bo'], Mockery::type('Closure'))
            ->andReturn('passwords.sent');
        $this->post(route('admin.password.email'), ['email' => 'fer+becas@mi-universidad.edu.bo'])
            ->assertSessionHasNoErrors()->assertSessionHas('success');
        Mail::assertNothingSent();
    }

    public function test_recovery_form_has_an_error_below_the_email_field(): void
    {
        $this->get(route('admin.password.request'))->assertOk()
            ->assertSee('aria-describedby="recovery-email-error"', false)
            ->assertSee('id="recovery-email-error"', false)
            ->assertSee('Ingresa un correo válido.');
    }
}

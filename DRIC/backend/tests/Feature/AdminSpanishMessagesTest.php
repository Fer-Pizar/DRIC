<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminSpanishMessagesTest extends TestCase
{
    public function test_robot_error_previews_preserve_their_illustrations_and_only_work_locally(): void
    {
        $environment = app()->environment();
        app()->instance('env', 'local');
        try {
            foreach ([403 => 'robotcito-doubtful.png', 404 => 'robotcito.png', 419 => 'robotcito.png'] as $status => $image) {
                $this->get('/admin/error-preview/'.$status)->assertStatus($status)
                    ->assertSee('images/errors/'.$image, false)
                    ->assertSee('#14324b', false);
            }
            app()->instance('env', 'production');
            $this->get('/admin/error-preview/403')->assertNotFound();
        } finally {
            app()->instance('env', $environment);
        }
    }

    public function test_reset_address_without_token_reuses_robot_error_without_changing_reset_links(): void
    {
        $this->get('/admin/password/reset')->assertStatus(405)
            ->assertSee('No encontramos esta página.')
            ->assertSee('images/errors/robotcito.png', false);
        $this->getJson('/admin/password/reset')->assertStatus(405)
            ->assertJsonPath('message', 'Esta acción no está disponible.');
        $this->get('/admin/password/reset/example-token?email=preview%40example.com')->assertOk()
            ->assertSee('Elegir nueva contraseña')
            ->assertSee('name="token" value="example-token"', false);
    }

    public function test_admin_default_validation_stays_spanish_with_english_preferences(): void
    {
        config(['app.locale' => 'en', 'app.fallback_locale' => 'en']);
        $this->withHeader('Accept-Language', 'en')->postJson(route('admin.password.update'), [
            'locale' => 'en',
            'email' => 'example@example.org',
            'token' => 123,
            'password' => 'A-valid-new-password',
            'password_confirmation' => 'A-valid-new-password',
        ])->assertUnprocessable()->assertJsonPath('errors.token.0', 'El campo enlace de recuperación debe ser texto.');
    }

    public function test_admin_rate_limit_page_and_json_are_spanish(): void
    {
        Mail::fake();
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.password.email'), ['email' => ''])->assertSessionHasErrors('email');
        }
        $this->post(route('admin.password.email'), ['email' => ''])->assertStatus(429)
            ->assertSee('Demasiados intentos.');
        $this->postJson(route('admin.password.email'), ['email' => ''])->assertStatus(429)
            ->assertJsonPath('message', 'Demasiados intentos. Espera un momento antes de volver a intentarlo.');
    }

    public function test_all_builtin_validation_rules_have_spanish_entries(): void
    {
        $english = require base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php');
        $spanish = require lang_path('es/validation.php');
        $this->assertSame([], array_diff_key($english, $spanish));
        $this->assertSame('Anterior', trans('pagination.previous', [], 'es'));
    }
}

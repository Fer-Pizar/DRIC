<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AppointmentValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default' => 'smtp', 'dric.appointments.recipient_email' => 'office@example.test']);
        $this->travelTo(CarbonImmutable::parse('2026-12-05T00:30:00Z'));
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'name' => 'María José',
            'email' => 'visitor@example.test',
            'phone' => '+591 71234567',
            'topic' => 'Otro',
            'date' => '2026-12-04',
            'timezone' => 'America/La_Paz',
            'message' => 'Consulta sobre convenios.',
            'consent' => true,
            'locale' => 'es',
        ], $overrides);
    }

    public function test_invalid_names_are_rejected_in_both_languages_before_sending(): void
    {
        Mail::shouldReceive('send')->never();
        foreach (['es', 'en'] as $locale) {
            foreach (['Al', str_repeat('A', 51), 'Fer123', 'Ana!', 'Ana-María', 'Ana@María'] as $name) {
                $lengthError = mb_strlen($name) < 3 || mb_strlen($name) > 50;
                $expected = $lengthError
                    ? ($locale === 'en' ? 'Your name must contain between 3 and 50 characters.' : 'El nombre debe tener entre 3 y 50 caracteres.')
                    : ($locale === 'en' ? 'Enter a valid name.' : 'Ingresa un nombre válido.');
                $this->postJson('/api/appointments', $this->payload(compact('locale', 'name')))
                    ->assertUnprocessable()->assertJsonPath('errors.name.0', $expected);
            }
        }
    }

    public function test_valid_names_and_optional_fields_are_accepted(): void
    {
        Mail::shouldReceive('send')->times(4)->andReturnNull();
        foreach (['Ana', str_repeat('A', 50), 'María José', 'Ñandú'] as $name) {
            $this->postJson('/api/appointments', $this->payload([
                'name' => $name, 'phone' => '', 'date' => '',
            ]))->assertOk();
        }
    }

    public function test_today_uses_the_visitors_timezone_at_the_same_instant(): void
    {
        Mail::shouldReceive('send')->twice()->andReturnNull();
        $this->postJson('/api/appointments', $this->payload())->assertOk();
        $this->postJson('/api/appointments', $this->payload([
            'timezone' => 'Pacific/Kiritimati', 'date' => '2026-12-05',
        ]))->assertOk();
        foreach (['es', 'en'] as $locale) {
            $expected = $locale === 'en'
                ? 'Select today or a later date, based on your local time.'
                : 'Selecciona la fecha de hoy o una posterior, según tu hora local.';
            $this->postJson('/api/appointments', $this->payload([
                'locale' => $locale, 'timezone' => 'Pacific/Kiritimati', 'date' => '2026-12-04',
            ]))->assertUnprocessable()->assertJsonPath('errors.date.0', $expected);
            $this->postJson('/api/appointments', $this->payload([
                'locale' => $locale, 'date' => '2026-12-03',
            ]))->assertUnprocessable()->assertJsonPath('errors.date.0', $expected);
        }
    }

    public function test_invalid_dates_and_timezones_are_rejected_in_both_languages(): void
    {
        Mail::shouldReceive('send')->never();
        foreach (['es', 'en'] as $locale) {
            $expected = $locale === 'en' ? 'Enter a valid date.' : 'Ingresa una fecha válida.';
            foreach (['2027-02-30', 'tomorrow', '2026-13-01'] as $date) {
                $this->postJson('/api/appointments', $this->payload(compact('locale', 'date')))
                    ->assertUnprocessable()->assertJsonPath('errors.date.0', $expected);
            }
            $expected = $locale === 'en'
                ? 'Your local time zone could not be verified. Reload the page and try again.'
                : 'No se pudo verificar tu zona horaria. Recarga la página e inténtalo nuevamente.';
            $this->postJson('/api/appointments', $this->payload(['locale' => $locale, 'timezone' => 'invalid/timezone']))
                ->assertUnprocessable()->assertJsonPath('errors.timezone.0', $expected);
        }
    }

    public function test_other_field_restrictions_are_localized_and_block_delivery(): void
    {
        Mail::shouldReceive('send')->never();
        foreach (['es', 'en'] as $locale) {
            $this->postJson('/api/appointments', $this->payload([
                'locale' => $locale, 'email' => 'invalid', 'phone' => '123', 'topic' => 'Unknown',
                'message' => str_repeat('A', 3001), 'consent' => false,
            ]))->assertUnprocessable()->assertJsonValidationErrors(['email', 'phone', 'topic', 'message', 'consent'])
                ->assertJsonPath('errors.email.0', $locale === 'en' ? 'Enter a valid email address.' : 'Ingresa un correo válido.')
                ->assertJsonPath('errors.message.0', $locale === 'en' ? 'Your request must not exceed 3000 characters.' : 'La consulta no debe superar los 3000 caracteres.');
        }
    }

    public function test_repeated_sequences_are_rejected_with_plain_messages_before_delivery(): void
    {
        Mail::shouldReceive('send')->never();
        foreach (['es', 'en'] as $locale) {
            $cases = [
                ['name', 'Ana--María', $locale === 'en' ? 'Enter a valid name.' : 'Ingresa un nombre válido.'],
                ['name', "Ana''María", $locale === 'en' ? 'Enter a valid name.' : 'Ingresa un nombre válido.'],
                ['email', 'visitor--tag@example.test', $locale === 'en' ? 'Enter a valid email address.' : 'Ingresa un correo válido.'],
                ['email', "visitor''tag@example.test", $locale === 'en' ? 'Enter a valid email address.' : 'Ingresa un correo válido.'],
                ['phone', '+591 71--234567', $locale === 'en' ? 'Enter a valid phone number.' : 'Ingresa un teléfono válido.'],
                ['message', 'Consulta -- sobre becas.', $locale === 'en' ? 'Review the text of your request.' : 'Revisa el texto de tu consulta.'],
                ['message', "Consulta '' sobre becas.", $locale === 'en' ? 'Review the text of your request.' : 'Revisa el texto de tu consulta.'],
                ['message', "' OR '1' = '1'; --", $locale === 'en' ? 'Review the text of your request.' : 'Revisa el texto de tu consulta.'],
            ];
            foreach ($cases as [$field, $value, $expected]) {
                $this->postJson('/api/appointments', $this->payload(['locale' => $locale, $field => $value]))
                    ->assertUnprocessable()->assertJsonPath('errors.'.$field.'.0', $expected);
            }
            foreach (['', 'visitor.example.test', 'visitor@@example.test', str_repeat('a', 191).'@example.test'] as $email) {
                $this->postJson('/api/appointments', $this->payload(compact('locale', 'email')))
                    ->assertUnprocessable()->assertJsonPath('errors.email.0', $locale === 'en' ? 'Enter a valid email address.' : 'Ingresa un correo válido.');
            }
        }
    }

    public function test_custom_email_and_natural_punctuation_are_preserved(): void
    {
        Mail::shouldReceive('send')->once()->andReturnUsing(function ($view, $data): void {
            $this->assertSame('fer+becas@mi-universidad.edu.bo', $data['appointment']['email']);
            $this->assertSame("¿Puedo consultar el programa 'Becas'? Mi disponibilidad: lunes-viernes, 10:00.", $data['appointment']['message']);
        });
        $this->postJson('/api/appointments', $this->payload([
            'email' => 'fer+becas@mi-universidad.edu.bo',
            'message' => "¿Puedo consultar el programa 'Becas'? Mi disponibilidad: lunes-viernes, 10:00.",
        ]))->assertOk();
    }
}

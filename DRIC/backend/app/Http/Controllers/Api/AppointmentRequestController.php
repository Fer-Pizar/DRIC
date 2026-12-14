<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class AppointmentRequestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $english = $request->input('locale') === 'en';
        app()->setLocale($english ? 'en' : 'es');
        $timezone = $request->input('timezone');
        $timezone = is_string($timezone) && in_array($timezone, timezone_identifiers_list(\DateTimeZone::ALL_WITH_BC), true)
            ? $timezone
            : config('app.timezone', 'UTC');
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:50', 'regex:/\A\p{L}[\p{L}\p{M}]*(?: +\p{L}[\p{L}\p{M}]*)*\z/u'],
            'email' => ['bail', 'required', 'string', 'max:190', 'email', "not_regex:/--|''/"],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^(?=(?:\D*\d){7,15}\D*$)\+?[0-9 ()-]+$/', "not_regex:/--|''/"],
            'topic' => ['required', 'string', 'max:160', Rule::in([
                'Convenios', 'Becas y movilidad', 'Certificados', 'Cooperación internacional', 'Otro',
                'Agreements', 'Scholarships and mobility', 'Certificates', 'International cooperation', 'Other',
            ])],
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:'.now($timezone)->toDateString()],
            'timezone' => ['nullable', 'string', 'timezone:all_with_bc'],
            'message' => ['bail', 'required', 'string', 'max:3000', "not_regex:/--|''/"],
            'consent' => ['accepted'],
            'locale' => ['nullable', 'string', 'in:es,en'],
        ], [
            'name.required' => $english ? 'Enter your full name.' : 'Escribe tu nombre completo.',
            'name.min' => $english ? 'Your name must contain between 3 and 50 characters.' : 'El nombre debe tener entre 3 y 50 caracteres.',
            'name.max' => $english ? 'Your name must contain between 3 and 50 characters.' : 'El nombre debe tener entre 3 y 50 caracteres.',
            'name.regex' => $english ? 'Enter a valid name.' : 'Ingresa un nombre válido.',
            'email.required' => $english ? 'Enter a valid email address.' : 'Ingresa un correo válido.',
            'email.string' => $english ? 'Enter a valid email address.' : 'Ingresa un correo válido.',
            'email.max' => $english ? 'Enter a valid email address.' : 'Ingresa un correo válido.',
            'email.email' => $english ? 'Enter a valid email address.' : 'Ingresa un correo válido.',
            'email.not_regex' => $english ? 'Enter a valid email address.' : 'Ingresa un correo válido.',
            'topic.required' => $english ? 'Select an appointment topic.' : 'Selecciona el motivo de la cita.',
            'topic.in' => $english ? 'Select an appointment topic.' : 'Selecciona el motivo de la cita.',
            'phone.regex' => $english ? 'Enter a valid phone number.' : 'Ingresa un teléfono válido.',
            'phone.not_regex' => $english ? 'Enter a valid phone number.' : 'Ingresa un teléfono válido.',
            'phone.max' => $english ? 'Enter a valid phone number.' : 'Ingresa un teléfono válido.',
            'date.date_format' => $english ? 'Enter a valid date.' : 'Ingresa una fecha válida.',
            'date.after_or_equal' => $english ? 'Select today or a later date, based on your local time.' : 'Selecciona la fecha de hoy o una posterior, según tu hora local.',
            'timezone.timezone' => $english ? 'Your local time zone could not be verified. Reload the page and try again.' : 'No se pudo verificar tu zona horaria. Recarga la página e inténtalo nuevamente.',
            'message.required' => $english ? 'Describe your request.' : 'Describe tu consulta.',
            'message.max' => $english ? 'Your request must not exceed 3000 characters.' : 'La consulta no debe superar los 3000 caracteres.',
            'message.not_regex' => $english ? 'Review the text of your request.' : 'Revisa el texto de tu consulta.',
            'consent.accepted' => $english ? 'Agree to the use of your data to handle this request.' : 'Acepta el uso de tus datos para gestionar la solicitud.',
            'max.string' => $english ? 'This field is too long.' : 'Este campo es demasiado largo.',
            'string' => $english ? 'Enter valid text in this field.' : 'Ingresa texto válido en este campo.',
            'locale.in' => $english ? 'Select Spanish or English.' : 'Selecciona español o inglés.',
        ]);

        $locale = $validated['locale'] ?? 'es';
        $subject = $locale === 'en'
            ? "DRIC appointment request - {$validated['name']}"
            : "Solicitud de cita DRIC - {$validated['name']}";

        $recipient = config('dric.appointments.recipient_email');
        if (!is_string($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['message' => $english ? 'Appointment delivery is unavailable.' : 'El envío de solicitudes no está disponible.'], 503);
        }

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return response()->json([
                'message' => $english ? 'Email delivery is unavailable.' : 'El envío de correo no está disponible.',
            ], 500);
        }

        try {
            Mail::send('emails.appointment-request', [
                'appointment' => $validated,
                'locale' => $locale,
                'subjectLine' => $subject,
            ], function ($message) use ($subject, $validated): void {
                $message
                    ->to(
                        config('dric.appointments.recipient_email'),
                        config('dric.appointments.recipient_name')
                    )
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject($subject);
            });
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => $english ? 'The appointment request could not be sent.' : 'No se pudo enviar la solicitud de cita.',
            ], 500);
        }

        return response()->json([
            'message' => $english ? 'Appointment request sent successfully.' : 'Solicitud de cita enviada correctamente.',
        ]);
    }
}

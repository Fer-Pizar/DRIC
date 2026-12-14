<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['bail', 'required', 'string', 'max:255', 'email', 'regex:/\A[^\s@]+@[^\s@]+\.[^\s@]+\z/', "not_regex:/--|''/"],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresa un correo válido.',
            'email.string' => 'Ingresa un correo válido.',
            'email.max' => 'Ingresa un correo válido.',
            'email.email' => 'Ingresa un correo válido.',
            'email.regex' => 'Ingresa un correo válido.',
            'email.not_regex' => 'Ingresa un correo válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        $key = 'admin-login:'.hash('sha256', Str::lower($credentials['email']));
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Demasiados intentos. Inténtalo de nuevo en '.RateLimiter::availableIn($key).' segundos.'])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            return back()
                ->withErrors(['email' => 'El correo o la contraseña no coinciden con nuestros registros.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put('admin_last_activity_at', now()->timestamp);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

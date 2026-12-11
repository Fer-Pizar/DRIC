<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso restringido - Panel DRIC</title>
    @include('errors.partials.presentation-styles')
</head>
<body>
    <main class="shell">
        <section class="visual" aria-label="Ilustración de acceso restringido">
            <div class="brand">
                <div class="logo">
                    <img src="{{ asset('images/login/dric-logo.png') }}" alt="DRIC">
                </div>
                <div class="brand-text">
                    <strong>Panel DRIC</strong>
                    <span>Centro administrativo</span>
                </div>
            </div>

            <div class="illustration-card">
                <img
                    class="robot-image"
                    src="{{ asset('images/errors/robotcito-doubtful.png') }}"
                    alt="Robot sin bateria"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
                >
                <div class="robot-placeholder" style="display: none;">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="5" y="8" width="14" height="10" rx="3"/>
                        <path d="M12 8V5"/>
                        <path d="M9 5h6"/>
                        <path d="M8.5 12h.01"/>
                        <path d="M15.5 12h.01"/>
                        <path d="M10 15h4"/>
                    </svg>
                    <span>Coloca aqui tu imagen robotcito.png</span>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="status" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M12 8v4"/>
                    <path d="M12 16h.01"/>
                </svg>
            </div>

            <h1>Oops, no tienes permiso para entrar aquí.</h1>
            <p class="message">
                Tu usuario está activo, pero esta sección requiere permisos adicionales. Si necesitas acceder, solicita autorización a la administración del panel.
            </p>
            <div class="hint">
                No se realizó ningún cambio. Puedes volver al panel y continuar usando las secciones disponibles para tu rol.
            </div>

            <div class="actions">
                <a class="btn" href="{{ url()->previous() }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>
                    Volver atrás
                </a>
                <a class="btn btn-primary" href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 12h18"/>
                        <path d="m12 3 9 9-9 9"/>
                    </svg>
                    {{ auth()->check() ? 'Volver al panel' : 'Ir al inicio de sesión' }}
                </a>
            </div>
        </section>
    </main>
</body>
</html>

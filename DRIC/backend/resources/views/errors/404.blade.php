<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada - Panel DRIC</title>
    @include('errors.partials.presentation-styles')
</head>
<body>
    <main class="shell">
        <section class="visual" aria-label="Ilustración de página no encontrada">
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
                    src="{{ asset('images/errors/robotcito.png') }}"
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
                    <path d="M10.3 13.7a5 5 0 0 1 7.1-7.1l1 1a5 5 0 0 1 0 7.1l-1.2 1.2"/>
                    <path d="M13.7 10.3a5 5 0 0 1-7.1 7.1l-1-1a5 5 0 0 1 0-7.1l1.2-1.2"/>
                    <path d="M8 12h8"/>
                </svg>
            </div>

            <h1>No encontramos esta página.</h1>
            <p class="message">
                Es posible que el enlace haya cambiado, que la página ya no exista o que la dirección escrita no corresponda a una sección disponible del sistema.
            </p>
            <div class="hint">
                Revisa la URL o vuelve al panel para continuar.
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

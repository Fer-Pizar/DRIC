<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página expirada - Panel DRIC</title>
    @include('errors.partials.presentation-styles')
</head>
<body>
    <main class="shell">
        <section class="visual" aria-label="Ilustración de página expirada">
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
                    <path d="M12 6v6l4 2"/>
                    <circle cx="12" cy="12" r="9"/>
                </svg>
            </div>

            <h1>Oops, esta página expiró.</h1>
            <p class="message">
                Por seguridad, el formulario o la sesión dejaron de estar activos. Vuelve a iniciar sesión para continuar trabajando en el panel.
            </p>
            <div class="hint">
                Esto puede pasar si dejaste una pantalla abierta por mucho tiempo o si abriste el panel en otra pestaña.
            </div>

            <div class="actions">
                <a class="btn" href="{{ url()->previous() }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>
                    Volver atrás
                </a>
                <a class="btn btn-primary" href="{{ route('login') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <path d="M10 17l5-5-5-5"/>
                        <path d="M15 12H3"/>
                    </svg>
                    Iniciar sesión
                </a>
            </div>
        </section>
    </main>
</body>
</html>

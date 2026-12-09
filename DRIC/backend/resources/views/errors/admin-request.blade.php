<!doctype html>
<html lang="es">
<head>
    @include('partials.favicon')
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Solicitud del Panel DRIC</title></head>
<body style="font-family:Arial,sans-serif;background:#f4f6f9;color:#101827;max-width:680px;margin:10vh auto;padding:24px">
<main><h1>Solicitud del Panel DRIC</h1><p role="alert">{{ $message }}</p><p>Código {{ $status }}</p>
<a href="{{ route('login') }}">Volver al inicio de sesión</a></main>
</body></html>

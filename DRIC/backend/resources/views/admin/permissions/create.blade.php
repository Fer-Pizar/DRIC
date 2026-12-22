<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel DRIC - Crear permiso</title>
    <style>
        :root { --blue:#164194; --blue-dark:#0f2f6f; --red:#b5121b; --ink:#172033; --muted:#647084; --line:#d8e0ec; --soft:#f5f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 40px; background: linear-gradient(180deg, #f4f7fb 0%, #edf2f7 100%); color: var(--ink); font-family: Arial, sans-serif; }
        .container { max-width: 820px; margin: 0 auto; background: rgba(255,255,255,.94); padding: 28px; border: 1px solid rgba(22,65,148,.1); border-radius: 22px; box-shadow: 0 20px 60px rgba(15,23,42,.08); }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; padding-bottom: 18px; border-bottom: 1px solid #e7edf5; }
        h1 { margin: 0; color: var(--blue); font-size: 34px; letter-spacing: -.03em; }
        .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 46px; padding: 12px 18px; border-radius: 14px; text-decoration: none; font-weight: 900; border: 0; cursor: pointer; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-secondary { background: #eaf0ff; color: var(--blue-dark); }
        form { display: grid; gap: 18px; }
        .field-card { border: 1px solid var(--line); border-radius: 18px; background: var(--soft); padding: 16px; }
        .field { display: grid; gap: 8px; }
        .field label { color: var(--blue-dark); font-size: 13px; font-weight: 900; }
        input { width: 100%; min-height: 48px; padding: 12px 14px; border: 1px solid var(--line); border-radius: 14px; color: var(--ink); font: inherit; }
        .muted { color: var(--muted); line-height: 1.5; margin: 0; }
        .error { color: var(--red); font-size: 13px; font-weight: 800; }
        .actions { display: flex; justify-content: flex-end; gap: 10px; }
        .permission-kicker { margin: 0 0 10px; color: #8194a7; font-size: 10px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; }
        .permission-intro { max-width: 660px; margin: 12px 0 0; color: #7b8da0; font-size: 13px; line-height: 1.8; }
        .permission-create-layout { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(240px, .8fr); gap: 24px; align-items: start; }
        .permission-fields { display: grid; gap: 22px; min-width: 0; }
        .permission-guide { padding: 24px; border: 1px solid #e4eaf1; border-radius: 17px; background: linear-gradient(150deg, #f7fafd, #f1f6fb); }
        .permission-guide h2 { margin-top: 0; }
        .permission-guide ol { margin: 18px 0 0; padding-left: 20px; color: #6d8398; font-size: 13px; line-height: 1.9; }
        .permission-guide li + li { margin-top: 12px; }
        .permission-guide a { color: #315c81; text-underline-offset: 3px; }
        .permission-scope { margin-top: 22px; padding-top: 18px; border-top: 1px solid #dfe8f1; color: #8293a5; font-size: 12px; line-height: 1.8; }
        .permission-security { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; padding: 7px 10px; border: 1px solid #dce8e2; border-radius: 999px; background: #f0f7f3; color: #5c816e; font-size: 10px; font-weight: 550; }
        .permission-security::before { width: 5px; height: 5px; border-radius: 50%; background: #77a18b; content: ""; }
        .admin-management-view .permission-fields .error { color: #ad4b61; font-size: 12px; font-weight: 500; line-height: 1.7; }
        .permission-fields [aria-invalid="true"] { border-color: #c27688; }
        @media(max-width: 960px) { .permission-create-layout { grid-template-columns: 1fr; } }
        @media (max-width: 640px) {
            body { padding: 16px; }
            .container { padding: 18px; border-radius: 10px; }
            .header { align-items: stretch; flex-direction: column; }
            h1 { font-size: 28px; line-height: 1.15; }
            .actions { flex-direction: column; }
            .btn { box-sizing: border-box; text-align: center; width: 100%; }
        }
    </style>
    @include('admin.partials.management-styles')
</head>
<body class="admin-content-view admin-management-view">
    @include('admin.partials.content-start', ['workspaceTitle' => 'Crear permiso', 'workspaceParentLabel' => 'Permisos', 'workspaceParentRoute' => 'admin.permissions.index'])
    <main class="shell admin-content-shell" id="dashboard-content" tabindex="-1">
    <div class="container">
        <div class="header">
            <div><p class="permission-kicker">Acceso a contenidos</p><h1>Crear permiso</h1><p class="permission-intro">Define quién podrá editar una página nueva mediante los roles de tu equipo.</p></div>
            <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Volver</a>
        </div>

        <form id="permission-create-form" action="{{ route('admin.permissions.store') }}" method="POST" novalidate>
            @csrf

            <div class="permission-create-layout">
            <div class="permission-fields">
            <div class="field-card">
                <div class="field">
                    <label for="name"><strong>Nombre interno del permiso</strong></label>
                    <input id="name" name="name" type="text" required maxlength="255" value="{{ is_string(old('name')) ? old('name') : '' }}" placeholder="Ejemplo: editar.navidad" aria-describedby="permission-name-help permission-name-error" @if($errors->has('name')) aria-invalid="true" @endif>
                    <p class="muted" id="permission-name-help">Un identificador único. Usa letras minúsculas y separa las palabras con punto, guion o guion bajo. Para editar páginas nuevas, comienza con editar.</p>
                    <div class="error" id="permission-name-error" aria-live="polite" @if(!$errors->has('name')) hidden @endif>{{ $errors->first('name') }}</div>
                </div>
            </div>
            <div class="field-card"><div class="field">
                <label for="page_id">Página asociada · opcional</label>
                <select id="page_id" name="page_id" data-clean-select aria-describedby="permission-page-help permission-page-error">
                    <option value="">Sin vincular por ahora</option>
                    @foreach($pages as $page)<option value="{{ $page->id }}" data-slug="{{ $page->slug }}" @selected(old('page_id', request('page_id')) == $page->id)>{{ $page->translations->firstWhere('language.code', 'es')?->title ?? $page->slug }} · /{{ $page->slug }}</option>@endforeach
                </select>
                <p class="muted" id="permission-page-help">Si eliges una página, este permiso será el requisito para editarla y reemplazará su equipo editor actual. Después asígnalo a un rol.</p>
                @if($pages->isEmpty())<p class="muted">Todavía no hay páginas nuevas. Puedes crear el permiso ahora y seleccionarlo después en el equipo editor de una página.</p>@endif
                <div class="error" id="permission-page-error" aria-live="polite" @if(!$errors->has('page_id')) hidden @endif>{{ $errors->first('page_id') }}</div>
            </div></div>
            </div>
            <aside class="permission-guide">
                <span class="permission-security">Solo administradores</span>
                <h2>Un acceso, tres pasos</h2>
                <ol><li>Crea el permiso y, si quieres, vincúlalo a una página nueva.</li><li>Asígnalo al rol correspondiente desde <a href="{{ route('admin.roles.index') }}">Roles y permisos</a>.</li><li>Los usuarios con ese rol podrán ver y editar la página asignada.</li></ol>
                <p class="permission-scope">Editar contenido no habilita la creación, publicación ni eliminación de páginas. Esas acciones siguen reservadas al administrador.</p>
            </aside>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Guardar permiso</button>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
    </main>
    @include('admin.partials.content-end', ['unsavedFormSelector' => '#permission-create-form', 'unsavedSavedUrl' => route('admin.permissions.index')])
    @include('admin.partials.clean-select')
    <script>
    (() => {
        const form = document.getElementById('permission-create-form');
        const name = document.getElementById('name');
        const page = document.getElementById('page_id');
        const error = document.getElementById('permission-name-error');
        let suggested = !name.value;
        const validate = (focus = true) => {
            name.value = name.value.trim().toLowerCase();
            let message = '';
            if (!name.value) message = 'El nombre del permiso es obligatorio.';
            else if (name.value.length > 255) message = 'El nombre del permiso no debe superar los 255 caracteres.';
            else if (!/^[a-z][a-z0-9]*(?:[_.-][a-z0-9]+)*$/.test(name.value)) message = 'Comienza con una letra y usa solo minúsculas, números, punto, guion o guion bajo entre palabras.';
            else if (page.value && !name.value.startsWith('editar.')) message = 'Para editar una página, usa un nombre como editar.página.';
            error.textContent = message;
            error.hidden = !message;
            if (message) name.setAttribute('aria-invalid', 'true'); else name.removeAttribute('aria-invalid');
            if (message && focus) name.focus();
            return !message;
        };
        name.addEventListener('input', () => { suggested = false; if (!error.hidden) validate(false); });
        name.addEventListener('blur', () => validate(false));
        page.addEventListener('change', () => {
            const slug = page.selectedOptions[0]?.dataset.slug;
            if (slug && suggested) name.value = 'editar.' + slug.replace(/-/g, '_');
            if (!error.hidden) validate(false);
        });
        if (page.value && suggested) page.dispatchEvent(new Event('change', {bubbles: true}));
        form.reportValidity = () => validate();
        form.checkValidity = () => validate(false);
        form.addEventListener('submit', (event) => { if (!validate()) { event.preventDefault(); event.stopImmediatePropagation(); } }, true);
    })();
    </script>
</body>
</html>

@php
    $frontendUrl = rtrim(config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:3000')), '/');
    $preview = function (?string $path) use ($frontendUrl): string {
        $path = (string) $path;
        if ($path === '') {
            return '';
        }
        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        if (\Illuminate\Support\Str::startsWith($path, '/storage/')) {
            return url($path);
        }
        if (\Illuminate\Support\Str::startsWith($path, '/images/')) {
            $frontendPublicFile = base_path('../frontend/public'.str_replace('/', DIRECTORY_SEPARATOR, $path));
            if (is_file($frontendPublicFile) && is_readable($frontendPublicFile)) {
                $mime = mime_content_type($frontendPublicFile) ?: 'image/png';
                return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($frontendPublicFile));
            }
        }
        return $frontendUrl.$path;
    };
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel DRIC - Contenido de Membresías</title>
    <style>
        :root { --blue: #164194; --red-dark: #7f0010; --ink: #172033; --muted: #647084; --line: #e5e9f0; --soft: #f5f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6f9; color: var(--ink); font-family: Arial, sans-serif; }
        .shell { margin: 0 auto; max-width: 1180px; padding: 36px 20px 56px; }
        .topbar, .panel, .language-card, .membership-row { background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08); }
        .topbar { align-items: center; display: flex; gap: 18px; justify-content: space-between; margin-bottom: 22px; padding: 24px; }
        h1, h2, h3 { margin: 0; }
        h1 { font-size: 34px; line-height: 1.1; }
        h2 { font-size: 22px; }
        h3 { color: var(--blue); font-size: 18px; }
        .muted { color: var(--muted); line-height: 1.55; margin: 8px 0 0; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .btn { border: 0; border-radius: 10px; cursor: pointer; display: inline-flex; font-weight: 800; justify-content: center; padding: 12px 16px; text-decoration: none; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-secondary { background: #e8edf5; color: var(--ink); }
        .btn-danger { background: #fff1f2; color: var(--red-dark); }
        .btn-undo { align-items: center; background: #eef3fb; color: var(--blue); font-size: 20px; font-weight: 900; line-height: 1; min-width: 40px; padding: 9px 12px; text-shadow: 0 0 0 currentColor, .35px 0 0 currentColor, 0 .35px 0 currentColor; }
        .btn-undo:disabled { cursor: not-allowed; opacity: .42; }
        .alert { border-radius: 14px; margin-bottom: 18px; padding: 14px 16px; }
        .alert-success { background: #e8f8ee; border: 1px solid #bde8c9; color: #176534; }
        .alert-error { background: #fff1f2; border: 1px solid #b91c1c; color: var(--red-dark); font-weight: 800; }
        form, .field-grid, .memberships { display: grid; gap: 14px; }
        .panel { padding: 24px; }
        .panel-header { align-items: start; border-bottom: 1px solid var(--line); display: flex; gap: 16px; justify-content: space-between; margin-bottom: 20px; padding-bottom: 16px; }
        .language-grid, .membership-fields { display: grid; gap: 18px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .language-card, .membership-row { box-shadow: none; padding: 18px; position: relative; }
        .membership-row { display: grid; gap: 14px; }
        .row-header { align-items: center; display: flex; justify-content: space-between; }
        .row-actions { align-items: center; display: flex; flex-wrap: wrap; gap: 10px; }
        .undo-floating { position: absolute; right: 12px; top: 12px; z-index: 4; }
        .full { grid-column: 1 / -1; }
        .toggle-field { align-items: center; background: #f8fafc; border: 1px solid var(--line); border-radius: 14px; display: flex; gap: 12px; justify-content: space-between; padding: 12px 14px; }
        .toggle-field input { height: 18px; width: 18px; }
        label { display: grid; gap: 7px; font-size: 13px; font-weight: 800; }
        input[type="text"], input[type="url"], input[type="file"], textarea { border: 1px solid #cfd6e3; border-radius: 12px; color: var(--ink); font: inherit; font-weight: 500; padding: 12px 13px; width: 100%; }
        textarea { line-height: 1.55; min-height: 104px; resize: vertical; }
        .hint { color: var(--muted); font-size: 12px; font-weight: 500; line-height: 1.45; }
        .field-error, .live-error { color: var(--red-dark); font-size: 12px; font-weight: 800; line-height: 1.45; }
        .live-error:empty { display: none; }
        .is-invalid { border-color: var(--red-dark) !important; box-shadow: 0 0 0 3px rgba(127, 0, 16, 0.10); }
        .image-card { background: #f8fafc; border: 1px dashed #cfd8e8; border-radius: 18px; display: grid; gap: 10px; padding: 14px; position: relative; }
        .image-card.is-empty .preview { display: none; }
        .image-card.is-empty .btn-image-remove { display: none; }
        .preview { align-items: center; aspect-ratio: 1 / 1; background: #eef2f7; border: 1px solid #d6deeb; border-radius: 16px; cursor: zoom-in; display: flex; height: 180px; justify-content: center; max-width: 180px; overflow: hidden; position: relative; width: 180px; }
        .preview img { display: block; height: 100%; object-fit: contain; padding: 12px; width: 100%; }
        .preview-empty { color: var(--muted); font-size: 12px; font-weight: 800; padding: 14px; text-align: center; }
        .preview-ruler { background: rgba(23, 32, 51, .78); border-radius: 999px; bottom: 10px; color: #fff; font-size: 12px; font-weight: 800; left: 10px; padding: 6px 9px; position: absolute; }
        .btn-image-remove { align-items: center; background: rgba(127,0,16,.96); border: 2px solid rgba(255,255,255,.92); border-radius: 999px; box-shadow: 0 8px 20px rgba(15,23,42,.22); color: #fff; display: inline-flex; font-size: 20px; font-weight: 900; height: 32px; justify-content: center; line-height: 1; padding: 0; position: absolute; right: -8px; top: -8px; width: 32px; z-index: 5; }
        .media-editor-modal { background: #0f1113; color: #f8fafc; display: none; inset: 0; position: fixed; z-index: 80; }
        .media-editor-modal.is-open { display: grid; grid-template-rows: auto 1fr auto auto; }
        .media-editor-top { align-items: center; background: #171717; display: flex; gap: 18px; justify-content: space-between; padding: 14px 18px; }
        .media-editor-title { align-items: center; display: flex; gap: 18px; font-size: 28px; font-weight: 900; }
        .media-editor-back { background: transparent; border: 0; color: #fff; cursor: pointer; font-size: 34px; line-height: 1; padding: 4px 8px; }
        .media-editor-apply { background: #f8fafc; border: 0; border-radius: 999px; color: #111827; cursor: pointer; font-size: 18px; font-weight: 900; padding: 12px 28px; }
        .media-editor-workspace { align-items: center; display: flex; justify-content: center; min-height: 0; overflow: hidden; padding: 34px 28px; }
        .media-editor-stage { aspect-ratio: 1 / 1; background: #fff; height: auto; max-height: none; max-width: none; overflow: hidden; position: relative; touch-action: none; width: min(calc(100vw - 72px), calc(100vh - 250px), 720px); }
        .media-editor-stage img { left: 50%; max-width: none; position: absolute; top: 50%; transform-origin: center; user-select: none; -webkit-user-drag: none; }
        .media-editor-stage::after { display: none; }
        .media-editor-frame { border: 2px solid #ff2b93; box-shadow: 0 0 0 999px rgba(0,0,0,.45); cursor: move; position: absolute; z-index: 4; }
        .media-editor-handle { background: #fff; border: 1px solid #ff2b93; height: 14px; padding: 0; position: absolute; width: 14px; }
        .media-editor-handle[data-resize="nw"] { cursor: nwse-resize; left: -7px; top: -7px; }
        .media-editor-handle[data-resize="n"] { cursor: ns-resize; left: calc(50% - 7px); top: -7px; }
        .media-editor-handle[data-resize="ne"] { cursor: nesw-resize; right: -7px; top: -7px; }
        .media-editor-handle[data-resize="e"] { cursor: ew-resize; right: -7px; top: calc(50% - 7px); }
        .media-editor-handle[data-resize="se"] { bottom: -7px; cursor: nwse-resize; right: -7px; }
        .media-editor-handle[data-resize="s"] { bottom: -7px; cursor: ns-resize; left: calc(50% - 7px); }
        .media-editor-handle[data-resize="sw"] { bottom: -7px; cursor: nesw-resize; left: -7px; }
        .media-editor-handle[data-resize="w"] { cursor: ew-resize; left: -7px; top: calc(50% - 7px); }
        .media-editor-controls { align-items: center; display: grid; gap: 18px; grid-template-columns: auto minmax(220px, 560px) auto; justify-content: center; padding: 20px 28px 10px; }
        .media-editor-controls span { color: #cbd5e1; font-size: 28px; line-height: 1; }
        .media-editor-controls input { accent-color: #ff2b93; width: 100%; }
        .media-editor-error { color: #fecdd3; font-size: 13px; font-weight: 800; min-height: 24px; padding: 0 28px 22px; text-align: center; }
        .empty-state { background: var(--soft); border: 1px dashed #cfd6e3; border-radius: 16px; color: var(--muted); padding: 22px; text-align: center; }
        .sticky-actions { align-items: center; background: rgba(255,255,255,.94); border: 1px solid var(--line); border-radius: 16px; bottom: 18px; box-shadow: 0 18px 45px rgba(15,23,42,.12); display: flex; justify-content: space-between; padding: 14px; position: sticky; z-index: 30; }
        @media (max-width: 820px) { .topbar, .panel-header, .sticky-actions { align-items: stretch; flex-direction: column; } .language-grid, .membership-fields { grid-template-columns: 1fr; } h1 { font-size: 28px; } }
    </style>
    @include('admin.partials.content-styles')
</head>
<body class="admin-content-view">
    @include('admin.partials.content-start', ['workspaceTitle' => 'Contenido de Membresías'])
    <main class="shell admin-content-shell" id="dashboard-content" tabindex="-1">
        <header class="topbar">
            <div>
                <h1>Contenido de Membresías</h1>
                <p class="muted">Administra textos, enlaces e imágenes de las membresías. El botón público siempre dirá Visitar sitio.</p>
            </div>
            <div class="actions">
                <a class="btn btn-secondary" href="{{ route('admin.pages.index') }}">Volver a páginas</a>
                <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Panel</a>
            </div>
        </header>

        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-error">Revisa los campos marcados. Cada error aparece debajo del campo que necesita corrección.</div> @endif

        <form method="POST" action="{{ route('admin.pages.memberships.update', $page) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Encabezado</h2>
                        <p class="muted">Primera vista de la página pública: título principal y descripción introductoria.</p>
                    </div>
                </div>
                <div class="language-grid">
                    @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                        <div class="language-card">
                            <h3>{{ $label }}</h3>
                            <div class="field-grid">
                                <label>
                                    Título principal
                                    <input type="text" name="{{ $locale }}[title]" value="{{ old($locale.'.title', $content[$locale]['title']) }}">
                                    @error($locale.'.title')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label>
                                    Descripción principal
                                    <textarea name="{{ $locale }}[summary]">{{ old($locale.'.summary', $content[$locale]['summary']) }}</textarea>
                                    @error($locale.'.summary')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Listado de membresías</h2>
                        <p class="muted">Texto que aparece justo antes de las tarjetas de membresías.</p>
                    </div>
                </div>
                <div class="language-grid">
                    @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                        <div class="language-card">
                            <h3>{{ $label }}</h3>
                            <div class="field-grid">
                                <label>
                                    Categoría de la lista
                                    <input type="text" name="{{ $locale }}[kicker]" value="{{ old($locale.'.kicker', $content[$locale]['kicker']) }}">
                                    @error($locale.'.kicker')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label>
                                    Título de la lista
                                    <input type="text" name="{{ $locale }}[section_title]" value="{{ old($locale.'.section_title', $content[$locale]['section_title']) }}">
                                    @error($locale.'.section_title')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Tarjetas de membresías</h2>
                        <p class="muted">Cada tarjeta pública muestra logo, nombre, descripción, información extra opcional y botón al sitio.</p>
                    </div>
                    <div class="row-actions">
                        <button class="btn btn-undo" type="button" id="restore-membership" disabled title="Restaurar última membresía eliminada" aria-label="Restaurar última membresía eliminada">↶</button>
                        <button class="btn btn-primary" type="button" id="add-membership">Agregar membresía</button>
                    </div>
                </div>

                <div class="memberships" id="memberships">
                    @php
                        $oldMemberships = old('memberships');
                        $rows = is_array($oldMemberships) ? $oldMemberships : $memberships;
                    @endphp

                    @forelse ($rows as $index => $membership)
                        <div class="membership-row">
                            <div class="row-header">
                                <h3>Membresía <span class="row-number">{{ $loop->iteration }}</span></h3>
                                <div class="row-actions">
                                    <button class="btn btn-undo" type="button" data-undo-row disabled title="Deshacer último cambio" aria-label="Deshacer último cambio">↶</button>
                                    <button class="btn btn-danger" type="button" data-remove-row>Quitar</button>
                                </div>
                            </div>
                            <input type="hidden" data-name="id" name="memberships[{{ $index }}][id]" value="{{ $membership['id'] ?? '' }}">
                            <input type="hidden" data-name="existing_image" name="memberships[{{ $index }}][existing_image]" value="{{ $membership['existing_image'] ?? $membership['image'] ?? '' }}">
                            <input type="hidden" data-name="image_remove" name="memberships[{{ $index }}][image_remove]" value="0" data-remove-image-input>
                            <div class="membership-fields">
                                <label>
                                    Título en español
                                    <input type="text" data-name="title_es" name="memberships[{{ $index }}][title_es]" value="{{ $membership['title_es'] ?? '' }}">
                                    @error('memberships.'.$index.'.title_es')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label>
                                    Título en inglés
                                    <input type="text" data-name="title_en" name="memberships[{{ $index }}][title_en]" value="{{ $membership['title_en'] ?? '' }}">
                                    @error('memberships.'.$index.'.title_en')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label>
                                    Descripción en español
                                    <textarea data-name="description_es" name="memberships[{{ $index }}][description_es]">{{ $membership['description_es'] ?? '' }}</textarea>
                                    @error('memberships.'.$index.'.description_es')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label>
                                    Descripción en inglés
                                    <textarea data-name="description_en" name="memberships[{{ $index }}][description_en]">{{ $membership['description_en'] ?? '' }}</textarea>
                                    @error('memberships.'.$index.'.description_en')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label class="full">
                                    URL del sitio
                                    <input type="url" data-name="url" name="memberships[{{ $index }}][url]" value="{{ $membership['url'] ?? '' }}" placeholder="https://sitio.edu.bo">
                                    <span class="hint">Si se deja vacío, la tarjeta no mostrará botón.</span>
                                    @error('memberships.'.$index.'.url')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label class="toggle-field full">
                                    <span>
                                        Mostrar información extra
                                        <span class="hint">Activa esta opción si la tarjeta necesita texto adicional y correo de contacto.</span>
                                    </span>
                                    <input type="checkbox" data-name="extra_info_enabled" name="memberships[{{ $index }}][extra_info_enabled]" value="1" @checked((bool) ($membership['extra_info_enabled'] ?? false))>
                                </label>
                                <label class="pador-field">
                                    Texto de información extra en español
                                    <textarea data-name="pador_text_es" name="memberships[{{ $index }}][pador_text_es]">{{ $membership['pador_text_es'] ?? '' }}</textarea>
                                    <span class="hint">Este texto se muestra dentro de la tarjeta cuando el interruptor está activo.</span>
                                    @error('memberships.'.$index.'.pador_text_es')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label class="pador-field">
                                    Texto de información extra en inglés
                                    <textarea data-name="pador_text_en" name="memberships[{{ $index }}][pador_text_en]">{{ $membership['pador_text_en'] ?? '' }}</textarea>
                                    <span class="hint">Si se deja vacío, se usará el texto en español.</span>
                                    @error('memberships.'.$index.'.pador_text_en')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label class="pador-field full">
                                    Correo de contacto
                                    <input type="text" data-name="extra_info_email" name="memberships[{{ $index }}][extra_info_email]" value="{{ $membership['extra_info_email'] ?? '' }}" placeholder="dric@umss.edu.bo">
                                    <span class="hint">Solo este campo permite @ y caracteres propios de un correo.</span>
                                    @error('memberships.'.$index.'.extra_info_email')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label class="full image-card @if (empty($membership['image'])) is-empty @endif" data-image-card data-crop-aspect="1" data-crop-label="Arrastra los bordes o las esquinas para recortar el logo libremente.">
                                    <button class="btn btn-undo undo-floating" type="button" data-image-undo data-undo-card disabled title="Deshacer último cambio de imagen" aria-label="Deshacer último cambio de imagen">↶</button>
                                    Imagen
                                    <div class="preview" data-image-preview>
                                        @if (!empty($membership['image']))
                                            <img src="{{ $preview($membership['image']) }}" alt="Logo actual" data-preview-image>
                                        @else
                                            <span class="preview-empty" data-preview-empty>Sin logo seleccionado.</span>
                                        @endif
                                        <span class="preview-ruler">Recorte libre</span>
                                        <button class="btn-image-remove" type="button" data-remove-image aria-label="Quitar imagen actual">×</button>
                                    </div>
                                    <input type="file" data-name="image" name="memberships[{{ $index }}][image]" accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-image-input>
                                    <span class="hint">Solo JPG o PNG. Tamaño máximo: 10 MB. Haz clic en el logo para recortarlo arrastrando los bordes.</span>
                                    @error('memberships.'.$index.'.image')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" id="empty-state">Todavía no hay membresías guardadas. Agrega la primera para publicarla.</div>
                    @endforelse
                </div>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Información institucional</h2>
                        <p class="muted">Bloque final que aparece después de todas las tarjetas.</p>
                    </div>
                </div>
                <div class="language-grid">
                    @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                        <div class="language-card">
                            <h3>{{ $label }}</h3>
                            <div class="field-grid">
                                <label>
                                    Título de información
                                    <input type="text" name="{{ $locale }}[info_title]" value="{{ old($locale.'.info_title', $content[$locale]['info_title']) }}">
                                    @error($locale.'.info_title')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label>
                                    Texto de información
                                    <textarea name="{{ $locale }}[info_text]">{{ old($locale.'.info_text', $content[$locale]['info_text']) }}</textarea>
                                    @error($locale.'.info_text')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <label>
                                    Correo de información
                                    <input type="text" name="{{ $locale }}[info_email]" value="{{ old($locale.'.info_email', $content[$locale]['info_email']) }}" placeholder="dric@umss.edu">
                                    @error($locale.'.info_email')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="sticky-actions">
                <span class="muted">Los cambios publicados se verán en la página pública al recargar el sitio.</span>
                <button class="btn btn-primary" type="submit">Guardar contenido</button>
            </div>
        </form>
    </main>
    @include('admin.partials.content-end', [
        'unsavedFormSelector' => '.admin-content-shell > form',
        'unsavedSavedUrl' => route('admin.pages.memberships.edit', $page),
    ])

    <template id="membership-template">
        <div class="membership-row">
            <div class="row-header">
                <h3>Membresía <span class="row-number"></span></h3>
                <div class="row-actions">
                    <button class="btn btn-undo" type="button" data-undo-row disabled title="Deshacer último cambio" aria-label="Deshacer último cambio">↶</button>
                    <button class="btn btn-danger" type="button" data-remove-row>Quitar</button>
                </div>
            </div>
            <input type="hidden" data-name="id" value="">
            <input type="hidden" data-name="existing_image" value="">
            <input type="hidden" data-name="image_remove" value="0" data-remove-image-input>
            <div class="membership-fields">
                <label>Título en español<input type="text" data-name="title_es" value=""></label>
                <label>Título en inglés<input type="text" data-name="title_en" value=""></label>
                <label>Descripción en español<textarea data-name="description_es"></textarea></label>
                <label>Descripción en inglés<textarea data-name="description_en"></textarea></label>
                <label class="full">URL del sitio<input type="url" data-name="url" value="" placeholder="https://sitio.edu.bo"><span class="hint">Si se deja vacío, la tarjeta no mostrará botón.</span></label>
                <label class="toggle-field full"><span>Mostrar información extra<span class="hint">Activa esta opción si la tarjeta necesita texto adicional y correo de contacto.</span></span><input type="checkbox" data-name="extra_info_enabled" value="1"></label>
                <label class="pador-field">Texto de información extra en español<textarea data-name="pador_text_es"></textarea><span class="hint">Este texto se muestra dentro de la tarjeta cuando el interruptor está activo.</span></label>
                <label class="pador-field">Texto de información extra en inglés<textarea data-name="pador_text_en"></textarea><span class="hint">Si se deja vacío, se usará el texto en español.</span></label>
                <label class="pador-field full">Correo de contacto<input type="text" data-name="extra_info_email" value="" placeholder="dric@umss.edu.bo"><span class="hint">Solo este campo permite @ y caracteres propios de un correo.</span></label>
                <label class="full image-card is-empty" data-image-card data-crop-aspect="1" data-crop-label="Arrastra los bordes o las esquinas para recortar el logo libremente."><button class="btn btn-undo undo-floating" type="button" data-image-undo data-undo-card disabled title="Deshacer último cambio de imagen" aria-label="Deshacer último cambio de imagen">↶</button>Imagen<div class="preview" data-image-preview><span class="preview-empty" data-preview-empty>Sin logo seleccionado.</span><span class="preview-ruler">Recorte libre</span><button class="btn-image-remove" type="button" data-remove-image aria-label="Quitar imagen actual">×</button></div><input type="file" data-name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-image-input><span class="hint">Solo JPG o PNG. Tamaño máximo: 10 MB. Haz clic en el logo para recortarlo arrastrando los bordes.</span></label>
            </div>
        </div>
    </template>

    <div class="media-editor-modal" id="media-editor-modal" aria-hidden="true">
        <div class="media-editor-top">
            <div class="media-editor-title">
                <button class="media-editor-back" type="button" id="media-editor-close" aria-label="Volver">‹</button>
                <span>Editar logo</span>
            </div>
            <button class="media-editor-apply" type="button" id="media-editor-apply">Aplicar</button>
        </div>
        <div class="media-editor-workspace">
            <div class="media-editor-stage" id="media-editor-stage">
                <img id="media-editor-image" alt="Vista previa del encuadre">
                <div class="media-editor-frame" id="media-editor-frame">
                    <button type="button" class="media-editor-handle" data-resize="nw" aria-label="Esquina superior izquierda"></button>
                    <button type="button" class="media-editor-handle" data-resize="n" aria-label="Borde superior"></button>
                    <button type="button" class="media-editor-handle" data-resize="ne" aria-label="Esquina superior derecha"></button>
                    <button type="button" class="media-editor-handle" data-resize="e" aria-label="Borde derecho"></button>
                    <button type="button" class="media-editor-handle" data-resize="se" aria-label="Esquina inferior derecha"></button>
                    <button type="button" class="media-editor-handle" data-resize="s" aria-label="Borde inferior"></button>
                    <button type="button" class="media-editor-handle" data-resize="sw" aria-label="Esquina inferior izquierda"></button>
                    <button type="button" class="media-editor-handle" data-resize="w" aria-label="Borde izquierdo"></button>
                </div>
            </div>
        </div>
        <div class="media-editor-controls">
            <span aria-hidden="true">−</span>
            <input id="media-editor-zoom" type="range" min="1" max="3" step="0.01" value="1" aria-label="Zoom de imagen">
            <span aria-hidden="true">＋</span>
        </div>
        <div class="media-editor-error" id="media-editor-error"></div>
    </div>

    <script>
        const cleanLabelPattern = /^[\p{L}\s.,]+$/u;
        const cleanFieldNames = ["title", "kicker", "title_es", "title_en"];
        const container = document.getElementById("memberships");
        const template = document.getElementById("membership-template");
        const emptyState = document.getElementById("empty-state");
        const restoreMembershipButton = document.getElementById("restore-membership");
        const rowHistory = new WeakMap();
        const fieldStartSnapshots = new WeakMap();
        const removedRows = [];
        const removedRowsStorageKey = `membership-removed-rows:${window.location.pathname}`;
        const rowUndoStorageKey = `membership-row-undo:${window.location.pathname}`;
        const mediaEditorModal = document.getElementById("media-editor-modal");
        const mediaEditorStage = document.getElementById("media-editor-stage");
        const mediaEditorImage = document.getElementById("media-editor-image");
        const mediaEditorFrame = document.getElementById("media-editor-frame");
        const mediaEditorZoom = document.getElementById("media-editor-zoom");
        const mediaEditorClose = document.getElementById("media-editor-close");
        const mediaEditorApply = document.getElementById("media-editor-apply");
        const mediaEditorError = document.getElementById("media-editor-error");
        const mediaEditorState = {
            row: null,
            naturalWidth: 0,
            naturalHeight: 0,
            baseScale: 1,
            zoom: 1,
            offsetX: 0,
            offsetY: 0,
            dragging: false,
            pointerX: 0,
            pointerY: 0,
            crop: { x: 0, y: 0, width: 1, height: 1 },
            dragMode: "",
        };

        function ensureLiveError(field) {
            let message = field.parentElement.querySelector(".live-error");
            if (!message) {
                message = document.createElement("span");
                message.className = "live-error";
                field.insertAdjacentElement("afterend", message);
            }
            return message;
        }

        function validateCleanField(field) {
            const message = ensureLiveError(field);
            const value = field.value.trim();
            field.classList.remove("is-invalid");
            message.textContent = "";
            if (!value) return;
            if (/\d/u.test(value)) {
                field.classList.add("is-invalid");
                message.textContent = "No uses números en títulos o categorías.";
                return;
            }
            if (!cleanLabelPattern.test(value)) {
                field.classList.add("is-invalid");
                message.textContent = "Solo se permiten letras, espacios, puntos y comas.";
            }
        }

        function validateUrl(field) {
            const message = ensureLiveError(field);
            const value = field.value.trim();
            field.classList.remove("is-invalid");
            message.textContent = "";
            if (!value) return;
            try {
                const url = new URL(value);
                if (!["http:", "https:"].includes(url.protocol)) throw new Error("invalid");
            } catch {
                field.classList.add("is-invalid");
                message.textContent = "Ingresa una URL completa y válida, por ejemplo: https://sitio.edu.bo";
            }
        }

        function validateEmail(field) {
            const message = ensureLiveError(field);
            const value = field.value.trim();
            field.classList.remove("is-invalid");
            message.textContent = "";
            if (!value) return;
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                field.classList.add("is-invalid");
                message.textContent = "Ingresa un correo válido, por ejemplo: dric@umss.edu.bo";
            }
        }

        function validateUpload(field) {
            const message = ensureLiveError(field);
            const file = field.files?.[0];
            field.classList.remove("is-invalid");
            message.textContent = "";
            if (!file) return false;
            if (!["image/jpeg", "image/png"].includes(file.type)) {
                field.classList.add("is-invalid");
                message.textContent = "Ese formato no está permitido. Solo se aceptan imágenes JPG o PNG.";
                return false;
            }
            if (file.size > 10 * 1024 * 1024) {
                field.classList.add("is-invalid");
                message.textContent = "La imagen es demasiado pesada. El tamaño máximo permitido es 10 MB.";
                return false;
            }

            return true;
        }

        function editableFields(row) {
            return Array.from(row.querySelectorAll("input:not([type='file']), textarea"));
        }

        function imageState(row) {
            const preview = row.querySelector("[data-image-preview]");
            const image = preview?.querySelector("[data-preview-image]");
            const empty = preview?.querySelector("[data-preview-empty]");
            const fileInput = row.querySelector("[data-image-input]");
            const removeInput = row.querySelector("[data-remove-image-input]");

            return {
                src: image?.getAttribute("src") || "",
                imageHidden: image ? image.hidden : true,
                emptyHidden: empty ? empty.hidden : true,
                file: fileInput?.files?.[0] || null,
                removeValue: removeInput?.value || "0",
            };
        }

        function snapshotRow(row) {
            return {
                fields: editableFields(row).map((field) => ({
                    name: field.name,
                    dataName: field.dataset.name || "",
                    type: field.type,
                    value: field.value,
                    checked: field.checked,
                })),
                image: imageState(row),
            };
        }

        function serializableSnapshot(snapshot) {
            return {
                fields: snapshot.fields,
                image: {
                    src: snapshot.image?.src || "",
                    imageHidden: Boolean(snapshot.image?.imageHidden),
                    emptyHidden: Boolean(snapshot.image?.emptyHidden),
                    file: null,
                    removeValue: snapshot.image?.removeValue || "0",
                },
            };
        }

        function readRowUndoStore() {
            try {
                const stored = sessionStorage.getItem(rowUndoStorageKey);
                const parsed = stored ? JSON.parse(stored) : {};
                return parsed && typeof parsed === "object" ? parsed : {};
            } catch (error) {
                sessionStorage.removeItem(rowUndoStorageKey);
                return {};
            }
        }

        function writeRowUndoStore(store) {
            const keys = Object.keys(store).filter((key) => Array.isArray(store[key]) && store[key].length);

            if (!keys.length) {
                sessionStorage.removeItem(rowUndoStorageKey);
                return;
            }

            sessionStorage.setItem(rowUndoStorageKey, JSON.stringify(store));
        }

        function rowStorageKey(row) {
            const id = row.querySelector("[data-name='id']")?.value.trim();
            const title = row.querySelector("[data-name='title_es']")?.value.trim();
            return id ? `id:${id}` : (title ? `title:${title}` : `index:${Array.from(container.querySelectorAll(".membership-row")).indexOf(row)}`);
        }

        function storedRowHistory(row) {
            const store = readRowUndoStore();
            const history = store[rowStorageKey(row)];
            return Array.isArray(history) ? history : [];
        }

        function popStoredRowSnapshot(row) {
            const key = rowStorageKey(row);
            const store = readRowUndoStore();
            const history = Array.isArray(store[key]) ? store[key] : [];
            const snapshot = history.pop() || null;

            if (!history.length) {
                delete store[key];
            } else {
                store[key] = history;
            }

            writeRowUndoStore(store);
            return snapshot;
        }

        function rememberStoredRowSnapshot(row, snapshot) {
            const key = rowStorageKey(row);
            const store = readRowUndoStore();
            if (!Array.isArray(store[key])) store[key] = [];

            const serializable = serializableSnapshot(snapshot);
            const serialized = JSON.stringify(serializable);
            const last = store[key].length ? JSON.stringify(store[key][store[key].length - 1]) : null;

            if (serialized !== last) store[key].push(serializable);
            if (store[key].length > 20) store[key].shift();

            writeRowUndoStore(store);
        }

        function previewImageElement(preview) {
            let image = preview.querySelector("[data-preview-image]");

            if (!image) {
                image = document.createElement("img");
                image.alt = "Vista previa del logo";
                image.dataset.previewImage = "";
                preview.prepend(image);
            }

            image.hidden = false;
            preview.closest("[data-image-card]")?.classList.remove("is-empty");
            return image;
        }

        function previewEmpty(preview) {
            let empty = preview.querySelector("[data-preview-empty]");

            if (!empty) {
                empty = document.createElement("span");
                empty.className = "preview-empty";
                empty.dataset.previewEmpty = "";
                empty.textContent = "Sin logo seleccionado.";
                preview.appendChild(empty);
            }

            empty.hidden = false;
            preview.closest("[data-image-card]")?.classList.add("is-empty");
        }

        function restoreImageState(row, state) {
            if (!state) return;

            const preview = row.querySelector("[data-image-preview]");
            const fileInput = row.querySelector("input[type='file'][data-name='image']");
            const removeInput = row.querySelector("[data-remove-image-input]");
            if (!preview) return;

            const image = previewImageElement(preview);
            const empty = preview.querySelector("[data-preview-empty]");

            if (state.file) {
                if (image.dataset.objectUrl) URL.revokeObjectURL(image.dataset.objectUrl);
                image.dataset.objectUrl = URL.createObjectURL(state.file);
                image.src = image.dataset.objectUrl;
                image.hidden = Boolean(state.imageHidden);
                if (empty) empty.hidden = true;
            } else if (state.src) {
                image.src = state.src;
                image.hidden = Boolean(state.imageHidden);
                if (empty) empty.hidden = true;
            } else {
                image.removeAttribute("src");
                image.hidden = true;
                if (empty) empty.hidden = Boolean(state.emptyHidden);
            }

            if (fileInput) {
                if (state.file) {
                    const transfer = new DataTransfer();
                    transfer.items.add(state.file);
                    fileInput.files = transfer.files;
                } else {
                    fileInput.value = "";
                }
            }

            if (removeInput) removeInput.value = state.removeValue || "0";
            row.querySelector("[data-image-card]")?.classList.toggle("is-empty", !state.src && !state.file);
        }

        function restoreSnapshot(row, snapshot) {
            snapshot.fields.forEach((item) => {
                const field = editableFields(row).find((candidate) => candidate.name === item.name || (item.dataName && candidate.dataset.name === item.dataName));
                if (!field) return;

                if (field.type === "checkbox") {
                    field.checked = item.checked;
                    return;
                }

                field.value = item.value;
            });

            restoreImageState(row, snapshot.image);
            refreshRows();
        }

        function historyFor(row) {
            if (!rowHistory.has(row)) rowHistory.set(row, []);
            return rowHistory.get(row);
        }

        function setUndoState(row) {
            const hasHistory = historyFor(row).length > 0 || storedRowHistory(row).length > 0;
            row.querySelectorAll(":scope > [data-undo-row], :scope > [data-undo-card], :scope > .row-header [data-undo-row], :scope [data-image-undo]").forEach((button) => {
                button.disabled = !hasHistory;
            });
        }

        function pushSnapshot(row, snapshot = snapshotRow(row)) {
            const history = historyFor(row);
            const serialized = JSON.stringify(snapshot);
            const last = history.length ? JSON.stringify(history[history.length - 1]) : null;

            if (serialized !== last) history.push(snapshot);
            if (history.length > 20) history.shift();
            rememberStoredRowSnapshot(row, snapshot);
            setUndoState(row);
        }

        function undoRow(row) {
            const memorySnapshot = historyFor(row).pop();
            const snapshot = memorySnapshot || popStoredRowSnapshot(row);
            if (!snapshot) return;
            if (memorySnapshot) popStoredRowSnapshot(row);

            restoreSnapshot(row, snapshot);
            editableFields(row).forEach((field) => fieldStartSnapshots.delete(field));
            setUndoState(row);
        }

        function markFieldStart(field) {
            const row = field.closest(".membership-row, .language-card");
            if (!row || fieldStartSnapshots.has(field)) return;
            fieldStartSnapshots.set(field, snapshotRow(row));
        }

        function rememberFieldChange(field) {
            const row = field.closest(".membership-row, .language-card");
            const snapshot = fieldStartSnapshots.get(field);
            if (!row || !snapshot) return;

            pushSnapshot(row, snapshot);
            fieldStartSnapshots.delete(field);
        }

        function showSelectedImage(row, file) {
            const preview = row.querySelector("[data-image-preview]");
            const image = previewImageElement(preview);
            const empty = preview.querySelector("[data-preview-empty]");
            const removeInput = row.querySelector("[data-remove-image-input]");

            if (image.dataset.objectUrl) URL.revokeObjectURL(image.dataset.objectUrl);
            image.dataset.objectUrl = URL.createObjectURL(file);
            image.src = image.dataset.objectUrl;
            image.hidden = false;
            if (empty) empty.hidden = true;
            if (removeInput) removeInput.value = "0";
            row.querySelector("[data-image-card]")?.classList.remove("is-empty");
        }

        function clearImagePreview(row) {
            const preview = row.querySelector("[data-image-preview]");
            const image = preview?.querySelector("[data-preview-image]");
            const fileInput = row.querySelector("[data-image-input]");
            const removeInput = row.querySelector("[data-remove-image-input]");

            pushSnapshot(row);

            if (fileInput) {
                fileInput.value = "";
                ensureLiveError(fileInput).textContent = "";
            }

            if (image) {
                if (image.dataset.objectUrl) {
                    URL.revokeObjectURL(image.dataset.objectUrl);
                    delete image.dataset.objectUrl;
                }
                image.removeAttribute("src");
                image.hidden = true;
            }

            if (preview) previewEmpty(preview);
            if (removeInput) removeInput.value = "1";
        }

        function resetMediaEditorState() {
            mediaEditorState.row = null;
            mediaEditorState.naturalWidth = 0;
            mediaEditorState.naturalHeight = 0;
            mediaEditorState.baseScale = 1;
            mediaEditorState.zoom = 1;
            mediaEditorState.offsetX = 0;
            mediaEditorState.offsetY = 0;
            mediaEditorState.dragging = false;
            mediaEditorError.textContent = "";
            mediaEditorImage.removeAttribute("src");
        }

        function clampMediaEditorOffsets() {
            const stageWidth = mediaEditorStage.clientWidth;
            const stageHeight = mediaEditorStage.clientHeight;
            const imageWidth = mediaEditorState.naturalWidth * mediaEditorState.baseScale * mediaEditorState.zoom;
            const imageHeight = mediaEditorState.naturalHeight * mediaEditorState.baseScale * mediaEditorState.zoom;
            const maxX = Math.max(0, (imageWidth - stageWidth) / 2);
            const maxY = Math.max(0, (imageHeight - stageHeight) / 2);
            mediaEditorState.offsetX = Math.min(maxX, Math.max(-maxX, mediaEditorState.offsetX));
            mediaEditorState.offsetY = Math.min(maxY, Math.max(-maxY, mediaEditorState.offsetY));
        }

        function renderMediaEditor() {
            clampMediaEditorOffsets();
            mediaEditorImage.style.width = `${mediaEditorState.naturalWidth * mediaEditorState.baseScale * mediaEditorState.zoom}px`;
            mediaEditorImage.style.height = `${mediaEditorState.naturalHeight * mediaEditorState.baseScale * mediaEditorState.zoom}px`;
            mediaEditorImage.style.transform = `translate(calc(-50% + ${mediaEditorState.offsetX}px), calc(-50% + ${mediaEditorState.offsetY}px))`;
            const crop = mediaEditorState.crop;
            mediaEditorFrame.style.left = `${crop.x * 100}%`;
            mediaEditorFrame.style.top = `${crop.y * 100}%`;
            mediaEditorFrame.style.width = `${crop.width * 100}%`;
            mediaEditorFrame.style.height = `${crop.height * 100}%`;
        }

        function resetMediaEditorPosition() {
            const stageWidth = mediaEditorStage.clientWidth;
            const stageHeight = mediaEditorStage.clientHeight;
            mediaEditorState.baseScale = Math.min(
                stageWidth / mediaEditorState.naturalWidth,
                stageHeight / mediaEditorState.naturalHeight
            );
            mediaEditorState.zoom = 1;
            mediaEditorState.offsetX = 0;
            mediaEditorState.offsetY = 0;
            mediaEditorZoom.value = "1";
            const width = mediaEditorState.naturalWidth * mediaEditorState.baseScale / stageWidth;
            const height = mediaEditorState.naturalHeight * mediaEditorState.baseScale / stageHeight;
            mediaEditorState.crop = { x: (1 - width) / 2, y: (1 - height) / 2, width, height };
            renderMediaEditor();
        }

        function openMediaEditor(row) {
            const image = row.querySelector("[data-preview-image]");
            const card = row.querySelector("[data-image-card]");
            if (!image?.src || !card) return;

            resetMediaEditorState();
            mediaEditorState.row = row;
            mediaEditorStage.style.aspectRatio = String(Number(card.dataset.cropAspect || 1));
            mediaEditorImage.src = image.src;
            mediaEditorModal.classList.add("is-open");
            mediaEditorModal.setAttribute("aria-hidden", "false");
        }

        function closeMediaEditor() {
            mediaEditorModal.classList.remove("is-open");
            mediaEditorModal.setAttribute("aria-hidden", "true");
            resetMediaEditorState();
        }

        function croppedFileName(fileName) {
            const base = String(fileName || "membership-logo").replace(/\.[^.]+$/, "");
            return `${base}-encuadrado.png`;
        }

        function applyMediaEditor() {
            const row = mediaEditorState.row;
            if (!row || !mediaEditorState.naturalWidth || !mediaEditorState.naturalHeight) return;
            mediaEditorError.textContent = "";

            const stageWidth = mediaEditorStage.clientWidth;
            const stageHeight = mediaEditorStage.clientHeight;
            const crop = mediaEditorState.crop;
            const cropWidth = crop.width * stageWidth;
            const cropHeight = crop.height * stageHeight;
            const scale = mediaEditorState.baseScale * mediaEditorState.zoom;
            const outputScale = Math.min(1 / scale, 1200 / Math.max(cropWidth, cropHeight));
            const outputWidth = Math.max(1, Math.round(cropWidth * outputScale));
            const outputHeight = Math.max(1, Math.round(cropHeight * outputScale));
            const outputScaleX = outputWidth / cropWidth;
            const outputScaleY = outputHeight / cropHeight;
            const drawWidth = mediaEditorState.naturalWidth * scale * outputScaleX;
            const drawHeight = mediaEditorState.naturalHeight * scale * outputScaleY;
            const drawX = ((stageWidth - mediaEditorState.naturalWidth * scale) / 2 + mediaEditorState.offsetX - crop.x * stageWidth) * outputScaleX;
            const drawY = ((stageHeight - mediaEditorState.naturalHeight * scale) / 2 + mediaEditorState.offsetY - crop.y * stageHeight) * outputScaleY;
            const canvas = document.createElement("canvas");
            canvas.width = outputWidth;
            canvas.height = outputHeight;

            try {
                const context = canvas.getContext("2d");
                context.drawImage(mediaEditorImage, drawX, drawY, drawWidth, drawHeight);
            } catch (error) {
                mediaEditorError.textContent = "No se pudo editar esta imagen desde el navegador. Sube el archivo original para ajustarla.";
                return;
            }

            canvas.toBlob((blob) => {
                if (!blob) return;
                const input = row.querySelector("[data-image-input]");
                const removeInput = row.querySelector("[data-remove-image-input]");
                const file = new File([blob], croppedFileName(input?.files?.[0]?.name || "membership-logo.png"), { type: "image/png" });
                const transfer = new DataTransfer();

                transfer.items.add(file);
                input.files = transfer.files;
                if (removeInput) removeInput.value = "0";
                showSelectedImage(row, file);
                closeMediaEditor();
            }, "image/png");
        }

        function setRestoreMembershipState() {
            restoreMembershipButton.disabled = removedRows.length === 0 && storedRemovedRows().length === 0;
        }

        function cleanRemovedRowSnapshot(row) {
            const clone = row.cloneNode(true);
            delete clone.dataset.bound;
            delete clone.dataset.undoBound;
            clone.querySelectorAll("[data-field-bound]").forEach((field) => {
                delete field.dataset.fieldBound;
            });
            clone.querySelectorAll(".live-error").forEach((message) => message.remove());
            clone.querySelectorAll(".is-invalid").forEach((field) => field.classList.remove("is-invalid"));
            return clone.outerHTML;
        }

        function storedRemovedRows() {
            try {
                const stored = sessionStorage.getItem(removedRowsStorageKey);
                const parsed = stored ? JSON.parse(stored) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (error) {
                sessionStorage.removeItem(removedRowsStorageKey);
                return [];
            }
        }

        function saveStoredRemovedRows(rows) {
            if (!rows.length) {
                sessionStorage.removeItem(removedRowsStorageKey);
                return;
            }

            sessionStorage.setItem(removedRowsStorageKey, JSON.stringify(rows));
        }

        function popStoredRemovedRow() {
            const rows = storedRemovedRows();
            const snapshot = rows.pop() || null;
            saveStoredRemovedRows(rows);
            return snapshot;
        }

        function rememberRemovedRow(row) {
            const rows = [...container.querySelectorAll(".membership-row")];
            const snapshot = {
                html: cleanRemovedRowSnapshot(row),
                index: rows.indexOf(row),
            };
            const stored = storedRemovedRows();

            removedRows.push(snapshot);

            if (removedRows.length > 20) removedRows.shift();
            stored.push(snapshot);
            if (stored.length > 20) stored.shift();
            saveStoredRemovedRows(stored);
            setRestoreMembershipState();
        }

        function restoreRemovedRow() {
            const memorySnapshot = removedRows.pop();
            const snapshot = memorySnapshot || popStoredRemovedRow();
            if (!snapshot) return;
            if (memorySnapshot) popStoredRemovedRow();

            const wrapper = document.createElement("div");
            wrapper.innerHTML = snapshot.html.trim();
            const row = wrapper.firstElementChild;
            const reference = container.querySelectorAll(".membership-row")[snapshot.index] || null;

            container.insertBefore(row, reference);
            bindRow(row);
            refreshRows();
            setRestoreMembershipState();
        }

        function refreshRows() {
            const rows = [...container.querySelectorAll(".membership-row")];
            rows.forEach((row, index) => {
                row.querySelector(".row-number").textContent = index + 1;
                row.querySelectorAll("[data-name]").forEach((field) => {
                    field.name = `memberships[${index}][${field.dataset.name}]`;
                });
                const extraInfoToggle = row.querySelector("[data-name='extra_info_enabled']");
                const showPadorFields = extraInfoToggle.checked;
                row.querySelectorAll(".pador-field").forEach((field) => {
                    field.style.display = showPadorFields ? "grid" : "none";
                });
            });
            if (emptyState) emptyState.style.display = rows.length ? "none" : "block";
        }

        function bindUndoCard(card) {
            if (card.dataset.undoBound === "1") return;
            card.dataset.undoBound = "1";

            const button = document.createElement("button");
            button.className = "btn btn-undo undo-floating";
            button.type = "button";
            button.dataset.undoCard = "";
            button.disabled = true;
            button.title = "Deshacer último cambio";
            button.setAttribute("aria-label", "Deshacer último cambio");
            button.textContent = "↶";
            card.appendChild(button);
            button.addEventListener("click", () => undoRow(card));

            editableFields(card).forEach((field) => {
                field.addEventListener("focusin", () => markFieldStart(field));
                field.addEventListener("input", () => rememberFieldChange(field));
                field.addEventListener("change", () => rememberFieldChange(field));
            });

            setUndoState(card);
        }

        function bindField(field) {
            if (field.dataset.fieldBound === "1") return;
            field.dataset.fieldBound = "1";

            if (field.matches("input[type='url']")) {
                field.addEventListener("input", () => {
                    validateUrl(field);
                });
                field.addEventListener("blur", () => {
                    validateUrl(field);
                });
            }
            if (field.dataset.name === "extra_info_email") {
                field.addEventListener("input", () => validateEmail(field));
                field.addEventListener("blur", () => validateEmail(field));
            }
            if (field.dataset.name === "extra_info_enabled") {
                field.addEventListener("change", refreshRows);
            }
            if (field.matches("input[type='file']")) {
                field.addEventListener("change", () => {
                    const row = field.closest(".membership-row");
                    if (!row) return;
                    pushSnapshot(row);
                    if (!validateUpload(field)) return;
                    showSelectedImage(row, field.files[0]);
                    openMediaEditor(row);
                });
            }
            if (field.matches("input[type='text']")) {
                const shouldValidate = cleanFieldNames.some((name) => field.name.includes(`[${name}]`) || field.dataset.name === name);
                if (shouldValidate) {
                    field.addEventListener("input", () => validateCleanField(field));
                    field.addEventListener("blur", () => validateCleanField(field));
                }
            }
        }

        function bindRow(row) {
            if (row.dataset.bound === "1") return;
            row.dataset.bound = "1";

            row.querySelector("[data-undo-row]")?.addEventListener("click", () => undoRow(row));
            row.querySelectorAll("[data-image-undo]").forEach((button) => {
                button.addEventListener("click", (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    undoRow(row);
                });
            });

            row.querySelector("[data-remove-row]").addEventListener("click", () => {
                rememberRemovedRow(row);
                row.remove();
                refreshRows();
            });

            row.querySelector("[data-remove-image]")?.addEventListener("click", (event) => {
                event.preventDefault();
                event.stopPropagation();
                clearImagePreview(row);
            });

            row.querySelector("[data-image-preview]")?.addEventListener("click", (event) => {
                event.preventDefault();
                if (event.target.closest("[data-remove-image]")) return;
                if (!row.querySelector("[data-preview-image]")?.src) return;
                pushSnapshot(row);
                openMediaEditor(row);
            });

            editableFields(row).forEach((field) => {
                field.addEventListener("focusin", () => markFieldStart(field));
                field.addEventListener("input", () => rememberFieldChange(field));
                field.addEventListener("change", () => rememberFieldChange(field));
            });

            row.querySelectorAll("input, textarea").forEach(bindField);
            setUndoState(row);
        }

        document.getElementById("add-membership").addEventListener("click", () => {
            const row = template.content.firstElementChild.cloneNode(true);
            container.append(row);
            bindRow(row);
            refreshRows();
            row.querySelector("input[type='text']").focus();
        });

        restoreMembershipButton.addEventListener("click", restoreRemovedRow);

        document.querySelectorAll("input, textarea").forEach(bindField);
        container.querySelectorAll(".membership-row").forEach(bindRow);
        document.querySelectorAll(".language-card").forEach(bindUndoCard);
        setRestoreMembershipState();
        refreshRows();
        mediaEditorImage.addEventListener("load", () => {
            mediaEditorState.naturalWidth = mediaEditorImage.naturalWidth;
            mediaEditorState.naturalHeight = mediaEditorImage.naturalHeight;
            resetMediaEditorPosition();
        });
        mediaEditorZoom.addEventListener("input", () => {
            mediaEditorState.zoom = Number(mediaEditorZoom.value);
            renderMediaEditor();
        });
        mediaEditorStage.addEventListener("pointerdown", (event) => {
            if (!mediaEditorState.naturalWidth || !mediaEditorState.naturalHeight || event.button !== 0) return;
            event.preventDefault();
            mediaEditorState.dragging = true;
            mediaEditorState.dragMode = event.target.closest("[data-resize]")?.dataset.resize || (event.target.closest(".media-editor-frame") ? "move" : "pan");
            mediaEditorState.pointerX = event.clientX;
            mediaEditorState.pointerY = event.clientY;
            mediaEditorStage.setPointerCapture(event.pointerId);
        });
        mediaEditorStage.addEventListener("pointermove", (event) => {
            if (!mediaEditorState.dragging) return;
            const dx = event.clientX - mediaEditorState.pointerX;
            const dy = event.clientY - mediaEditorState.pointerY;
            const mode = mediaEditorState.dragMode;
            const crop = mediaEditorState.crop;
            const stageWidth = mediaEditorStage.clientWidth;
            const stageHeight = mediaEditorStage.clientHeight;
            const minWidth = Math.min(32 / stageWidth, crop.width);
            const minHeight = Math.min(32 / stageHeight, crop.height);
            if (mode === "pan") {
                mediaEditorState.offsetX += dx;
                mediaEditorState.offsetY += dy;
            } else if (mode === "move") {
                crop.x = Math.max(0, Math.min(1 - crop.width, crop.x + dx / stageWidth));
                crop.y = Math.max(0, Math.min(1 - crop.height, crop.y + dy / stageHeight));
            } else {
                if (mode.includes("w")) {
                    const right = crop.x + crop.width;
                    crop.x = Math.max(0, Math.min(right - minWidth, crop.x + dx / stageWidth));
                    crop.width = right - crop.x;
                }
                if (mode.includes("e")) crop.width = Math.max(minWidth, Math.min(1 - crop.x, crop.width + dx / stageWidth));
                if (mode.includes("n")) {
                    const bottom = crop.y + crop.height;
                    crop.y = Math.max(0, Math.min(bottom - minHeight, crop.y + dy / stageHeight));
                    crop.height = bottom - crop.y;
                }
                if (mode.includes("s")) crop.height = Math.max(minHeight, Math.min(1 - crop.y, crop.height + dy / stageHeight));
            }
            mediaEditorState.pointerX = event.clientX;
            mediaEditorState.pointerY = event.clientY;
            renderMediaEditor();
        });
        mediaEditorStage.addEventListener("pointerup", (event) => {
            mediaEditorState.dragging = false;
            mediaEditorStage.releasePointerCapture(event.pointerId);
        });
        mediaEditorStage.addEventListener("pointercancel", () => {
            mediaEditorState.dragging = false;
        });
        mediaEditorClose.addEventListener("click", closeMediaEditor);
        mediaEditorApply.addEventListener("click", applyMediaEditor);
        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && mediaEditorModal.classList.contains("is-open")) closeMediaEditor();
        });
    </script>
    @include('admin.partials.persistent-undo')
</body>
</html>

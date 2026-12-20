@php
    $editing = isset($page);
    $content = $content ?? [];
    $isAdmin = auth()->user()->hasRole('Admin');
    $copy = old('copy', $content['copy'] ?? []);
    $cards = old('cards', $content['cards'] ?? []);
    $gallery = old('gallery', $content['gallery'] ?? []);
    $workspaceTitle = $editing ? 'Editar página' : 'Crear página';
    $frontend = rtrim(config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:3000')), '/');
    $imageLimit = \App\Http\Requests\Admin\GuidedPageRequest::maximumUploadKilobytes();
    $urlExample = 'https://…';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $workspaceTitle }} · Panel DRIC</title>
    @include('partials.favicon')
    @include('admin.partials.content-styles')
    <style>
        .guided-shell { width: 100%; max-width: 1240px; margin: 0 auto; padding: 32px; color: #425b74; }
        .guided-heading { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 18px; margin-bottom: 24px; padding: 30px; background: #fff; border: 1px solid #e1e7ee; border-radius: 24px; }
        .guided-heading h1 { margin: 8px 0; color: #24384c; font-size: clamp(28px, 3vw, 38px); letter-spacing: -.04em; }
        .guided-kicker { font-size: 11px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: #8394a6; }
        .guided-shell p { line-height: 1.7; }
        .guided-form { display: grid; gap: 24px; }
        .guided-panel { min-width: 0; padding: 28px; border: 1px solid #e1e7ee; border-radius: 22px; background: #fff; }
        .guided-panel h2 { margin: 0 0 8px; color: #29465f; font-size: 21px; }
        .guided-panel > p { color: #778b9f; font-size: 13px; margin-bottom: 22px; }
        .guided-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
        .guided-shell label { display: grid; gap: 8px; color: #5e768e; font-size: 13px; }
        .guided-shell input:not([type="checkbox"]):not([type="radio"]), .guided-shell select, .guided-shell textarea { width: 100%; padding: 12px 14px; border: 1px solid #dfe7f0; border-radius: 11px; background: #fff; color: #425b74; font: inherit; }
        .guided-shell textarea { resize: vertical; line-height: 1.7; }
        .guided-shell input:focus-visible, .guided-shell textarea:focus-visible, .guided-shell select:focus-visible { outline: 2px solid #94b5d5; outline-offset: 2px; }
        .guided-shell small { color: #8292a5; line-height: 1.6; }
        .guided-copy { display: grid; align-content: start; gap: 18px; min-width: 0; padding: 22px; border: 1px solid #e3eaf2; border-radius: 16px; background: #f8fafc; }
        .guided-copy h3 { margin: 0; font-size: 14px; color: #456d90; }
        .guided-templates { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 24px; }
        .guided-template { display: block !important; padding: 20px; border: 1px solid #e0e8f0; border-radius: 15px; cursor: pointer; background: #f8fafc; }
        .guided-template:has(input:checked) { border-color: #7098bc; box-shadow: 0 0 0 2px #18457012; background: #f0f6fb; }
        .guided-template strong { display: block; margin: 10px 0 6px; font-size: 14px; }
        .guided-template small { display: block; }
        .guided-button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 18px; border: 1px solid #dfe7ef; border-radius: 11px; background: #f4f8fc; color: #466986; font: inherit; font-size: 13px; text-decoration: none; cursor: pointer; }
        .guided-primary { border-color: #184570; background: #184570; color: #fff; }
        .guided-danger { color: #a64c60; background: #fff4f6; border-color: #f0dce2; }
        .guided-row { margin: 18px 0; padding: 22px; border: 1px solid #e1e8ef; border-radius: 17px; background: #fcfdff; }
        .guided-row-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
        .guided-row-actions { display: flex; flex-wrap: wrap; gap: 7px; }
        .guided-check { display: flex !important; align-items: center; gap: 10px; padding: 14px 0; }
        .guided-photo { display: grid; gap: 12px; margin: 20px 0; }
        .guided-photo-preview { display: grid; place-items: center; min-height: 160px; overflow: hidden; border: 1px solid #dfe7ef; border-radius: 14px; background: linear-gradient(145deg, #fff, #f0f5f9); color: #8393a5; }
        .guided-photo-preview img { max-width: 100%; max-height: 240px; object-fit: contain; }
        .guided-save { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; position: sticky; bottom: 14px; z-index: 30; padding: 18px 24px; border: 1px solid #e0e7ef; border-radius: 18px; background: #ffffffed; backdrop-filter: blur(16px); }
        .guided-alert { padding: 18px 22px; border: 1px solid #eed6dd; border-radius: 14px; background: #fff5f7; color: #a0495c; margin-bottom: 20px; }
        .guided-success { border-color: #dce9df; background: #f2f8f4; color: #537b61; }
        .guided-notice { border-color: #dce6f0; background: #f3f7fc; color: #466783; }
        .guided-shell .guided-field-error { display: block; margin-top: 4px; color: #b53d54; font-size: 12px; line-height: 1.6; }
        .guided-shell [aria-invalid="true"] { border-color: #c75b70 !important; }
        .guided-url { padding: 14px; border-radius: 12px; background: #f3f7fb; overflow-wrap: anywhere; line-height: 1.8; }
        @media(max-width: 700px) { .guided-shell { padding: 20px 16px; } .guided-grid, .guided-templates { grid-template-columns: 1fr; } .guided-panel, .guided-heading { padding: 20px; } .guided-copy, .guided-row { padding: 16px; } .guided-save { position: static; } }
    </style>
</head>
<body class="admin-content-view">
@include('admin.partials.content-start', ['workspaceTitle' => $workspaceTitle])
<main class="admin-content-shell guided-shell" id="dashboard-content" tabindex="-1">
    <header class="guided-heading">
        <div><span class="guided-kicker">Publicación institucional</span><h1>{{ $workspaceTitle }}</h1><p>Tu contenido, con el diseño de DRIC. Español e inglés, en una sola página.</p></div>
        <a class="guided-button" href="{{ route('admin.pages.index') }}">Volver a páginas</a>
    </header>
    @if(session('success'))<div class="guided-alert guided-success" role="status">{{ session('success') }}</div>@endif
    @if($editing && $page->status !== 'published')
        <div class="guided-alert guided-notice" role="status">
            <strong>{{ $page->status === 'draft' ? 'Esta página está en borrador.' : 'Esta página está archivada.' }}</strong>
            <p>El contenido está guardado, pero su dirección pública todavía no está disponible.</p>
            @if($isAdmin)<p>Para mostrarla en el sitio, selecciona <strong>Publicado</strong> en <a href="#guided-publication">Publicación y acceso</a> y pulsa <strong>Guardar cambios</strong>.</p>@else<p>Un administrador debe publicarla para que aparezca en el sitio.</p>@endif
        </div>
    @elseif($editing && $page->published_at?->isFuture())
        <div class="guided-alert guided-notice" role="status"><strong>Publicación programada</strong><p>La página estará disponible el {{ $page->published_at->format('d/m/Y H:i') }} ({{ config('app.timezone') }}). Antes de esa fecha, su dirección pública todavía no está disponible.</p></div>
    @endif
    @if($errors->any())
        <div class="guided-alert" role="alert"><strong>Revisa los campos antes de guardar.</strong><ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul><p>Si seleccionaste imágenes, vuelve a elegirlas antes de enviar.</p></div>
    @endif
    <form class="guided-form" id="guided-page-form" method="POST" enctype="multipart/form-data" novalidate action="{{ $editing ? route('admin.pages.guided.update', $page) : route('admin.pages.store') }}">
        @csrf
        @if($editing) @method('PUT') @endif
        @if($editing)
            <input type="hidden" name="original_status" value="{{ old('original_status', $page->status) }}">
            <input type="hidden" name="original_published_at" value="{{ old('original_published_at', $page->published_at?->format('Y-m-d\TH:i')) }}">
        @endif
        <section class="guided-panel">
            <h2>01 · Estructura y dirección</h2><p>Elige una composición. Los colores, la tipografía y la adaptación a cada pantalla ya están preparados.</p>
            <div class="guided-templates">
                @foreach(['institutional' => ['Institucional', 'Portada amplia, texto y tarjetas equilibradas.'], 'editorial' => ['Editorial', 'Texto e imagen en dos columnas, con lectura tranquila.'], 'cards' => ['Directorio', 'Una introducción breve y tarjetas protagonistas.']] as $value => $option)
                    <label class="guided-template"><input type="radio" name="template" value="{{ $value }}" @checked(old('template', $content['template'] ?? 'institutional') === $value)><strong>{{ $option[0] }}</strong><small>{{ $option[1] }}</small></label>
                @endforeach
            </div>
            <div class="guided-grid">
                <label>Dirección de la página<input id="slug" name="slug" required maxlength="100" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="cooperacion-academica" value="{{ old('slug', $page->slug ?? '') }}" @readonly($editing)><small>{{ $editing ? 'La dirección se conserva para que los enlaces sigan funcionando.' : 'Solo el nombre de la ruta, sin /es ni /en. Ejemplo: cooperacion-academica.' }}</small></label>
                <div class="guided-url"><small>Ejemplos de dirección · el dominio será el del sitio publicado</small><br><span data-url-es>{{ $urlExample }}/es/{{ strtolower(old('slug', $page->slug ?? 'nombre')) }}</span><br><span data-url-en>{{ $urlExample }}/en/{{ strtolower(old('slug', $page->slug ?? 'nombre')) }}</span></div>
            </div>
        </section>
        <section class="guided-panel">
            <h2>02 · Presentación</h2><p>Completa los dos idiomas. Los saltos de línea del texto se conservan; el diseño se aplica automáticamente.</p>
            <div class="guided-grid">
                @foreach(['es' => 'ES · Español', 'en' => 'EN · English'] as $locale => $label)
                    <div class="guided-copy"><h3>{{ $label }}</h3>
                        @foreach(['title' => ['Título principal', 180], 'menu_label' => ['Nombre en el menú', 80]] as $field => [$labelText, $limit])
                            <label>{{ $labelText }}<input id="copy-{{ $locale }}-{{ $field }}" name="copy[{{ $locale }}][{{ $field }}]" maxlength="{{ $limit }}" value="{{ $copy[$locale][$field] ?? '' }}" required></label>
                        @endforeach
                        <label>Descripción introductoria<textarea id="copy-{{ $locale }}-description" name="copy[{{ $locale }}][description]" maxlength="1500" rows="4" required>{{ $copy[$locale]['description'] ?? '' }}</textarea></label>
                        <label>Texto de la página · opcional<textarea name="copy[{{ $locale }}][body]" maxlength="15000" rows="7">{{ $copy[$locale]['body'] ?? '' }}</textarea></label>
                        <label>Descripción de la imagen principal<input name="copy[{{ $locale }}][hero_alt]" maxlength="255" value="{{ $copy[$locale]['hero_alt'] ?? '' }}"><small>Describe la imagen para lectores de pantalla.</small></label>
                        <label>Texto del botón principal · opcional<input name="copy[{{ $locale }}][cta_label]" maxlength="80" value="{{ $copy[$locale]['cta_label'] ?? '' }}"></label>
                        <label>Título de tarjetas · opcional<input name="copy[{{ $locale }}][cards_title]" maxlength="180" value="{{ $copy[$locale]['cards_title'] ?? '' }}"></label>
                        <label>Título de galería · opcional<input name="copy[{{ $locale }}][gallery_title]" maxlength="180" value="{{ $copy[$locale]['gallery_title'] ?? '' }}"></label>
                    </div>
                @endforeach
            </div>
            <div class="guided-photo" data-photo>
                <div class="guided-photo-preview">@if($content['hero_image'] ?? null)<img src="{{ $content['hero_image'] }}" alt="Vista previa de portada">@else<span>Imagen principal opcional</span>@endif</div>
                <label>Imagen principal · JPG, PNG o WebP, hasta {{ round($imageLimit / 1024, 1) }} MB<input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp" data-photo-input></label>
                <label class="guided-check"><input type="checkbox" name="remove_hero" value="1" data-remove-photo @checked(old('remove_hero'))> Quitar imagen principal</label>
            </div>
            <label>Destino del botón principal<input type="text" name="cta_url" maxlength="1000" placeholder="https://… o /contacto" value="{{ old('cta_url', $content['cta_url'] ?? '') }}"><small>Las rutas internas se adaptan al idioma del visitante. Para enlaces externos usa https://.</small></label>
        </section>
        @foreach(['cards' => ['03 · Tarjetas de información', 'Hasta 12 tarjetas con imagen, texto y enlace opcionales.', 12], 'gallery' => ['04 · Galería de imágenes', 'Hasta 6 imágenes, con descripción accesible y pie de foto en ambos idiomas.', 6]] as $group => [$heading, $description, $limit])
            <section class="guided-panel" data-group="{{ $group }}" data-limit="{{ $limit }}">
                <h2>{{ $heading }}</h2><p>{{ $description }} Puedes cambiar el orden con las flechas.</p>
                <div data-rows>
                    @foreach($$group as $index => $item)
                        @php($savedItem = collect($content[$group] ?? [])->firstWhere('id', $item['id'] ?? '') ?? [])
                        @include('admin.pages.guided-row', ['group' => $group, 'index' => $index, 'item' => array_replace($item, ['image' => $savedItem['image'] ?? null])])
                    @endforeach
                </div>
                <template data-row-template>@include('admin.pages.guided-row', ['group' => $group, 'index' => '__INDEX__', 'item' => []])</template>
                <button class="guided-button" type="button" data-add-row>+ {{ $group === 'cards' ? 'Añadir tarjeta' : 'Añadir imagen' }}</button>
                <span data-count aria-live="polite"></span>
            </section>
        @endforeach
        <section class="guided-panel" id="guided-publication" style="scroll-margin-top: 100px;">
            <h2>05 · Publicación y acceso</h2><p>Una página publicada aparece en ambos idiomas. Un borrador o una página archivada no está disponible al público.</p>
            <div class="guided-grid">
                <label>Estado<select name="status" data-clean-select @disabled(!$isAdmin)>@foreach(['draft' => 'Borrador', 'published' => 'Publicado', 'archived' => 'Archivado'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $page->status ?? 'draft') === $value)>{{ $label }}</option>@endforeach</select></label>
                <label>Fecha de publicación · opcional<input type="datetime-local" name="published_at" value="{{ old('published_at', $editing ? $page->published_at?->format('Y-m-d\TH:i') : '') }}" @readonly(!$isAdmin)><small>Hora del servidor: {{ config('app.timezone') }}. Una fecha futura programa la publicación.</small></label>
                <label>Orden en el menú<input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $page->sort_order ?? 100) }}" @readonly(!$isAdmin)></label>
                <label>Equipo editor<select name="editor_permission" @disabled(!$isAdmin)><option value="">Solo administradores</option>@foreach(array_unique(\App\Support\PagePermissionMap::pagePermissions()) as $permission)<option value="{{ $permission }}" @selected(old('editor_permission', $content['editor_permission'] ?? '') === $permission)>{{ str($permission)->after('editar.')->replace('_', ' ')->title() }}</option>@endforeach</select><small>Podrán editarla quienes ya tengan este permiso. Solo el administrador controla su publicación.</small></label>
            </div>
            <input type="hidden" name="show_in_menu" value="0">
            <label class="guided-check"><input type="checkbox" name="show_in_menu" value="1" @checked(old('show_in_menu', $content['show_in_menu'] ?? true)) @disabled(!$isAdmin)> Mostrar automáticamente en el menú público al publicar</label>
            @unless($isAdmin)<input type="hidden" name="status" value="{{ $page->status }}"><input type="hidden" name="editor_permission" value="{{ $content['editor_permission'] ?? '' }}">@endunless
            @if($editing && $page->status === 'published' && !$page->published_at?->isFuture())<p><a href="{{ $frontend }}/es/{{ $page->slug }}" target="_blank" rel="noopener">Abrir versión española ↗</a> · <a href="{{ $frontend }}/en/{{ $page->slug }}" target="_blank" rel="noopener">Open English version ↗</a></p>@endif
        </section>
        <div class="guided-save"><small>Guarda para conservar todos los textos e imágenes de esta página.</small><button type="submit" class="guided-button guided-primary">{{ $editing ? 'Guardar cambios' : 'Crear página' }}</button></div>
    </form>
</main>
@include('admin.partials.content-end', ['unsavedFormSelector' => '#guided-page-form', 'unsavedSavedUrl' => $editing ? route('admin.pages.edit', $page) : route('admin.pages.create')])
@include('admin.pages.guided-script')
@include('admin.partials.clean-select')
</body>
</html>

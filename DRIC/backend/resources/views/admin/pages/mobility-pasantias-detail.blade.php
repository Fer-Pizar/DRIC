<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel DRIC - Detalle de movilidad</title>
    <style>
        :root { --blue: #164194; --cyan: #0f91c8; --red-dark: #7f0010; --ink: #172033; --muted: #647084; --line: #e5e9f0; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6f9; color: var(--ink); font-family: Arial, sans-serif; }
        .shell { margin: 0 auto; max-width: 1240px; padding: 36px 20px 56px; }
        .topbar, .panel, .language-card, .item-card, .link-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08); }
        .topbar { align-items: center; background: linear-gradient(135deg, #ffffff 0%, #f7fbff 100%); display: flex; gap: 18px; justify-content: space-between; margin-bottom: 22px; padding: 24px; }
        .topbar > div:first-child { flex: 1 1 auto; min-width: 0; }
        .topbar > .actions { flex: 0 0 auto; justify-content: flex-end; margin-left: auto; }
        h1, h2, h3 { margin: 0; }
        h1 { font-size: 34px; line-height: 1.1; }
        h2 { color: var(--blue); font-size: 24px; }
        h3 { color: var(--blue); font-size: 18px; }
        .muted { color: var(--muted); line-height: 1.55; margin: 8px 0 0; }
        .actions, .item-actions, .link-actions, .links-heading, .section-heading, .toolbar { align-items: center; display: flex; flex-wrap: wrap; gap: 10px; }
        .item-actions, .link-actions { justify-content: flex-end; }
        .links-heading { justify-content: space-between; margin-bottom: 12px; }
        .links-footer { align-items: center; display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
        .panel-header { align-items: flex-start; display: flex; gap: 16px; justify-content: space-between; }
        .section-heading { align-items: flex-start; justify-content: space-between; }
        .btn { border: 0; border-radius: 10px; cursor: pointer; display: inline-flex; font-weight: 800; justify-content: center; padding: 12px 16px; text-decoration: none; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-secondary { background: #e8edf5; color: var(--ink); }
        .btn-add { background: #2563eb; color: #fff; margin-top: 14px; }
        .btn-remove { background: #fff1f2; color: var(--red-dark); }
        .btn-undo { align-items: center; background: #eef3fb; color: var(--blue); font-size: 20px; font-weight: 900; line-height: 1; min-width: 40px; padding: 9px 12px; text-shadow: 0 0 0 currentColor, .35px 0 0 currentColor, 0 .35px 0 currentColor; }
        .btn-undo:disabled { cursor: not-allowed; opacity: .42; }
        .tool-btn { background: #f8fafc; border: 1px solid #d7deea; border-radius: 9px; color: var(--ink); cursor: pointer; font: inherit; font-size: 12px; font-weight: 800; padding: 8px 10px; }
        .alert { border-radius: 14px; margin-bottom: 18px; padding: 14px 16px; }
        .alert-success { background: #e8f8ee; border: 1px solid #bde8c9; color: #176534; }
        .alert-error { background: #fff1f2; border: 1px solid #b91c1c; color: var(--red-dark); font-weight: 800; }
        form, .field-grid, .item-list, .links-list { display: grid; gap: 16px; }
        .panel { padding: 24px; }
        .panel-header { border-bottom: 1px solid var(--line); margin-bottom: 20px; padding-bottom: 16px; }
        .panel-title { display: grid; gap: 8px; max-width: none; width: 100%; }
        .panel-title .muted { text-align: justify; text-wrap: pretty; }
        .flow-kicker { color: var(--cyan); font-size: 12px; font-weight: 900; letter-spacing: .14em; text-transform: uppercase; }
        .admin-flow-grid { align-items: start; display: grid; gap: 20px; grid-template-columns: minmax(0, 1.35fr) minmax(320px, .72fr); }
        .editor-column, .side-column { display: grid; gap: 18px; min-width: 0; }
        .flow-card {
            background: linear-gradient(180deg, #fff 0%, #fbfdff 100%);
            border: 1px solid rgba(22, 65, 148, .12);
            border-radius: 18px;
            box-shadow: 0 16px 38px rgba(15, 23, 42, .07);
            padding: 18px;
        }
        .flow-card-header { align-items: flex-start; display: flex; gap: 12px; justify-content: space-between; margin-bottom: 16px; }
        .flow-card-title { align-items: center; display: flex; gap: 12px; min-width: 0; }
        .icon-badge { align-items: center; background: #eef7ff; border: 1px solid #d7ebff; border-radius: 14px; color: var(--blue); display: inline-flex; flex: 0 0 auto; font-size: 20px; font-weight: 900; height: 44px; justify-content: center; width: 44px; }
        .side-column .flow-card { border-left: 5px solid var(--blue); }
        .language-grid, .two-grid { display: grid; gap: 18px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .language-card, .item-card, .link-card { box-shadow: none; padding: 18px; position: relative; }
        .item-card { display: grid; gap: 16px; }
        .item-card[data-call-card] {
            border: 2px solid rgba(22, 65, 148, .72);
            border-left: 7px solid var(--blue);
            box-shadow: 0 18px 42px rgba(22, 65, 148, .10);
        }
        .item-card[data-highlight-card] > .item-header > .btn-undo,
        .item-card[data-section-card] > .item-header > .btn-undo,
        .item-card[data-call-card] > .item-header > .btn-undo { margin-left: auto; }
        .link-card { background: #f8fafc; display: grid; gap: 12px; }
        .item-header { align-items: center; display: flex; gap: 12px; justify-content: space-between; }
        .undo-floating { position: absolute; right: 12px; top: 12px; z-index: 4; }
        .subsection { display: grid; gap: 16px; }
        .subsection + .subsection { border-top: 1px solid var(--line); margin-top: 20px; padding-top: 20px; }
        label { display: grid; gap: 7px; font-size: 13px; font-weight: 800; }
        input, textarea { border: 1px solid #cfd6e3; border-radius: 12px; color: var(--ink); font: inherit; font-weight: 500; padding: 12px 13px; width: 100%; }
        input[type="file"] { background: #fff; }
        textarea { line-height: 1.55; min-height: 130px; resize: vertical; }
        .content-editor { min-height: 230px; white-space: pre-wrap; }
        .hint { color: var(--muted); font-size: 12px; font-weight: 500; line-height: 1.45; }
        .field-error { color: var(--red-dark); font-size: 12px; font-weight: 800; line-height: 1.45; }
        .sticky-actions { align-items: center; background: rgba(255,255,255,.94); border: 1px solid var(--line); border-radius: 16px; bottom: 18px; box-shadow: 0 18px 45px rgba(15,23,42,.12); display: flex; justify-content: space-between; padding: 14px; position: sticky; z-index: 30; }
        @media (max-width: 1000px) { .admin-flow-grid { grid-template-columns: 1fr; } }
        @media (max-width: 900px) { .topbar, .sticky-actions, .panel-header, .item-header, .links-heading, .links-footer, .section-heading, .flow-card-header { align-items: stretch; flex-direction: column; } .language-grid, .two-grid { grid-template-columns: 1fr; } .item-actions, .link-actions { justify-content: flex-start; } }
    </style>
    @include('admin.partials.content-styles')
</head>
<body class="admin-content-view">
    @include('admin.partials.content-start', ['workspaceTitle' => 'Detalle del programa'])
    <main class="shell admin-content-shell" id="dashboard-content" tabindex="-1">
        @php
            $main = $detail['main'];
        @endphp

        <header class="topbar">
            <div>
                <h1>Detalle del programa</h1>
                <p class="muted">Edita el contenido público de {{ $name['es'] }}. Los PDFs se guardan como archivos del sitio y los enlaces pueden apuntar a URLs externas o rutas internas.</p>
            </div>
            <div class="actions">
                <a class="btn btn-secondary" href="{{ route('admin.pages.mobility-pasantias.edit', $page) }}">Volver a Movilidad</a>
                <a class="btn btn-secondary" href="{{ route('admin.pages.index') }}">Volver a páginas</a>
            </div>
        </header>

        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-error">Revisa los campos marcados. Cada error aparece debajo del campo que necesita corrección.</div> @endif

        <form method="POST" action="{{ route('admin.mobility-programs.detail.update', $block) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <section class="panel">
                <div class="panel-header">
                    <div class="panel-title">                        <h2>Resumen, condiciones y panel lateral</h2>
                        <p class="muted">Esta parte contiene bloque de resumen a la izquierda y datos rápidos, condiciones y enlace oficial a la derecha.</p>
                    </div>
                </div>

                <div class="admin-flow-grid">
                    <div class="editor-column">
                        <div class="flow-card">
                            <div class="flow-card-header">
                                <div class="flow-card-title">
                                    <span class="icon-badge">◌</span>
                                    <div>
                                        <h3>Bloque de resumen</h3>
                                        <p class="muted">El título principal y la etiqueta se editan desde la lista principal de Movilidad.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="language-grid">
                                @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                                    <div class="language-card">
                                        <h3>{{ $label }}</h3>
                                        <div class="field-grid">
                                            <input type="hidden" name="main[{{ $locale }}][title]" value="{{ old('main.'.$locale.'.title', $main['title_'.$locale]) }}">
                                            <input type="hidden" name="main[{{ $locale }}][tag]" value="{{ old('main.'.$locale.'.tag', $main['tag_'.$locale]) }}">
                                            <label>Título del bloque de resumen<input type="text" name="main[{{ $locale }}][overview_title]" value="{{ old('main.'.$locale.'.overview_title', $main['overview_title_'.$locale]) }}">@error('main.'.$locale.'.overview_title')<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Descripción principal<textarea name="main[{{ $locale }}][summary]">{{ old('main.'.$locale.'.summary', $main['summary_'.$locale]) }}</textarea>@error('main.'.$locale.'.summary')<span class="field-error">{{ $message }}</span>@enderror</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flow-card">
                            <div class="flow-card-header">
                                <div class="flow-card-title">
                                    <span class="icon-badge">✓</span>
                                    <div>
                                        <h3>Condiciones</h3>
                                        <p class="muted">En la página pública aparece como tarjeta lateral debajo de datos clave.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="language-grid">
                                @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                                    <div class="language-card">
                                        <h3>{{ $label }}</h3>
                                        <label>
                                            Condiciones
                                            <div class="toolbar" aria-label="Herramientas de condiciones">
                                                <button class="tool-btn" type="button" data-prefix-line="• ">Viñeta</button>
                                                <button class="tool-btn" type="button" data-clear-prefixes>Limpiar viñetas</button>
                                            </div>
                                            <textarea name="main[{{ $locale }}][conditions]">{{ old('main.'.$locale.'.conditions', $main['conditions_'.$locale]) }}</textarea>
                                            <span class="hint">Escribe una condición por línea.</span>
                                            @error('main.'.$locale.'.conditions')<span class="field-error">{{ $message }}</span>@enderror
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <aside class="side-column">
                        <div class="flow-card">
                            <div class="flow-card-header">
                                <div class="flow-card-title">
                                    <span class="icon-badge">i</span>
                                    <div>
                                        <h3>Datos clave</h3>
                                        <p class="muted">Información rápida del programa.</p>
                                    </div>
                                </div>
                                <button class="btn btn-undo" type="button" data-restore-item data-restore-target="highlights-list" disabled title="Restaurar último dato clave eliminado" aria-label="Restaurar último dato clave eliminado">↶</button>
                            </div>
                            <div class="item-list" id="highlights-list">
                                @foreach (old('highlights', $detail['highlights'] ?? []) as $index => $item)
                                    <article class="item-card" data-highlight-card>
                                        <div class="item-header"><h3>Dato {{ $index + 1 }}</h3><button class="btn btn-remove" type="button" data-remove-item>Quitar</button></div>
                                        <div class="two-grid">
                                            <label>Etiqueta en español<input type="text" name="highlights[{{ $index }}][label_es]" value="{{ $item['label_es'] ?? '' }}">@error('highlights.'.$index.'.label_es')<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Etiqueta en inglés<input type="text" name="highlights[{{ $index }}][label_en]" value="{{ $item['label_en'] ?? '' }}">@error('highlights.'.$index.'.label_en')<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Valor en español<input type="text" name="highlights[{{ $index }}][value_es]" value="{{ $item['value_es'] ?? '' }}">@error('highlights.'.$index.'.value_es')<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Valor en inglés<input type="text" name="highlights[{{ $index }}][value_en]" value="{{ $item['value_en'] ?? '' }}">@error('highlights.'.$index.'.value_en')<span class="field-error">{{ $message }}</span>@enderror</label>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                            <button class="btn btn-add" type="button" data-add-highlight>Agregar dato clave</button>
                        </div>

                        <div class="flow-card" data-edit-undo-scope>
                            <div class="flow-card-header">
                                <div class="flow-card-title">
                                    <span class="icon-badge">↗</span>
                                    <div>
                                        <h3>Enlace oficial</h3>
                                        <p class="muted">Puedes usar una URL o subir un PDF de hasta 20 MB.</p>
                                    </div>
                                </div>
                                <button class="btn btn-undo" type="button" data-undo-card disabled title="Deshacer último cambio" aria-label="Deshacer último cambio">↶</button>
                            </div>
                            <div class="two-grid">
                                <label>Texto del enlace en español<input type="text" name="reference[label_es]" value="{{ old('reference.label_es', $detail['reference']['label_es'] ?? '') }}">@error('reference.label_es')<span class="field-error">{{ $message }}</span>@enderror</label>
                                <label>Texto del enlace en inglés<input type="text" name="reference[label_en]" value="{{ old('reference.label_en', $detail['reference']['label_en'] ?? '') }}">@error('reference.label_en')<span class="field-error">{{ $message }}</span>@enderror</label>
                            </div>
                            <label>URL actual o nueva<input type="text" name="reference[href]" value="{{ old('reference.href', $detail['reference']['href'] ?? '') }}">@error('reference.href')<span class="field-error">{{ $message }}</span>@enderror</label>
                            <input type="hidden" name="reference[existing_href]" value="{{ $detail['reference']['existing_href'] ?? '' }}">
                            <input type="hidden" name="reference[existing_media_asset_id]" value="{{ $detail['reference']['existing_media_asset_id'] ?? '' }}">
                            <label>Subir PDF opcional<input type="file" name="reference[pdf]" accept="application/pdf">@error('reference.pdf')<span class="field-error">{{ $message }}</span>@enderror</label>
                        </div>
                    </aside>
                </div>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Guía del programa</h2>
                        <p class="muted">Cada sección se mostrará como tarjeta. En el contenido, una línea normal será texto y una línea con viñeta será lista.</p>
                    </div>
                    <button class="btn btn-undo" type="button" data-restore-item data-restore-target="sections-list" disabled title="Restaurar última sección eliminada" aria-label="Restaurar última sección eliminada">↶</button>
                </div>
                <div class="item-list" id="sections-list">
                    @foreach (old('sections', $detail['sections'] ?? []) as $index => $item)
                        <article class="item-card" data-section-card>
                            <div class="item-header"><h3>Sección {{ $index + 1 }}</h3><button class="btn btn-remove" type="button" data-remove-item>Quitar</button></div>
                            <div class="language-grid">
                                @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                                    <div class="language-card">
                                        <h3>{{ $label }}</h3>
                                        <label>Título<input type="text" name="sections[{{ $index }}][title_{{ $locale }}]" value="{{ $item['title_'.$locale] ?? '' }}">@error('sections.'.$index.'.title_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                        <label>
                                            Contenido
                                            <div class="toolbar">
                                                <button class="tool-btn" type="button" data-editor-action="bullet">Viñeta</button>
                                                <button class="tool-btn" type="button" data-editor-action="paragraph">Párrafo</button>
                                            </div>
                                            <textarea class="content-editor" name="sections[{{ $index }}][content_{{ $locale }}]" data-smart-editor>{{ $item['content_'.$locale] ?? '' }}</textarea>
                                            @error('sections.'.$index.'.content_'.$locale)<span class="field-error">{{ $message }}</span>@enderror
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
                <button class="btn btn-add" type="button" data-add-section>Agregar sección</button>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Convocatorias y documentos</h2>
                        <p class="muted">Puedes agregar convocatorias, beneficios, documentos, fechas, notas y varios enlaces o PDFs.</p>
                    </div>
                    <button class="btn btn-undo" type="button" data-restore-item data-restore-target="calls-list" disabled title="Restaurar última convocatoria eliminada" aria-label="Restaurar última convocatoria eliminada">↶</button>
                </div>
                <div class="language-grid">
                    @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                        <div class="language-card">
                            <h3>{{ $label }}</h3>
                            <label>Título de la sección<input type="text" name="main[{{ $locale }}][calls_title]" value="{{ old('main.'.$locale.'.calls_title', $main['calls_title_'.$locale]) }}">@error('main.'.$locale.'.calls_title')<span class="field-error">{{ $message }}</span>@enderror</label>
                        </div>
                    @endforeach
                </div>
                <div class="item-list" id="calls-list">
                    @foreach (old('calls', $detail['calls'] ?? []) as $index => $call)
                        <article class="item-card" data-call-card data-call-index="{{ $index }}">
                            <div class="item-header"><h3>Convocatoria {{ $index + 1 }}</h3><button class="btn btn-remove" type="button" data-remove-item>Quitar</button></div>
                            <input type="hidden" name="calls[{{ $index }}][id]" value="{{ $call['id'] ?? '' }}">
                            <div class="language-grid">
                                @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                                    <div class="language-card">
                                        <h3>{{ $label }}</h3>
                                        <div class="field-grid">
                                            <label>Título<input type="text" name="calls[{{ $index }}][title_{{ $locale }}]" value="{{ $call['title_'.$locale] ?? '' }}">@error('calls.'.$index.'.title_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Descripción<textarea name="calls[{{ $index }}][description_{{ $locale }}]">{{ $call['description_'.$locale] ?? '' }}</textarea>@error('calls.'.$index.'.description_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Beneficios<textarea name="calls[{{ $index }}][benefits_{{ $locale }}]">{{ $call['benefits_'.$locale] ?? '' }}</textarea><span class="hint">Una línea por beneficio.</span>@error('calls.'.$index.'.benefits_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Documentos<textarea name="calls[{{ $index }}][documents_{{ $locale }}]">{{ $call['documents_'.$locale] ?? '' }}</textarea><span class="hint">Una línea por documento visible.</span>@error('calls.'.$index.'.documents_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Plazo<input type="text" name="calls[{{ $index }}][deadline_{{ $locale }}]" value="{{ $call['deadline_'.$locale] ?? '' }}">@error('calls.'.$index.'.deadline_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Nota<textarea name="calls[{{ $index }}][note_{{ $locale }}]">{{ $call['note_'.$locale] ?? '' }}</textarea>@error('calls.'.$index.'.note_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div data-links-section>
                                <div class="links-heading">
                                    <h3>Enlaces y PDFs</h3>
                                </div>
                                <div class="links-list" data-links-list>
                                    @foreach (($call['links'] ?? []) as $linkIndex => $link)
                                        <article class="link-card" data-link-card data-link-index="{{ $linkIndex }}">
                                            <div class="link-actions"><button class="btn btn-remove" type="button" data-remove-link>Quitar enlace</button></div>
                                            <div class="two-grid">
                                                <label>Texto en español<input type="text" name="calls[{{ $index }}][links][{{ $linkIndex }}][label_es]" value="{{ $link['label_es'] ?? '' }}">@error('calls.'.$index.'.links.'.$linkIndex.'.label_es')<span class="field-error">{{ $message }}</span>@enderror</label>
                                                <label>Texto en inglés<input type="text" name="calls[{{ $index }}][links][{{ $linkIndex }}][label_en]" value="{{ $link['label_en'] ?? '' }}">@error('calls.'.$index.'.links.'.$linkIndex.'.label_en')<span class="field-error">{{ $message }}</span>@enderror</label>
                                            </div>
                                            <label>URL<input type="text" name="calls[{{ $index }}][links][{{ $linkIndex }}][href]" value="{{ $link['href'] ?? '' }}">@error('calls.'.$index.'.links.'.$linkIndex.'.href')<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <input type="hidden" name="calls[{{ $index }}][links][{{ $linkIndex }}][existing_href]" value="{{ $link['existing_href'] ?? '' }}">
                                            <input type="hidden" name="calls[{{ $index }}][links][{{ $linkIndex }}][existing_media_asset_id]" value="{{ $link['existing_media_asset_id'] ?? '' }}">
                                            <label>Subir PDF opcional<input type="file" name="calls[{{ $index }}][links][{{ $linkIndex }}][pdf]" accept="application/pdf">@error('calls.'.$index.'.links.'.$linkIndex.'.pdf')<span class="field-error">{{ $message }}</span>@enderror</label>
                                        </article>
                                    @endforeach
                                </div>
                                <div class="links-footer">
                                    <button class="btn btn-add" type="button" data-add-link>Agregar enlace o PDF</button>
                                    <button class="btn btn-undo" type="button" data-restore-link disabled title="Restaurar último enlace eliminado" aria-label="Restaurar último enlace eliminado">↶</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <button class="btn btn-add" type="button" data-add-call>Agregar convocatoria</button>
            </section>

            <div class="sticky-actions">
                <span class="muted">Los cambios se guardan en la base de datos y se muestran al recargar el detalle público.</span>
                <button class="btn btn-primary" type="submit">Guardar detalle</button>
            </div>
        </form>
    </main>
    @include('admin.partials.content-end', [
        'unsavedFormSelector' => '.admin-content-shell > form',
        'unsavedSavedUrl' => route('admin.mobility-programs.detail.edit', $block),
    ])

    <template id="highlight-template"><article class="item-card" data-highlight-card><div class="item-header"><h3>Nuevo dato</h3><button class="btn btn-remove" type="button" data-remove-item>Quitar</button></div><div class="two-grid"><label>Etiqueta en español<input type="text" name="highlights[__INDEX__][label_es]" value=""></label><label>Etiqueta en inglés<input type="text" name="highlights[__INDEX__][label_en]" value=""></label><label>Valor en español<input type="text" name="highlights[__INDEX__][value_es]" value=""></label><label>Valor en inglés<input type="text" name="highlights[__INDEX__][value_en]" value=""></label></div></article></template>
    <template id="section-template"><article class="item-card" data-section-card><div class="item-header"><h3>Nueva sección</h3><button class="btn btn-remove" type="button" data-remove-item>Quitar</button></div><div class="language-grid"><div class="language-card"><h3>Español</h3><label>Título<input type="text" name="sections[__INDEX__][title_es]" value=""></label><label>Contenido<div class="toolbar"><button class="tool-btn" type="button" data-editor-action="bullet">Viñeta</button><button class="tool-btn" type="button" data-editor-action="paragraph">Párrafo</button></div><textarea class="content-editor" name="sections[__INDEX__][content_es]" data-smart-editor></textarea></label></div><div class="language-card"><h3>Inglés</h3><label>Título<input type="text" name="sections[__INDEX__][title_en]" value=""></label><label>Contenido<div class="toolbar"><button class="tool-btn" type="button" data-editor-action="bullet">Viñeta</button><button class="tool-btn" type="button" data-editor-action="paragraph">Párrafo</button></div><textarea class="content-editor" name="sections[__INDEX__][content_en]" data-smart-editor></textarea></label></div></div></article></template>
    <template id="call-template"><article class="item-card" data-call-card data-call-index="__CALL__"><div class="item-header"><h3>Nueva convocatoria</h3><button class="btn btn-remove" type="button" data-remove-item>Quitar</button></div><input type="hidden" name="calls[__CALL__][id]" value=""><div class="language-grid"><div class="language-card"><h3>Español</h3><div class="field-grid"><label>Título<input type="text" name="calls[__CALL__][title_es]" value=""></label><label>Descripción<textarea name="calls[__CALL__][description_es]"></textarea></label><label>Beneficios<textarea name="calls[__CALL__][benefits_es]"></textarea></label><label>Documentos<textarea name="calls[__CALL__][documents_es]"></textarea></label><label>Plazo<input type="text" name="calls[__CALL__][deadline_es]" value=""></label><label>Nota<textarea name="calls[__CALL__][note_es]"></textarea></label></div></div><div class="language-card"><h3>Inglés</h3><div class="field-grid"><label>Título<input type="text" name="calls[__CALL__][title_en]" value=""></label><label>Descripción<textarea name="calls[__CALL__][description_en]"></textarea></label><label>Beneficios<textarea name="calls[__CALL__][benefits_en]"></textarea></label><label>Documentos<textarea name="calls[__CALL__][documents_en]"></textarea></label><label>Plazo<input type="text" name="calls[__CALL__][deadline_en]" value=""></label><label>Nota<textarea name="calls[__CALL__][note_en]"></textarea></label></div></div></div><div data-links-section><div class="links-heading"><h3>Enlaces y PDFs</h3></div><div class="links-list" data-links-list></div><div class="links-footer"><button class="btn btn-add" type="button" data-add-link>Agregar enlace o PDF</button><button class="btn btn-undo" type="button" data-restore-link disabled title="Restaurar último enlace eliminado" aria-label="Restaurar último enlace eliminado">↶</button></div></div></article></template>
    <template id="link-template"><article class="link-card" data-link-card data-link-index="__LINK__"><div class="link-actions"><button class="btn btn-remove" type="button" data-remove-link>Quitar enlace</button></div><div class="two-grid"><label>Texto en español<input type="text" name="calls[__CALL__][links][__LINK__][label_es]" value=""></label><label>Texto en inglés<input type="text" name="calls[__CALL__][links][__LINK__][label_en]" value=""></label></div><label>URL<input type="text" name="calls[__CALL__][links][__LINK__][href]" value=""></label><input type="hidden" name="calls[__CALL__][links][__LINK__][existing_href]" value=""><input type="hidden" name="calls[__CALL__][links][__LINK__][existing_media_asset_id]" value=""><label>Subir PDF opcional<input type="file" name="calls[__CALL__][links][__LINK__][pdf]" accept="application/pdf"></label></article></template>

    <script>
        const cardHistory = new WeakMap();
        const fieldStartSnapshots = new WeakMap();
        const removedLinkHistory = new WeakMap();
        const removedItemHistory = new WeakMap();
        const undoScopes = new Set();
        const editorSelections = new WeakMap();
        const undoStorageKey = `mobility-detail-undo:${window.location.pathname}`;
        const undoFieldStorageKey = `mobility-detail-undo-fields:${window.location.pathname}`;
        const removedItemStorageKey = `mobility-detail-removed-items:${window.location.pathname}`;

        function editableFields(scope) {
            return Array.from(scope.querySelectorAll('input:not([type="file"]), textarea'));
        }

        function snapshotScope(scope) {
            return editableFields(scope).map((field) => ({
                name: field.name,
                type: field.type,
                value: field.value,
                checked: field.checked,
            }));
        }

        function restoreSnapshot(scope, snapshot) {
            snapshot.forEach((item) => {
                const field = editableFields(scope).find((candidate) => candidate.name === item.name);
                if (!field) return;

                if (field.type === 'checkbox') {
                    field.checked = item.checked;
                    return;
                }

                field.value = item.value;
                field.dispatchEvent(new Event('input', { bubbles: true }));
            });
        }

        function historyFor(scope) {
            if (!cardHistory.has(scope)) cardHistory.set(scope, []);
            return cardHistory.get(scope);
        }

        function undoScopeKey(scope) {
            return editableFields(scope).map((field) => field.name).join('|');
        }

        function persistUndoHistories() {
            const payload = [];

            undoScopes.forEach((scope) => {
                const history = historyFor(scope);
                if (!history.length) return;

                payload.push({
                    key: undoScopeKey(scope),
                    history,
                });
            });

            if (payload.length) {
                sessionStorage.setItem(undoStorageKey, JSON.stringify(payload));
            } else {
                sessionStorage.removeItem(undoStorageKey);
            }
        }

        function loadPersistedFieldHistory() {
            try {
                const stored = sessionStorage.getItem(undoFieldStorageKey);
                const parsed = stored ? JSON.parse(stored) : {};
                return parsed && typeof parsed === 'object' ? parsed : {};
            } catch (error) {
                sessionStorage.removeItem(undoFieldStorageKey);
                return {};
            }
        }

        function savePersistedFieldHistory(fields) {
            const names = Object.keys(fields).filter((name) => Array.isArray(fields[name]) && fields[name].length);

            if (!names.length) {
                sessionStorage.removeItem(undoFieldStorageKey);
                return;
            }

            sessionStorage.setItem(undoFieldStorageKey, JSON.stringify(fields));
        }

        function rememberPersistedFields(snapshot) {
            const fields = loadPersistedFieldHistory();

            snapshot.forEach((item) => {
                if (!item.name) return;
                if (!Array.isArray(fields[item.name])) fields[item.name] = [];

                const serialized = JSON.stringify(item);
                const last = fields[item.name].length ? JSON.stringify(fields[item.name][fields[item.name].length - 1]) : null;

                if (serialized !== last) fields[item.name].push(item);
                if (fields[item.name].length > 20) fields[item.name].shift();
            });

            savePersistedFieldHistory(fields);
        }

        function consumePersistedFieldSnapshot(scope) {
            const fields = loadPersistedFieldHistory();
            let hasSnapshot = false;
            const snapshot = editableFields(scope).map((field) => {
                const history = fields[field.name];
                const previous = Array.isArray(history) ? history[history.length - 1] : null;

                if (previous) {
                    hasSnapshot = true;
                    return previous;
                }

                return {
                    name: field.name,
                    type: field.type,
                    value: field.value,
                    checked: field.checked,
                };
            });

            return hasSnapshot ? snapshot : null;
        }

        function popPersistedFields(snapshot) {
            const fields = loadPersistedFieldHistory();

            snapshot.forEach((item) => {
                if (!item.name || !Array.isArray(fields[item.name])) return;
                fields[item.name].pop();
                if (!fields[item.name].length) delete fields[item.name];
            });

            savePersistedFieldHistory(fields);
        }

        function restoreUndoHistories() {
            const stored = sessionStorage.getItem(undoStorageKey);

            try {
                const payload = stored ? JSON.parse(stored) : [];
                if (!Array.isArray(payload)) return;

                const historiesByKey = new Map(payload.map((item) => [item.key, item.history]));

                undoScopes.forEach((scope) => {
                    const history = historiesByKey.get(undoScopeKey(scope));
                    const fieldSnapshot = consumePersistedFieldSnapshot(scope);
                    const restoredHistory = Array.isArray(history) && history.length
                        ? history.slice(-20)
                        : (fieldSnapshot ? [fieldSnapshot] : []);

                    if (!restoredHistory.length) return;

                    cardHistory.set(scope, restoredHistory);
                    setUndoState(scope);
                });
            } catch (error) {
                sessionStorage.removeItem(undoStorageKey);
            }
        }

        function setUndoState(scope) {
            const button = scope.querySelector(':scope > [data-undo-card], :scope > .flow-card-header [data-undo-card], :scope > .section-heading [data-undo-card], :scope > .item-header [data-undo-card], :scope > .link-actions [data-undo-card]');
            if (button) button.disabled = historyFor(scope).length === 0;
        }

        function pushSnapshot(scope, snapshot = snapshotScope(scope)) {
            const history = historyFor(scope);
            const serialized = JSON.stringify(snapshot);
            const last = history.length ? JSON.stringify(history[history.length - 1]) : null;

            if (serialized !== last) history.push(snapshot);
            if (history.length > 20) history.shift();
            rememberPersistedFields(snapshot);
            persistUndoHistories();
            setUndoState(scope);
        }

        function undoScope(scope) {
            const snapshot = historyFor(scope).pop();
            if (!snapshot) return;

            restoreSnapshot(scope, snapshot);
            popPersistedFields(snapshot);
            editableFields(scope).forEach((field) => fieldStartSnapshots.delete(field));
            persistUndoHistories();
            setUndoState(scope);
        }

        function markFieldStart(field) {
            const scope = field.closest('[data-undo-scope]');
            if (!scope || fieldStartSnapshots.has(field)) return;
            fieldStartSnapshots.set(field, snapshotScope(scope));
        }

        function rememberFieldChange(field) {
            const scope = field.closest('[data-undo-scope]');
            const snapshot = fieldStartSnapshots.get(field);
            if (!scope || !snapshot) return;

            pushSnapshot(scope, snapshot);
            fieldStartSnapshots.delete(field);
        }

        function createUndoButton() {
            const button = document.createElement('button');
            button.className = 'btn btn-undo';
            button.type = 'button';
            button.dataset.undoCard = '';
            button.disabled = true;
            button.title = 'Deshacer último cambio';
            button.setAttribute('aria-label', 'Deshacer último cambio');
            button.textContent = '↶';
            return button;
        }

        function placeUndoButton(scope, button) {
            const removeButton = scope.querySelector(':scope > .item-header [data-remove-item], :scope > .link-actions [data-remove-link]');

            if (removeButton) {
                removeButton.insertAdjacentElement('beforebegin', button);
                return;
            }

            button.classList.add('undo-floating');
            scope.appendChild(button);
        }

        function bindUndoScope(scope) {
            if (scope.dataset.undoBound === '1') return;
            if (!editableFields(scope).length) return;

            scope.dataset.undoScope = '';
            scope.dataset.undoBound = '1';
            undoScopes.add(scope);

            const button = scope.querySelector(':scope > [data-undo-card], :scope > .flow-card-header [data-undo-card], :scope > .section-heading [data-undo-card], :scope > .item-header [data-undo-card], :scope > .link-actions [data-undo-card]') || createUndoButton();
            if (!button.parentElement || button.parentElement === scope && !button.classList.contains('undo-floating')) {
                placeUndoButton(scope, button);
            }
            button.addEventListener('click', () => undoScope(scope));

            editableFields(scope).forEach((field) => {
                field.addEventListener('focusin', () => markFieldStart(field));
                field.addEventListener('input', () => rememberFieldChange(field));
                field.addEventListener('change', () => rememberFieldChange(field));
            });

            setUndoState(scope);
        }

        function bindUndoScopes(root = document) {
            if (root.matches?.('.language-card, .item-card, .link-card, [data-edit-undo-scope]')) bindUndoScope(root);
            root.querySelectorAll('.language-card, .item-card, .link-card, [data-edit-undo-scope]').forEach(bindUndoScope);
        }

        function addFromTemplate(listId, templateId, selector) {
            const list = document.getElementById(listId);
            const index = list.querySelectorAll(selector).length;
            const wrapper = document.createElement('div');
            wrapper.innerHTML = document.getElementById(templateId).innerHTML.replaceAll('__INDEX__', index);
            const item = wrapper.firstElementChild;
            list.appendChild(item);
            bindUndoScopes(item);
            refreshItemList(list);
            return item;
        }

        function linkRemovalHistoryFor(list) {
            if (!removedLinkHistory.has(list)) removedLinkHistory.set(list, []);
            return removedLinkHistory.get(list);
        }

        function setRestoreLinkState(list) {
            const button = list.closest('[data-links-section]')?.querySelector('[data-restore-link]');
            if (button) button.disabled = linkRemovalHistoryFor(list).length === 0;
        }

        function updateLinkIndexes(callCard) {
            const callIndex = callCard.dataset.callIndex;
            callCard.querySelectorAll('[data-link-card]').forEach((linkCard, index) => {
                linkCard.dataset.linkIndex = index;
                linkCard.querySelectorAll('input, textarea').forEach((field) => {
                    field.name = field.name.replace(/calls\[[^\]]+\]\[links\]\[[^\]]+\]/u, `calls[${callIndex}][links][${index}]`);
                });
            });
        }

        function itemSelectorFor(list) {
            if (list.id === 'highlights-list') return '[data-highlight-card]';
            if (list.id === 'sections-list') return '[data-section-card]';
            return '[data-call-card]';
        }

        function listNameFor(list) {
            if (list.id === 'highlights-list') return 'highlights';
            if (list.id === 'sections-list') return 'sections';
            return 'calls';
        }

        function updateItemIndexes(list) {
            const listName = listNameFor(list);
            list.querySelectorAll(itemSelectorFor(list)).forEach((item, index) => {
                if (list.id === 'calls-list') {
                    item.dataset.callIndex = index;
                    item.querySelector('input[name$="[id]"]')?.setAttribute('name', `calls[${index}][id]`);
                    updateLinkIndexes(item);
                }

                item.querySelectorAll('input, textarea').forEach((field) => {
                    field.name = field.name.replace(new RegExp(`${listName}\\[[^\\]]+\\]`, 'u'), `${listName}[${index}]`);
                });
            });
        }

        function updateItemTitles(list) {
            const label = list.id === 'highlights-list'
                ? 'Dato'
                : (list.id === 'sections-list' ? 'Sección' : 'Convocatoria');

            list.querySelectorAll(itemSelectorFor(list)).forEach((item, index) => {
                const heading = item.querySelector(':scope > .item-header h3');
                if (heading) heading.textContent = `${label} ${index + 1}`;
            });
        }

        function restoreItemButtonFor(list) {
            return document.querySelector(`[data-restore-item][data-restore-target="${list.id}"]`);
        }

        function itemRemovalHistoryFor(list) {
            if (!removedItemHistory.has(list)) removedItemHistory.set(list, []);
            return removedItemHistory.get(list);
        }

        function loadPersistedRemovedItems() {
            try {
                const stored = sessionStorage.getItem(removedItemStorageKey);
                const parsed = stored ? JSON.parse(stored) : {};
                return parsed && typeof parsed === 'object' ? parsed : {};
            } catch (error) {
                sessionStorage.removeItem(removedItemStorageKey);
                return {};
            }
        }

        function savePersistedRemovedItems(items) {
            const listIds = Object.keys(items).filter((listId) => Array.isArray(items[listId]) && items[listId].length);

            if (!listIds.length) {
                sessionStorage.removeItem(removedItemStorageKey);
                return;
            }

            sessionStorage.setItem(removedItemStorageKey, JSON.stringify(items));
        }

        function persistRemovedItem(list, snapshot) {
            const items = loadPersistedRemovedItems();
            if (!Array.isArray(items[list.id])) items[list.id] = [];

            items[list.id].push(snapshot);
            if (items[list.id].length > 20) items[list.id].shift();

            savePersistedRemovedItems(items);
        }

        function persistedRemovedItemCount(list) {
            const items = loadPersistedRemovedItems();
            return Array.isArray(items[list.id]) ? items[list.id].length : 0;
        }

        function popPersistedRemovedItem(list) {
            const items = loadPersistedRemovedItems();
            const snapshots = Array.isArray(items[list.id]) ? items[list.id] : [];
            const snapshot = snapshots.pop();

            if (!snapshots.length) {
                delete items[list.id];
            } else {
                items[list.id] = snapshots;
            }

            savePersistedRemovedItems(items);
            return snapshot || null;
        }

        function setRestoreItemState(list) {
            const button = restoreItemButtonFor(list);
            if (button) button.disabled = itemRemovalHistoryFor(list).length === 0 && persistedRemovedItemCount(list) === 0;
        }

        function refreshItemList(list) {
            updateItemIndexes(list);
            updateItemTitles(list);
            setRestoreItemState(list);
        }

        function cleanRemovedItemSnapshot(item) {
            const clone = item.cloneNode(true);
            clone.querySelectorAll('[data-undo-card]').forEach((button) => button.remove());
            clone.querySelectorAll('.language-card, .item-card, .link-card').forEach((scope) => {
                delete scope.dataset.undoBound;
                delete scope.dataset.undoScope;
            });
            delete clone.dataset.undoBound;
            delete clone.dataset.undoScope;
            clone.querySelectorAll('[data-restore-link]').forEach((button) => {
                button.disabled = true;
            });
            clone.querySelectorAll('[data-restore-link-bound]').forEach((section) => {
                delete section.dataset.restoreLinkBound;
            });
            clone.querySelectorAll('[data-links-section]').forEach((section) => {
                delete section.dataset.restoreLinkBound;
            });
            return clone.outerHTML;
        }

        function cleanRemovedLinkSnapshot(linkCard) {
            const clone = linkCard.cloneNode(true);
            clone.querySelectorAll('[data-undo-card]').forEach((button) => button.remove());
            delete clone.dataset.undoBound;
            delete clone.dataset.undoScope;
            return clone.outerHTML;
        }

        function rememberRemovedItem(item) {
            const list = item.closest('.item-list');
            if (!list) return;

            const items = [...list.querySelectorAll(itemSelectorFor(list))];
            const history = itemRemovalHistoryFor(list);
            const snapshot = {
                html: cleanRemovedItemSnapshot(item),
                index: items.indexOf(item),
            };

            history.push(snapshot);

            if (history.length > 20) history.shift();
            persistRemovedItem(list, snapshot);
            setRestoreItemState(list);
        }

        function restoreRemovedItem(button) {
            const list = document.getElementById(button.dataset.restoreTarget);
            const memorySnapshot = itemRemovalHistoryFor(list).pop();
            const snapshot = memorySnapshot || popPersistedRemovedItem(list);
            if (!snapshot) return;

            if (memorySnapshot) popPersistedRemovedItem(list);

            const wrapper = document.createElement('div');
            wrapper.innerHTML = snapshot.html.trim();
            const item = wrapper.firstElementChild;
            const reference = list.querySelectorAll(itemSelectorFor(list))[snapshot.index] || null;

            list.insertBefore(item, reference);
            bindUndoScopes(item);
            if (list.id === 'calls-list') bindRestoreLinkControls(item);
            refreshItemList(list);
            setRestoreItemState(list);
        }

        function bindRestoreItemControls() {
            document.querySelectorAll('[data-restore-item]').forEach((button) => {
                if (button.dataset.restoreItemBound === '1') return;
                button.dataset.restoreItemBound = '1';
                button.addEventListener('click', () => restoreRemovedItem(button));
                setRestoreItemState(document.getElementById(button.dataset.restoreTarget));
            });
        }

        function rememberRemovedLink(linkCard) {
            const list = linkCard.closest('[data-links-list]');
            const cards = [...list.querySelectorAll('[data-link-card]')];
            const history = linkRemovalHistoryFor(list);
            history.push({
                html: cleanRemovedLinkSnapshot(linkCard),
                index: cards.indexOf(linkCard),
            });

            if (history.length > 20) history.shift();
            setRestoreLinkState(list);
        }

        function restoreRemovedLink(button) {
            const section = button.closest('[data-links-section]');
            const list = section.querySelector('[data-links-list]');
            const snapshot = linkRemovalHistoryFor(list).pop();
            if (!snapshot) return;

            const wrapper = document.createElement('div');
            wrapper.innerHTML = snapshot.html.trim();
            const linkCard = wrapper.firstElementChild;
            const reference = list.querySelectorAll('[data-link-card]')[snapshot.index] || null;
            list.insertBefore(linkCard, reference);
            bindUndoScopes(linkCard);
            updateLinkIndexes(button.closest('[data-call-card]'));
            setRestoreLinkState(list);
        }

        function bindRestoreLinkControls(root = document) {
            root.querySelectorAll('[data-links-section]').forEach((section) => {
                if (section.dataset.restoreLinkBound === '1') return;

                section.dataset.restoreLinkBound = '1';
                const button = section.querySelector('[data-restore-link]');
                const list = section.querySelector('[data-links-list]');
                button?.addEventListener('click', () => restoreRemovedLink(button));
                if (list) setRestoreLinkState(list);
            });
        }

        function addLink(card) {
            const list = card.querySelector('[data-links-list]');
            const callIndex = card.dataset.callIndex;
            const linkIndex = list.querySelectorAll('[data-link-card]').length;
            const wrapper = document.createElement('div');
            wrapper.innerHTML = document.getElementById('link-template').innerHTML.replaceAll('__CALL__', callIndex).replaceAll('__LINK__', linkIndex);
            const linkCard = wrapper.firstElementChild;
            list.appendChild(linkCard);
            bindUndoScopes(linkCard);
            updateLinkIndexes(card);
        }

        function selectedLines(textarea) {
            const savedSelection = editorSelections.get(textarea);
            const start = savedSelection?.start ?? textarea.selectionStart;
            const end = savedSelection?.end ?? textarea.selectionEnd;
            const value = textarea.value;
            const lineStart = value.lastIndexOf('\n', Math.max(0, start - 1)) + 1;
            const lineEndSearch = value.indexOf('\n', end);
            const lineEnd = lineEndSearch === -1 ? value.length : lineEndSearch;
            return { cursorStart: start, cursorEnd: end, start: lineStart, end: lineEnd, text: value.slice(lineStart, lineEnd) };
        }

        function rememberEditorSelection(editor) {
            editorSelections.set(editor, {
                start: editor.selectionStart,
                end: editor.selectionEnd,
            });
        }

        function insertAtCursor(editor, text, start, end) {
            const before = editor.value.slice(0, start);
            const after = editor.value.slice(end);
            const prefix = before && !before.endsWith('\n') ? '\n' : '';
            const suffix = after && !after.startsWith('\n') ? '\n' : '';
            const insertion = `${prefix}${text}${suffix}`;
            const nextCursor = before.length + insertion.length;

            editor.value = `${before}${insertion}${after}`;
            editor.focus();
            editor.setSelectionRange(nextCursor, nextCursor);
            rememberEditorSelection(editor);
        }

        function applyEditorAction(button) {
            const editor = button.closest('label').querySelector('[data-smart-editor]');
            const scope = editor.closest('[data-undo-scope]');
            if (scope) pushSnapshot(scope);
            const selection = selectedLines(editor);

            if (selection.cursorStart === selection.cursorEnd) {
                insertAtCursor(
                    editor,
                    button.dataset.editorAction === 'bullet' ? '- Nueva viñeta' : 'Nuevo párrafo',
                    selection.cursorStart,
                    selection.cursorEnd
                );
                return;
            }

            const replacement = button.dataset.editorAction === 'bullet'
                ? selection.text.split('\n').map((line) => {
                    const clean = line.replace(/^\s*[-*•]\s+/u, '').trim();
                    return clean ? `- ${clean}` : '- Nueva viñeta';
                }).join('\n')
                : (selection.text.split('\n').map((line) => line.replace(/^\s*[-*•]\s+/u, '').trim()).filter(Boolean).join('\n\n') || 'Nuevo párrafo');
            editor.value = `${editor.value.slice(0, selection.start)}${replacement}${editor.value.slice(selection.end)}`;
            editor.focus();
            editor.setSelectionRange(selection.start + replacement.length, selection.start + replacement.length);
            rememberEditorSelection(editor);
        }

        document.querySelector('[data-add-highlight]').addEventListener('click', () => addFromTemplate('highlights-list', 'highlight-template', '[data-highlight-card]'));
        document.querySelector('[data-add-section]').addEventListener('click', () => addFromTemplate('sections-list', 'section-template', '[data-section-card]'));
        document.querySelector('[data-add-call]').addEventListener('click', () => {
            const list = document.getElementById('calls-list');
            const index = list.querySelectorAll('[data-call-card]').length;
            const wrapper = document.createElement('div');
            wrapper.innerHTML = document.getElementById('call-template').innerHTML.replaceAll('__CALL__', index);
            const card = wrapper.firstElementChild;
            list.appendChild(card);
            bindUndoScopes(card);
            bindRestoreLinkControls(card);
            refreshItemList(list);
        });

        document.addEventListener('click', (event) => {
            if (event.target.matches('[data-remove-item]')) {
                const item = event.target.closest('.item-card');
                const list = item.closest('.item-list');
                rememberRemovedItem(item);
                item.remove();
                refreshItemList(list);
            }
            if (event.target.matches('[data-add-link]')) addLink(event.target.closest('[data-call-card]'));
            if (event.target.matches('[data-remove-link]')) {
                const linkCard = event.target.closest('[data-link-card]');
                const callCard = event.target.closest('[data-call-card]');
                rememberRemovedLink(linkCard);
                linkCard.remove();
                updateLinkIndexes(callCard);
            }
            if (event.target.matches('[data-editor-action]')) applyEditorAction(event.target);
            if (event.target.matches('[data-prefix-line]')) {
                const textarea = event.target.closest('label').querySelector('textarea');
                const scope = textarea.closest('[data-undo-scope]');
                if (scope) pushSnapshot(scope);
                const lines = textarea.value.split('\n').filter((line) => line.trim().length > 0);
                textarea.value = lines.length ? lines.map((line) => line.trim().match(/^[•*-]/) ? line.trim() : `${event.target.dataset.prefixLine}${line.trim()}`).join('\n') : event.target.dataset.prefixLine;
                textarea.focus();
            }
            if (event.target.matches('[data-clear-prefixes]')) {
                const textarea = event.target.closest('label').querySelector('textarea');
                const scope = textarea.closest('[data-undo-scope]');
                if (scope) pushSnapshot(scope);
                textarea.value = textarea.value.split('\n').map((line) => line.replace(/^[\s•*-]+/, '')).join('\n');
                textarea.focus();
            }
        });

        document.addEventListener('mousedown', (event) => {
            if (event.target.matches('[data-editor-action]')) event.preventDefault();
        });

        document.addEventListener('keyup', (event) => {
            if (event.target.matches('[data-smart-editor]')) rememberEditorSelection(event.target);
        });

        document.addEventListener('input', (event) => {
            if (event.target.matches('[data-smart-editor]')) rememberEditorSelection(event.target);
        });

        document.addEventListener('focusin', (event) => {
            if (event.target.matches('[data-smart-editor]')) rememberEditorSelection(event.target);
        });

        document.addEventListener('mouseup', (event) => {
            if (event.target.matches('[data-smart-editor]')) rememberEditorSelection(event.target);
        });

        document.addEventListener('select', (event) => {
            if (event.target.matches('[data-smart-editor]')) rememberEditorSelection(event.target);
        });

        document.querySelectorAll('.item-list').forEach(refreshItemList);
        bindUndoScopes();
        restoreUndoHistories();
        bindRestoreItemControls();
        bindRestoreLinkControls();
        document.querySelector('form')?.addEventListener('submit', persistUndoHistories);
    </script>
    @include('admin.partials.persistent-undo')
</body>
</html>

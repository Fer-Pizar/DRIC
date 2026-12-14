<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel DRIC - Movilidad y Pasantías</title>
    <style>
        :root { --blue: #164194; --red-dark: #7f0010; --ink: #172033; --muted: #647084; --line: #e5e9f0; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6f9; color: var(--ink); font-family: Arial, sans-serif; }
        .shell { margin: 0 auto; max-width: 1240px; padding: 36px 20px 56px; }
        .topbar, .panel, .language-card, .program-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08); }
        .topbar { align-items: center; display: flex; gap: 18px; justify-content: space-between; margin-bottom: 22px; padding: 24px; }
        .topbar > div:first-child { flex: 1 1 auto; min-width: 0; }
        .topbar > .actions { flex: 0 0 auto; justify-content: flex-end; margin-left: auto; }
        h1, h2, h3 { margin: 0; }
        h1 { font-size: 34px; line-height: 1.1; }
        h2 { color: var(--blue); font-size: 24px; }
        h3 { color: var(--blue); font-size: 18px; }
        .muted { color: var(--muted); line-height: 1.55; margin: 8px 0 0; }
        .actions, .program-actions, .toolbar { display: flex; flex-wrap: wrap; gap: 10px; }
        .program-actions { align-items: center; justify-content: flex-end; }
        .btn { border: 0; border-radius: 10px; cursor: pointer; display: inline-flex; font-weight: 800; justify-content: center; padding: 12px 16px; text-decoration: none; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-secondary { background: #e8edf5; color: var(--ink); }
        .btn-add { background: #2563eb; color: #fff; margin-top: 16px; }
        .btn-remove { background: #fff1f2; color: var(--red-dark); }
        .btn-tool { background: #f8fafc; border: 1px solid var(--line); color: var(--ink); padding: 9px 11px; }
        .btn-undo { align-items: center; background: #eef3fb; color: var(--blue); font-size: 20px; font-weight: 900; line-height: 1; min-width: 40px; padding: 9px 12px; text-shadow: 0 0 0 currentColor, .35px 0 0 currentColor, 0 .35px 0 currentColor; }
        .btn-undo:disabled { cursor: not-allowed; opacity: .42; }
        .btn-undo-inline { min-height: 46px; }
        .undo-floating { position: absolute; right: 12px; top: 12px; z-index: 4; }
        .program-card > .undo-floating { right: -10px; top: -10px; z-index: 6; }
        .alert { border-radius: 14px; margin-bottom: 18px; padding: 14px 16px; }
        .alert-success { background: #e8f8ee; border: 1px solid #bde8c9; color: #176534; }
        .alert-error { background: #fff1f2; border: 1px solid #b91c1c; color: var(--red-dark); font-weight: 800; }
        form, .field-grid, .program-list { display: grid; gap: 16px; }
        .panel { padding: 24px; }
        .panel-header { border-bottom: 1px solid var(--line); margin-bottom: 20px; padding-bottom: 16px; }
        .language-grid, .two-grid { display: grid; gap: 18px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .language-card, .program-card { box-shadow: none; padding: 18px; position: relative; }
        .panel > .language-grid + .program-list { margin-top: 18px; }
        .program-card {
            border: 2px solid rgba(22, 65, 148, .72);
            border-left: 7px solid var(--blue);
            box-shadow: 0 18px 42px rgba(22, 65, 148, .10);
            display: grid;
            gap: 16px;
        }
        .program-header { align-items: center; display: flex; gap: 12px; justify-content: space-between; }
        label { display: grid; gap: 7px; font-size: 13px; font-weight: 800; }
        input, textarea { border: 1px solid #cfd6e3; border-radius: 12px; color: var(--ink); font: inherit; font-weight: 500; padding: 12px 13px; width: 100%; }
        textarea { line-height: 1.55; min-height: 104px; resize: vertical; }
        textarea.conditions { min-height: 150px; }
        .hint { color: var(--muted); font-size: 12px; font-weight: 500; line-height: 1.45; }
        .field-error { color: var(--red-dark); font-size: 12px; font-weight: 800; line-height: 1.45; }
        .search-panel {
            align-items: center;
            background:
                linear-gradient(135deg, rgba(22, 65, 148, .08), rgba(37, 99, 235, .05)),
                #fff;
            border: 1px solid rgba(22, 65, 148, .14);
            border-radius: 16px;
            display: grid;
            gap: 12px;
            grid-template-columns: minmax(0, 1fr) auto;
            margin: 18px 0;
            padding: 14px;
        }
        .search-field {
            align-items: center;
            background: rgba(255, 255, 255, .88);
            border: 1px solid #cfd6e3;
            border-radius: 13px;
            display: flex;
            gap: 10px;
            padding: 0 13px;
        }
        .search-icon { color: var(--blue); flex: 0 0 auto; font-size: 18px; font-weight: 900; }
        .search-field input { background: transparent; border: 0; box-shadow: none; flex: 1; min-height: 46px; padding: 0; }
        .search-field input:focus { outline: none; }
        .btn-clear { background: #eef3fb; color: var(--blue); white-space: nowrap; }
        .list-status { color: var(--muted); font-size: 13px; font-weight: 700; margin: -4px 0 14px; }
        .search-empty { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 14px; color: #9a3412; display: none; font-size: 13px; font-weight: 800; line-height: 1.5; margin: -4px 0 14px; padding: 14px 16px; }
        .sticky-actions { align-items: center; background: rgba(255,255,255,.94); border: 1px solid var(--line); border-radius: 16px; bottom: 18px; box-shadow: 0 18px 45px rgba(15,23,42,.12); display: flex; justify-content: space-between; padding: 14px; position: sticky; z-index: 30; }
        @media (max-width: 900px) { .topbar, .sticky-actions, .program-header { align-items: stretch; flex-direction: column; } .language-grid, .two-grid, .search-panel { grid-template-columns: 1fr; } }
    </style>
    @include('admin.partials.content-styles')
</head>
<body class="admin-content-view">
    @include('admin.partials.content-start', ['workspaceTitle' => 'Movilidad y Pasantías'])
    <main class="shell admin-content-shell" id="dashboard-content" tabindex="-1">
        <header class="topbar">
            <div>
                <h1>Movilidad y Pasantías</h1>
                <p class="muted">Administra solo contenido: textos, condiciones y enlaces de las tarjetas. El diseño público no se modifica.</p>
            </div>
            <div class="actions">
                @if ($hubPage)
                    <a class="btn btn-secondary" href="{{ route('admin.pages.scholarship-hub.edit', $hubPage) }}">Volver a Becas y Movilidad</a>
                @endif
                <a class="btn btn-secondary" href="{{ route('admin.pages.index') }}">Volver a páginas</a>
            </div>
        </header>

        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-error">Revisa los campos marcados. Cada error aparece debajo del campo que necesita corrección.</div> @endif

        <form method="POST" action="{{ route('admin.pages.mobility-pasantias.update', $page) }}">
            @csrf
            @method('PUT')

            <section class="panel">
                <div class="panel-header">
                    <h2>Portada</h2>
                    <p class="muted">Estos textos aparecen en la cabecera principal de Movilidad y Pasantías.</p>
                </div>

                <div class="language-grid">
                    @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                        <div class="language-card">
                            <h3>{{ $label }}</h3>
                            <div class="field-grid">
                                <label>Título del menú<input type="text" name="{{ $locale }}[menu_title]" value="{{ old($locale.'.menu_title', $content[$locale]['menu_title']) }}">@error($locale.'.menu_title')<span class="field-error">{{ $message }}</span>@enderror</label>
                                <label>Etiqueta superior<input type="text" name="{{ $locale }}[eyebrow]" value="{{ old($locale.'.eyebrow', $content[$locale]['eyebrow']) }}">@error($locale.'.eyebrow')<span class="field-error">{{ $message }}</span>@enderror</label>
                                <label>Título principal<input type="text" name="{{ $locale }}[title]" value="{{ old($locale.'.title', $content[$locale]['title']) }}">@error($locale.'.title')<span class="field-error">{{ $message }}</span>@enderror</label>
                                <label>Descripción principal<textarea name="{{ $locale }}[intro]">{{ old($locale.'.intro', $content[$locale]['intro']) }}</textarea>@error($locale.'.intro')<span class="field-error">{{ $message }}</span>@enderror</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            @foreach ($tracks as $groupKey => $track)
                @php
                    $sectionTitleField = $groupKey === 'students' ? 'students_title' : 'staff_title';
                    $sectionIntroField = $groupKey === 'students' ? 'students_intro' : 'staff_intro';
                @endphp

                <section class="panel">
                    <div class="panel-header">
                        <h2>{{ $track['title'] }}</h2>
                        <p class="muted">Primero edita el encabezado de esta sección y debajo sus tarjetas, tal como aparece en la página pública.</p>
                    </div>

                    <div class="language-grid">
                        @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                            <div class="language-card">
                                <h3>{{ $label }}</h3>
                                <div class="field-grid">
                                    <label>Título de sección<input type="text" name="{{ $locale }}[{{ $sectionTitleField }}]" value="{{ old($locale.'.'.$sectionTitleField, $content[$locale][$sectionTitleField]) }}">@error($locale.'.'.$sectionTitleField)<span class="field-error">{{ $message }}</span>@enderror</label>
                                    <label>Texto de sección<textarea name="{{ $locale }}[{{ $sectionIntroField }}]">{{ old($locale.'.'.$sectionIntroField, $content[$locale][$sectionIntroField]) }}</textarea>@error($locale.'.'.$sectionIntroField)<span class="field-error">{{ $message }}</span>@enderror</label>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="search-panel" role="search">
                        <label class="search-field" for="{{ $groupKey }}-search">
                            <span class="search-icon" aria-hidden="true">⌕</span>
                            <input id="{{ $groupKey }}-search" type="search" data-program-search="{{ $groupKey }}" placeholder="Buscar en {{ strtolower($track['title']) }} por título, etiqueta, descripción, condiciones o URL">
                        </label>
                        <button class="btn btn-clear" type="button" data-clear-program-search="{{ $groupKey }}">Limpiar búsqueda</button>
                    </div>
                    <p class="search-empty" id="{{ $groupKey }}-empty">No se encontraron programas con esa búsqueda.</p>
                    <p class="list-status" id="{{ $groupKey }}-status"></p>

                    <div class="program-list" id="{{ $groupKey }}-list">
                        @foreach (old($groupKey, $programs[$groupKey]) as $index => $program)
                            <article class="program-card" data-program-card>
                                <div class="program-header">
                                    <h3>Programa {{ $index + 1 }}</h3>
                                    <div class="program-actions">
                                        @if (! empty($program['id']))
                                            <a class="btn btn-primary" href="{{ route('admin.mobility-programs.detail.edit', $program['id']) }}">Editar contenido</a>
                                        @else
                                            <span class="hint">Guarda el programa para editar su contenido.</span>
                                        @endif
                                        <button class="btn btn-remove" type="button" data-remove-program>Quitar</button>
                                    </div>
                                </div>
                                <input type="hidden" name="{{ $groupKey }}[{{ $index }}][id]" value="{{ $program['id'] ?? '' }}">
                                <label>
                                    URL de destino
                                    <input type="text" name="{{ $groupKey }}[{{ $index }}][url]" value="{{ $program['url'] ?? '' }}">
                                    <span class="hint">Puedes usar una ruta interna como /becas-movilidad/movilidad-pasantias/programa o una URL completa.</span>
                                    @error($groupKey.'.'.$index.'.url')<span class="field-error">{{ $message }}</span>@enderror
                                </label>

                                <div class="language-grid">
                                    @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                                        <div class="language-card">
                                            <h3>{{ $label }}</h3>
                                            <div class="field-grid">
                                                <label>Título<input type="text" name="{{ $groupKey }}[{{ $index }}][title_{{ $locale }}]" value="{{ $program['title_'.$locale] ?? '' }}">@error($groupKey.'.'.$index.'.title_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                                <label>Etiqueta<input type="text" name="{{ $groupKey }}[{{ $index }}][tag_{{ $locale }}]" value="{{ $program['tag_'.$locale] ?? '' }}">@error($groupKey.'.'.$index.'.tag_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                                <label>Descripción<textarea name="{{ $groupKey }}[{{ $index }}][summary_{{ $locale }}]">{{ $program['summary_'.$locale] ?? '' }}</textarea>@error($groupKey.'.'.$index.'.summary_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                                <label>
                                                    Condiciones
                                                    <div class="toolbar" aria-label="Herramientas de condiciones">
                                                        <button class="btn btn-tool" type="button" data-prefix-line="• ">Viñeta</button>
                                                        <button class="btn btn-tool" type="button" data-clear-prefixes>Limpiar viñetas</button>
                                                    </div>
                                                    <textarea class="conditions" name="{{ $groupKey }}[{{ $index }}][conditions_{{ $locale }}]">{{ $program['conditions_'.$locale] ?? '' }}</textarea>
                                                    <span class="hint">Escribe una condición por línea. Las viñetas se verán con el diseño original de la tarjeta.</span>
                                                    @error($groupKey.'.'.$index.'.conditions_'.$locale)<span class="field-error">{{ $message }}</span>@enderror
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <button class="btn btn-add" type="button" data-add-program="{{ $groupKey }}">{{ $track['button'] }}</button>
                </section>
            @endforeach

            <div class="sticky-actions">
                <span class="muted">Los cambios se guardan en la base de datos y se muestran al recargar Movilidad y Pasantías.</span>
                <button class="btn btn-primary" type="submit">Guardar contenido</button>
            </div>
        </form>

        <template id="program-template">
            <article class="program-card" data-program-card>
                <div class="program-header">
                    <h3>Nuevo programa</h3>
                    <div class="program-actions">
                        <span class="hint">Guarda el programa para editar su contenido.</span>
                        <button class="btn btn-remove" type="button" data-remove-program>Quitar</button>
                    </div>
                </div>
                <input type="hidden" name="__GROUP__[__INDEX__][id]" value="">
                <label>
                    URL de destino
                    <input type="text" name="__GROUP__[__INDEX__][url]" value="">
                    <span class="hint">Puedes usar una ruta interna o una URL completa.</span>
                </label>
                <div class="language-grid">
                    <div class="language-card">
                        <h3>Español</h3>
                        <div class="field-grid">
                            <label>Título<input type="text" name="__GROUP__[__INDEX__][title_es]" value=""></label>
                            <label>Etiqueta<input type="text" name="__GROUP__[__INDEX__][tag_es]" value=""></label>
                            <label>Descripción<textarea name="__GROUP__[__INDEX__][summary_es]"></textarea></label>
                            <label>Condiciones<div class="toolbar"><button class="btn btn-tool" type="button" data-prefix-line="• ">Viñeta</button><button class="btn btn-tool" type="button" data-clear-prefixes>Limpiar viñetas</button></div><textarea class="conditions" name="__GROUP__[__INDEX__][conditions_es]"></textarea><span class="hint">Una condición por línea.</span></label>
                        </div>
                    </div>
                    <div class="language-card">
                        <h3>Inglés</h3>
                        <div class="field-grid">
                            <label>Título<input type="text" name="__GROUP__[__INDEX__][title_en]" value=""></label>
                            <label>Etiqueta<input type="text" name="__GROUP__[__INDEX__][tag_en]" value=""></label>
                            <label>Descripción<textarea name="__GROUP__[__INDEX__][summary_en]"></textarea></label>
                            <label>Condiciones<div class="toolbar"><button class="btn btn-tool" type="button" data-prefix-line="• ">Viñeta</button><button class="btn btn-tool" type="button" data-clear-prefixes>Limpiar viñetas</button></div><textarea class="conditions" name="__GROUP__[__INDEX__][conditions_en]"></textarea><span class="hint">Una condición por línea.</span></label>
                        </div>
                    </div>
                </div>
            </article>
        </template>
    </main>
    @include('admin.partials.content-end', [
        'unsavedFormSelector' => '.admin-content-shell > form',
        'unsavedSavedUrl' => route('admin.pages.mobility-pasantias.edit', $page),
    ])

    <script>
        const template = document.getElementById('program-template').innerHTML;
        const cardHistory = new WeakMap();
        const fieldStartSnapshots = new WeakMap();

        function editableFields(scope) {
            return Array.from(scope.querySelectorAll('input, textarea'));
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
            });
        }

        function historyFor(scope) {
            if (!cardHistory.has(scope)) cardHistory.set(scope, []);
            return cardHistory.get(scope);
        }

        function undoButtonFor(scope) {
            if (scope.matches('.program-card')) {
                return scope.querySelector(':scope > .program-header [data-undo-card]');
            }

            return scope.querySelector(':scope > [data-undo-card]');
        }

        function setUndoState(scope) {
            const button = undoButtonFor(scope);
            if (button) button.disabled = historyFor(scope).length === 0;
        }

        function pushSnapshot(scope, snapshot = snapshotScope(scope)) {
            const history = historyFor(scope);
            const serialized = JSON.stringify(snapshot);
            const last = history.length ? JSON.stringify(history[history.length - 1]) : null;
            if (serialized !== last) history.push(snapshot);
            if (history.length > 20) history.shift();
            setUndoState(scope);
        }

        function undoScope(scope) {
            const snapshot = historyFor(scope).pop();
            if (!snapshot) return;
            restoreSnapshot(scope, snapshot);
            editableFields(scope).forEach((field) => fieldStartSnapshots.delete(field));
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

        function bindUndoScope(scope) {
            if (scope.dataset.undoBound === '1') return;
            scope.dataset.undoScope = '';
            scope.dataset.undoBound = '1';

            const button = document.createElement('button');
            button.className = scope.matches('.program-card')
                ? 'btn btn-undo btn-undo-inline'
                : 'btn btn-undo undo-floating';
            button.type = 'button';
            button.dataset.undoCard = '';
            button.disabled = true;
            button.title = 'Deshacer último cambio';
            button.setAttribute('aria-label', 'Deshacer último cambio');
            button.textContent = '↶';
            const actions = scope.matches('.program-card')
                ? scope.querySelector(':scope > .program-header .program-actions')
                : null;
            const removeButton = actions?.querySelector('[data-remove-program]');

            if (actions) {
                actions.insertBefore(button, removeButton || null);
            } else {
                scope.appendChild(button);
            }

            button.addEventListener('click', () => undoScope(scope));
            editableFields(scope).forEach((field) => {
                field.addEventListener('focusin', () => markFieldStart(field));
                field.addEventListener('input', () => {
                    rememberFieldChange(field);
                    refreshContainingList(field);
                });
                field.addEventListener('change', () => {
                    rememberFieldChange(field);
                    refreshContainingList(field);
                });
            });
        }

        function bindUndoScopes(root = document) {
            if (root.matches?.('.language-card, .program-card')) bindUndoScope(root);
            root.querySelectorAll('.language-card, .program-card').forEach(bindUndoScope);
        }

        function normalizeSearchText(value) {
            return value
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLocaleLowerCase();
        }

        function programSearchText(card) {
            return editableFields(card).map((field) => field.value).join(' ');
        }

        function filteredPrograms(group) {
            const list = document.getElementById(`${group}-list`);
            const query = normalizeSearchText(document.querySelector(`[data-program-search="${group}"]`)?.value.trim() || '');
            const cards = [...list.querySelectorAll('[data-program-card]')];

            if (!query) return cards;

            return cards.filter((card) => normalizeSearchText(programSearchText(card)).includes(query));
        }

        function refreshProgramFilter(group) {
            const list = document.getElementById(`${group}-list`);
            if (!list) return;

            const cards = [...list.querySelectorAll('[data-program-card]')];
            const matches = new Set(filteredPrograms(group));
            const status = document.getElementById(`${group}-status`);
            const empty = document.getElementById(`${group}-empty`);
            const hasQuery = Boolean(document.querySelector(`[data-program-search="${group}"]`)?.value.trim());

            cards.forEach((card) => {
                card.style.display = matches.has(card) ? '' : 'none';
            });

            if (status) {
                status.textContent = cards.length
                    ? `${matches.size} coincidencias de ${cards.length} programas. Los programas ocultos siguen guardándose al enviar el formulario.`
                    : '';
            }

            if (empty) {
                empty.style.display = hasQuery && cards.length && matches.size === 0 ? 'block' : 'none';
            }
        }

        function refreshContainingList(field) {
            const list = field.closest('.program-list');
            if (!list?.id) return;

            refreshProgramFilter(list.id.replace(/-list$/, ''));
        }

        document.querySelectorAll('[data-add-program]').forEach((button) => {
            button.addEventListener('click', () => {
                const group = button.dataset.addProgram;
                const list = document.getElementById(`${group}-list`);
                const index = list.querySelectorAll('[data-program-card]').length;
                const wrapper = document.createElement('div');
                wrapper.innerHTML = template.replaceAll('__GROUP__', group).replaceAll('__INDEX__', index);
                const card = wrapper.firstElementChild;
                list.appendChild(card);
                bindUndoScopes(card);
                const search = document.querySelector(`[data-program-search="${group}"]`);
                if (search) search.value = '';
                refreshProgramFilter(group);
            });
        });

        document.addEventListener('click', (event) => {
            if (event.target.matches('[data-remove-program]')) {
                const card = event.target.closest('[data-program-card]');
                const list = card.closest('.program-list');
                card.remove();
                if (list?.id) refreshProgramFilter(list.id.replace(/-list$/, ''));
            }

            if (event.target.matches('[data-prefix-line]')) {
                const textarea = event.target.closest('label').querySelector('textarea');
                const lines = textarea.value.split('\n').filter((line) => line.trim().length > 0);
                textarea.value = lines.length ? lines.map((line) => line.trim().match(/^[•*-]/) ? line.trim() : `${event.target.dataset.prefixLine}${line.trim()}`).join('\n') : event.target.dataset.prefixLine;
                textarea.focus();
                refreshContainingList(textarea);
            }

            if (event.target.matches('[data-clear-prefixes]')) {
                const textarea = event.target.closest('label').querySelector('textarea');
                textarea.value = textarea.value.split('\n').map((line) => line.replace(/^[\s•*-]+/, '')).join('\n');
                textarea.focus();
                refreshContainingList(textarea);
            }
        });

        document.querySelectorAll('[data-program-search]').forEach((field) => {
            field.addEventListener('input', () => refreshProgramFilter(field.dataset.programSearch));
        });

        document.querySelectorAll('[data-clear-program-search]').forEach((button) => {
            button.addEventListener('click', () => {
                const group = button.dataset.clearProgramSearch;
                const search = document.querySelector(`[data-program-search="${group}"]`);
                if (!search) return;

                search.value = '';
                refreshProgramFilter(group);
                search.focus();
            });
        });

        bindUndoScopes();
        document.querySelectorAll('[data-program-search]').forEach((field) => refreshProgramFilter(field.dataset.programSearch));
    </script>
    @include('admin.partials.persistent-undo')
</body>
</html>

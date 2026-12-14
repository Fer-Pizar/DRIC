<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel DRIC - Premios y convocatorias</title>
    <style>
        :root { --blue: #164194; --red-dark: #7f0010; --ink: #172033; --muted: #647084; --line: #e5e9f0; --soft: #f8fafc; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6f9; color: var(--ink); font-family: Arial, sans-serif; }
        .shell { margin: 0 auto; max-width: 1240px; padding: 36px 20px 56px; }
        .topbar, .panel, .language-card, .item-card, .link-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08); }
        .topbar { align-items: center; display: flex; gap: 18px; justify-content: space-between; margin-bottom: 22px; padding: 24px; }
        .topbar > div:first-child { flex: 1 1 auto; min-width: 0; }
        .topbar > .actions { flex: 0 0 auto; justify-content: flex-end; margin-left: auto; }
        h1, h2, h3 { margin: 0; }
        h1 { font-size: 34px; line-height: 1.1; }
        h2 { color: var(--blue); font-size: 24px; }
        h3 { color: var(--blue); font-size: 18px; }
        .muted { color: var(--muted); line-height: 1.55; margin: 8px 0 0; }
        .actions, .item-actions, .link-actions, .toolbar { align-items: center; display: flex; flex-wrap: wrap; gap: 10px; }
        .item-actions, .link-actions { justify-content: flex-end; }
        .btn { border: 0; border-radius: 10px; cursor: pointer; display: inline-flex; font-weight: 800; justify-content: center; padding: 12px 16px; text-decoration: none; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-secondary { background: #e8edf5; color: var(--ink); }
        .btn-add { background: #2563eb; color: #fff; margin-top: 14px; }
        .btn-remove { background: #fff1f2; color: var(--red-dark); }
        .btn-tool { background: #f8fafc; border: 1px solid #d7deea; color: var(--ink); font-size: 12px; padding: 8px 10px; }
        .btn-undo { align-items: center; background: #eef3fb; color: var(--blue); font-size: 20px; font-weight: 900; line-height: 1; min-width: 40px; padding: 9px 12px; text-shadow: 0 0 0 currentColor, .35px 0 0 currentColor, 0 .35px 0 currentColor; }
        .btn-undo:disabled { cursor: not-allowed; opacity: .42; }
        .undo-floating { position: absolute; right: 12px; top: 12px; z-index: 4; }
        .item-card > .undo-floating, .link-card > .undo-floating { right: -10px; top: -10px; z-index: 6; }
        .alert { border-radius: 14px; margin-bottom: 18px; padding: 14px 16px; }
        .alert-success { background: #e8f8ee; border: 1px solid #bde8c9; color: #176534; }
        .alert-error { background: #fff1f2; border: 1px solid #b91c1c; color: var(--red-dark); font-weight: 800; }
        form, .field-grid, .item-list, .links-list { display: grid; gap: 16px; }
        .panel { padding: 24px; }
        .panel-header { border-bottom: 1px solid var(--line); margin-bottom: 20px; padding-bottom: 16px; }
        .language-grid, .two-grid { display: grid; gap: 18px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .language-card, .item-card, .link-card { box-shadow: none; padding: 18px; position: relative; }
        .item-card { display: grid; gap: 16px; }
        .link-card { background: var(--soft); display: grid; gap: 12px; }
        .item-header { align-items: center; display: flex; gap: 12px; justify-content: space-between; }
        label { display: grid; gap: 7px; font-size: 13px; font-weight: 800; }
        input, textarea { border: 1px solid #cfd6e3; border-radius: 12px; color: var(--ink); font: inherit; font-weight: 500; padding: 12px 13px; width: 100%; }
        textarea { line-height: 1.55; min-height: 110px; resize: vertical; }
        .list-field { min-height: 150px; }
        .hint { color: var(--muted); font-size: 12px; font-weight: 500; line-height: 1.45; }
        .field-error { color: var(--red-dark); font-size: 12px; font-weight: 800; line-height: 1.45; }
        .sticky-actions { align-items: center; background: rgba(255,255,255,.94); border: 1px solid var(--line); border-radius: 16px; bottom: 18px; box-shadow: 0 18px 45px rgba(15,23,42,.12); display: flex; justify-content: space-between; padding: 14px; position: sticky; z-index: 30; }
        @media (max-width: 900px) { .topbar, .sticky-actions, .item-header { align-items: stretch; flex-direction: column; } .language-grid, .two-grid { grid-template-columns: 1fr; } .item-actions, .link-actions { justify-content: flex-start; } }
    </style>
    @include('admin.partials.content-styles')
</head>
<body class="admin-content-view">
    @include('admin.partials.content-start', ['workspaceTitle' => 'Premios, eventos, cursos y concursos'])
    <main class="shell admin-content-shell" id="dashboard-content" tabindex="-1">
        <header class="topbar">
            <div>
                <h1>Premios, eventos, cursos y concursos</h1>
                <p class="muted">Edita únicamente el contenido público. El diseño, colores, íconos y distribución se mantienen desde el sistema.</p>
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

        <form method="POST" action="{{ route('admin.pages.awards-opportunities.update', $page) }}">
            @csrf
            @method('PUT')
            @php
                $formOpportunities = collect(old('opportunities', $opportunities))->values();
                $featuredOpportunities = $formOpportunities->slice(0, 3);
                $archivedOpportunities = $formOpportunities->slice(3);
            @endphp

            <section class="panel">
                <div class="panel-header">
                    <h2>Encabezado</h2>
                    <p class="muted">Estos textos aparecen en la parte superior de la página pública.</p>
                </div>
                <div class="language-grid">
                    @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                        <div class="language-card">
                            <h3>{{ $label }}</h3>
                            <div class="field-grid">
                                <label>Etiqueta superior<input type="text" name="{{ $locale }}[eyebrow]" value="{{ old($locale.'.eyebrow', $content[$locale]['eyebrow']) }}">@error($locale.'.eyebrow')<span class="field-error">{{ $message }}</span>@enderror</label>
                                <label>Título principal<input type="text" name="{{ $locale }}[title]" value="{{ old($locale.'.title', $content[$locale]['title']) }}">@error($locale.'.title')<span class="field-error">{{ $message }}</span>@enderror</label>
                                <label>Descripción principal<textarea name="{{ $locale }}[intro]">{{ old($locale.'.intro', $content[$locale]['intro']) }}</textarea>@error($locale.'.intro')<span class="field-error">{{ $message }}</span>@enderror</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            @foreach ([
                'featured' => [
                    'title' => 'Oportunidades destacadas',
                    'description' => 'Estas son las primeras tres tarjetas que se muestran destacadas en la vista pública.',
                    'items' => $featuredOpportunities,
                    'button' => 'Agregar oportunidad destacada',
                ],
                'archive' => [
                    'title' => 'Archivo y convocatorias difundidas',
                    'description' => 'Estas tarjetas aparecen después de las destacadas, como archivo de convocatorias difundidas.',
                    'items' => $archivedOpportunities,
                    'button' => 'Agregar convocatoria al archivo',
                ],
            ] as $groupKey => $group)
                <section class="panel">
                    <div class="panel-header">
                        <h2>{{ $group['title'] }}</h2>
                        <p class="muted">{{ $group['description'] }} Las listas se escriben con una línea por elemento; el sistema conserva las viñetas del diseño público.</p>
                    </div>
                    <div class="item-list" data-opportunities-list="{{ $groupKey }}">
                    @foreach ($group['items'] as $index => $item)
                        <article class="item-card" data-opportunity-card>
                            <div class="item-header">
                                <h3>Oportunidad</h3>
                                <div class="item-actions">
                                    <button class="btn btn-remove" type="button" data-remove-item>Quitar</button>
                                </div>
                            </div>
                            <input type="hidden" name="opportunities[0][id]" value="{{ $item['id'] ?? '' }}">

                            <div class="language-grid">
                                @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                                    <div class="language-card">
                                        <h3>{{ $label }}</h3>
                                        <div class="field-grid">
                                            <label>Título<input type="text" name="opportunities[0][title_{{ $locale }}]" value="{{ $item['title_'.$locale] ?? '' }}">@error('opportunities.'.$index.'.title_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Categoría<input type="text" name="opportunities[0][category_{{ $locale }}]" value="{{ $item['category_'.$locale] ?? '' }}">@error('opportunities.'.$index.'.category_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Dirigido a<textarea name="opportunities[0][audience_{{ $locale }}]">{{ $item['audience_'.$locale] ?? '' }}</textarea>@error('opportunities.'.$index.'.audience_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Resumen<textarea name="opportunities[0][summary_{{ $locale }}]">{{ $item['summary_'.$locale] ?? '' }}</textarea>@error('opportunities.'.$index.'.summary_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Fechas<input type="text" name="opportunities[0][dates_{{ $locale }}]" value="{{ $item['dates_'.$locale] ?? '' }}">@error('opportunities.'.$index.'.dates_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Plazo<input type="text" name="opportunities[0][deadline_{{ $locale }}]" value="{{ $item['deadline_'.$locale] ?? '' }}">@error('opportunities.'.$index.'.deadline_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Lugar<input type="text" name="opportunities[0][location_{{ $locale }}]" value="{{ $item['location_'.$locale] ?? '' }}">@error('opportunities.'.$index.'.location_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Modalidad<input type="text" name="opportunities[0][format_{{ $locale }}]" value="{{ $item['format_'.$locale] ?? '' }}">@error('opportunities.'.$index.'.format_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Información clave<textarea class="list-field" name="opportunities[0][details_{{ $locale }}]">{{ $item['details_'.$locale] ?? '' }}</textarea><span class="hint">Una línea por viñeta.</span>@error('opportunities.'.$index.'.details_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Beneficios<textarea class="list-field" name="opportunities[0][benefits_{{ $locale }}]">{{ $item['benefits_'.$locale] ?? '' }}</textarea><span class="hint">Una línea por viñeta.</span>@error('opportunities.'.$index.'.benefits_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Requisitos<textarea class="list-field" name="opportunities[0][requirements_{{ $locale }}]">{{ $item['requirements_'.$locale] ?? '' }}</textarea><span class="hint">Una línea por viñeta.</span>@error('opportunities.'.$index.'.requirements_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                            <label>Documentos<textarea class="list-field" name="opportunities[0][documents_{{ $locale }}]">{{ $item['documents_'.$locale] ?? '' }}</textarea><span class="hint">Una línea por documento.</span>@error('opportunities.'.$index.'.documents_'.$locale)<span class="field-error">{{ $message }}</span>@enderror</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <label>Contacto<input type="text" name="opportunities[0][contact]" value="{{ $item['contact'] ?? '' }}">@error('opportunities.'.$index.'.contact')<span class="field-error">{{ $message }}</span>@enderror</label>

                            <div>
                                <h3>Enlaces</h3>
                                <div class="links-list" data-links-list>
                                    @foreach (($item['links'] ?? []) as $linkIndex => $link)
                                        <article class="link-card" data-link-card>
                                            <div class="link-actions"><button class="btn btn-remove" type="button" data-remove-link>Quitar enlace</button></div>
                                            <div class="two-grid">
                                                <label>Texto en español<input type="text" name="opportunities[0][links][{{ $linkIndex }}][label_es]" value="{{ $link['label_es'] ?? '' }}">@error('opportunities.'.$index.'.links.'.$linkIndex.'.label_es')<span class="field-error">{{ $message }}</span>@enderror</label>
                                                <label>Texto en inglés<input type="text" name="opportunities[0][links][{{ $linkIndex }}][label_en]" value="{{ $link['label_en'] ?? '' }}">@error('opportunities.'.$index.'.links.'.$linkIndex.'.label_en')<span class="field-error">{{ $message }}</span>@enderror</label>
                                            </div>
                                            <label>URL<input type="text" name="opportunities[0][links][{{ $linkIndex }}][href]" value="{{ $link['href'] ?? '' }}">@error('opportunities.'.$index.'.links.'.$linkIndex.'.href')<span class="field-error">{{ $message }}</span>@enderror</label>
                                        </article>
                                    @endforeach
                                </div>
                                <div class="item-actions">
                                    <button class="btn btn-add" type="button" data-add-link>Agregar enlace</button>
                                    <button class="btn btn-undo" type="button" data-restore-link disabled title="Restaurar último enlace quitado" aria-label="Restaurar último enlace quitado">↶</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                    </div>
                    <div class="item-actions">
                        <button class="btn btn-add" type="button" data-add-opportunity="{{ $groupKey }}">{{ $group['button'] }}</button>
                        <button class="btn btn-undo" type="button" data-restore-opportunity="{{ $groupKey }}" disabled title="Restaurar última oportunidad quitada" aria-label="Restaurar última oportunidad quitada">↶</button>
                    </div>
                </section>
            @endforeach

            <div class="sticky-actions">
                <span class="muted">Los cambios se guardan en PostgreSQL y se muestran al recargar la página pública.</span>
                <button class="btn btn-primary" type="submit">Guardar contenido</button>
            </div>
        </form>
    </main>
    @include('admin.partials.content-end', [
        'unsavedFormSelector' => '.admin-content-shell > form',
        'unsavedSavedUrl' => route('admin.pages.awards-opportunities.edit', $page),
    ])

    <template id="opportunity-template">
        <article class="item-card" data-opportunity-card>
            <div class="item-header"><h3>Nueva oportunidad</h3><div class="item-actions"><button class="btn btn-remove" type="button" data-remove-item>Quitar</button></div></div>
            <input type="hidden" name="opportunities[__INDEX__][id]" value="">
            <div class="language-grid">
                <div class="language-card"><h3>Español</h3><div class="field-grid">
                    <label>Título<input type="text" name="opportunities[__INDEX__][title_es]" value=""></label>
                    <label>Categoría<input type="text" name="opportunities[__INDEX__][category_es]" value=""></label>
                    <label>Dirigido a<textarea name="opportunities[__INDEX__][audience_es]"></textarea></label>
                    <label>Resumen<textarea name="opportunities[__INDEX__][summary_es]"></textarea></label>
                    <label>Fechas<input type="text" name="opportunities[__INDEX__][dates_es]" value=""></label>
                    <label>Plazo<input type="text" name="opportunities[__INDEX__][deadline_es]" value=""></label>
                    <label>Lugar<input type="text" name="opportunities[__INDEX__][location_es]" value=""></label>
                    <label>Modalidad<input type="text" name="opportunities[__INDEX__][format_es]" value=""></label>
                    <label>Información clave<textarea class="list-field" name="opportunities[__INDEX__][details_es]"></textarea><span class="hint">Una línea por viñeta.</span></label>
                    <label>Beneficios<textarea class="list-field" name="opportunities[__INDEX__][benefits_es]"></textarea><span class="hint">Una línea por viñeta.</span></label>
                    <label>Requisitos<textarea class="list-field" name="opportunities[__INDEX__][requirements_es]"></textarea><span class="hint">Una línea por viñeta.</span></label>
                    <label>Documentos<textarea class="list-field" name="opportunities[__INDEX__][documents_es]"></textarea><span class="hint">Una línea por documento.</span></label>
                </div></div>
                <div class="language-card"><h3>Inglés</h3><div class="field-grid">
                    <label>Título<input type="text" name="opportunities[__INDEX__][title_en]" value=""></label>
                    <label>Categoría<input type="text" name="opportunities[__INDEX__][category_en]" value=""></label>
                    <label>Dirigido a<textarea name="opportunities[__INDEX__][audience_en]"></textarea></label>
                    <label>Resumen<textarea name="opportunities[__INDEX__][summary_en]"></textarea></label>
                    <label>Fechas<input type="text" name="opportunities[__INDEX__][dates_en]" value=""></label>
                    <label>Plazo<input type="text" name="opportunities[__INDEX__][deadline_en]" value=""></label>
                    <label>Lugar<input type="text" name="opportunities[__INDEX__][location_en]" value=""></label>
                    <label>Modalidad<input type="text" name="opportunities[__INDEX__][format_en]" value=""></label>
                    <label>Información clave<textarea class="list-field" name="opportunities[__INDEX__][details_en]"></textarea><span class="hint">Una línea por viñeta.</span></label>
                    <label>Beneficios<textarea class="list-field" name="opportunities[__INDEX__][benefits_en]"></textarea><span class="hint">Una línea por viñeta.</span></label>
                    <label>Requisitos<textarea class="list-field" name="opportunities[__INDEX__][requirements_en]"></textarea><span class="hint">Una línea por viñeta.</span></label>
                    <label>Documentos<textarea class="list-field" name="opportunities[__INDEX__][documents_en]"></textarea><span class="hint">Una línea por documento.</span></label>
                </div></div>
            </div>
            <label>Contacto<input type="text" name="opportunities[__INDEX__][contact]" value=""></label>
            <div><h3>Enlaces</h3><div class="links-list" data-links-list></div><div class="item-actions"><button class="btn btn-add" type="button" data-add-link>Agregar enlace</button><button class="btn btn-undo" type="button" data-restore-link disabled title="Restaurar último enlace quitado" aria-label="Restaurar último enlace quitado">↶</button></div></div>
        </article>
    </template>

    <template id="link-template">
        <article class="link-card" data-link-card>
            <div class="link-actions"><button class="btn btn-remove" type="button" data-remove-link>Quitar enlace</button></div>
            <div class="two-grid">
                <label>Texto en español<input type="text" name="opportunities[__OPPORTUNITY__][links][__LINK__][label_es]" value=""></label>
                <label>Texto en inglés<input type="text" name="opportunities[__OPPORTUNITY__][links][__LINK__][label_en]" value=""></label>
            </div>
            <label>URL<input type="text" name="opportunities[__OPPORTUNITY__][links][__LINK__][href]" value=""></label>
        </article>
    </template>

    <script>
        const cardHistory = new WeakMap();
        const fieldStartSnapshots = new WeakMap();
        const removedOpportunityHistory = new WeakMap();
        const removedLinkHistory = new WeakMap();
        const fieldUndoStorageKey = `admin-field-undo:${window.location.pathname}`;
        const removedOpportunityStorageKey = `awards-opportunities-removed-opportunities:${window.location.pathname}`;
        const removedLinkStorageKey = `awards-opportunities-removed-links:${window.location.pathname}`;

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

        function readFieldHistories() {
            try {
                const stored = sessionStorage.getItem(fieldUndoStorageKey);
                const parsed = stored ? JSON.parse(stored) : {};
                return parsed && typeof parsed === 'object' ? parsed : {};
            } catch (error) {
                sessionStorage.removeItem(fieldUndoStorageKey);
                return {};
            }
        }

        function persistentScopeKey(scope) {
            return snapshotScope(scope)
                .filter((item) => item.name)
                .map((item) => item.name)
                .join('|');
        }

        function hasPersistentUndo(scope) {
            const key = persistentScopeKey(scope);
            const histories = readFieldHistories();
            return Boolean(key && Array.isArray(histories[key]) && histories[key].length);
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

        function setUndoState(scope) {
            const button = scope.querySelector('[data-undo-card]');
            if (button) button.disabled = historyFor(scope).length === 0 && !hasPersistentUndo(scope);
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
            const actions = scope.matches('.link-card')
                ? scope.querySelector(':scope > .link-actions')
                : scope.querySelector(':scope > .item-header .item-actions');

            button.className = actions ? 'btn btn-undo' : 'btn btn-undo undo-floating';
            button.type = 'button';
            button.dataset.undoCard = '';
            button.disabled = true;
            button.title = 'Deshacer último cambio';
            button.setAttribute('aria-label', 'Deshacer último cambio');
            button.textContent = '↶';
            (actions || scope).appendChild(button);

            button.addEventListener('click', () => undoScope(scope));
            editableFields(scope).forEach((field) => {
                field.addEventListener('focusin', () => markFieldStart(field));
                field.addEventListener('input', () => rememberFieldChange(field));
                field.addEventListener('change', () => rememberFieldChange(field));
            });

            setUndoState(scope);
        }

        function bindUndoScopes(root = document) {
            if (root.matches?.('.language-card, .item-card, .link-card')) bindUndoScope(root);
            root.querySelectorAll('.language-card, .item-card, .link-card').forEach(bindUndoScope);
        }

        function readStoredSnapshots(key) {
            try {
                const stored = sessionStorage.getItem(key);
                const parsed = stored ? JSON.parse(stored) : {};
                return parsed && typeof parsed === 'object' ? parsed : {};
            } catch (error) {
                sessionStorage.removeItem(key);
                return {};
            }
        }

        function writeStoredSnapshots(key, value) {
            const keys = Object.keys(value).filter((itemKey) => Array.isArray(value[itemKey]) && value[itemKey].length);

            if (!keys.length) {
                sessionStorage.removeItem(key);
                return;
            }

            sessionStorage.setItem(key, JSON.stringify(value));
        }

        function popStoredSnapshot(storageKey, itemKey) {
            const stored = readStoredSnapshots(storageKey);
            const snapshots = Array.isArray(stored[itemKey]) ? stored[itemKey] : [];
            const snapshot = snapshots.pop() || null;

            if (!snapshots.length) {
                delete stored[itemKey];
            } else {
                stored[itemKey] = snapshots;
            }

            writeStoredSnapshots(storageKey, stored);
            return snapshot;
        }

        function cleanRemovedSnapshot(card) {
            const clone = card.cloneNode(true);
            clone.querySelectorAll('[data-undo-card]').forEach((button) => button.remove());
            clone.querySelectorAll('.language-card, .item-card, .link-card').forEach((scope) => {
                delete scope.dataset.undoBound;
                delete scope.dataset.undoScope;
            });
            delete clone.dataset.undoBound;
            delete clone.dataset.undoScope;
            return clone.outerHTML;
        }

        function opportunityGroupForList(list) {
            return list?.dataset.opportunitiesList || 'archive';
        }

        function opportunityKey(card) {
            const id = card.querySelector('input[name$="[id]"]')?.value.trim();
            const title = card.querySelector('input[name$="[title_es]"]')?.value.trim();
            return id ? `id:${id}` : (title ? `title:${title}` : `index:${Array.from(document.querySelectorAll('[data-opportunity-card]')).indexOf(card)}`);
        }

        function opportunityHistoryFor(list) {
            if (!removedOpportunityHistory.has(list)) removedOpportunityHistory.set(list, []);
            return removedOpportunityHistory.get(list);
        }

        function linkHistoryFor(card) {
            if (!removedLinkHistory.has(card)) removedLinkHistory.set(card, []);
            return removedLinkHistory.get(card);
        }

        function setRestoreOpportunityState(group) {
            const list = document.querySelector(`[data-opportunities-list="${group}"]`);
            const button = document.querySelector(`[data-restore-opportunity="${group}"]`);
            const stored = readStoredSnapshots(removedOpportunityStorageKey);
            const hasStored = Array.isArray(stored[group]) && stored[group].length > 0;

            if (button) button.disabled = !list || (opportunityHistoryFor(list).length === 0 && !hasStored);
        }

        function setRestoreLinkState(card) {
            const button = card.querySelector('[data-restore-link]');
            const stored = readStoredSnapshots(removedLinkStorageKey);
            const key = opportunityKey(card);
            const hasStored = Array.isArray(stored[key]) && stored[key].length > 0;

            if (button) button.disabled = linkHistoryFor(card).length === 0 && !hasStored;
        }

        function setAllRestoreStates() {
            document.querySelectorAll('[data-opportunities-list]').forEach((list) => {
                setRestoreOpportunityState(opportunityGroupForList(list));
            });
            document.querySelectorAll('[data-opportunity-card]').forEach(setRestoreLinkState);
        }

        function reindexOpportunity(card, index) {
            card.querySelectorAll('[name]').forEach((field) => {
                field.name = field.name.replace(/opportunities\[\d+\]/, `opportunities[${index}]`);
            });
        }

        function reindexAll() {
            const sectionCounts = { featured: 0, archive: 0 };
            document.querySelectorAll('[data-opportunity-card]').forEach((card, index) => {
                reindexOpportunity(card, index);
                const section = card.closest('[data-opportunities-list]')?.dataset.opportunitiesList;
                sectionCounts[section] = (sectionCounts[section] || 0) + 1;
                card.querySelector('h3').textContent = `${section === 'featured' ? 'Destacada' : 'Archivo'} ${sectionCounts[section]}`;
            });
        }

        function rememberRemovedOpportunity(card) {
            const list = card.closest('[data-opportunities-list]');
            if (!list) return;

            const group = opportunityGroupForList(list);
            const cards = Array.from(list.querySelectorAll('[data-opportunity-card]'));
            const snapshot = {
                html: cleanRemovedSnapshot(card),
                index: cards.indexOf(card),
            };
            const history = opportunityHistoryFor(list);
            const stored = readStoredSnapshots(removedOpportunityStorageKey);

            history.push(snapshot);
            if (history.length > 20) history.shift();
            if (!Array.isArray(stored[group])) stored[group] = [];
            stored[group].push(snapshot);
            if (stored[group].length > 20) stored[group].shift();
            writeStoredSnapshots(removedOpportunityStorageKey, stored);
            setRestoreOpportunityState(group);
        }

        function restoreOpportunity(group) {
            const list = document.querySelector(`[data-opportunities-list="${group}"]`);
            if (!list) return;

            const memorySnapshot = opportunityHistoryFor(list).pop();
            const snapshot = memorySnapshot || popStoredSnapshot(removedOpportunityStorageKey, group);
            if (!snapshot) return;
            if (memorySnapshot) popStoredSnapshot(removedOpportunityStorageKey, group);

            const wrapper = document.createElement('div');
            wrapper.innerHTML = snapshot.html.trim();
            const card = wrapper.firstElementChild;
            const reference = list.querySelectorAll('[data-opportunity-card]')[snapshot.index] || null;
            list.insertBefore(card, reference);
            bindUndoScopes(card);
            reindexAll();
            setAllRestoreStates();
        }

        function rememberRemovedLink(linkCard) {
            const card = linkCard.closest('[data-opportunity-card]');
            const list = card.querySelector('[data-links-list]');
            const links = Array.from(list.querySelectorAll('[data-link-card]'));
            const key = opportunityKey(card);
            const snapshot = {
                html: cleanRemovedSnapshot(linkCard),
                index: links.indexOf(linkCard),
            };
            const history = linkHistoryFor(card);
            const stored = readStoredSnapshots(removedLinkStorageKey);

            history.push(snapshot);
            if (history.length > 20) history.shift();
            if (!Array.isArray(stored[key])) stored[key] = [];
            stored[key].push(snapshot);
            if (stored[key].length > 20) stored[key].shift();
            writeStoredSnapshots(removedLinkStorageKey, stored);
            setRestoreLinkState(card);
        }

        function restoreLink(card) {
            const key = opportunityKey(card);
            const memorySnapshot = linkHistoryFor(card).pop();
            const snapshot = memorySnapshot || popStoredSnapshot(removedLinkStorageKey, key);
            if (!snapshot) return;
            if (memorySnapshot) popStoredSnapshot(removedLinkStorageKey, key);

            const list = card.querySelector('[data-links-list]');
            const wrapper = document.createElement('div');
            wrapper.innerHTML = snapshot.html.trim();
            const linkCard = wrapper.firstElementChild;
            const reference = list.querySelectorAll('[data-link-card]')[snapshot.index] || null;
            list.insertBefore(linkCard, reference);
            bindUndoScopes(linkCard);
            reindexLinks(card);
            setRestoreLinkState(card);
        }

        function addOpportunity(group) {
            const list = document.querySelector(`[data-opportunities-list="${group}"]`);
            const index = document.querySelectorAll('[data-opportunity-card]').length;
            const wrapper = document.createElement('div');
            wrapper.innerHTML = document.getElementById('opportunity-template').innerHTML.replaceAll('__INDEX__', index);
            const card = wrapper.firstElementChild;
            list.appendChild(card);
            bindUndoScopes(card);
            reindexAll();
            setAllRestoreStates();
        }

        function addLink(card) {
            reindexLinks(card);
            const opportunityIndex = Array.from(document.querySelectorAll('[data-opportunity-card]')).indexOf(card);
            const list = card.querySelector('[data-links-list]');
            const linkIndex = list.querySelectorAll('[data-link-card]').length;
            const wrapper = document.createElement('div');
            wrapper.innerHTML = document.getElementById('link-template').innerHTML.replaceAll('__OPPORTUNITY__', opportunityIndex).replaceAll('__LINK__', linkIndex);
            const linkCard = wrapper.firstElementChild;
            list.appendChild(linkCard);
            bindUndoScopes(linkCard);
            setRestoreLinkState(card);
        }

        function reindexLinks(card) {
            const opportunityIndex = Array.from(document.querySelectorAll('[data-opportunity-card]')).indexOf(card);
            card.querySelectorAll('[data-link-card]').forEach((linkCard, linkIndex) => {
                linkCard.querySelectorAll('[name]').forEach((field) => {
                    field.name = field.name.replace(/opportunities\[\d+\]\[links\]\[\d+\]/, `opportunities[${opportunityIndex}][links][${linkIndex}]`);
                });
            });
        }

        reindexAll();
        bindUndoScopes();
        setAllRestoreStates();
        document.querySelectorAll('[data-add-opportunity]').forEach((button) => {
            button.addEventListener('click', () => addOpportunity(button.dataset.addOpportunity));
        });
        document.addEventListener('click', (event) => {
            if (event.target.matches('[data-remove-item]')) {
                const card = event.target.closest('[data-opportunity-card]');
                rememberRemovedOpportunity(card);
                card.remove();
                reindexAll();
                setAllRestoreStates();
            }
            if (event.target.matches('[data-add-link]')) addLink(event.target.closest('[data-opportunity-card]'));
            if (event.target.matches('[data-remove-link]')) {
                const card = event.target.closest('[data-opportunity-card]');
                const linkCard = event.target.closest('[data-link-card]');
                rememberRemovedLink(linkCard);
                linkCard.remove();
                reindexLinks(card);
                setRestoreLinkState(card);
            }
            if (event.target.matches('[data-restore-opportunity]')) {
                restoreOpportunity(event.target.dataset.restoreOpportunity);
            }
            if (event.target.matches('[data-restore-link]')) {
                restoreLink(event.target.closest('[data-opportunity-card]'));
            }
        });
    </script>
    @include('admin.partials.persistent-undo')
</body>
</html>

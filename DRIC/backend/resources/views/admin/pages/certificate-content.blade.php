<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel DRIC - Verificar Certificados</title>
    <style>
        :root { --blue: #164194; --red-dark: #7f0010; --ink: #172033; --muted: #647084; --line: #e5e9f0; --soft: #f5f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6f9; color: var(--ink); font-family: Arial, sans-serif; }
        .shell { margin: 0 auto; max-width: 1180px; padding: 36px 20px 56px; }
        .topbar, .panel, .language-card, .certificate-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08); }
        .topbar { align-items: center; display: flex; gap: 18px; justify-content: space-between; margin-bottom: 22px; padding: 24px; }
        h1, h2, h3 { margin: 0; }
        h1 { font-size: 34px; line-height: 1.1; }
        h2 { color: var(--blue); font-size: 24px; }
        h3 { color: var(--blue); font-size: 18px; }
        .muted { color: var(--muted); line-height: 1.55; margin: 8px 0 0; }
        .actions, .row-actions, .code-row { display: flex; flex-wrap: wrap; gap: 10px; }
        .btn { border: 0; border-radius: 10px; cursor: pointer; display: inline-flex; font-weight: 800; justify-content: center; padding: 12px 16px; text-decoration: none; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-secondary { background: #e8edf5; color: var(--ink); }
        .btn-add { background: #2563eb; color: #fff; }
        .btn-generate { background: #0f766e; color: #fff; }
        .btn-remove { background: #fff1f2; color: var(--red-dark); }
        .btn-undo { align-items: center; background: #eef3fb; color: var(--blue); font-size: 22px; font-weight: 900; line-height: 1; min-width: 44px; text-shadow: 0 0 0 currentColor, .35px 0 0 currentColor, 0 .35px 0 currentColor; }
        .btn-undo:disabled { cursor: not-allowed; opacity: .42; }
        .alert { border-radius: 14px; margin-bottom: 18px; padding: 14px 16px; }
        .alert-success { background: #e8f8ee; border: 1px solid #bde8c9; color: #176534; }
        .alert-error { background: #fff1f2; border: 1px solid #b91c1c; color: var(--red-dark); font-weight: 800; }
        form, .field-grid, .certificates-list { display: grid; gap: 16px; }
        .panel { padding: 24px; }
        .panel-header { border-bottom: 1px solid var(--line); margin-bottom: 20px; padding-bottom: 16px; }
        .panel-header.with-actions { align-items: flex-start; display: flex; gap: 16px; justify-content: space-between; }
        .language-grid, .certificate-grid { display: grid; gap: 18px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .language-card, .certificate-card { box-shadow: none; padding: 18px; }
        .certificate-card { display: grid; gap: 16px; }
        .certificate-header { align-items: center; display: flex; gap: 12px; justify-content: space-between; }
        label { display: grid; gap: 7px; font-size: 13px; font-weight: 800; }
        input, textarea { border: 1px solid #cfd6e3; border-radius: 12px; color: var(--ink); font: inherit; font-weight: 500; padding: 12px 13px; width: 100%; }
        textarea { line-height: 1.55; min-height: 104px; resize: vertical; }
        .code-row { align-items: end; display: grid; grid-template-columns: minmax(0, 1fr) auto; }
        .code-input { font-weight: 900; letter-spacing: 0.16em; text-transform: uppercase; }
        .checkline { align-items: center; display: flex; gap: 10px; font-size: 13px; font-weight: 800; }
        .checkline input { height: 17px; width: 17px; }
        .hint { color: var(--muted); font-size: 12px; font-weight: 500; line-height: 1.45; }
        .field-error { color: var(--red-dark); font-size: 12px; font-weight: 800; line-height: 1.45; }
        .undo-placeholder { align-items: center; background: #fff; border: 1px dashed #b8c2d2; border-radius: 18px; color: var(--muted); display: flex; gap: 12px; justify-content: space-between; padding: 18px; }
        .sticky-actions { align-items: center; background: rgba(255,255,255,.94); border: 1px solid var(--line); border-radius: 16px; bottom: 18px; box-shadow: 0 18px 45px rgba(15,23,42,.12); display: flex; justify-content: space-between; padding: 14px; position: sticky; z-index: 30; }
        @media (max-width: 820px) { .topbar, .sticky-actions, .certificate-header, .panel-header.with-actions { align-items: stretch; flex-direction: column; } .language-grid, .certificate-grid, .code-row { grid-template-columns: 1fr; } }
    </style>
    @include('admin.partials.content-styles')
</head>
<body class="admin-content-view">
    @include('admin.partials.content-start', ['workspaceTitle' => 'Verificar Certificados'])
    <main class="shell admin-content-shell" id="dashboard-content" tabindex="-1">
        <header class="topbar">
            <div>
                <h1>Verificar Certificados</h1>
                <p class="muted">Edita y administra certificados nuevos.</p>
            </div>
            <div class="actions">
                <a class="btn btn-secondary" href="{{ route('admin.pages.index') }}">Volver a páginas</a>
                <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Panel</a>
            </div>
        </header>

        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-error">Revisa los campos marcados. Cada error aparece debajo del campo que necesita corrección.</div> @endif

        <form method="POST" action="{{ route('admin.pages.certificates.update', $page) }}">
            @csrf
            @method('PUT')

            <section class="panel">
                <div class="panel-header">
                    <h2>Texto editable de la página</h2>
                    <p class="muted">Solo estos tres textos se modifican en la vista pública. El formulario de verificación y el diseño no se editan.</p>
                </div>

                <div class="language-grid">
                    @foreach (['es' => 'Español', 'en' => 'Inglés'] as $locale => $label)
                        <div class="language-card" data-undo-scope>
                            <div class="certificate-header">
                                <h3>{{ $label }}</h3>
                                <button class="btn btn-undo" type="button" data-undo-card disabled title="Deshacer último cambio" aria-label="Deshacer último cambio">↶</button>
                            </div>
                            <div class="field-grid">
                                <label>
                                    Texto superior
                                    <input type="text" name="{{ $locale }}[eyebrow]" value="{{ old($locale.'.eyebrow', $content[$locale]['eyebrow']) }}">
                                    @error($locale.'.eyebrow')<span class="field-error">{{ $message }}</span>@enderror
                                </label>

                                <label>
                                    Título
                                    <input type="text" name="{{ $locale }}[title]" value="{{ old($locale.'.title', $content[$locale]['title']) }}">
                                    @error($locale.'.title')<span class="field-error">{{ $message }}</span>@enderror
                                </label>

                                <label>
                                    Descripción
                                    <textarea name="{{ $locale }}[description]">{{ old($locale.'.description', $content[$locale]['description']) }}</textarea>
                                    @error($locale.'.description')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="panel">
                <div class="panel-header with-actions">
                    <div>
                        <h2>Certificados administrables</h2>
                        <p class="muted">Cada persona necesita un código único de siete caracteres, nombre, fecha de emisión y descripción bilingüe. Quitar una fila conserva el registro guardado. Para revocar un certificado, desmarca Activo y guarda.</p>
                    </div>
                    <button class="btn btn-undo" type="button" id="restore-certificate" disabled title="Restaurar última persona quitada" aria-label="Restaurar última persona quitada">↶</button>
                </div>

                <div class="certificates-list" id="certificates-list">
                    @forelse (old('certificates', $certificates) as $index => $certificate)
                        <article class="certificate-card" data-certificate-card data-undo-scope>
                            <div class="certificate-header">
                                <div>
                                    <h3>Persona {{ $index + 1 }}</h3>
                                    <p class="muted">Registro administrable para verificación pública.</p>
                                </div>
                                <div class="row-actions">
                                    <label class="checkline">
                                        <input type="checkbox" name="certificates[{{ $index }}][is_active]" value="1" @checked((bool) ($certificate['is_active'] ?? true))>
                                        Activo
                                    </label>
                                    <button class="btn btn-undo" type="button" data-undo-card disabled title="Deshacer último cambio" aria-label="Deshacer último cambio">↶</button>
                                    <button class="btn btn-remove" type="button" data-remove-certificate>Quitar</button>
                                </div>
                            </div>

                            <input type="hidden" name="certificates[{{ $index }}][revision]" value="{{ $certificate['revision'] ?? '' }}">
                            <input type="hidden" name="certificates[{{ $index }}][id]" value="{{ $certificate['id'] ?? '' }}">

                            <div class="code-row">
                                <label>
                                    Código único
                                    <input class="code-input" type="text" name="certificates[{{ $index }}][code]" value="{{ $certificate['code'] ?? '' }}" maxlength="7" pattern="[A-Z0-9]{7}" data-code-input>
                                    @error('certificates.'.$index.'.code')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                                <button class="btn btn-generate" type="button" data-generate-code>Generar código</button>
                            </div>

                            <div class="certificate-grid">
                                <label>
                                    Nombre completo
                                    <input type="text" name="certificates[{{ $index }}][full_name]" value="{{ $certificate['full_name'] ?? '' }}">
                                    @error('certificates.'.$index.'.full_name')<span class="field-error">{{ $message }}</span>@enderror
                                </label>

                                <label>
                                    Fecha de emisión
                                    <input type="date" lang="es-BO" name="certificates[{{ $index }}][issue_date]" value="{{ $certificate['issue_date'] ?? '' }}">
                                    <span class="hint">Fecha de emisión en Bolivia. Se mostrará al público como día/mes/año, sin conversión horaria.</span>
                                    @error('certificates.'.$index.'.issue_date')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                            </div>

                            <div class="certificate-grid">
                                <label>
                                    Tipo de certificado en español
                                    <input type="text" name="certificates[{{ $index }}][certificate_type]" value="{{ $certificate['certificate_type'] ?? '' }}" placeholder="Certificado DRIC">
                                    <span class="hint">Este texto se guarda en certificate_type.</span>
                                    @error('certificates.'.$index.'.certificate_type')<span class="field-error">{{ $message }}</span>@enderror
                                </label>

                                <label>
                                    Tipo de certificado en inglés
                                    <input type="text" name="certificates[{{ $index }}][certificate_type_en]" value="{{ $certificate['certificate_type_en'] ?? '' }}" placeholder="DRIC Certificate">
                                    <span class="hint">Si se deja vacío, se usará el tipo en español.</span>
                                    @error('certificates.'.$index.'.certificate_type_en')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                            </div>

                            <div class="certificate-grid">
                                <label>
                                    Descripción en español
                                    <textarea name="certificates[{{ $index }}][description_es]">{{ $certificate['description_es'] ?? '' }}</textarea>
                                    @error('certificates.'.$index.'.description_es')<span class="field-error">{{ $message }}</span>@enderror
                                </label>

                                <label>
                                    Descripción en inglés
                                    <textarea name="certificates[{{ $index }}][description_en]">{{ $certificate['description_en'] ?? '' }}</textarea>
                                    <span class="hint">Si se deja vacío, se usará la descripción en español.</span>
                                    @error('certificates.'.$index.'.description_en')<span class="field-error">{{ $message }}</span>@enderror
                                </label>
                            </div>
                        </article>
                    @empty
                    @endforelse
                </div>

                <button class="btn btn-add" type="button" id="add-certificate">Agregar persona</button>
            </section>

            <div class="sticky-actions">
                <span class="muted">Los cambios se guardan en la base de datos y se ven al verificar el código.</span>
                <button class="btn btn-primary" type="submit">Guardar contenido</button>
            </div>
        </form>

        <template id="certificate-template">
            <article class="certificate-card" data-certificate-card data-undo-scope>
                <div class="certificate-header">
                    <div>
                        <h3>Nueva persona</h3>
                        <p class="muted">Registro administrable para verificación pública.</p>
                    </div>
                    <div class="row-actions">
                        <label class="checkline">
                            <input type="checkbox" name="__NAME__[is_active]" value="1" checked>
                            Activo
                        </label>
                        <button class="btn btn-undo" type="button" data-undo-card disabled title="Deshacer último cambio" aria-label="Deshacer último cambio">↶</button>
                        <button class="btn btn-remove" type="button" data-remove-certificate>Quitar</button>
                    </div>
                </div>
                <input type="hidden" name="__NAME__[id]" value="">
                <div class="code-row">
                    <label>
                        Código único
                        <input class="code-input" type="text" name="__NAME__[code]" maxlength="7" pattern="[A-Z0-9]{7}" data-code-input>
                    </label>
                    <button class="btn btn-generate" type="button" data-generate-code>Generar código</button>
                </div>
                <div class="certificate-grid">
                    <label>
                        Nombre completo
                        <input type="text" name="__NAME__[full_name]">
                    </label>
                    <label>
                        Fecha de emisión
                        <input type="date" lang="es-BO" name="__NAME__[issue_date]">
                        <span class="hint">Fecha de emisión en Bolivia. Se mostrará al público como día/mes/año, sin conversión horaria.</span>
                    </label>
                </div>
                <div class="certificate-grid">
                    <label>
                        Tipo de certificado en español
                        <input type="text" name="__NAME__[certificate_type]" placeholder="Certificado DRIC">
                        <span class="hint">Este texto se guarda en certificate_type.</span>
                    </label>
                    <label>
                        Tipo de certificado en inglés
                        <input type="text" name="__NAME__[certificate_type_en]" placeholder="DRIC Certificate">
                        <span class="hint">Si se deja vacío, se usará el tipo en español.</span>
                    </label>
                </div>
                <div class="certificate-grid">
                    <label>
                        Descripción en español
                        <textarea name="__NAME__[description_es]"></textarea>
                    </label>
                    <label>
                        Descripción en inglés
                        <textarea name="__NAME__[description_en]"></textarea>
                        <span class="hint">Si se deja vacío, se usará la descripción en español.</span>
                    </label>
                </div>
            </article>
        </template>
    </main>
    @include('admin.partials.content-end', [
        'unsavedFormSelector' => '.admin-content-shell > form',
        'unsavedSavedUrl' => route('admin.pages.certificates.edit', $page),
    ])

    <script>
        const list = document.getElementById("certificates-list");
        const template = document.getElementById("certificate-template");
        const addButton = document.getElementById("add-certificate");
        let nextIndex = {{ count(old('certificates', $certificates)) }};
        const cardHistory = new WeakMap();
        const fieldStartSnapshots = new WeakMap();
        const removedCertificates = [];
        const restoreCertificateButton = document.getElementById("restore-certificate");

        function editableFields(card) {
            return Array.from(card.querySelectorAll("input, textarea"));
        }

        function snapshotCard(card) {
            return editableFields(card).map((field) => ({
                name: field.name,
                type: field.type,
                value: field.value,
                checked: field.checked,
            }));
        }

        function restoreSnapshot(card, snapshot) {
            snapshot.forEach((item) => {
                const field = editableFields(card).find((candidate) => candidate.name === item.name);
                if (!field) return;

                if (field.type === "checkbox") {
                    field.checked = item.checked;
                    return;
                }

                field.value = item.value;
            });
        }

        function historyFor(card) {
            if (!cardHistory.has(card)) {
                cardHistory.set(card, []);
            }

            return cardHistory.get(card);
        }

        function setUndoState(card) {
            const undoButton = card.querySelector("[data-undo-card]");
            if (!undoButton) return;

            undoButton.disabled = historyFor(card).length === 0;
        }

        function pushSnapshot(card, snapshot = snapshotCard(card)) {
            const history = historyFor(card);
            const serialized = JSON.stringify(snapshot);
            const last = history.length ? JSON.stringify(history[history.length - 1]) : null;

            if (serialized !== last) {
                history.push(snapshot);
            }

            if (history.length > 20) {
                history.shift();
            }

            setUndoState(card);
        }

        function undoCard(card) {
            const history = historyFor(card);
            const snapshot = history.pop();

            if (!snapshot) return;

            restoreSnapshot(card, snapshot);
            editableFields(card).forEach((field) => fieldStartSnapshots.delete(field));
            setUndoState(card);
        }

        function markFieldStart(field) {
            const scope = field.closest("[data-undo-scope]");
            if (!scope || fieldStartSnapshots.has(field)) return;

            fieldStartSnapshots.set(field, snapshotCard(scope));
        }

        function rememberFieldChange(field) {
            const scope = field.closest("[data-undo-scope]");
            const snapshot = fieldStartSnapshots.get(field);

            if (!scope || !snapshot) return;

            pushSnapshot(scope, snapshot);
            fieldStartSnapshots.delete(field);
        }

        function removeCardWithUndo(card) {
            const placeholder = document.createElement("div");
            placeholder.className = "undo-placeholder";
            placeholder.innerHTML = `
                <span>Fila quitada de este formulario. Si ya estaba guardada, se conserva. Para revocarla, desmarca Activo y guarda.</span>
                <button class="btn btn-undo" type="button">↶ Deshacer</button>
            `;

            editableFields(card).forEach((field) => {
                field.disabled = true;
            });

            card.hidden = true;
            card.after(placeholder);
            removedCertificates.push({ card, placeholder });
            setRestoreCertificateState();

            placeholder.querySelector("button").addEventListener("click", () => restoreRemovedCertificate(card, placeholder));
        }

        function setRestoreCertificateState() {
            restoreCertificateButton.disabled = removedCertificates.length === 0;
        }

        function restoreRemovedCertificate(card, placeholder) {
            const index = removedCertificates.findIndex((entry) => entry.card === card);
            if (index >= 0) {
                removedCertificates.splice(index, 1);
            }

            placeholder?.remove();
            card.hidden = false;
            editableFields(card).forEach((field) => {
                field.disabled = false;
            });
            setRestoreCertificateState();
        }

        function bindUndoScope(scope) {
            setUndoState(scope);
            scope.querySelector("[data-undo-card]").addEventListener("click", () => undoCard(scope));
            editableFields(scope).forEach((field) => {
                if (field.type === "hidden") return;

                field.addEventListener("focusin", () => markFieldStart(field));
                field.addEventListener("input", () => rememberFieldChange(field));
                field.addEventListener("change", () => rememberFieldChange(field));
            });
        }

        function bindCard(card) {
            bindUndoScope(card);
            card.querySelector("[data-remove-certificate]").addEventListener("click", () => removeCardWithUndo(card));
            card.querySelector("[data-code-input]").addEventListener("input", (event) => {
                event.target.value = event.target.value.toUpperCase().replace(/[^A-Z0-9]/g, "").slice(0, 7);
            });
            card.querySelector("[data-generate-code]").addEventListener("click", async () => {
                const input = card.querySelector("[data-code-input]");
                const button = card.querySelector("[data-generate-code]");
                pushSnapshot(card);
                button.disabled = true;
                button.textContent = "Generando...";

                try {
                    const response = await fetch("{{ route('admin.certificates.generate-code') }}", {
                        headers: { Accept: "application/json" },
                    });
                    const result = await response.json();
                    input.value = result.code;
                } finally {
                    button.disabled = false;
                    button.textContent = "Generar código";
                }
            });
        }

        document.querySelectorAll("[data-undo-scope]:not([data-certificate-card])").forEach(bindUndoScope);
        document.querySelectorAll("[data-certificate-card]").forEach(bindCard);
        setRestoreCertificateState();

        restoreCertificateButton.addEventListener("click", () => {
            const latest = removedCertificates.pop();
            if (!latest) return;

            latest.placeholder?.remove();
            latest.card.hidden = false;
            editableFields(latest.card).forEach((field) => {
                field.disabled = false;
            });
            setRestoreCertificateState();
        });

        addButton.addEventListener("click", () => {
            const html = template.innerHTML.replaceAll("__NAME__", `certificates[${nextIndex}]`);
            const wrapper = document.createElement("div");
            wrapper.innerHTML = html.trim();
            const card = wrapper.firstElementChild;
            list.appendChild(card);
            bindCard(card);
            nextIndex += 1;
        });
    </script>
    @include('admin.partials.persistent-undo')
</body>
</html>

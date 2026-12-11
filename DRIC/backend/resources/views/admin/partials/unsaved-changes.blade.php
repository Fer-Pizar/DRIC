@php
    $unsavedSelector = $unsavedFormSelector ?? null;
    $unsavedSuccessUrl = $unsavedSavedUrl ?? url()->current();
@endphp
<style>
    #admin-unsaved-dialog { box-sizing: border-box; width: min(440px, calc(100% - 36px)); max-height: calc(100svh - 36px); margin: auto; padding: 32px; overflow-y: auto; border: 1px solid #e2e8ef; border-radius: 24px; background: #fff; color: #202f41; box-shadow: 0 28px 100px #102a4340; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    #admin-unsaved-dialog::backdrop { background: #122c4666; backdrop-filter: blur(7px); -webkit-backdrop-filter: blur(7px); }
    #admin-unsaved-dialog .unsaved-icon { display: grid; place-items: center; width: 48px; height: 48px; margin-bottom: 22px; border: 1px solid #dce7f1; border-radius: 15px; background: #f1f6fb; color: #285176; }
    #admin-unsaved-dialog .unsaved-icon svg { width: 23px; height: 23px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    #admin-unsaved-dialog h2 { margin: 0 0 12px; padding: 0; border: 0; color: #202f41; font-size: 24px; font-weight: 600; line-height: 1.25; letter-spacing: -0.035em; }
    #admin-unsaved-dialog p { margin: 0; color: #738093; font-size: 14px; font-weight: 400; line-height: 1.8; }
    #admin-unsaved-dialog .unsaved-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 28px; }
    #admin-unsaved-dialog button { display: inline-flex; align-items: center; justify-content: center; width: auto; min-height: 44px; margin: 0; padding: 12px 20px; border: 1px solid #dfe6ee; border-radius: 11px; background: #f7f9fc; color: #52657a; box-shadow: none; font-family: inherit; font-size: 13px; font-weight: 550; line-height: 1.4; cursor: pointer; transform: none; }
    #admin-unsaved-dialog button[data-unsaved-confirm] { border-color: #184570; background: #184570; color: #fff; }
    #admin-unsaved-dialog button:hover { background: #eef3f8; }
    #admin-unsaved-dialog button[data-unsaved-confirm]:hover { background: #153553; }
    #admin-unsaved-dialog button:focus-visible { outline: 3px solid #77a1c3; outline-offset: 3px; }
    #admin-unsaved-dialog button:disabled { opacity: 0.65; cursor: wait; }
    #admin-unsaved-dialog [data-unsaved-error] { margin-top: 16px; color: #b5121b; font-size: 13px; }
    @media (max-width: 520px) {
        #admin-unsaved-dialog { padding: 26px; border-radius: 20px; }
        #admin-unsaved-dialog .unsaved-actions { display: grid; grid-template-columns: 1fr 1fr; }
        #admin-unsaved-dialog button { min-width: 0; padding-inline: 12px; }
    }
</style>
<dialog id="admin-unsaved-dialog" aria-labelledby="admin-unsaved-title" aria-describedby="admin-unsaved-description">
    <div class="unsaved-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12l4 4v12a2 2 0 0 1-2 2ZM7 3v6h10V3M7 21v-8h10v8"/></svg></div>
    <h2 id="admin-unsaved-title">¿Guardar los cambios antes de salir?</h2>
    <p id="admin-unsaved-description">Hay cambios pendientes. Al confirmar, los guardaremos antes de continuar. Puedes cancelar para seguir editando.</p>
    <p data-unsaved-error role="alert" hidden></p>
    <div class="unsaved-actions">
        <button type="button" data-unsaved-cancel autofocus>Cancelar</button>
        <button type="button" data-unsaved-confirm>Confirmar</button>
    </div>
</dialog>
<script>
    (() => {
        const storageKey = 'dric-admin-pending-navigation';
        const selector = @json($unsavedSelector);
        const savedUrl = @json($unsavedSuccessUrl);
        const saved = @json((bool) session('success') && ! $errors->any());
        const invalid = @json($errors->any());
        const dialog = document.getElementById('admin-unsaved-dialog');
        const cancel = dialog.querySelector('[data-unsaved-cancel]');
        const confirm = dialog.querySelector('[data-unsaved-confirm]');
        const error = dialog.querySelector('[data-unsaved-error]');

        function readPending() {
            try {
                const pending = JSON.parse(sessionStorage.getItem(storageKey) || 'null');
                sessionStorage.removeItem(storageKey);
                if (!pending || Date.now() - pending.created > 120000) return null;
                if (new URL(pending.destination, location.href).origin !== location.origin) return null;
                return pending;
            } catch {
                return null;
            }
        }

        function initialize() {
            const pending = readPending();
            if (pending && saved && location.href.split('#')[0] === pending.savedUrl) {
                if (pending.logout) {
                    document.getElementById('admin-shared-logout-form')?.requestSubmit();
                } else {
                    location.replace(pending.destination);
                }
                return;
            }

            const form = selector ? document.querySelector(selector) : null;
            if (!form) return;

            const files = new WeakMap();
            let nextFile = 0;
            let leaving = false;
            let destination = null;

            function snapshot() {
                const values = Array.from(form.elements).filter((field) => {
                    return field.name && !field.disabled && !['_token', '_method'].includes(field.name)
                        && !['submit', 'button', 'reset'].includes(field.type);
                }).map((field) => {
                    if (field.type === 'file') {
                        return [field.name, Array.from(field.files).map((file) => {
                            if (!files.has(file)) files.set(file, ++nextFile);
                            return files.get(file);
                        })];
                    }
                    if (['checkbox', 'radio'].includes(field.type)) return [field.name, field.value, field.checked];
                    if (field.multiple && field.options) return [field.name, Array.from(field.selectedOptions).map((option) => option.value)];
                    return [field.name, field.value];
                });
                form.querySelectorAll('[contenteditable="true"]').forEach((editor) => values.push(['editor', editor.innerHTML]));
                return JSON.stringify(values);
            }

            const baseline = snapshot();
            const changed = () => invalid || snapshot() !== baseline;

            function close() {
                destination = null;
                dialog.close();
            }

            function ask(target) {
                destination = target;
                error.hidden = true;
                if (!dialog.open) dialog.showModal();
            }

            cancel.addEventListener('click', close);
            dialog.addEventListener('cancel', () => { destination = null; });
            confirm.addEventListener('click', () => {
                if (!destination) return;
                if (!form.reportValidity()) {
                    close();
                    form.reportValidity();
                    return;
                }
                try {
                    sessionStorage.setItem(storageKey, JSON.stringify({
                        destination: destination.url,
                        logout: destination.logout || false,
                        savedUrl: new URL(savedUrl, location.href).href.split('#')[0],
                        created: Date.now(),
                    }));
                } catch {
                    error.textContent = 'No se pudo preparar la salida. Guarda los cambios con el botón del formulario y vuelve a intentarlo.';
                    error.hidden = false;
                    return;
                }
                const submitter = Array.from(form.elements).find((field) => field.type === 'submit' && !field.disabled);
                form.requestSubmit(submitter);
            });

            document.addEventListener('click', (event) => {
                if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || leaving) return;
                const link = event.target.closest('a[href]');
                if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;
                const url = new URL(link.href, location.href);
                if (!['http:', 'https:'].includes(url.protocol) || url.origin !== location.origin) return;
                if (url.href.split('#')[0] === location.href.split('#')[0] && url.hash) return;
                if (!changed()) return;
                event.preventDefault();
                ask({ url: url.href });
            });

            document.addEventListener('submit', (event) => {
                if (event.target.id === 'admin-shared-logout-form' && !leaving && changed()) {
                    event.preventDefault();
                    ask({ url: location.href, logout: true });
                    return;
                }
                if (event.target !== form) return;
                queueMicrotask(() => {
                    if (event.defaultPrevented) {
                        sessionStorage.removeItem(storageKey);
                        return;
                    }
                    leaving = true;
                    confirm.disabled = true;
                    cancel.disabled = true;
                    confirm.textContent = 'Guardando…';
                });
            });

            window.addEventListener('beforeunload', (event) => {
                if (leaving || !changed()) return;
                event.preventDefault();
                event.returnValue = '';
            });
            window.addEventListener('pageshow', (event) => {
                leaving = false;
                confirm.disabled = false;
                cancel.disabled = false;
                confirm.textContent = 'Confirmar';
                if (event.persisted) {
                    destination = null;
                    if (dialog.open) dialog.close();
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initialize, { once: true });
        } else {
            initialize();
        }
    })();
</script>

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
        const saveTogether = @json($unsavedSaveTogether ?? false);
        const invalidFields = @json($errors->keys());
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
                if (pending.guardId) {
                    try {
                        sessionStorage.setItem('dric-admin-saved:'+pending.guardId, '1');
                    } catch {}
                }
                if (!pending.stay) {
                    if (pending.historyBack) {
                        history.go(-3);
                    } else if (pending.logout) {
                        document.getElementById('admin-shared-logout-form')?.requestSubmit();
                    } else {
                        location.replace(pending.destination);
                    }
                    return;
                }
            }

            const forms = selector ? Array.from(document.querySelectorAll(selector)) : [];
            const form = forms[0];
            if (!form) return;

            const files = new WeakMap();
            let nextFile = 0;
            let leaving = false;
            let destination = null;
            const guardId = history.state?.dricUnsavedGuard || `${Date.now()}-${Math.random().toString(36).slice(2)}`;
            let guardedHistory = history.state?.dricUnsavedGuard === guardId;
            let restoringHistory = false;
            let submittedSnapshot = null;
            let invalidState = invalid;
            let preparingForm = null;
            let preparedData = null;
            let saving = false;
            const invalidForms = new Set(forms.filter((target) => Array.from(target.elements).some((field) => {
                const name = (field.name || '').replace(/\[([^\]]*)\]/g, '.$1').replace(/\.$/, '');
                return name && invalidFields.some((key) => key === name || key.startsWith(name+'.') || name.startsWith(key+'.'));
            })));

            function snapshot(target = form) {
                const values = Array.from(target.elements).filter((field) => {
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
                target.querySelectorAll('[contenteditable="true"]').forEach((editor) => values.push(['editor', editor.innerHTML]));
                return JSON.stringify(values);
            }

            let baseline = forms.map((target) => snapshot(target));
            const dirtyForms = () => forms.filter((target, index) => invalidForms.has(target) || snapshot(target) !== baseline[index]);
            const changed = () => saveTogether ? dirtyForms().length > 0 : invalidState || snapshot() !== baseline[0];

            function guardHistory() {
                if (guardedHistory || leaving || history.length < 2 || !changed()) return;
                const state = history.state && typeof history.state === 'object' ? history.state : {};
                try {
                    history.replaceState({ ...state, dricUnsavedBase: guardId }, '', location.href);
                    history.pushState({ ...state, dricUnsavedGuard: guardId }, '', location.href);
                    guardedHistory = true;
                } catch {}
            }

            function scheduleHistoryGuard(event) {
                if (forms.some((target) => event.target.form === target || target.contains(event.target))) queueMicrotask(guardHistory);
            }

            document.addEventListener('input', scheduleHistoryGuard, true);
            document.addEventListener('change', scheduleHistoryGuard, true);
            const observer = new MutationObserver(guardHistory);
            forms.forEach((target) => observer.observe(target, {
                childList: true,
                subtree: true,
                characterData: true,
                attributes: true,
                attributeFilter: ['name', 'value', 'checked', 'disabled'],
            }));
            window.addEventListener('popstate', (event) => {
                if (!guardedHistory || leaving) return;
                if (restoringHistory) {
                    restoringHistory = false;
                    if (event.state?.dricUnsavedGuard === guardId) {
                        if (changed()) ask({ url: location.href, historyBack: true });
                        else history.go(-2);
                    }
                    return;
                }
                if (event.state?.dricUnsavedBase !== guardId) return;
                if (!changed()) {
                    history.back();
                    return;
                }
                restoringHistory = true;
                history.forward();
            });
            guardHistory();

            function close() {
                if (saving) return;
                destination = null;
                dialog.close();
            }

            function ask(target) {
                destination = target;
                error.hidden = true;
                if (!dialog.open) dialog.showModal();
            }

            cancel.addEventListener('click', close);
            dialog.addEventListener('cancel', (event) => {
                if (saving) event.preventDefault();
                else destination = null;
            });

            async function savePendingForms() {
                const target = destination;
                const pendingForms = dirtyForms();
                if (target.submittedForm && !pendingForms.includes(target.submittedForm)) pendingForms.push(target.submittedForm);
                for (const pendingForm of pendingForms) {
                    if (!pendingForm.checkValidity()) {
                        close();
                        pendingForm.reportValidity();
                        return;
                    }
                }
                saving = true;
                confirm.disabled = true;
                cancel.disabled = true;
                confirm.textContent = 'Guardando…';
                try {
                    for (const pendingForm of pendingForms) {
                        preparingForm = pendingForm;
                        preparedData = null;
                        const submitter = Array.from(pendingForm.elements).find((field) => field.type === 'submit' && !field.disabled);
                        pendingForm.requestSubmit(submitter);
                        preparingForm = null;
                        if (!preparedData) throw new Error('No se pudo preparar el guardado. Revisa los campos e inténtalo nuevamente.');
                        const response = await fetch(pendingForm.action, {
                            method: pendingForm.method.toUpperCase(),
                            body: preparedData,
                            credentials: 'same-origin',
                            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        });
                        const result = await response.json();
                        if (!response.ok || result.saved !== true) {
                            const messages = Object.values(result.errors || {}).flat();
                            throw new Error(messages[0] || result.message || 'No se pudieron guardar todos los cambios. Revisa los campos e inténtalo nuevamente.');
                        }
                        baseline[forms.indexOf(pendingForm)] = snapshot(pendingForm);
                        invalidForms.delete(pendingForm);
                    }
                    invalidState = false;
                    if (target.stay) {
                        saving = false;
                        close();
                        const notice = document.createElement('div');
                        notice.className = 'notice';
                        notice.setAttribute('role', 'status');
                        notice.textContent = 'Los cambios pendientes se guardaron correctamente.';
                        document.getElementById('dashboard-content').prepend(notice);
                        window.setTimeout(() => notice.remove(), 60000);
                    } else {
                        leaving = true;
                        if (target.historyBack) history.go(-2);
                        else if (target.logout) document.getElementById('admin-shared-logout-form').requestSubmit();
                        else location.assign(target.url);
                    }
                } catch (failure) {
                    error.textContent = failure instanceof SyntaxError || failure instanceof TypeError
                        ? 'No se pudo confirmar el guardado. Conservamos los cambios pendientes; vuelve a intentarlo.'
                        : failure.message;
                    error.hidden = false;
                } finally {
                    preparingForm = null;
                    preparedData = null;
                    saving = false;
                    confirm.disabled = false;
                    cancel.disabled = false;
                    confirm.textContent = 'Confirmar';
                }
            }

            confirm.addEventListener('click', () => {
                if (!destination || saving) return;
                if (saveTogether) {
                    savePendingForms();
                    return;
                }
                if (!form.reportValidity()) {
                    close();
                    form.reportValidity();
                    return;
                }
                try {
                    sessionStorage.setItem(storageKey, JSON.stringify({
                        destination: destination.url,
                        logout: destination.logout || false,
                        historyBack: destination.historyBack || false,
                        guardId,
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
                if (!forms.includes(event.target)) return;
                if (saveTogether) {
                    if (preparingForm === event.target) {
                        if (!event.defaultPrevented) {
                            preparedData = event.submitter ? new FormData(event.target, event.submitter) : new FormData(event.target);
                            event.preventDefault();
                        }
                        return;
                    }
                    if (!event.defaultPrevented && dirtyForms().some((target) => target !== event.target)) {
                        event.preventDefault();
                        ask({ url: location.href, stay: true, submittedForm: event.target });
                        return;
                    }
                }
                queueMicrotask(() => {
                    if (event.defaultPrevented) {
                        sessionStorage.removeItem(storageKey);
                        return;
                    }
                    leaving = true;
                    submittedSnapshot = forms.map((target) => snapshot(target));
                    try {
                        if (!sessionStorage.getItem(storageKey)) {
                            sessionStorage.setItem(storageKey, JSON.stringify({
                                destination: new URL(savedUrl, location.href).href,
                                savedUrl: new URL(savedUrl, location.href).href.split('#')[0],
                                guardId,
                                stay: true,
                                created: Date.now(),
                            }));
                        }
                    } catch {}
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
                    try {
                        if (submittedSnapshot && sessionStorage.getItem('dric-admin-saved:'+guardId)) {
                            baseline = submittedSnapshot;
                            invalidState = false;
                            sessionStorage.removeItem('dric-admin-saved:'+guardId);
                        }
                    } catch {}
                    destination = null;
                    if (dialog.open) dialog.close();
                }
                guardHistory();
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initialize, { once: true });
        } else {
            initialize();
        }
    })();
</script>

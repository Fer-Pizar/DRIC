<script>
(() => {
    @if(session('guided_created'))
    try {
        const pending = JSON.parse(sessionStorage.getItem('dric-admin-pending-navigation') || 'null');
        if (pending && pending.savedUrl === @json(route('admin.pages.create'))) {
            pending.savedUrl = location.href.split('#')[0];
            sessionStorage.setItem('dric-admin-pending-navigation', JSON.stringify(pending));
        }
    } catch {}
    @endif
    const form = document.getElementById('guided-page-form');
    const slug = form.querySelector('[name="slug"]');
    const frontend = @json($urlExample);
    const imageLimit = @json($imageLimit * 1024);
    const totalLimit = @json(max(0, ini_parse_quantity(ini_get('post_max_size')) - 262144));
    let automaticSlug = !slug.readOnly && !slug.value;
    const updateUrls = () => {
        for (const locale of ['es', 'en']) document.querySelector('[data-url-' + locale + ']').textContent = frontend + '/' + locale + '/' + (slug.value.toLowerCase() || 'nombre');
    };
    let errorSequence = 0;
    const fieldErrors = new WeakMap();
    const setError = (field, message) => {
        let error = fieldErrors.get(field);
        if (!message) {
            field.removeAttribute('aria-invalid');
            if (error) {
                const ids = (field.getAttribute('aria-describedby') || '').split(' ').filter((id) => id && id !== error.id);
                if (ids.length) field.setAttribute('aria-describedby', ids.join(' ')); else field.removeAttribute('aria-describedby');
                error.remove();
                fieldErrors.delete(field);
            }
            return;
        }
        if (!error) {
            error = document.createElement('span');
            error.dataset.fieldError = '';
            error.id = 'guided-field-error-' + (++errorSequence);
            error.className = 'guided-field-error';
            error.setAttribute('aria-live', 'polite');
            field.insertAdjacentElement('afterend', error);
            fieldErrors.set(field, error);
        }
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', [...new Set(((field.getAttribute('aria-describedby') || '') + ' ' + error.id).trim().split(' '))].join(' '));
        error.textContent = message;
    };
    const fieldMessage = (field) => {
        if (field.disabled || field.type === 'hidden' || !field.name) return '';
        const value = field.value.trim();
        const language = field.name.includes('[en]') ? ' en inglés' : field.name.includes('[es]') ? ' en español' : '';
        const label = [...(field.closest('label')?.childNodes || [])].filter((node) => node.nodeType === Node.TEXT_NODE).map((node) => node.textContent.trim()).join(' ').replace(/\s*·.*$/, '') || 'este campo';
        if (field.required && !value) return 'Completa ' + label.toLowerCase() + language + '.';
        if (field === slug && value && !/^[a-z0-9]+(-[a-z0-9]+)*$/.test(value.toLowerCase())) return 'Usa letras sin acentos, números y guiones entre palabras. Ejemplo: christmas.';
        if (field.maxLength > 0 && value.length > field.maxLength) return 'El texto es demasiado largo. Máximo ' + field.maxLength + ' caracteres.';
        if (field.type === 'file' && field.files[0]) {
            if (field.files[0].size > imageLimit) return 'La imagen supera el máximo de ' + Math.round(imageLimit / 1024 / 1024 * 10) / 10 + ' MB.';
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(field.files[0].type)) return 'Selecciona una imagen JPG, PNG o WebP.';
        }
        if (field.name === 'cta_url') {
            const labels = ['es', 'en'].some((locale) => form.querySelector('[name="copy[' + locale + '][cta_label]"]').value.trim());
            if (labels && !value) return 'Añade el destino del botón o borra su texto en ambos idiomas.';
        }
        if (/\[cta_label\]$/.test(field.name) && form.querySelector('[name="cta_url"]').value.trim() && !value) return 'Completa el texto del botón' + language + '.';
        if (/\[hero_alt\]$/.test(field.name) && form.querySelector('[name="hero_image"]').files.length && !value) return 'Describe la imagen principal' + language + '.';
        if ((field.name === 'cta_url' || /\[url\]$/.test(field.name)) && value) {
            let valid = /^\/(?!\/)[a-zA-Z0-9/_?&=.%#-]*$/.test(value);
            try { const url = new URL(value); valid ||= ['https:', 'http:'].includes(url.protocol) && !!url.hostname && !url.username && !url.password; } catch {}
            if (!valid) return 'Ingresa un enlace https:// válido o una ruta interna como /contacto.';
        }
        if (field.type === 'file' && field.name.startsWith('gallery[') && !field.files.length && !field.closest('[data-photo]').querySelector('.guided-photo-preview img')) return 'Selecciona una imagen para la galería o quita este elemento.';
        if (field.validity.badInput) return 'Ingresa un valor válido para ' + label.toLowerCase() + '.';
        if (field.validity.rangeUnderflow || field.validity.rangeOverflow || field.validity.stepMismatch) return 'Ingresa un número entero entre ' + field.min + ' y ' + field.max + '.';
        return '';
    };
    const validate = (focus = true) => {
        if (!slug.readOnly) slug.value = slug.value.trim().replace(/^\/+|\/+$/g, '').toLowerCase();
        updateUrls();
        let first = null;
        form.querySelectorAll('input, select, textarea').forEach((field) => {
            const message = fieldMessage(field);
            setError(field, message);
            if (message && !first) first = field;
        });
        if (first && focus) {
            first.focus({preventScroll: true});
            first.scrollIntoView({block: 'center', behavior: 'smooth'});
        }
        return !first;
    };
    form.reportValidity = () => validate();
    form.checkValidity = () => validate(false);
    form.addEventListener('invalid', (event) => { event.preventDefault(); setError(event.target, fieldMessage(event.target)); }, true);
    form.addEventListener('focusout', (event) => {
        if (event.target.matches('input:not([type="hidden"]), select, textarea')) setError(event.target, fieldMessage(event.target));
    });
    form.addEventListener('input', (event) => {
        if (event.target.getAttribute('aria-invalid') === 'true') setError(event.target, fieldMessage(event.target));
    });
    form.addEventListener('submit', (event) => {
        if (!validate()) {
            event.preventDefault();
            event.stopImmediatePropagation();
            return;
        }
        const total = [...form.querySelectorAll('input[type="file"]')].reduce((sum, input) => sum + [...input.files].reduce((size, file) => size + file.size, 0), 0);
        if (totalLimit > 0 && total > totalLimit) {
            event.preventDefault();
            event.stopImmediatePropagation();
            let error = form.querySelector('[data-upload-error]');
            if (!error) {
                error = document.createElement('div');
                error.className = 'guided-alert';
                error.dataset.uploadError = '';
                error.setAttribute('role', 'alert');
                form.prepend(error);
            }
            error.textContent = 'Las imágenes seleccionadas juntas superan el tamaño permitido. Guarda algunas primero y añade las demás después.';
            error.scrollIntoView({block: 'center'});
        }
    }, true);
    slug.addEventListener('input', () => {
        automaticSlug = false;
        updateUrls();
    });
    slug.addEventListener('blur', () => {
        if (!slug.readOnly) slug.value = slug.value.trim().replace(/^\/+|\/+$/g, '').toLowerCase();
        setError(slug, fieldMessage(slug));
        updateUrls();
    });
    for (const locale of ['es', 'en']) {
        const title = form.querySelector('[name="copy[' + locale + '][title]"]');
        const menu = form.querySelector('[name="copy[' + locale + '][menu_label]"]');
        let automaticMenu = !menu.value;
        menu.addEventListener('input', () => automaticMenu = false);
        title.addEventListener('input', () => {
            if (automaticMenu) menu.value = title.value.slice(0, 80);
            if (locale === 'es' && automaticSlug) {
                slug.value = title.value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 100).replace(/-+$/g, '');
                updateUrls();
            }
        });
    }
    const reindex = (group) => {
        const rows = [...group.querySelector('[data-rows]').children];
        rows.forEach((row, index) => {
            row.querySelectorAll('[name]').forEach((field) => {
                field.name = field.name.replace(/^(cards|gallery)\[[^\]]+\]/, group.dataset.group + '[' + index + ']');
            });
            row.querySelector('[data-move="up"]').disabled = index === 0;
            row.querySelector('[data-move="down"]').disabled = index === rows.length - 1;
        });
        group.querySelector('[data-count]').textContent = rows.length + ' / ' + group.dataset.limit;
        group.querySelector('[data-add-row]').disabled = rows.length >= Number(group.dataset.limit);
    };
    form.querySelectorAll('[data-group]').forEach((group) => {
        reindex(group);
        group.addEventListener('click', (event) => {
            const button = event.target.closest('button');
            if (!button) return;
            const rows = group.querySelector('[data-rows]');
            const row = button.closest('[data-row]');
            if (button.matches('[data-add-row]') && rows.children.length < Number(group.dataset.limit)) {
                const fragment = group.querySelector('template').content.cloneNode(true);
                fragment.querySelector('[data-row-id]').value = [...crypto.getRandomValues(new Uint8Array(8))].map((n) => n.toString(16).padStart(2, '0')).join('');
                rows.append(fragment);
                rows.lastElementChild.querySelector('input:not([type="hidden"])')?.focus();
            } else if (button.matches('[data-delete-row]')) {
                row.remove();
            } else if (button.dataset.move === 'up' && row.previousElementSibling) {
                rows.insertBefore(row, row.previousElementSibling);
            } else if (button.dataset.move === 'down' && row.nextElementSibling) {
                rows.insertBefore(row.nextElementSibling, row);
            }
            reindex(group);
            form.dispatchEvent(new Event('change', {bubbles: true}));
        });
    });
    form.addEventListener('change', (event) => {
        const photo = event.target.closest('[data-photo]');
        if (!photo) return;
        const preview = photo.querySelector('.guided-photo-preview');
        const input = photo.querySelector('[data-photo-input]');
        const remove = photo.querySelector('[data-remove-photo]');
        if (event.target === remove) {
            if (remove.checked) {
                preview.dataset.original = preview.innerHTML;
                input.value = '';
                input.setCustomValidity('');
                preview.replaceChildren(Object.assign(document.createElement('span'), {textContent: 'Sin imagen seleccionada'}));
            } else if (preview.dataset.original) preview.innerHTML = preview.dataset.original;
        }
        if (event.target === input && input.files[0]) {
            setError(input, fieldMessage(input));
            if (fieldMessage(input)) return;
            if (remove) remove.checked = false;
            const image = document.createElement('img');
            const url = URL.createObjectURL(input.files[0]);
            image.alt = 'Vista previa';
            image.onload = () => URL.revokeObjectURL(url);
            image.src = url;
            preview.replaceChildren(image);
        }
        if (event.target === input && !input.files.length) input.setCustomValidity('');
    });
    form.querySelectorAll('[data-remove-photo]:checked').forEach((checkbox) => checkbox.dispatchEvent(new Event('change', {bubbles: true})));
    const serverErrors = @json($errors->messages());
    for (const [key, messages] of Object.entries(serverErrors)) {
        const parts = key.split('.');
        const name = parts.shift() + parts.map((part) => '[' + part + ']').join('');
        const field = form.elements.namedItem(name);
        if (field instanceof HTMLElement) setError(field, messages[0]);
    }
})();
</script>

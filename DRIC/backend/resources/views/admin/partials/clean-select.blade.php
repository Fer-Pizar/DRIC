<style>
    .admin-clean-select { flex: 1 1 120px; position: relative; min-width: 0; width: 100%; }
    .admin-clean-select .admin-clean-select-button { display: flex; align-items: center; justify-content: space-between; gap: 12px; width: 100%; min-height: 42px; padding: 11px 13px; border: 1px solid #dce5ef; border-radius: 11px; background: #fff; color: #48647e; font: inherit; font-size: 13px; font-weight: 500; line-height: 1.5; text-align: left; cursor: pointer; box-shadow: 0 2px 5px #19365304; }
    .admin-clean-select .admin-clean-select-button:hover { border-color: #b9cddd; background: #fbfdff; }
    .admin-clean-select .admin-clean-select-button[aria-expanded="true"] { border-color: #8eacc7; box-shadow: 0 0 0 3px #1845700c; }
    .admin-clean-select .admin-clean-select-button:focus-visible { outline: 2px solid #91b1cc; outline-offset: 3px; }
    .admin-clean-select-value { display: flex; align-items: center; gap: 9px; min-width: 0; }
    .admin-clean-select-value > span:last-child { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .admin-clean-select-dot { flex: 0 0 7px; width: 7px; height: 7px; border-radius: 50%; background: #94a3b1; }
    .admin-clean-select-dot[data-value="published"] { background: #6da28b; }
    .admin-clean-select-dot[data-value="draft"] { background: #c3a05e; }
    .admin-clean-select-dot[data-value="archived"] { background: #94a1ae; }
    .admin-clean-select-chevron { flex: 0 0 15px; transition: transform .15s ease; }
    [aria-expanded="true"] .admin-clean-select-chevron { transform: rotate(180deg); }
    .admin-clean-select-menu { position: fixed; z-index: 1200; box-sizing: border-box; margin: 0; padding: 6px; overflow-y: auto; overscroll-behavior: contain; list-style: none; border: 1px solid #dfe7ef; border-radius: 14px; background: #fffffffa; color: #48647e; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; box-shadow: 0 16px 45px #17334f1c, 0 3px 10px #17334f08; backdrop-filter: blur(18px); }
    .admin-clean-select-menu [role="option"] { display: flex; align-items: center; gap: 9px; min-height: 41px; padding: 10px 11px; border-radius: 9px; font-size: 13px; line-height: 1.5; overflow-wrap: anywhere; cursor: pointer; }
    .admin-clean-select-menu [role="option"].is-highlighted { background: #f0f5fa; color: #234d73; }
    .admin-clean-select-menu [role="option"][aria-selected="true"] { font-weight: 600; color: #285575; }
    .admin-clean-select-check { margin-left: auto; color: #5b83a5; font-size: 14px; }
    @media(prefers-reduced-motion: reduce) { .admin-clean-select-chevron { transition: none; } }
</style>
<script>
(() => {
    let serial = 0;
    let closeCurrent = null;
    document.querySelectorAll('select[data-clean-select]:not(:disabled)').forEach((select) => {
        const id = 'admin-clean-select-' + (++serial);
        const wrapper = document.createElement('div');
        wrapper.className = 'admin-clean-select';
        const button = document.createElement('button');
        button.type = 'button';
        button.id = id + '-button';
        button.className = 'admin-clean-select-button';
        button.setAttribute('role', 'combobox');
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');
        button.setAttribute('aria-controls', id + '-list');
        if (select.hasAttribute('aria-describedby')) button.setAttribute('aria-describedby', select.getAttribute('aria-describedby'));
        const value = document.createElement('span');
        value.className = 'admin-clean-select-value';
        value.id = id + '-value';
        const dot = document.createElement('span');
        dot.className = 'admin-clean-select-dot';
        dot.setAttribute('aria-hidden', 'true');
        const text = document.createElement('span');
        value.append(dot, text);
        button.append(value);
        button.insertAdjacentHTML('beforeend', '<svg class="admin-clean-select-chevron" width="15" height="15" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>');
        wrapper.append(button);
        select.insertAdjacentElement('afterend', wrapper);
        const label = [...select.labels][0];
        if (label) {
            label.id ||= id + '-label';
            label.htmlFor = button.id;
            let labelId = label.id;
            if (label.contains(button)) {
                const caption = document.createElement('span');
                caption.id = id + '-caption';
                caption.hidden = true;
                caption.textContent = [...label.childNodes].filter((node) => node.nodeType === Node.TEXT_NODE).map((node) => node.textContent.trim()).join(' ');
                wrapper.append(caption);
                labelId = caption.id;
            }
            button.setAttribute('aria-labelledby', labelId + ' ' + value.id);
        } else button.setAttribute('aria-label', select.getAttribute('aria-label') || 'Seleccionar opción');
        select.hidden = true;
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');
        const menu = document.createElement('ul');
        menu.id = id + '-list';
        menu.className = 'admin-clean-select-menu';
        menu.setAttribute('role', 'listbox');
        menu.setAttribute('aria-label', label ? [...label.childNodes].filter((node) => node.nodeType === Node.TEXT_NODE).map((node) => node.textContent.trim()).join(' ') || 'Opciones' : 'Opciones');
        menu.hidden = true;
        document.body.append(menu);
        const options = [...select.options];
        let highlighted = 0;
        let open = false;
        const items = options.map((option, index) => {
            const item = document.createElement('li');
            item.id = id + '-option-' + index;
            item.setAttribute('role', 'option');
            const optionDot = dot.cloneNode();
            optionDot.dataset.value = option.value;
            item.append(optionDot, document.createTextNode(option.textContent));
            const check = document.createElement('span');
            check.className = 'admin-clean-select-check';
            check.setAttribute('aria-hidden', 'true');
            check.textContent = '✓';
            item.append(check);
            item.addEventListener('pointermove', () => highlight(index));
            item.addEventListener('click', () => choose(index));
            menu.append(item);
            return item;
        });
        const sync = () => {
            text.textContent = select.selectedOptions[0]?.textContent || '';
            dot.dataset.value = select.value;
            items.forEach((item, index) => {
                item.setAttribute('aria-selected', String(options[index].value === select.value));
                item.querySelector('.admin-clean-select-check').hidden = options[index].value !== select.value;
            });
        };
        function highlight(index) {
            highlighted = Math.max(0, Math.min(items.length - 1, index));
            items.forEach((item, current) => item.classList.toggle('is-highlighted', current === highlighted));
            button.setAttribute('aria-activedescendant', items[highlighted].id);
            items[highlighted].scrollIntoView({block: 'nearest'});
        }
        function position() {
            if (!open) return;
            const rect = button.getBoundingClientRect();
            const below = innerHeight - rect.bottom - 14;
            const above = rect.top - 14;
            const upwards = below < Math.min(menu.scrollHeight, 180) && above > below;
            menu.style.width = rect.width + 'px';
            menu.style.maxHeight = Math.max(80, Math.min(250, upwards ? above : below)) + 'px';
            menu.style.left = Math.max(8, Math.min(rect.left, innerWidth - rect.width - 8)) + 'px';
            menu.style.top = (upwards ? rect.top - menu.offsetHeight - 6 : rect.bottom + 6) + 'px';
        }
        function close() {
            open = false;
            menu.hidden = true;
            button.setAttribute('aria-expanded', 'false');
            button.removeAttribute('aria-activedescendant');
            if (closeCurrent === close) closeCurrent = null;
        }
        function show() {
            closeCurrent?.();
            closeCurrent = close;
            open = true;
            menu.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            sync();
            position();
            highlight(Math.max(0, select.selectedIndex));
        }
        function choose(index) {
            select.value = options[index].value;
            sync();
            close();
            select.dispatchEvent(new Event('input', {bubbles: true}));
            select.dispatchEvent(new Event('change', {bubbles: true}));
            button.focus();
        }
        button.addEventListener('click', () => open ? close() : show());
        button.addEventListener('keydown', (event) => {
            if (['ArrowDown', 'ArrowUp', 'Home', 'End', 'Enter', ' '].includes(event.key)) {
                event.preventDefault();
                if (!open) { show(); return; }
                if (event.key === 'ArrowDown') highlight(highlighted + 1);
                else if (event.key === 'ArrowUp') highlight(highlighted - 1);
                else if (event.key === 'Home') highlight(0);
                else if (event.key === 'End') highlight(items.length - 1);
                else choose(highlighted);
            } else if (event.key === 'Escape' && open) { event.preventDefault(); close(); }
            else if (event.key === 'Tab') close();
            else if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
                const next = options.findIndex((option) => option.textContent.toLocaleLowerCase().startsWith(event.key.toLocaleLowerCase()));
                if (next >= 0) { event.preventDefault(); if (!open) show(); highlight(next); }
            }
        });
        document.addEventListener('pointerdown', (event) => { if (open && !wrapper.contains(event.target) && !menu.contains(event.target)) close(); });
        document.addEventListener('scroll', position, true);
        window.addEventListener('resize', position);
        select.addEventListener('change', sync);
        select.form?.addEventListener('reset', () => setTimeout(sync, 0));
        sync();
    });
})();
</script>

<dialog id="page-delete-dialog" class="page-delete-dialog" aria-labelledby="page-delete-title" aria-describedby="page-delete-description">
    <div class="page-delete-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M5 6l1 14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1l1-14M10 10v7M14 10v7"/></svg></div>
    <p class="page-delete-kicker">Gestión de páginas</p>
    <h2 id="page-delete-title">¿Eliminar esta página?</h2>
    <p id="page-delete-description">Se eliminarán <strong data-delete-title></strong> y su contenido en ambos idiomas. La página dejará de estar disponible en el sitio público. Esta acción no se puede deshacer.</p>
    <div class="page-delete-dialog-actions"><button type="button" class="btn" data-delete-cancel>Cancelar</button><button type="button" class="btn btn-page-delete" data-delete-confirm>Eliminar página</button></div>
</dialog>
<script>
(() => {
    const dialog = document.getElementById('page-delete-dialog');
    const confirm = dialog.querySelector('[data-delete-confirm]');
    let selectedForm = null;
    let trigger = null;
    document.querySelectorAll('form[data-delete-page]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.deleteConfirmed === 'true') return;
            event.preventDefault();
            selectedForm = form;
            trigger = document.activeElement;
            dialog.querySelector('[data-delete-title]').textContent = '«' + form.dataset.pageTitle + '»';
            dialog.showModal();
            dialog.querySelector('[data-delete-cancel]').focus();
        });
    });
    dialog.querySelector('[data-delete-cancel]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => { selectedForm = null; trigger?.focus(); });
    confirm.addEventListener('click', () => {
        if (!selectedForm) return;
        confirm.disabled = true;
        confirm.textContent = 'Eliminando…';
        selectedForm.dataset.deleteConfirmed = 'true';
        selectedForm.requestSubmit();
    });
})();
</script>

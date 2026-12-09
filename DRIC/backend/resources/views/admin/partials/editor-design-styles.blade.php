<style>
    .admin-content-view .admin-content-shell > .topbar { padding: 28px 30px; border: 1px solid #e1e7ee; border-radius: 24px; background: #fff; box-shadow: 0 4px 16px #17203303; }
    .admin-content-view .admin-content-shell > .topbar h1 { color: #24384c; font-size: clamp(28px, 3vw, 36px); font-weight: 600; line-height: 1.2; letter-spacing: -0.045em; }
    .admin-content-view .admin-content-shell .muted { color: #8190a2; font-size: 13px; line-height: 1.8; }
    .admin-content-view .admin-content-shell > form { gap: 24px; }
    .admin-content-view .admin-content-shell .panel { min-width: 0; padding: 30px; border: 1px solid #e1e7ee; border-radius: 24px; background: #fff; box-shadow: 0 4px 16px #17203303; }
    .admin-content-view .admin-content-shell .panel-header { gap: 18px; margin-bottom: 24px; padding-bottom: 20px; border-color: #e8edf3; }
    .admin-content-view .admin-content-shell .panel-header h2 { color: #38536e; font-size: 20px; font-weight: 600; line-height: 1.35; letter-spacing: -0.035em; }
    .admin-content-view .admin-content-shell .panel-header .muted { max-width: 780px; margin-top: 8px; font-size: 12px; }
    .admin-content-view .admin-content-shell :is(.language-grid, .two-grid, .three-grid) { gap: 22px; }
    .admin-content-view .admin-content-shell :is(.language-card, .item-card, .image-card, .link-card, .flow-card, .certificate-card, .program-card, .membership-row, .report-card, .news-row, .testimonial-card, .document-card, .document-row, .media-card, .subpage-card, .social-card, .url-card, .project-card-editor) { min-width: 0; padding: 22px; border: 1px solid #e3eaf2; border-radius: 17px; background: #f8fafc; box-shadow: none; }
    .admin-content-view .admin-content-shell :is(.news-row, .report-card, .document-card)::before { width: 3px; background: #bdcfdf; }
    .admin-content-view .admin-content-shell .language-card > h3 { display: flex; align-items: center; gap: 9px; margin-bottom: 20px; color: #5b7791; font-size: 13px; font-weight: 600; line-height: 1.5; letter-spacing: -0.01em; }
    .admin-content-view .admin-content-shell .language-card > h3::before { flex: 0 0 6px; width: 6px; height: 6px; border-radius: 2px; background: #a4bad0; content: ""; }
    .admin-content-view .admin-content-shell :is(.item-card, .image-card, .link-card, .flow-card) h3 { color: #58738d; font-size: 15px; font-weight: 600; line-height: 1.5; }
    .admin-content-view .admin-content-shell .language-card > label + label { margin-top: 16px; }
    .admin-content-view .admin-content-shell .language-card > h3 + label { margin-top: 0; }
    .admin-content-view .admin-content-shell label { min-width: 0; gap: 9px; color: #70859a; font-size: 12px; font-weight: 500; line-height: 1.6; }
    .admin-content-view .admin-content-shell :is(input:not([type]), input[type="text"], input[type="email"], input[type="url"], input[type="number"], input[type="date"], input[type="tel"], input[type="password"], select, textarea):not(.is-invalid) { min-width: 0; padding: 12px 13px; border: 1px solid #dfe7f0; border-radius: 10px; background: #fff; color: #425b74; font-family: inherit; font-size: 13px; font-weight: 400; line-height: 1.6; box-shadow: 0 2px 3px #17203302; }
    .admin-content-view .admin-content-shell :is(input:not([type]), input[type="text"], input[type="email"], input[type="url"], input[type="number"], input[type="date"], input[type="tel"], input[type="password"], select, textarea):not(.is-invalid):focus-visible { outline: 2px solid #8aafd2; outline-offset: 2px; border-color: #bed1e4; }
    .admin-content-view .admin-content-shell textarea { line-height: 1.8; }
    .admin-content-view .admin-content-shell input[type="file"] { min-width: 0; padding: 10px; border: 1px solid #dfe7f0; border-radius: 11px; background: #fff; color: #8595a7; font-family: inherit; font-size: 11px; line-height: 1.6; }
    .admin-content-view .admin-content-shell input[type="file"]::file-selector-button { margin-right: 10px; padding: 9px 12px; border: 1px solid #dfe7ef; border-radius: 8px; background: #f4f8fc; color: #5b7b98; font-family: inherit; font-size: 11px; font-weight: 500; cursor: pointer; }
    .admin-content-view .admin-content-shell .hint { color: #94a2b2; font-size: 11px; font-weight: 400; line-height: 1.7; }
    .admin-content-view .admin-content-shell :is(.field-error, .live-error) { color: #a74758; font-size: 12px; font-weight: 550; line-height: 1.6; }
    .admin-content-view .admin-content-shell .btn { align-items: center; gap: 8px; min-height: 41px; padding: 11px 16px; border: 1px solid transparent; border-radius: 11px; font-family: inherit; font-size: 12px; font-weight: 550; line-height: 1.4; }
    .admin-content-view .admin-content-shell .btn-primary { border-color: #184570; background: #184570; color: #fff; box-shadow: 0 4px 10px #1845700a; }
    .admin-content-view .admin-content-shell .btn-primary:hover { background: #123958; }
    .admin-content-view .admin-content-shell .btn-secondary { border-color: #dfe7f0; background: #f1f6fb; color: #5b7893; }
    .admin-content-view .admin-content-shell .btn-add { border-color: #dce7f2; background: #eaf2fa; color: #426b8f; }
    .admin-content-view .admin-content-shell :is(.btn-remove, .btn-danger) { border-color: #f0dfe3; background: #fbf1f3; color: #ae6a78; }
    .admin-content-view .admin-content-shell .btn-undo { min-width: 40px; border: 1px solid #e1e9f2; border-radius: 10px; background: #f1f6fb; color: #8aa8c3; font-size: 21px; font-weight: 500; text-shadow: none; }
    .admin-content-view .admin-content-shell .undo-floating { box-shadow: 0 2px 8px #17203304; }
    .admin-content-view .admin-content-shell :is(.item-header, .row-header, .card-heading, .links-heading, .flow-card-header) { gap: 14px; }
    .admin-content-view .admin-content-shell :is(.item-list, .links-list, .link-list, .field-grid) { gap: 18px; }
    .admin-content-view .admin-content-shell .preview { border-color: #dfe7ef; border-radius: 13px; box-shadow: none; }
    .admin-content-view .admin-content-shell .preview-ruler { padding: 6px 8px; font-size: 9px; font-weight: 500; }
    .admin-content-view .admin-content-shell .preview-ruler::before { height: 8px; width: 26px; }
    .admin-content-view .admin-content-shell .toggle-row { padding: 16px 18px; border-color: #e2eaf2; border-radius: 13px; background: #f5f8fc; }
    .admin-content-view .admin-content-shell .switch-text { font-size: 11px; font-weight: 550; }
    .admin-content-view .admin-content-shell .switch-track { box-shadow: none; }
    .admin-content-view .admin-content-shell .switch input:checked + .switch-track { box-shadow: none; }
    .admin-content-view .admin-content-shell .sticky-actions { gap: 14px; padding: 15px 18px; border: 1px solid #e2e8f0; border-radius: 17px; background: #ffffffed; box-shadow: 0 6px 24px #1720330a; backdrop-filter: blur(14px); }
    .admin-content-view .admin-content-shell .sticky-actions .muted { margin: 0; font-size: 12px; }
    .admin-content-view .admin-content-shell .sticky-actions .btn-primary { min-width: 150px; }
    .admin-content-view .admin-content-shell .toolbar { padding: 10px; border-color: #e2e9f1; border-radius: 11px; background: #f5f8fc; }
    .admin-content-view .admin-content-shell .tool-btn { border-radius: 8px; font-family: inherit; font-weight: 500; }
    .admin-content-view .admin-content-shell [contenteditable="true"] { border-color: #dfe7f0; border-radius: 11px; background: #fff; color: #425b74; font-family: inherit; font-size: 14px; line-height: 1.9; }
    .admin-content-view .admin-content-shell .alert { border-radius: 13px; font-size: 12px; font-weight: 500; line-height: 1.7; }
    .admin-content-view .admin-content-shell .alert-success { border-color: #d8eadd; background: #f0f8f3; color: #537b61; }
    .admin-content-view .admin-content-shell .alert-error { border-color: #efdbe1; background: #fcf3f5; color: #a65f70; }
    .admin-content-view .admin-content-shell :is(.empty-state, .empty-box) { padding: 24px; border-color: #dce6f0; border-radius: 14px; color: #8b9bad; font-size: 12px; line-height: 1.8; }

    @media (max-width: 900px) {
        .admin-content-view .admin-content-shell .panel { padding: 24px; }
        .admin-content-view .admin-content-shell :is(.language-grid, .two-grid, .three-grid) { gap: 18px; }
    }

    @media (max-width: 560px) {
        .admin-content-view .admin-content-shell > .topbar { padding: 22px 20px; border-radius: 20px; }
        .admin-content-view .admin-content-shell > .topbar h1 { font-size: 28px; }
        .admin-content-view .admin-content-shell > .topbar > .actions { width: 100%; margin-left: 0; }
        .admin-content-view .admin-content-shell .panel { padding: 20px; border-radius: 20px; }
        .admin-content-view .admin-content-shell .panel-header { margin-bottom: 20px; padding-bottom: 17px; }
        .admin-content-view .admin-content-shell .panel-header h2 { font-size: 19px; }
        .admin-content-view .admin-content-shell :is(.language-card, .item-card, .image-card, .link-card, .flow-card, .certificate-card, .program-card, .membership-row, .report-card, .news-row, .testimonial-card, .document-card, .document-row, .media-card, .subpage-card, .social-card, .url-card, .project-card-editor) { padding: 17px; border-radius: 14px; }
        .admin-content-view .admin-content-shell :is(.item-header, .row-header, .card-heading, .links-heading) { flex-wrap: wrap; }
        .admin-content-view .admin-content-shell .sticky-actions { padding: 13px; border-radius: 14px; }
        .admin-content-view .admin-content-shell .sticky-actions .btn-primary { width: 100%; min-width: 0; }
    }
</style>

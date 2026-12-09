<style>
    .site-configuration { margin-top: 44px; padding-top: 8px; border-top: 1px solid #e2e8f0; }
    .site-configuration .section-title { margin: 26px 0 24px; }
    .site-configuration .section-title h2 { font-size: 25px; letter-spacing: -0.04em; }
    .site-configuration .section-title p { color: #8190a2; font-size: 13px; }
    .site-configuration > section { gap: 28px; margin-top: 24px; padding: 30px; border-color: #e1e7ee; border-radius: 24px; background: #fff; box-shadow: 0 4px 16px #17203303; }
    .site-configuration > section > div, .site-configuration form { min-width: 0; }
    .site-configuration h3[id] { display: flex; align-items: center; gap: 12px; font-size: 21px; font-weight: 600; letter-spacing: -0.035em; }
    .site-configuration h3[id]::before { display: grid; flex: 0 0 32px; width: 32px; height: 32px; place-items: center; border: 1px solid #e2eaf3; border-radius: 10px; background: #f3f7fb; color: #65809b; font-size: 10px; font-weight: 600; letter-spacing: 0.03em; }
    .site-configuration #topbar-logo-title::before { content: "01"; }
    .site-configuration #footer-settings-title::before { content: "02"; }
    .site-configuration #mobile-menu-title::before { content: "03"; }
    .site-configuration section > div > p { margin-top: 12px; color: #8190a2; font-size: 13px; line-height: 1.8; }
    .site-configuration .logo-settings { grid-template-columns: minmax(0, 1fr) 240px; align-items: stretch; }
    .site-configuration .logo-form { gap: 18px; margin-top: 24px; }
    .site-configuration .logo-form label { display: grid; gap: 10px; font-size: 11px; font-weight: 600; letter-spacing: 0.07em; }
    .site-configuration .logo-form input[type="file"] { padding: 10px; border: 1px solid #e1e7ef; border-radius: 12px; background: #f8fafc; color: #75869a; font-size: 12px; }
    .site-configuration .logo-form input[type="file"]::file-selector-button { margin-right: 12px; padding: 10px 14px; border: 1px solid #dce6f0; border-radius: 8px; background: #fff; color: #315577; font-family: inherit; font-size: 11px; font-weight: 550; cursor: pointer; }
    .site-configuration .logo-form .hint { max-width: 520px; color: #98a4b3; font-size: 11px; font-weight: 400; line-height: 1.65; letter-spacing: normal; text-transform: none; }
    .site-configuration .image-card { display: flex; align-items: center; justify-content: center; min-height: 220px; padding: 28px 24px 48px; border: 1px dashed #d6e1ec; border-radius: 18px; background: radial-gradient(ellipse at center, #fff, #f4f7fa); }
    .site-configuration .preview-logo { width: 96px; height: 96px; min-height: 96px; max-width: none; max-height: none; margin: 0; overflow: visible; border: 1px solid #dce5ee; box-shadow: 0 8px 24px #1535530c; }
    .site-configuration .preview-logo img { border-radius: 50%; }
    .site-configuration .preview-logo .preview-ruler { bottom: -32px; padding: 6px 9px; border-color: #e1e7ef; background: #fff; color: #91a0b1; font-size: 9px; font-weight: 500; }
    .site-configuration .preview-ruler::before { width: 26px; height: 8px; background: repeating-linear-gradient(90deg, #91a0b1 0 1px, transparent 1px 6px); }
    .site-configuration .preview-logo .btn-image-remove { top: -5px; right: -5px; width: 26px; height: 26px; min-height: 26px; border-width: 2px; background: #fff1f3; color: #b46a77; font-size: 17px; box-shadow: 0 2px 8px #17203308; }
    .site-configuration .footer-settings, .site-configuration .menu-settings { grid-template-columns: minmax(0, 1fr); }
    .site-configuration .footer-settings > div:first-child, .site-configuration .menu-settings > div:first-child { display: grid; grid-template-columns: minmax(0, 1fr) minmax(280px, 0.9fr); grid-template-rows: auto 1fr; align-items: start; column-gap: 36px; }
    .site-configuration .footer-settings > div > h3, .site-configuration .menu-settings > div > h3 { grid-column: 1; }
    .site-configuration .footer-settings > div > p, .site-configuration .menu-settings > div > p { grid-column: 1; max-width: 420px; }
    .site-configuration .footer-preview, .site-configuration .menu-preview { grid-column: 2; grid-row: 1 / 3; width: 100%; max-width: none; border: 1px solid #e5ebf2; border-radius: 16px; box-shadow: 0 8px 24px #1535530a; }
    .site-configuration .footer-preview { background: #15314b; }
    .site-configuration .footer-preview-top { flex-direction: column; gap: 10px; padding: 16px 18px; border-color: #ffffff16; }
    .site-configuration .footer-preview-top > span { color: #91a8be; font-size: 9px; }
    .site-configuration .footer-preview-socials { gap: 5px; }
    .site-configuration .footer-preview-socials span { padding: 4px 6px; border-color: #ffffff16; color: #b8cadb; font-size: 8px; font-weight: 400; }
    .site-configuration .footer-preview-body { grid-template-columns: 48px minmax(0, 1fr); gap: 14px; padding: 18px; }
    .site-configuration .footer-preview-logo { align-self: start; min-height: 52px; border: 0; border-radius: 10px; background: #ffffff08; }
    .site-configuration .footer-preview-logo img { max-width: 38px; max-height: 46px; object-fit: contain; opacity: 1; }
    .site-configuration .footer-preview h4 { color: #e7eff7; font-size: 10px; font-weight: 550; line-height: 1.65; letter-spacing: normal; text-transform: none; }
    .site-configuration .footer-preview address { color: #9fb5ca; font-size: 9px; line-height: 1.8; }
    .site-configuration .settings-form { gap: 20px; }
    .site-configuration .settings-group { padding: 22px; border: 1px solid #e7ecf2; border-radius: 17px; background: #f8fafc; }
    .site-configuration .settings-group-title { margin-bottom: 18px; color: #7b8fa4; font-size: 10px; font-weight: 600; letter-spacing: 0.1em; }
    .site-configuration .footer-locale-grid { gap: 18px; }
    .site-configuration .footer-locale-card { gap: 16px; padding: 20px; border-color: #e4eaf1; border-radius: 14px; background: #fff; }
    .site-configuration .footer-locale-card h4 { gap: 9px; margin-bottom: 2px; color: #49637e; font-size: 12px; font-weight: 550; }
    .site-configuration .footer-locale-card h4 span, .site-configuration .menu-lang-tag, .site-configuration .menu-editor-head h4 span { padding: 4px 7px; border: 1px solid #e2e9f1; border-radius: 6px; background: #f2f6fb; color: #8297ac; font-size: 9px; font-weight: 500; }
    .site-configuration .settings-form label { gap: 8px; color: #73869a; font-size: 11px; font-weight: 500; line-height: 1.5; }
    .site-configuration .settings-form input[type="text"], .site-configuration .settings-form input[type="url"], .site-configuration .settings-form textarea { min-width: 0; padding: 12px 13px; border: 1px solid #dfe7f0; border-radius: 10px; background: #fff; color: #425b74; font-size: 12px; font-weight: 400; line-height: 1.5; box-shadow: 0 2px 3px #17203302; }
    .site-configuration .settings-grid { gap: 18px; }
    .site-configuration .settings-grid[style] { padding-top: 8px; }
    .site-configuration .settings-group > .settings-grid > .span-2 { grid-column: auto; }
    .site-configuration .settings-group > .settings-grid > .span-2:only-child { grid-column: 1 / -1; }
    .site-configuration .form-actions { align-items: center; gap: 10px; margin-top: 2px; padding-top: 18px; border-top: 1px solid #e9eef4; }
    .site-configuration .form-actions button[type="submit"] { min-width: 154px; min-height: 42px; padding: 11px 20px; border: 1px solid #184570; border-radius: 11px; background: #184570; font-size: 12px; font-weight: 550; box-shadow: 0 4px 10px #1845700a; }
    .site-configuration .form-actions button[type="submit"]:hover { background: #123958; box-shadow: 0 6px 14px #18457012; }
    .site-configuration .form-actions .btn-undo { width: 42px; min-height: 42px; padding: 8px; border: 1px solid #e3eaf2; border-radius: 11px; background: #f5f8fc; color: #7d9bb8; font-size: 22px; }
    .site-configuration .menu-preview { aspect-ratio: auto; padding: 22px; background: linear-gradient(145deg, #18344f, #10253b); }
    .site-configuration .menu-preview .eyebrow { margin: 0 0 10px; color: #99b9d5; font-size: 9px; font-weight: 500; }
    .site-configuration .menu-preview h3 { font-size: 26px; font-weight: 400; line-height: 1.05; }
    .site-configuration .menu-preview p:not(.eyebrow) { margin-top: 12px; color: #a3bbcf; font-size: 10px; line-height: 1.7; }
    .site-configuration .menu-preview small { margin-top: 16px; color: #6e8ca7; font-size: 8px; letter-spacing: 0.1em; }
    .site-configuration .menu-tabs { gap: 22px; }
    .site-configuration .menu-editor-panel { padding: 22px; border-color: #e7ecf2; border-radius: 17px; background: #f8fafc; }
    .site-configuration .menu-editor-head { flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
    .site-configuration .menu-editor-head h4 { color: #607890; font-size: 13px; font-weight: 550; }
    .site-configuration .menu-hero-fields { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 0; }
    .site-configuration .menu-field-pair { gap: 14px; padding: 18px; border-color: #e4eaf1; border-radius: 14px; }
    .site-configuration .menu-field-pair:nth-last-child(-n+2) { grid-column: 1 / -1; }
    .site-configuration .menu-field-pair-title { color: #7b8fa4; font-size: 10px; font-weight: 600; letter-spacing: 0.04em; }
    .site-configuration .menu-field-pair-title::before, .site-configuration .menu-item-top strong::before { width: 6px; height: 6px; border-radius: 2px; background: #a4bad0; }
    .site-configuration .menu-items-list { gap: 16px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .site-configuration .menu-item { gap: 18px; min-width: 0; padding: 18px; border-color: #e1e8f0; border-radius: 14px; background: #fff; }
    .site-configuration .menu-item-top strong { gap: 8px; color: #5a748e; font-size: 12px; font-weight: 550; }
    .site-configuration .menu-item-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .site-configuration .menu-item-grid .route-field { grid-column: 1 / -1; grid-row: auto; }
    .site-configuration .menu-item-grid .route-field input { min-height: 0; }
    .site-configuration .menu-editor-head .btn-secondary { min-height: 36px; padding: 9px 13px; border: 1px solid #dce6f0; border-radius: 9px; background: #edf3fa; color: #557692; font-size: 11px; font-weight: 500; }
    .site-configuration .btn-danger-soft { min-height: 30px; padding: 6px 10px; border: 1px solid #f1e2e5; border-radius: 8px; background: #fcf5f6; color: #b47b86; font-size: 10px; font-weight: 500; }

    @media (max-width: 1359px) {
        .site-configuration .menu-items-list { grid-template-columns: 1fr; }
        .site-configuration .menu-hero-fields { grid-template-columns: 1fr; }
        .site-configuration .menu-field-pair:nth-last-child(-n+2) { grid-column: auto; }
    }

    @media (max-width: 800px) {
        .site-configuration > section { padding: 24px; gap: 24px; }
        .site-configuration .logo-settings { grid-template-columns: minmax(0, 1fr) 180px; }
        .site-configuration .footer-settings > div:first-child, .site-configuration .menu-settings > div:first-child { grid-template-columns: 1fr; gap: 0; }
        .site-configuration .footer-preview, .site-configuration .menu-preview { grid-column: 1; grid-row: auto; margin-top: 22px; }
        .site-configuration .footer-locale-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 560px) {
        .site-configuration { margin-top: 32px; }
        .site-configuration .section-title h2 { font-size: 23px; }
        .site-configuration > section { padding: 20px; border-radius: 20px; }
        .site-configuration h3[id] { gap: 10px; font-size: 19px; }
        .site-configuration .logo-settings { grid-template-columns: 1fr; }
        .site-configuration .image-card { min-height: 180px; }
        .site-configuration .settings-group, .site-configuration .menu-editor-panel { padding: 16px; }
        .site-configuration .footer-locale-card, .site-configuration .menu-field-pair, .site-configuration .menu-item { padding: 15px; }
        .site-configuration .settings-grid, .site-configuration .menu-field-pair, .site-configuration .menu-item-grid { grid-template-columns: 1fr; }
        .site-configuration .menu-field-pair-title { grid-column: 1; }
        .site-configuration .menu-item-grid .route-field { grid-column: 1; }
        .site-configuration .form-actions { justify-content: flex-end; flex-wrap: nowrap; }
        .site-configuration .form-actions button[type="submit"] { min-width: 0; flex: 1; }
        .site-configuration .footer-preview-body { grid-template-columns: 44px minmax(0, 1fr); }
    }
</style>

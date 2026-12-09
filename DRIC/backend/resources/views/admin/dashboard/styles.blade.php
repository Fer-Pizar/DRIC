@include('admin.partials.workspace-styles')
<style>
    .hero { display: block; margin-bottom: 34px; }
    .hero-main { padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none; }
    .eyebrow { font-size: 10px; font-weight: 650; letter-spacing: 0.16em; }
    h1 { max-width: none; font-size: clamp(30px, 3.2vw, 44px); font-weight: 650; line-height: 1.12; letter-spacing: -0.055em; }
    .lead { max-width: 650px; margin-top: 14px; font-size: 14px; line-height: 1.7; }
    .section-title { margin: 34px 0 18px; }
    .section-title h2 { color: var(--ink); font-size: 21px; font-weight: 600; letter-spacing: -0.035em; }
    .section-title p { margin-top: 7px; font-size: 13px; line-height: 1.6; }
    .grid { gap: 18px; }
    .card { position: relative; gap: 17px; min-height: 168px; padding: 25px 42px 25px 24px; border: 1px solid #e3e8ef; border-radius: 20px; background: #fff; box-shadow: 0 3px 8px #17203303; }
    .card::after { position: absolute; top: 23px; right: 20px; color: #b0bdca; font-size: 18px; content: "↗"; }
    .card:hover { transform: translateY(-3px); border-color: #bfd0e2; box-shadow: 0 12px 28px #17203309; }
    .card:only-child { grid-column: 1 / -1; }
    .card strong { margin: 1px 0 8px; font-size: 17px; font-weight: 600; letter-spacing: -0.025em; }
    .card span { font-size: 12px; line-height: 1.7; }
    .card .icon { width: 42px; height: 42px; border: 1px solid #e2ebf5; border-radius: 13px; background: #f0f5fa; color: var(--blue); }
    .card .icon svg { width: 20px; height: 20px; stroke-width: 1.6; }
    .card .icon.lock { border-color: #ece4eb; background: #f7f2f6; color: #887088; }
    .card .icon.user { border-color: #deece6; background: #f0f7f3; color: #628574; }
    .card span.tag { display: flex; margin-top: 16px; padding: 3px 8px; border: 1px solid #e8edf2; background: #f8f9fb; color: #8090a1; font-size: 9px; font-weight: 550; letter-spacing: 0.08em; }
    .logo-settings, .footer-settings, .menu-settings, .permission-note { gap: 26px; margin-top: 20px; padding: 28px; border: 1px solid #e3e8ef; border-radius: 22px; background: #fff; box-shadow: 0 3px 8px #17203303; }
    .logo-settings h3, .footer-settings h3, .menu-settings h3 { font-size: 20px; font-weight: 600; letter-spacing: -0.035em; }
    .logo-settings p, .footer-settings p { font-size: 13px; line-height: 1.7; }
    .settings-form label, .logo-form label { font-size: 12px; font-weight: 600; }
    .settings-group { border-color: #e5eaf0; background: #f8f9fb; }
    .settings-group-title { font-size: 11px; font-weight: 650; }
    .settings-form input[type="text"], .settings-form input[type="url"], .menu-hero-fields input, .menu-hero-fields textarea, .menu-item input { border-color: #dce3eb; border-radius: 10px; font-weight: 400; }
    .settings-form input:focus-visible, .menu-settings input:focus-visible, .menu-settings textarea:focus-visible { outline: 2px solid #7aaad1; outline-offset: 2px; }
    .dashboard-workspace button { font-weight: 600; }
    .permission-note { gap: 15px; margin-top: 28px; background: #edf1f5; border-color: transparent; }
    .permission-note .icon { width: 36px; height: 36px; border-radius: 11px; background: #e2e9f0; color: #6e8297; }
    .permission-note .icon svg { width: 17px; height: 17px; stroke-width: 1.6; }
    .permission-note strong { font-size: 12px; font-weight: 600; }
    .permission-note p { margin-top: 5px; font-size: 12px; line-height: 1.7; }

    @media (max-width: 1279px) {
        :root { --sidebar-width: 244px; }
        .dashboard-workspace .shell { padding: 30px 26px 40px; }
        .dashboard-topbar { padding-inline: 26px; }
        .logo-settings, .footer-settings, .menu-settings { grid-template-columns: 1fr; }
        .menu-preview { max-width: 360px; }
        .card { gap: 12px; padding-left: 20px; }
    }

    @media (max-width: 860px) {
        .dashboard-workspace .shell { padding: 28px 22px 36px; }
        .hero-main { padding: 0; }
        .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .card { grid-template-columns: 1fr; gap: 17px; }
        .logo-settings, .footer-settings, .menu-settings { padding: 22px; }
    }

    @media (max-width: 560px) {
        .dashboard-workspace .shell { padding: 26px 18px 32px; }
        .dashboard-topbar { min-height: 76px; padding-right: 18px; }
        .dashboard-topbar p { font-size: 11px; }
        .dashboard-topbar p > span { padding-inline: 5px; }
        .dashboard-topbar-actions { gap: 0; }
        .dashboard-role-pill { display: none; }
        .dashboard-topbar-actions > a { max-width: 94px; gap: 6px; font-size: 10px; }
        .hero { margin-bottom: 28px; }
        h1 { font-size: 32px; }
        .lead { font-size: 13px; }
        .grid { grid-template-columns: 1fr; gap: 12px; }
        .card { grid-template-columns: auto minmax(0, 1fr); gap: 15px; min-height: 0; padding: 21px 36px 21px 18px; }
        .card strong { font-size: 16px; }
        .section-title { gap: 10px; margin-top: 28px; }
        .section-title h2 { font-size: 20px; }
        .logo-settings, .footer-settings, .menu-settings, .permission-note { padding: 19px; border-radius: 18px; }
        .permission-note { display: flex; }
        .form-actions { flex-wrap: wrap; }
        .menu-preview { padding: 20px; }
        .menu-editor-panel { min-width: 0; padding: 12px; }
        .menu-editor-head { flex-wrap: wrap; }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-sidebar, .dashboard-nav-link, .card { transition: none; }
        .card:hover { transform: none; }
    }
</style>

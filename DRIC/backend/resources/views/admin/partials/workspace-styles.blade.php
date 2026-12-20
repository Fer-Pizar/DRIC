<style>
    :root {
        --blue: #184570;
        --blue-dark: #153553;
        --ink: #202f41;
        --muted: #738093;
        --line: #e5eaf0;
        --soft: #f5f7fa;
        --sidebar-width: 264px;
    }

    body {
        padding: 0;
        background: #f5f6f8;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    .admin-content-view .preview, .site-configuration .preview,
    .media-editor-modal .media-editor-stage, .admin-content-view .crop-frame,
    .admin-profile-view .profile-content .crop-stage, .site-configuration .footer-preview-logo {
        background: linear-gradient(145deg, #fff 0%, #f8fafc 65%, #eef3f8 100%);
        border-color: #dfe7ef;
    }
    .admin-content-view .preview .preview-empty, .site-configuration .preview .preview-empty {
        color: #64748b;
    }
    .admin-content-view .preview .preview-ruler, .site-configuration .preview .preview-ruler {
        background: #fffffff0;
        border: 1px solid #dfe7ef;
        color: #52677d;
    }
    .admin-content-view .preview .preview-ruler::before, .site-configuration .preview .preview-ruler::before {
        background: repeating-linear-gradient(90deg, #7b8fa3 0 1px, transparent 1px 7px);
    }

    button, input, textarea { font-family: inherit; }
    a, button, input, textarea { -webkit-tap-highlight-color: transparent; }
    a:focus-visible, button:focus-visible { outline: 3px solid #5ca6e9; outline-offset: 4px; }
    .dashboard-symbols { position: absolute; width: 0; height: 0; overflow: hidden; }
    .dashboard-skip-link { position: fixed; top: -80px; left: 16px; z-index: 110; padding: 14px 20px; border-radius: 12px; background: #fff; color: var(--ink); }
    .dashboard-skip-link:focus { top: 16px; }

    .dashboard-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 60;
        display: flex;
        flex-direction: column;
        width: var(--sidebar-width);
        height: 100dvh;
        padding: 28px 16px 18px;
        overflow-y: auto;
        overscroll-behavior: contain;
        background: linear-gradient(165deg, #173552, #122b44 75%);
        color: #f3f7fc;
        scrollbar-width: thin;
        scrollbar-color: #47617b transparent;
    }

    .dashboard-brand { display: flex; flex-shrink: 0; align-items: center; gap: 12px; padding: 0 8px 28px; color: inherit; text-decoration: none; }
    .dashboard-brand-mark { display: grid; flex: 0 0 44px; width: 44px; height: 44px; place-items: center; overflow: hidden; border: 1px solid #ffffff20; border-radius: 14px; background: #fff; }
    .dashboard-brand-mark img { width: 36px; height: 36px; object-fit: contain; }
    .dashboard-brand strong { display: block; font-size: 17px; font-weight: 650; letter-spacing: -0.5px; }
    .dashboard-brand strong span { color: #b9cde0; font-weight: 450; }
    .dashboard-brand small { display: block; margin-top: 5px; color: #a9bfd4; font-size: 11px; letter-spacing: 0.03em; }
    .dashboard-navigation { display: grid; align-content: start; gap: 4px; padding-bottom: 26px; }
    .dashboard-nav-heading { margin: 22px 12px 8px; color: #91a8bf; font-size: 10px; font-weight: 650; letter-spacing: 0.12em; text-transform: uppercase; }
    .dashboard-nav-heading:first-child { margin-top: 5px; }
    .dashboard-nav-link { display: flex; align-items: center; gap: 12px; min-height: 44px; padding: 11px 13px; border: 1px solid transparent; border-radius: 12px; color: #c5d3e1; font-size: 13px; font-weight: 450; text-decoration: none; transition: background 160ms ease, color 160ms ease; }
    .dashboard-nav-link svg { flex: 0 0 18px; width: 18px; height: 18px; stroke-width: 1.7; opacity: 0.8; }
    .dashboard-nav-link:hover { background: #ffffff0c; color: #fff; }
    .dashboard-nav-link.is-current { border-color: #ffffff13; background: #ffffff16; color: #fff; font-weight: 600; box-shadow: 0 3px 12px #081b2d18; }
    .dashboard-nav-link.is-current svg { opacity: 1; }

    .dashboard-sidebar .user-panel { flex-shrink: 0; margin-top: auto; padding: 19px 8px 0; border: 0; border-top: 1px solid #ffffff16; border-radius: 0; background: transparent; box-shadow: none; }
    .dashboard-sidebar :where(svg) { width: 22px; height: 22px; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; fill: none; }
    .dashboard-sidebar .identity { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .dashboard-sidebar .identity > div { min-width: 0; }
    .dashboard-sidebar .avatar { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto; width: 36px; height: 36px; overflow: hidden; border: 1px solid #ffffff20; border-radius: 12px; background: #ffffff10; box-shadow: none; }
    .dashboard-sidebar .avatar img { width: 100%; height: 100%; object-fit: cover; }
    .dashboard-sidebar .avatar svg { width: 19px; height: 19px; stroke-width: 1.6; }
    .dashboard-sidebar .identity h2 { margin: 0; color: #fff; font-size: 13px; font-weight: 600; line-height: 1.15; overflow-wrap: anywhere; }
    .dashboard-sidebar .identity p { margin-top: 4px; color: #9db3c8; font-size: 11px; overflow-wrap: anywhere; }
    .dashboard-sidebar .role-box { margin-top: 17px; padding: 12px; border: 1px solid #ffffff10; border-radius: 12px; background: #ffffff05; }
    .dashboard-sidebar .role-title { display: flex; align-items: center; gap: 7px; color: #dce7f1; font-size: 11px; font-weight: 550; }
    .dashboard-sidebar .role-title svg { width: 13px; height: 13px; stroke-width: 1.6; }
    .dashboard-sidebar .role-box p { margin-top: 5px; color: #95acc2; font-size: 11px; line-height: 1.55; }
    .dashboard-sidebar .panel-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 14px; }
    .dashboard-sidebar .profile-link { display: inline-flex; align-items: center; justify-content: center; width: 100%; text-decoration: none; }
    .dashboard-sidebar .logout { margin: 0; }
    .dashboard-sidebar .logout button { width: 100%; cursor: pointer; }
    .dashboard-sidebar .profile-link, .dashboard-sidebar .logout button { gap: 6px; min-height: 38px; height: 100%; padding: 9px 7px; border: 1px solid #ffffff16; border-radius: 10px; background: #ffffff08; color: #c5d7e8; font-size: 11px; font-weight: 500; box-shadow: none; }
    .dashboard-sidebar .profile-link svg { width: 14px; height: 14px; stroke-width: 1.7; }
    .dashboard-sidebar .profile-link:hover, .dashboard-sidebar .logout button:hover { transform: none; background: #ffffff14; border-color: #ffffff30; box-shadow: none; }
    .dashboard-sidebar .logout button { color: #f0b7ba; }

    .dashboard-workspace { min-width: 0; margin-left: var(--sidebar-width); }
    .dashboard-topbar { position: sticky; top: 0; z-index: 40; display: flex; justify-content: space-between; align-items: center; gap: 20px; min-height: 76px; padding: 16px 36px; border-bottom: 1px solid #e5e9efbb; background: #ffffffd9; backdrop-filter: blur(20px); }
    .dashboard-topbar p { margin: 0; color: #8b96a5; font-size: 12px; }
    .dashboard-topbar p > span { padding: 0 10px; color: #b7c1cd; }
    .dashboard-topbar p strong { color: #556376; font-weight: 500; }
    .dashboard-topbar-actions { display: flex; align-items: center; gap: 18px; }
    .dashboard-topbar-actions > a { display: inline-flex; align-items: center; gap: 12px; color: var(--blue); font-size: 12px; font-weight: 500; text-decoration: none; }
    .dashboard-topbar-actions > a:hover { text-decoration: underline; text-underline-offset: 4px; }
    .dashboard-role-pill { display: inline-flex; align-items: center; gap: 7px; padding: 6px 10px; border: 1px solid #dce7e3; border-radius: 999px; background: #f1f7f4; color: #537368; font-size: 10px; font-weight: 550; }
    .dashboard-role-pill::before { width: 5px; height: 5px; border-radius: 50%; background: #66a58c; content: ""; }
    .dashboard-workspace .shell { width: 100%; max-width: 1480px; margin: 0 auto; padding: 38px 36px 48px; }
    .dashboard-workspace .shell [id] { scroll-margin-top: 106px; }
    .dashboard-nav-toggle, .dashboard-nav-backdrop { display: none; }
    @media (max-width: 1279px) {
        :root { --sidebar-width: 244px; }
        .dashboard-workspace .shell { padding: 30px 26px 40px; }
        .dashboard-topbar { padding-inline: 26px; }
    }

    @media (max-width: 1023px) {
        .dashboard-workspace { margin-left: 0; }
        .dashboard-sidebar { width: min(290px, calc(100vw - 60px)); transform: translateX(-100%); visibility: hidden; transition: transform 220ms ease, visibility 220ms ease; }
        .dashboard-nav-open { overflow: hidden; }
        .dashboard-nav-open .dashboard-sidebar { transform: translateX(0); visibility: visible; }
        .dashboard-nav-toggle { position: fixed; top: 18px; left: 18px; z-index: 70; display: grid; place-items: center; width: 40px; min-height: 40px; padding: 9px; border: 1px solid #dce4ec; border-radius: 12px; background: #fff; color: #294c6b; box-shadow: 0 2px 5px #17203305; }
        .dashboard-nav-toggle svg { width: 20px; height: 20px; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; fill: none; }
        .dashboard-nav-toggle:hover { transform: none; background: #eff4f8; box-shadow: none; }
        .dashboard-nav-open .dashboard-nav-toggle { left: auto; right: 18px; }
        .dashboard-nav-open .dashboard-nav-backdrop { position: fixed; inset: 0; z-index: 50; display: block; width: 100%; height: 100dvh; padding: 0; border-radius: 0; background: #12263d66; backdrop-filter: blur(4px); }
        .dashboard-nav-backdrop:hover { transform: none; box-shadow: none; }
        .dashboard-topbar { padding-left: 78px; }
    }

    @media (max-width: 860px) {
        .dashboard-workspace .shell { padding: 28px 22px 36px; }
    }

    @media (max-width: 560px) {
        .dashboard-workspace .shell { padding: 26px 18px 32px; }
        .dashboard-topbar { min-height: 76px; padding-right: 18px; }
        .dashboard-topbar p { font-size: 11px; }
        .dashboard-topbar p > span { padding-inline: 5px; }
        .dashboard-topbar-actions { gap: 0; }
        .dashboard-role-pill { display: none; }
        .dashboard-topbar-actions > a { max-width: 94px; gap: 6px; font-size: 10px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-sidebar, .dashboard-nav-link { transition: none; }
    }
</style>

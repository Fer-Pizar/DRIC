@include('admin.partials.workspace-styles')
<style>
    .admin-content-view { margin: 0; padding: 0; }
    .admin-content-view *, .admin-content-view *::before, .admin-content-view *::after { box-sizing: border-box; }
    .admin-content-view .dashboard-topbar p { min-width: 0; line-height: 1.6; overflow-wrap: anywhere; }
    .admin-content-view .dashboard-topbar p > a { color: inherit; text-decoration: none; }
    .admin-content-view .dashboard-topbar p > a:hover { color: var(--blue); }
    .admin-content-view .dashboard-sidebar .logout { display: block; }
    .admin-content-view .dashboard-workspace { min-width: 0; }
    .admin-content-view .admin-content-shell { min-width: 0; }
    .admin-content-view .admin-content-shell > .topbar { flex-wrap: wrap; gap: 20px; }
    .admin-content-view .admin-content-shell > .topbar > div:first-child { min-width: 0; flex: 1 1 auto; }
    .admin-content-view .admin-content-shell > .topbar h1 { overflow-wrap: anywhere; }
    .admin-content-view .admin-content-shell > .container { max-width: 100%; padding: 28px; border: 1px solid #e3e8ef; border-radius: 22px; box-shadow: 0 3px 8px #17203303; }
    .admin-content-view .admin-content-shell > .container > .header { gap: 18px; flex-wrap: wrap; }
    .admin-content-view .admin-content-shell > .container h1 { font-size: clamp(28px, 3vw, 40px); line-height: 1.15; letter-spacing: -0.04em; }
    .admin-content-view .crop-modal, .admin-content-view .media-editor-modal { z-index: 120; }
    .admin-content-view .dashboard-workspace .sticky-actions { flex-wrap: wrap; gap: 12px; }

    @media (min-width: 1024px) and (max-width: 1279px) {
        .admin-content-view .language-grid, .admin-content-view .two-grid, .admin-content-view .three-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 560px) {
        .admin-content-view .admin-content-shell > .container { padding: 20px; border-radius: 18px; }
        .admin-content-view .dashboard-topbar { padding-block: 18px; }
    }
</style>
@if (request()->routeIs('admin.pages.*', 'admin.agreement-lists.*', 'admin.project-funding.*', 'admin.news.detail.*', 'admin.scholarship-items.*', 'admin.mobility-programs.*', 'admin.home-testimonials.*'))
    @include('admin.partials.editor-design-styles')
@endif

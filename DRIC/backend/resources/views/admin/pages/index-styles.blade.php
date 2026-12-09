<style>
    .admin-pages-view .dashboard-topbar p > a { color: inherit; text-decoration: none; }
    .admin-pages-view .dashboard-topbar p > a:hover { color: var(--blue); }
    .admin-pages-view .hero { display: flex; align-items: flex-start; justify-content: space-between; gap: 26px; margin-bottom: 32px; padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none; }
    .admin-pages-view .hero > div:first-child { min-width: 0; }
    .admin-pages-view .hero p:last-child { max-width: 650px; font-size: 14px; line-height: 1.7; }
    .admin-pages-view .hero-actions { flex-shrink: 0; gap: 8px; padding-top: 8px; }
    .admin-pages-view .btn { min-height: 41px; padding: 11px 16px; border: 1px solid transparent; border-radius: 11px; font-size: 12px; font-weight: 550; line-height: 1.4; text-align: center; }
    .admin-pages-view .btn-primary { border-color: #184570; background: #184570; box-shadow: 0 4px 10px #18457012; }
    .admin-pages-view .btn-primary:hover, .admin-pages-view .btn-content:hover { background: #113657; box-shadow: 0 5px 12px #18457015; }
    .admin-pages-view .btn-secondary { border-color: #dfe5ed; background: #fff; color: #52657a; }
    .admin-pages-view .btn-secondary:hover { border-color: #c2d2e2; background: #f6f9fc; }
    .admin-pages-view .group { margin-top: 32px; padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none; }
    .admin-pages-view .group-header { align-items: center; gap: 16px; margin-bottom: 20px; padding-bottom: 16px; border-color: #e2e7ee; }
    .admin-pages-view .group-header h2 { color: var(--ink); font-size: 20px; font-weight: 600; letter-spacing: -0.035em; }
    .admin-pages-view .group-header p { margin-top: 7px; font-size: 12px; line-height: 1.6; }
    .admin-pages-view .count-pill { padding: 6px 10px; border: 1px solid #e1e7ed; background: #fff; color: #78889a; font-size: 11px; font-weight: 500; }
    .admin-pages-view .page-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    .admin-pages-view .page-card { min-width: 0; min-height: 260px; padding: 23px; border-color: #e2e8ef; border-radius: 20px; background: #fff; box-shadow: 0 3px 8px #17203303; transition: border-color 160ms ease, box-shadow 160ms ease; }
    .admin-pages-view .page-card:hover { border-color: #c8d6e4; box-shadow: 0 8px 22px #17203307; }
    .admin-pages-view .card-top { gap: 12px; }
    .admin-pages-view .card-top > div { min-width: 0; }
    .admin-pages-view .page-id { color: #8a98a8; font-size: 10px; font-weight: 500; letter-spacing: 0.04em; }
    .admin-pages-view .page-card h3 { margin: 11px 0 10px; font-size: 21px; font-weight: 600; line-height: 1.25; letter-spacing: -0.035em; overflow-wrap: anywhere; }
    .admin-pages-view .slug { padding: 5px 8px; border: 1px solid #e9edf2; border-radius: 8px; background: #f7f9fb; color: #8290a1; font-size: 10px; }
    .admin-pages-view .status { padding: 5px 8px; border: 1px solid transparent; font-size: 9px; font-weight: 600; letter-spacing: 0.06em; line-height: 1.4; }
    .admin-pages-view .status-published { border-color: #dbece3; background: #f0f8f3; color: #638772; }
    .admin-pages-view .status-draft { border-color: #efe5cd; background: #fcf8ef; color: #a38a50; }
    .admin-pages-view .status-archived { border-color: #eadfe3; background: #f8f2f4; color: #a17383; }
    .admin-pages-view .meta-grid { gap: 10px; margin-top: 22px; }
    .admin-pages-view .meta { min-width: 0; padding: 12px; border: 1px solid #edf0f4; border-radius: 11px; background: #f8fafc; }
    .admin-pages-view .meta span { margin-bottom: 6px; color: #91a0b0; font-size: 9px; font-weight: 550; letter-spacing: 0.06em; }
    .admin-pages-view .meta strong { color: #5e7185; font-size: 11px; font-weight: 500; line-height: 1.6; }
    .admin-pages-view .actions { padding-top: 22px; }
    .admin-pages-view .btn-content { gap: 12px; width: 100%; border-color: #e2eaf3; background: #f0f5fa; color: #285176; }
    .admin-pages-view .btn-content::after { font-size: 15px; content: "↗"; }
    .admin-pages-view .btn-content:hover { border-color: #c3d6e8; background: #e6eff8; color: #153b5e; }
    .admin-pages-view .empty { padding: 40px 24px; border: 1px solid #e2e8ef; border-radius: 20px; color: #8795a5; font-size: 14px; line-height: 1.7; }
    .admin-pages-view .alert { border-color: #d8eadd; border-radius: 14px; background: #f0f8f3; color: #537b61; font-size: 13px; font-weight: 500; }

    @media (max-width: 1150px) {
        .admin-pages-view .hero { align-items: stretch; flex-direction: column; gap: 18px; }
        .admin-pages-view .hero-actions { justify-content: flex-start; padding-top: 0; }
    }

    @media (max-width: 760px) {
        .admin-pages-view .page-grid { grid-template-columns: 1fr; gap: 14px; }
        .admin-pages-view .group-header { align-items: flex-start; flex-direction: row; }
    }

    @media (max-width: 640px) {
        .admin-pages-view .hero-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); width: 100%; }
        .admin-pages-view .hero-actions > a:only-child { grid-column: 1 / -1; }
        .admin-pages-view .hero { margin-bottom: 26px; }
        .admin-pages-view .hero p:last-child { font-size: 13px; }
        .admin-pages-view .page-card { min-height: 0; padding: 20px; }
        .admin-pages-view .card-top { flex-direction: row; }
        .admin-pages-view .page-card h3 { font-size: 20px; }
        .admin-pages-view .meta-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .admin-pages-view .group-header h2 { font-size: 19px; overflow-wrap: anywhere; }
        .admin-pages-view .group-header .count-pill { margin-top: 2px; }
    }

    @media (max-width: 359px) {
        .admin-pages-view .page-card { padding: 16px; }
        .admin-pages-view .card-top { flex-direction: column; }
        .admin-pages-view .meta-grid { grid-template-columns: 1fr; }
    }

    @media (prefers-reduced-motion: reduce) {
        .admin-pages-view .page-card { transition: none; }
    }
</style>

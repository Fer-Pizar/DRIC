@include('admin.partials.content-styles')
<style>
    .admin-management-view .dashboard-sidebar .identity h2 { padding: 0; border: 0; }
    .admin-management-view .header { align-items: flex-start; flex-wrap: wrap; gap: 18px; }
    .admin-management-view .header > div { min-width: 0; }
    .admin-management-view .header-actions, .admin-management-view .actions { flex-wrap: wrap; }
    .admin-management-view .table-wrap { max-width: 100%; overflow-x: auto; }
    .admin-management-view th { color: #718196; font-size: 11px; font-weight: 600; letter-spacing: 0.05em; }
    .admin-management-view td { color: #4c6075; font-size: 13px; line-height: 1.6; }
    .admin-management-view th, .admin-management-view td { border-color: #e9edf2; }
    .admin-management-view th { background: #f6f8fb; }
    .admin-management-view .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 41px; padding: 11px 16px; border-radius: 11px; font-family: inherit; font-size: 12px; font-weight: 550; line-height: 1.4; }
    .admin-management-view .btn-primary { background: #184570; color: #fff; }
    .admin-management-view .btn-secondary { border: 1px solid #dfe5ed; background: #f7f9fc; color: #52657a; }
    .admin-management-view .btn-edit { display: inline-flex; align-items: center; justify-content: center; border: 1px solid #dce8f4; border-radius: 9px; background: #eef4fa; color: #285176; font-size: 12px; text-decoration: none; }
    .admin-management-view .btn-danger { border: 1px solid #f2dfe2; border-radius: 9px; background: #fbf0f2; color: #a74756; font-family: inherit; font-size: 12px; }
    .admin-management-view .notice { border: 1px solid #e2e9f1; border-radius: 14px; background: #f5f8fc; color: #718196; font-size: 13px; line-height: 1.7; }
    .admin-management-view label.permission { font-size: 13px; line-height: 1.5; }

    @media (min-width: 1024px) and (max-width: 1199px) {
        .admin-management-view .section-grid, .admin-management-view .roles-list { grid-template-columns: 1fr; }
    }

    @media (max-width: 640px) {
        .admin-management-view .header { align-items: stretch; }
        .admin-management-view .header-actions { width: 100%; }
        .admin-management-view .table-wrap { margin-top: 18px; }
    }
</style>
@if (request()->routeIs('admin.permissions.index', 'admin.roles.create', 'admin.roles.edit', 'admin.users.create', 'admin.users.edit'))
    @include('admin.partials.management-detail-styles')
@endif

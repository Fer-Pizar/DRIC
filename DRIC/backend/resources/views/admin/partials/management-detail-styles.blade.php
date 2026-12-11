<style>
    .admin-management-view .admin-content-shell > .container { background: #fff; }
    .admin-management-view .admin-content-shell .header { align-items: center; margin-bottom: 26px; padding-bottom: 24px; border-bottom: 1px solid #e9edf2; }
    .admin-management-view .admin-content-shell h1 { color: #202f41; font-weight: 650; }
    .admin-management-view .admin-content-shell h2,
    .admin-management-view .admin-content-shell .roles-title { color: #405b76; font-size: 16px; font-weight: 600; letter-spacing: -0.02em; }
    .admin-management-view .admin-content-shell .muted,
    .admin-management-view .admin-content-shell .hint { color: #738093; font-size: 13px; line-height: 1.7; }
    .admin-management-view .admin-content-shell .field-card,
    .admin-management-view .admin-content-shell .permission-group,
    .admin-management-view .admin-content-shell .form-section { padding: 22px; border: 1px solid #e4eaf1; border-radius: 16px; background: #f8fafc; }
    .admin-management-view .admin-content-shell form,
    .admin-management-view .admin-content-shell .user-form-card { gap: 22px; }
    .admin-management-view .admin-content-shell .section-head { margin-bottom: 20px; }
    .admin-management-view .admin-content-shell .permission-group { gap: 20px; }
    .admin-management-view .admin-content-shell .field { gap: 9px; }
    .admin-management-view .admin-content-shell .field label,
    .admin-management-view .admin-content-shell .field label strong { color: #526b84; font-size: 13px; font-weight: 550; }
    .admin-management-view .admin-content-shell .field input[type="text"],
    .admin-management-view .admin-content-shell .field input[type="email"],
    .admin-management-view .admin-content-shell .field input[type="password"] { min-width: 0; min-height: 48px; padding: 12px 14px; border: 1px solid #dce5ef; border-radius: 11px; background: #fff; color: #354f6b; font-family: inherit; font-size: 14px; font-weight: 400; }
    .admin-management-view .admin-content-shell .field input::placeholder { color: #8998aa; }
    .admin-management-view .admin-content-shell .field input:focus-visible { border-color: #6a96bb; outline: 3px solid #e5eff8; outline-offset: 1px; }
    .admin-management-view .admin-content-shell label.permission,
    .admin-management-view .admin-content-shell .role-option { align-items: center; gap: 12px; padding: 13px 15px; border: 1px solid #e3e9f1; border-radius: 11px; background: #fff; color: #52657a; font-size: 13px; font-weight: 500; line-height: 1.5; cursor: pointer; }
    .admin-management-view .admin-content-shell label.permission:hover,
    .admin-management-view .admin-content-shell .role-option:hover { border-color: #b9cde0; background: #fbfdff; }
    .admin-management-view .admin-content-shell label.permission:has(input:checked),
    .admin-management-view .admin-content-shell .role-option:has(input:checked) { border-color: #b9cde0; background: #eef4fa; color: #285176; }
    .admin-management-view .admin-content-shell input[type="checkbox"] { flex-shrink: 0; width: 16px; height: 16px; margin: 0; accent-color: #285176; }
    .admin-management-view .admin-content-shell label.permission span,
    .admin-management-view .admin-content-shell .role-option span { min-width: 0; overflow-wrap: anywhere; }
    .admin-management-view .admin-content-shell .actions { gap: 12px; margin-top: 2px; padding-top: 22px; border-top: 1px solid #e9edf2; }
    .admin-management-view .admin-content-shell .btn-primary:hover { background: #153553; }
    .admin-management-view .admin-content-shell .btn-secondary:hover { background: #eef3f8; }
    .admin-management-view .admin-content-shell .notice { padding: 16px 18px; }
    .admin-management-view .admin-content-shell th { padding: 14px 16px; }
    .admin-management-view .admin-content-shell td { padding: 16px; }
    .admin-management-view .admin-content-shell td strong { color: #405b76; font-weight: 600; }
    .admin-management-view .admin-content-shell tbody tr:hover { background: #fafbfd; }
    .admin-management-view .admin-content-shell td .btn-danger { min-height: 38px; padding: 8px 12px; font-weight: 550; }
    @media (min-width: 1024px) and (max-width: 1199px) {
        .admin-management-view .admin-content-shell .permission-group .grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .admin-management-view .admin-content-shell .header { align-items: stretch; gap: 18px; padding-bottom: 20px; }
        .admin-management-view .admin-content-shell .field-card,
        .admin-management-view .admin-content-shell .permission-group,
        .admin-management-view .admin-content-shell .form-section { padding: 16px; border-radius: 13px; }
        .admin-management-view .admin-content-shell .actions { display: flex; flex-direction: column; }
    }
</style>

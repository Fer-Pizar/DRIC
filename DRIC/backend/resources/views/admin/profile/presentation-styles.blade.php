<style>
    body.admin-profile-view { padding: 0; background: #f5f6f8; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    .admin-profile-view .profile-content .topbar { flex-wrap: wrap; gap: 20px; margin-bottom: 24px; padding: 28px; border: 1px solid #e3e8ef; border-radius: 22px; background: #fff; }
    .admin-profile-view .profile-content .eyebrow { margin-bottom: 10px; color: #738093; font-size: 10px; font-weight: 550; letter-spacing: 0.14em; }
    .admin-profile-view .profile-content h1 { color: #202f41; font-size: clamp(28px, 3vw, 40px); font-weight: 600; line-height: 1.15; }
    .admin-profile-view .profile-content .layout { grid-template-columns: minmax(230px, 0.7fr) minmax(0, 1.7fr); align-items: stretch; gap: 24px; }
    .admin-profile-view .profile-content .panel,
    .admin-profile-view .profile-content .form-card { align-self: stretch; min-width: 0; padding: 28px; border: 1px solid #e3e8ef; border-radius: 22px; background: #fff; box-shadow: 0 3px 8px #17203303; }
    .admin-profile-view .profile-content .form-card { display: flex; flex-direction: column; gap: 26px; }
    .admin-profile-view .profile-content .avatar { border-color: #e7edf3; border-radius: 32px; background: linear-gradient(145deg, #fff, #eef3f8); color: #70859a; box-shadow: none; }
    .admin-profile-view .profile-content .panel h2 { color: #405b76; font-size: 20px; font-weight: 600; overflow-wrap: anywhere; }
    .admin-profile-view .profile-content .panel p { color: #738093; font-size: 13px; line-height: 1.7; overflow-wrap: anywhere; }
    .admin-profile-view .profile-content .role-pill { border: 1px solid #dce8e3; background: #f1f7f4; color: #52786a; font-size: 10px; font-weight: 550; letter-spacing: 0.04em; }
    .admin-profile-view .profile-content .field { min-width: 0; gap: 9px; }
    .admin-profile-view .profile-content .grid { row-gap: 24px; }
    .admin-profile-view .profile-content .field label { color: #526b84; font-size: 13px; font-weight: 550; text-transform: none; }
    .admin-profile-view .profile-content .field input { min-width: 0; border-color: #dce5ef; border-radius: 11px; color: #354f6b; font-family: inherit; font-size: 14px; }
    .admin-profile-view .profile-content .field input:focus { border-color: #789bb8; outline: 3px solid #e8f0f7; }
    .admin-profile-view .profile-content .hint { color: #738093; font-size: 13px; font-weight: 400; line-height: 1.7; }
    .admin-profile-view .profile-content .btn { border-radius: 11px; font-size: 13px; font-weight: 550; transition: background 0.18s ease; }
    .admin-profile-view .profile-content .btn:hover { transform: none; }
    .admin-profile-view .profile-content .btn-primary { background: #184570; color: #fff; box-shadow: none; }
    .admin-profile-view .profile-content .btn-primary:hover { background: #153553; }
    .admin-profile-view .profile-content .btn-secondary { border: 1px solid #dfe5ed; background: #f7f9fc; color: #52657a; box-shadow: none; }
    .admin-profile-view .profile-content .btn-secondary:hover { background: #eef3f8; }
    .admin-profile-view .profile-content .btn:focus-visible,
    .admin-profile-view .profile-content .photo-control:focus-within .photo-picker { outline: 3px solid #6fa0c6; outline-offset: 3px; }
    .admin-profile-view .profile-content .actions { width: 100%; margin-top: auto; padding-top: 22px; border-top: 1px solid #e9edf2; }
    .profile-content .user-password-field { position: relative; min-width: 0; }
    .admin-profile-view .profile-content .field .user-password-field input { padding-right: 50px; }
    .profile-content .user-password-toggle { position: absolute; top: 50%; right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; padding: 0; border: 0; border-radius: 8px; background: transparent; color: #738093; transform: translateY(-50%); cursor: pointer; }
    .profile-content .user-password-toggle:hover { background: #eef4fa; color: #285176; }
    .profile-content .user-password-toggle:focus-visible { outline: 2px solid #6fa0c6; outline-offset: 1px; }
    .profile-content .user-password-toggle svg { width: 20px; height: 20px; stroke-width: 1.7; }
    .profile-content .user-password-toggle .eye-open, .profile-content .user-password-toggle[aria-pressed="true"] .eye-closed { display: none; }
    .profile-content .user-password-toggle[aria-pressed="true"] .eye-open { display: block; }
    .admin-profile-view .profile-content .alert { border-color: #dce8e3; border-radius: 13px; background: #f1f7f4; color: #52786a; box-shadow: none; font-size: 13px; font-weight: 500; }
    .admin-profile-view .profile-content .crop-modal { z-index: 120; }
    @media (min-width: 1024px) and (max-width: 1199px) {
        .admin-profile-view .profile-content .grid,
        .admin-profile-view .profile-content .password-row { grid-template-columns: 1fr; }
    }
    @media (max-width: 820px) {
        .admin-profile-view .profile-content .layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 560px) {
        .admin-profile-view .profile-content .topbar,
        .admin-profile-view .profile-content .panel,
        .admin-profile-view .profile-content .form-card { padding: 22px; border-radius: 18px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .admin-profile-view .profile-content .btn { transition: none; }
    }
</style>

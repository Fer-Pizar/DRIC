<style>
        * { box-sizing: border-box; }
        body { min-height: 100svh; padding: 40px; background: #f2f4f7; color: #202f41; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; -webkit-font-smoothing: antialiased; }
        .login-layout { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: min(1120px, 100%); min-height: 710px; border: 1px solid #dfe5ed; border-radius: 28px; background: #fff; box-shadow: 0 24px 80px #18344b0c; overflow: hidden; }
        .institution { position: relative; display: flex; flex-direction: column; justify-content: space-between; gap: 60px; padding: 48px; overflow: hidden; background: radial-gradient(ellipse at 100% 100%, #2c536b 0%, transparent 65%), #14324b; color: #fff; }
        .institution::before, .institution::after { position: absolute; width: 540px; height: 540px; border: 1px solid #ffffff0c; border-radius: 50%; content: ""; pointer-events: none; }
        .institution::before { right: -290px; bottom: -230px; }
        .institution::after { right: -240px; bottom: -280px; }
        .institution > * { position: relative; z-index: 1; }
        .institution-brand { display: flex; align-items: center; gap: 14px; }
        .institution-brand img { width: 58px; height: 58px; padding: 4px; border-radius: 50%; background: #fff; object-fit: contain; }
        .institution-brand strong { display: block; font-size: 19px; font-weight: 600; letter-spacing: 0.03em; }
        .institution-brand span { display: block; margin-top: 5px; color: #afc3d3; font-size: 12px; letter-spacing: 0.02em; }
        .institution-kicker { margin: 0 0 22px; color: #b6cddd; font-size: 11px; font-weight: 500; letter-spacing: 0.18em; text-transform: uppercase; }
        .institution h2 { max-width: 390px; margin: 0; color: #fff; font-size: clamp(32px, 3.4vw, 46px); font-weight: 450; line-height: 1.15; letter-spacing: -0.045em; text-wrap: balance; }
        .institution-rule { width: 44px; height: 2px; margin: 30px 0 24px; background: #b9a17a; }
        .institution-copy { max-width: 290px; margin: 0; color: #bed0de; font-size: 14px; line-height: 1.8; }
        .institution-footer { display: flex; align-items: center; gap: 10px; color: #afc3d3; font-size: 11px; letter-spacing: 0.04em; }
        .institution-footer::before { width: 6px; height: 6px; border-radius: 50%; background: #b9a17a; content: ""; }
        .card { align-self: center; width: 100%; min-width: 0; padding: 54px 48px; border: 0; border-radius: 0; background: #fff; box-shadow: none; }
        .brand { gap: 0; margin-bottom: 22px; }
        .logo-slot { display: none; }
        .eyebrow { margin-bottom: 12px; color: #70849a; font-size: 10px; font-weight: 600; letter-spacing: 0.17em; }
        h1 { max-width: 360px; margin-bottom: 0; color: #202f41; font-size: clamp(28px, 2.6vw, 36px); font-weight: 600; line-height: 1.15; letter-spacing: -0.045em; }
        .page-copy { margin-bottom: 32px; color: #738093; font-size: 14px; line-height: 1.8; }
        label { margin-bottom: 10px; color: #405870; font-size: 13px; font-weight: 550; }
        input[type="email"], input[type="password"], .password-field input { min-height: 50px; padding: 13px 15px; border: 1px solid #dce5ee; border-radius: 10px; background: #fbfcfe; color: #273f57; font-family: inherit; font-size: 16px; }
        .password-field input { padding-right: 50px; }
        input[type="email"]:focus, input[type="password"]:focus, .password-field input:focus { border-color: #789bb8; background: #fff; outline: 3px solid #e8f0f7; }
        .remember { gap: 9px; margin-top: 4px; margin-bottom: 18px; }
        .remember input { width: 16px; height: 16px; margin: 0; accent-color: #184570; }
        .remember label { color: #738093; font-size: 13px; }
        .form-links { margin-bottom: 26px; }
        .form-links a { color: #285176; font-size: 12px; font-weight: 550; }
        button { min-height: 50px; border-radius: 10px; background: #184570; font-family: inherit; font-size: 14px; font-weight: 600; box-shadow: 0 4px 10px #18457012; transition: background 0.18s ease; }
        button:hover { transform: none; background: #153553; box-shadow: 0 4px 10px #18457012; }
        button:focus-visible, a:focus-visible { outline: 3px solid #6fa0c6; outline-offset: 4px; }
        .password-toggle { color: #7d8fa2; }
        .password-toggle:hover, .password-toggle:focus-visible { background: #eef4fa; color: #285176; box-shadow: none; }
        .password-toggle:focus-visible { outline: 2px solid #6fa0c6; outline-offset: 1px; }
        .security-panel { padding: 16px; border-color: #dce5ee; border-radius: 13px; background: #f5f8fc; box-shadow: none; }
        .security-icon { width: 40px; height: 40px; border-radius: 12px; background: #184570; box-shadow: none; }
        .security-panel h2 { font-size: 16px; font-weight: 600; }
        .security-panel p, .security-panel__note { font-size: 13px; line-height: 1.65; }
        .security-panel__note { color: #285176; font-weight: 500; }
        .alert { border-radius: 10px; font-size: 13px; font-weight: 500; }
        .error { font-size: 13px; line-height: 1.6; }
        @media (max-width: 900px) {
            body { padding: 24px; }
            .institution { padding: 36px 30px; }
            .institution h2 { font-size: 34px; }
            .card { padding: 40px 30px; }
        }
        @media (max-width: 700px) {
            body { padding: 20px; }
            .login-layout { grid-template-columns: 1fr; min-height: auto; max-width: 480px; border-radius: 22px; }
            .institution { gap: 0; padding: 24px 26px; }
            .institution-brand img { width: 48px; height: 48px; }
            .institution-brand strong { font-size: 17px; }
            .institution-message, .institution-footer { display: none; }
            .card { padding: 32px 26px; }
            .brand { align-items: flex-start; flex-direction: row; }
            .page-copy { margin-bottom: 26px; }
            h1 { font-size: 30px; }
        }
        @media (prefers-reduced-motion: reduce) {
            button { transition: none; }
        }
</style>

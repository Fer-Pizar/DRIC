    <style>
        * { box-sizing: border-box; }
        body { display: grid; place-items: center; min-height: 100svh; margin: 0; padding: 40px; background: #f2f4f7; color: #202f41; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; -webkit-font-smoothing: antialiased; }
        .shell { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: min(1120px, 100%); min-height: 610px; overflow: hidden; border: 1px solid #dfe5ed; border-radius: 28px; background: #fff; box-shadow: 0 24px 80px #18344b0c; }
        .visual { display: flex; flex-direction: column; justify-content: space-between; gap: 40px; min-width: 0; padding: 48px; background: radial-gradient(ellipse at 100% 100%, #2c536b 0%, transparent 65%), #14324b; color: #fff; }
        .brand { display: flex; align-items: center; gap: 14px; }
        .logo { display: grid; place-items: center; flex-shrink: 0; width: 58px; height: 58px; padding: 4px; overflow: hidden; border-radius: 50%; background: #fff; }
        .logo img { width: 100%; height: 100%; object-fit: contain; }
        .brand-text { display: grid; gap: 5px; min-width: 0; }
        .brand-text strong { font-size: 17px; font-weight: 600; letter-spacing: 0.02em; }
        .brand-text span { color: #afc3d3; font-size: 12px; line-height: 1.5; }
        .illustration-card { display: grid; place-items: center; flex: 1; min-width: 0; padding: 10px 0; }
        .robot-image { width: min(340px, 100%); max-height: 360px; object-fit: contain; filter: drop-shadow(0 12px 24px #071c2c25); }
        .robot-placeholder { display: grid; place-items: center; gap: 12px; color: #bed0de; text-align: center; }
        .robot-placeholder svg { width: 76px; height: 76px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
        .robot-placeholder span { max-width: 250px; font-size: 13px; line-height: 1.7; }
        .content { display: flex; flex-direction: column; justify-content: center; min-width: 0; padding: 54px 48px; }
        .status { display: grid; place-items: center; width: 46px; height: 46px; margin-bottom: 24px; border: 1px solid #dce5ee; border-radius: 13px; background: #f5f8fc; color: #285176; }
        .status svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
        h1 { margin: 0; color: #202f41; font-size: clamp(30px, 2.8vw, 38px); font-weight: 600; line-height: 1.15; letter-spacing: -0.045em; text-wrap: balance; }
        .message { margin: 22px 0 0; color: #738093; font-size: 14px; line-height: 1.8; }
        .hint { margin-top: 24px; padding: 16px; border: 1px solid #e2e9f1; border-radius: 12px; background: #f5f8fc; color: #526b84; font-size: 13px; line-height: 1.7; }
        .actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 28px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; min-height: 50px; padding: 13px 14px; border: 1px solid #dce5ee; border-radius: 10px; background: #f7f9fc; color: #52657a; font-size: 13px; font-weight: 550; line-height: 1.4; text-align: center; text-decoration: none; transition: background 0.18s ease; }
        .btn:hover { background: #eef3f8; }
        .btn-primary { border-color: #184570; background: #184570; color: #fff; box-shadow: 0 4px 10px #18457012; }
        .btn-primary:hover { background: #153553; }
        .btn:focus-visible { outline: 3px solid #6fa0c6; outline-offset: 4px; }
        .btn svg { flex-shrink: 0; width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        @media (max-width: 900px) {
            body { padding: 24px; }
            .visual { padding: 36px 30px; }
            .content { padding: 40px 30px; }
            .actions { grid-template-columns: 1fr; }
        }
        @media (max-width: 700px) {
            body { padding: 20px; }
            .shell { grid-template-columns: 1fr; max-width: 480px; min-height: auto; border-radius: 22px; }
            .visual { gap: 20px; padding: 24px 26px 16px; }
            .logo { width: 48px; height: 48px; }
            .robot-image { width: min(200px, 100%); max-height: 180px; }
            .illustration-card { padding: 0; }
            .content { padding: 30px 26px 32px; }
            h1 { font-size: 30px; }
            .status { margin-bottom: 20px; }
            .message { margin-top: 18px; }
            .actions { margin-top: 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .btn { transition: none; }
        }
    </style>

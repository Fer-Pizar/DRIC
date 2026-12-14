<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light only">
    <title>Restablecer contraseña - Panel DRIC</title>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&amp;family=Lexend:wght@400;600&amp;display=swap" rel="stylesheet">
    <style>
        @media only screen and (max-width: 520px) {
            .email-outer { padding: 20px 12px !important; }
            .email-padding { padding: 28px 24px !important; }
            .email-footer { padding: 22px 24px !important; }
            .email-title { font-size: 26px !important; }
        }
    </style>
</head>
<body bgcolor="#f2f4f7" style="margin:0; padding:0; background-color:#f2f4f7; color:#202f41; font-family:'Comfortaa', Arial, Helvetica, sans-serif;">
    <div style="display:none; max-height:0; overflow:hidden; font-size:1px; line-height:1px; color:#f2f4f7;">Recupera el acceso al Panel DRIC. Tu enlace es de un solo uso y vence en {{ $expires }} minutos.</div>
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#f2f4f7" style="width:100%; background-color:#f2f4f7; border-collapse:collapse;">
        <tr>
            <td class="email-outer" align="center" style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; padding:40px 16px;">
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="width:100%; max-width:600px; table-layout:fixed; overflow:hidden; border:1px solid #dfe5ed; border-radius:20px; background-color:#ffffff; border-spacing:0;">
                    <tr>
                        <td class="email-padding" align="center" bgcolor="#14324b" style="font-family:'Lexend', Arial, Helvetica, sans-serif; padding:38px 40px; border-radius:19px 19px 0 0; background-color:#14324b; background-image:linear-gradient(120deg,#14324b 0%,#29344e 45%,#7b2838 100%); color:#ffffff; text-align:center;">
                            <p style="margin:0 0 16px; color:#ffffff; font-family:'Lexend', Arial, Helvetica, sans-serif; font-size:28px; font-weight:600; line-height:1.4; letter-spacing:0.04em; text-align:center;">DRIC · UMSS</p>
                            <p style="margin:0; color:#e5edf4; font-family:'Lexend', Arial, Helvetica, sans-serif; font-size:12px; font-weight:400; line-height:1.8; text-align:center;">Dirección de Relaciones Internacionales y Convenios</p>
                            <p style="margin:6px 0 0; color:#e5edf4; font-family:'Lexend', Arial, Helvetica, sans-serif; font-size:12px; font-weight:400; line-height:1.8; letter-spacing:0.02em; text-align:center;">Universidad Mayor de San Simón</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-padding" bgcolor="#ffffff" style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; padding:36px 40px; background-color:#ffffff; color:#202f41;">
                            <p style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:0 0 14px; color:#52657a; font-size:11px; font-weight:700; line-height:1.6; letter-spacing:0.12em; text-transform:uppercase;">Acceso al panel administrativo</p>
                            <h1 class="email-title" style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:0 0 24px; color:#202f41; font-size:28px; font-weight:700; line-height:1.25; letter-spacing:-0.02em;">Restablecer contraseña</h1>
                            <p style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:0 0 14px; color:#354f6b; font-size:15px; font-weight:400; line-height:1.8;">Hola {{ $user->name ?? 'usuario' }},</p>
                            <p style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:0 0 28px; color:#354f6b; font-size:15px; font-weight:400; line-height:1.8;">Recibimos una solicitud para recuperar el acceso al Panel DRIC. Usa el siguiente botón para elegir una nueva contraseña.</p>
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="width:100%; border-spacing:0;">
                                <tr>
                                    <td align="center" bgcolor="#184570" style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; border:1px solid #184570; border-radius:10px; background-color:#184570; color:#ffffff;">
                                        <a href="{{ $resetUrl }}" style="display:block; padding:16px 20px; border-radius:10px; background-color:#184570; color:#ffffff; font-family:'Comfortaa', Arial, Helvetica, sans-serif; font-size:15px; font-weight:700; line-height:1.5; letter-spacing:normal; text-align:center; text-decoration:none;"><span style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; color:#ffffff;">Restablecer contraseña</span></a>
                                    </td>
                                </tr>
                            </table>
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="width:100%; margin-top:26px; border-spacing:0;">
                                <tr>
                                    <td bgcolor="#f5f8fc" style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; padding:18px 20px; border:1px solid #e2e9f1; border-radius:12px; background-color:#f5f8fc; color:#405b76;">
                                        <p style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:0 0 6px; color:#405b76; font-size:13px; font-weight:700; line-height:1.7;">Válido durante {{ $expires }} minutos</p>
                                        <p style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:0; color:#405b76; font-size:13px; font-weight:400; line-height:1.7;">El enlace se puede utilizar una sola vez.</p>
                                    </td>
                                </tr>
                            </table>
                            <p style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:24px 0 0; color:#52657a; font-size:13px; font-weight:400; line-height:1.8;">Si no solicitaste este cambio, puedes ignorar el mensaje. Tu contraseña actual sigue vigente hasta que confirmes una nueva.</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-footer" bgcolor="#f8fafc" style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; padding:22px 40px; border-top:1px solid #e2e9f1; border-radius:0 0 19px 19px; background-color:#f8fafc; color:#52657a;">
                            <p style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:0 0 8px; color:#52657a; font-size:12px; font-weight:400; line-height:1.8;">Si el enlace ha vencido, solicita uno nuevo desde el acceso al Panel DRIC.</p>
                            <p style="font-family:'Comfortaa', Arial, Helvetica, sans-serif; margin:0; color:#52657a; font-size:11px; font-weight:400; line-height:1.7;">Panel DRIC · Universidad Mayor de San Simón</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

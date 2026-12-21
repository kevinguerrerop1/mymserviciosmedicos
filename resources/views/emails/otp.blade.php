<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Código de Verificación</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: Arial, Helvetica, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f6f9; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table width="100%" max-width="500" cellpadding="0" cellspacing="0"
                    style="max-width: 500px; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">

                    <!-- Encabezado -->
                    <tr>
                        <td style="background-color: #0d6efd; padding: 24px; text-align: center;">
                            <h2 style="margin: 0; color: #ffffff; font-size: 20px; font-weight: 600;">
                                M&amp;M Servicios Médicos
                            </h2>
                            <p style="margin: 4px 0 0; color: #dbeafe; font-size: 13px;">
                                Intranet de Gestión
                            </p>
                        </td>
                    </tr>

                    <!-- Cuerpo -->
                    <tr>
                        <td style="padding: 32px 28px; text-align: center; color: #333333;">
                            <h3 style="margin: 0 0 12px; font-size: 18px; color: #1e293b;">
                                Verificación de inicio de sesión
                            </h3>
                            <p style="margin: 0 0 24px; font-size: 14px; color: #64748b; line-height: 1.5;">
                                Hola <strong>{{ $user->name }}</strong>, usa el siguiente código de 6 dígitos para
                                completar tu acceso:
                            </p>

                            <!-- Caja del código -->
                            <div
                                style="background-color: #f1f5f9; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 18px; margin: 0 auto 24px; display: inline-block; min-width: 220px;">
                                <span style="font-size: 34px; font-weight: bold; letter-spacing: 8px; color: #0f172a;">
                                    {{ $otp }}
                                </span>
                            </div>

                            <p style="margin: 0 0 8px; font-size: 13px; color: #64748b;">
                                Este código expirará en <strong>5 minutos</strong>.
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #94a3b8;">
                                Si no intentaste iniciar sesión, puedes ignorar este correo de forma segura.
                            </p>
                        </td>
                    </tr>

                    <!-- Pie -->
                    <tr>
                        <td
                            style="background-color: #f8fafc; padding: 16px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0; font-size: 11px; color: #94a3b8;">
                                Este es un correo automático, por favor no respondas a este mensaje.<br>
                                &copy; {{ date('Y') }} M&amp;M Servicios Médicos.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>

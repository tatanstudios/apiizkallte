<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Recuperar contraseña</title>
</head>
{{-- Estilos en línea y maquetación con tablas: así lo muestran igual Gmail, Outlook y los clientes móviles. --}}
<body style="margin:0; padding:0; background-color:#F5EFEB; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:100%;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F5EFEB;">
    <tr>
        <td align="center" style="padding:32px 16px;">

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                   style="max-width:560px; background-color:#ffffff; border-radius:18px; overflow:hidden; box-shadow:0 10px 30px rgba(60,30,20,0.10);">

                {{-- Cabecera negra con el logo, como en el inicio de sesión --}}
                <tr>
                    <td align="center" style="background-color:#000000; padding:28px 24px;">
                        <img src="{{ $logoUrl }}" alt="Izkal" width="220"
                             style="display:block; width:220px; max-width:80%; height:auto; border:0;">
                    </td>
                </tr>
                <tr>
                    <td style="background-color:#B5402A; height:4px; line-height:4px; font-size:0;">&nbsp;</td>
                </tr>

                {{-- Contenido --}}
                <tr>
                    <td style="padding:36px 36px 8px 36px; color:#1F2937;">
                        <h1 style="margin:0 0 6px 0; font-size:24px; line-height:1.3; font-weight:bold; color:#111827; text-align:center;">
                            Recuperar contraseña
                        </h1>
                        <p style="margin:0 0 28px 0; font-size:14px; color:#6B7280; text-align:center;">
                            Panel de administración de Izkal
                        </p>

                        <p style="margin:0 0 14px 0; font-size:15px; line-height:1.6;">
                            Hola <strong>{{ $nombre }}</strong>,
                        </p>
                        <p style="margin:0 0 14px 0; font-size:15px; line-height:1.6;">
                            Recibimos una solicitud para restablecer la contraseña de tu cuenta en <strong>Izkal</strong>.
                            Para continuar, presiona el botón:
                        </p>
                    </td>
                </tr>

                {{-- Botón --}}
                <tr>
                    <td align="center" style="padding:14px 36px 26px 36px;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="center" style="background-color:#B5402A; border-radius:12px;">
                                    <a href="{{ $resetUrl }}" target="_blank"
                                       style="display:inline-block; padding:15px 34px; font-size:16px; font-weight:bold; color:#ffffff; text-decoration:none; border-radius:12px;">
                                        Restablecer contraseña
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="padding:0 36px 30px 36px; color:#1F2937;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                               style="background-color:#FBEAE5; border-radius:12px;">
                            <tr>
                                <td style="padding:14px 16px; font-size:13px; line-height:1.5; color:#7A2E1F;">
                                    Este enlace expira en <strong>60 minutos</strong>. Si no solicitaste este cambio,
                                    ignora este correo: tu contraseña seguirá igual.
                                </td>
                            </tr>
                        </table>

                        <p style="margin:22px 0 6px 0; font-size:12px; line-height:1.5; color:#6B7280;">
                            ¿El botón no funciona? Copia y pega este enlace en tu navegador:
                        </p>
                        <p style="margin:0; font-size:12px; line-height:1.5; word-break:break-all;">
                            <a href="{{ $resetUrl }}" target="_blank" style="color:#B5402A; text-decoration:underline;">{{ $resetUrl }}</a>
                        </p>

                        <p style="margin:26px 0 0 0; font-size:15px; line-height:1.6;">
                            Saludos,<br>
                            El equipo de <strong>Izkal</strong>
                        </p>
                    </td>
                </tr>

                {{-- Pie --}}
                <tr>
                    <td align="center" style="background-color:#FAF7F5; border-top:1px solid #EFE7E2; padding:18px 24px; font-size:12px; line-height:1.5; color:#9CA3AF;">
                        &copy; {{ date('Y') }} Izkal. Todos los derechos reservados.<br>
                        Este es un correo automático, por favor no respondas a este mensaje.
                    </td>
                </tr>
            </table>

        </td>
    </tr>
</table>

</body>
</html>

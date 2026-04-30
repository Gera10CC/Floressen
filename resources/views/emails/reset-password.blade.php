<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - Floressen</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #E8F0DC;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #E8F0DC;">
        <tr>
            <td style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(254, 183, 201, 0.3);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #58355E; padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0 0 8px 0; font-size: 36px; font-weight: 700; color: #FFFFFF; letter-spacing: 1px;">
                                <span style="font-weight: 300;">Glam</span> Aura
                            </h1>
                            <p style="margin: 0; color: rgba(255, 255, 255, 0.95); font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">
                                Restablecer Contraseña
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="margin: 0 0 20px 0; font-size: 16px; color: #191919; line-height: 1.6;">
                                Hola <strong>{{ $user->name ?? 'Usuario' }}</strong>,
                            </p>
                            
                            <p style="margin: 0 0 20px 0; font-size: 15px; color: #666; line-height: 1.6;">
                                Recibimos una solicitud para restablecer la contraseña de tu cuenta en Floressen. Si no realizaste esta solicitud, puedes ignorar este correo de forma segura.
                            </p>
                            
                            <p style="margin: 0 0 30px 0; font-size: 15px; color: #666; line-height: 1.6;">
                                Para restablecer tu contraseña, haz clic en el siguiente botón:
                            </p>
                            
                            <!-- Button -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto 30px auto;">
                                <tr>
                                    <td style="border-radius: 12px; background-color: #58355E;">
                                        <a href="{{ $url }}" target="_blank" style="display: inline-block; padding: 16px 40px; font-size: 15px; font-weight: 700; color: #FFFFFF; text-decoration: none; text-transform: uppercase; letter-spacing: 1px;">
                                            Restablecer Contraseña
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="margin: 0 0 15px 0; font-size: 14px; color: #999; line-height: 1.6;">
                                Este enlace expirará en <strong>{{ $expireMinutes ?? 60 }} minutos</strong>.
                            </p>
                            
                            <p style="margin: 0 0 20px 0; font-size: 13px; color: #999; line-height: 1.6;">
                                Si tienes problemas haciendo clic en el botón, copia y pega la siguiente URL en tu navegador:
                            </p>
                            
                            <p style="margin: 0; padding: 15px; background-color: #FAFAFA; border-radius: 8px; font-size: 12px; color: #666; word-break: break-all; line-height: 1.5;">
                                {{ $url }}
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 20px 30px 30px 30px; border-top: 1px solid #F0F0F0; text-align: center;">
                            <p style="margin: 0 0 10px 0; font-size: 13px; color: #999;">
                                Si no solicitaste restablecer tu contraseña, no es necesaria ninguna acción.
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #CCC;">
                                © {{ date('Y') }} Floressen. Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

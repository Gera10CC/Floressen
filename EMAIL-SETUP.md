# Configuración de Email para Floressen

## 📧 Sistema de Emails Implementado

El sistema ahora envía emails automáticos de confirmación de pedido a los clientes. Actualmente está configurado en modo `log` (solo guarda en logs), pero puedes activarlo con cualquiera de estas opciones gratuitas:

---

## Opción 1: Gmail SMTP (Recomendado para empezar) ⭐

### Ventajas
- ✅ Completamente gratis
- ✅ Hasta 500 emails por día
- ✅ Fácil de configurar
- ✅ Confiable

### Configuración

1. **Habilitar acceso de aplicaciones en Gmail:**
   - Ve a tu cuenta de Google: https://myaccount.google.com/
   - Seguridad → Verificación en 2 pasos (actívala si no la tienes)
   - Luego ve a: https://myaccount.google.com/apppasswords
   - Genera una "Contraseña de aplicación" para "Correo"
   - Copia la contraseña de 16 caracteres

2. **Actualizar archivo .env:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=la-contraseña-de-aplicación-de-16-digitos
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu-email@gmail.com
MAIL_FROM_NAME="Floressen"
```

3. **Reiniciar servidor:**
```bash
php artisan config:clear
php artisan serve
```

---

## Opción 2: Brevo (antes Sendinblue) - Más profesional

### Ventajas
- ✅ 300 emails gratis por día
- ✅ Estadísticas y seguimiento
- ✅ Templates profesionales
- ✅ No usa tu email personal

### Configuración

1. **Crear cuenta:**
   - Regístrate en: https://www.brevo.com/
   - Verifica tu email

2. **Obtener credenciales SMTP:**
   - Ve a: Settings → SMTP & API
   - Copia tus credenciales SMTP

3. **Actualizar .env:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=tu-email-registrado@brevo.com
MAIL_PASSWORD=tu-smtp-key-de-brevo
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu-email-registrado@brevo.com
MAIL_FROM_NAME="Floressen"
```

---

## Opción 3: Mailtrap (Solo para Testing)

### Ventajas
- ✅ Perfecto para desarrollo
- ✅ Los emails no se envían realmente
- ✅ Puedes ver cómo se ven antes de enviarlos

### Configuración

1. **Crear cuenta:**
   - Regístrate en: https://mailtrap.io/
   - Ve a Email Testing → Inboxes

2. **Actualizar .env:**
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=tu-username-de-mailtrap
MAIL_PASSWORD=tu-password-de-mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=test@floressen.com
MAIL_FROM_NAME="Floressen"
```

---

## 🧪 Probar el Sistema de Emails

### Ver emails en desarrollo (modo log actual):
Los emails se guardan en: `storage/logs/laravel.log`

### Probar email real:
1. Haz un pedido de prueba en tu tienda
2. Revisa el inbox del email que usaste
3. Verifica que el email llegó correctamente

### Comandos útiles:
```bash
# Limpiar caché de configuración
php artisan config:clear

# Ver logs en tiempo real
tail -f storage/logs/laravel.log

# Probar conexión de email (opcional - crear comando artisan)
php artisan tinker
>>> Mail::raw('Test email', function($msg) { $msg->to('tu-email@test.com')->subject('Test'); });
```

---

## 📋 Checklist de Implementación

- [x] Clase OrderConfirmation creada
- [x] Vista de email diseñada
- [x] Integración en CheckoutController
- [ ] Configurar SMTP (Gmail, Brevo, etc.)
- [ ] Actualizar .env con credenciales
- [ ] Probar envío de email
- [ ] Actualizar número de WhatsApp en email (actualmente: +506 7174-5910)
- [ ] Actualizar email de contacto (actualmente: info@floressen.com)

---

## 🎨 Personalización del Email

El template del email está en:
`resources/views/emails/order-confirmation.blade.php`

Puedes personalizar:
- Colores y diseño
- Logo (agregar imagen)
- Información de contacto
- Mensajes según método de envío
- Footer con redes sociales

---

## 🔧 Solución de Problemas

### Email no llega (Gmail)
- Verifica que uses contraseña de aplicación, no tu contraseña normal
- Revisa la carpeta de spam
- Verifica que 2FA esté activado en Google

### Error de conexión SMTP
```bash
# Limpiar caché
php artisan config:clear
php artisan cache:clear

# Verificar configuración
php artisan config:show mail
```

### Ver errores de email
- Revisa `storage/logs/laravel.log`
- Activa debug: `APP_DEBUG=true` en .env

---

## 📊 Límites de Envío

| Servicio | Emails/día | Emails/mes | Costo |
|----------|------------|------------|-------|
| Gmail SMTP | 500 | 15,000 | Gratis |
| Brevo | 300 | 9,000 | Gratis |
| Mailtrap | Ilimitado* | Ilimitado* | Gratis |

*Mailtrap no envía emails reales, solo para testing

---

## 🚀 Producción

Para producción, considera:
1. **Dominio propio**: Usa email@floressen.com en lugar de Gmail
2. **SendGrid o Amazon SES**: Más confiable para grandes volúmenes
3. **Queue**: Procesar emails en segundo plano
   ```bash
   QUEUE_CONNECTION=database
   php artisan queue:work
   ```

---

¿Necesitas ayuda? Revisa la documentación de Laravel: https://laravel.com/docs/mail

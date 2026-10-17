# GeoDisIA — Landing page bilingüe (PHP)

Proyecto entregable en HTML semántico, CSS adaptable, JavaScript y **PHP 8.5** (versión estable más reciente según php.net al 12 oct 2026: **PHP 8.5.11**, publicada el 24 sep 2026). Requiere PHP 8.1 como mínimo (usa `match` y `never`).

> **Importante:** Este código PHP **no se ejecutó dentro de Lovable**, porque Lovable no ejecuta PHP. La vista previa de Lovable es una réplica visual hecha en otra tecnología y su formulario no envía correos. Prueba este proyecto en tu servidor (o localmente con `php -S`) antes de publicarlo.

## Estructura

```
config/              ← fuera de la carpeta pública
  config.example.php   copiar como config.php (credenciales SMTP)
includes/            ← componentes reutilizables
  bootstrap.php        sesión, idioma, utilidades
  header.php / footer.php / deco.php / icons.php
lang/i18n.json       ← todos los textos ES / EN
public/              ← raíz web (document root)
  index.php            landing
  privacidad.php       aviso de privacidad
  contact.php          procesa el formulario
  assets/css|js|img
composer.json        ← PHPMailer para SMTP
```

## Instalación

1. Sube todo el proyecto al servidor y apunta el *document root* del dominio a `public/`.
   - En hosting compartido (cPanel): sube el contenido de `public/` a `public_html/` y las carpetas `config/`, `includes/`, `lang/`, `vendor/` **un nivel arriba** de `public_html/`.
2. Ejecuta `composer install --no-dev` en la raíz del proyecto (crea `vendor/` con PHPMailer). Si tu hosting no tiene Composer, ejecútalo en tu computadora y sube la carpeta `vendor/`.
3. Copia `config/config.example.php` a `config/config.php` y escribe los datos SMTP del correo que enviará las solicitudes.
4. Activa HTTPS (certificado SSL) en el dominio.
5. Prueba local: `php -S localhost:8000 -t public` y abre http://localhost:8000.

Si falta `config.php` o `vendor/`, el formulario **no muestra éxito**: informa que el envío no está configurado y ofrece correo, teléfono y WhatsApp.

## Idiomas
- Español por defecto. `?lang=en` cambia a inglés y se guarda en la cookie `geodisia_lang` (1 año), que también conserva la elección entre páginas.
- Textos en `lang/i18n.json`. El archivo del logo no cambia entre idiomas (su eslogan incorporado está en español).

## Seguridad del formulario
- Validación en servidor; token CSRF de sesión; campo trampa (honeypot); tiempo mínimo de llenado; límite de 5 envíos por IP por hora.
- Rechazo de saltos de línea en nombre, correo y teléfono (evita inyección en encabezados). El correo del visitante solo se usa como `Reply-To` vía PHPMailer.
- Credenciales fuera de la carpeta pública.

## Pendientes del propietario
- Completar los datos marcados como [PENDIENTE] en el Aviso de Privacidad (`lang/i18n.json`, sección `privacy`) y revisarlo con un asesor legal antes de publicar.
- Las imágenes son ilustrativas (generadas), no corresponden a clientes ni unidades reales.

Fuentes consultadas: ver `FUENTES.md`.

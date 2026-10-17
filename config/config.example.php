<?php
// Copia este archivo como config.php y completa los datos.
// Esta carpeta está FUERA de la carpeta pública: nunca la subas dentro de public_html.
return [
    'site_url'  => 'https://www.geodisia.com',
    'mail_to'   => 'ventas@geodisia.com',      // quién recibe las solicitudes
    'mail_from' => 'no-reply@geodisia.com',    // remitente autorizado en tu servidor SMTP
    'smtp' => [
        'host'     => 'smtp.tu-proveedor.com',
        'port'     => 587,
        'secure'   => 'tls',                   // 'tls' (587) o 'ssl' (465)
        'username' => 'usuario@geodisia.com',
        'password' => 'CAMBIAR',
    ],
];

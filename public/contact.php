<?php
declare(strict_types=1);
$rootDir = is_dir(__DIR__ . '/includes') ? __DIR__ : dirname(__DIR__);
require $rootDir . '/includes/bootstrap.php';

$isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
$lang = in_array($_POST['lang'] ?? '', ['es', 'en'], true) ? $_POST['lang'] : $lang;

function respond(string $status, array $errors = [], array $old = []): void {
    global $isAjax, $lang;
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    if ($isAjax) {
        http_response_code($status === 'ok' ? 200 : ($status === 'invalid' ? 422 : ($status === 'rate' ? 429 : ($status === 'not_configured' ? 503 : 400))));
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status' => $status,
            'errors' => array_keys($errors),
            'csrf'   => $_SESSION['csrf'],
            'ts'     => time()
        ]);
        exit;
    }
    $_SESSION['flash'] = ['status' => $status, 'errors' => $errors, 'old' => $status === 'ok' ? [] : $old];
    $redirectUrl = ($status === 'ok') ? ('gracias.php?lang=' . $lang) : ('index.php?lang=' . $lang . '#contacto');
    header('Location: ' . $redirectUrl, true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Location: index.php', true, 303); exit; }

// ---- Anti-spam: honeypot, tiempo mínimo, CSRF / same-origin ----
if (trim((string) ($_POST['website'] ?? '')) !== '') respond('ok'); // bot: respuesta silenciosa, no se envía nada

$ts = (int) ($_POST['ts'] ?? 0);
// Se descartan envíos inmediatos (menores a 2 segundos) típicos de bots automáticos
if ($ts <= 0 || time() - $ts < 2) {
    error_log('[GeoDisIA] Envío descartado por tiempo mínimo de llenado (posible bot): ts=' . $ts);
    respond('spam');
}

// Validación de CSRF con tolerancia ante pestañas abiertas por largo tiempo si proviene del mismo origen
$csrfPost = (string) ($_POST['csrf'] ?? '');
$csrfSession = (string) ($_SESSION['csrf'] ?? '');
$csrfValid = ($csrfSession !== '' && $csrfPost !== '' && hash_equals($csrfSession, $csrfPost));

$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
$referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
$host = (string) ($_SERVER['HTTP_HOST'] ?? '');
$isSameOrigin = false;

if ($origin !== '') {
    $originHost = (string) parse_url($origin, PHP_URL_HOST);
    $originPort = (int) (parse_url($origin, PHP_URL_PORT) ?? ($originHost === 'localhost' || $originHost === '127.0.0.1' ? 80 : 80));
    $currentHost = (string) parse_url('http://' . $host, PHP_URL_HOST);
    $currentPort = (int) (parse_url('http://' . $host, PHP_URL_PORT) ?? 80);
    $isSameOrigin = ($originHost === $currentHost && $originPort === $currentPort);
} elseif ($referer !== '') {
    $refHost = (string) parse_url($referer, PHP_URL_HOST);
    $refPort = (int) (parse_url($referer, PHP_URL_PORT) ?? 80);
    $currentHost = (string) parse_url('http://' . $host, PHP_URL_HOST);
    $currentPort = (int) (parse_url('http://' . $host, PHP_URL_PORT) ?? 80);
    $isSameOrigin = ($refHost === $currentHost && $refPort === $currentPort);
}

if (!$csrfValid && !($isSameOrigin && $isAjax)) {
    error_log("[GeoDisIA] Envío rechazado por CSRF mismatch y origen no verificado.");
    respond('spam');
}

// ---- Límite: 5 envíos por IP cada hora ----
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . '/geodisia_rate_' . hash('sha256', $ip);
$hits = array_filter(is_file($rateFile) ? (array) json_decode((string) file_get_contents($rateFile), true) : [], fn ($x) => $x > time() - 3600);
if (count($hits) >= 5) respond('rate');

// ---- Validación en servidor ----
$clean = fn (string $k, int $max) => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max);
$old = [
    'name' => $clean('name', 100), 'email' => $clean('email', 150), 'phone' => $clean('phone', 25),
    'service' => $clean('service', 20), 'devices' => $clean('devices', 10),
    'contact_pref' => $clean('contact_pref', 20), 'message' => $clean('message', 512),
];
$errors = [];
$noBreaks = fn (string $s) => !preg_match('/[\r\n\0]/', $s); // evita inyección en encabezados
if (mb_strlen($old['name']) < 2 || !$noBreaks($old['name'])) $errors['name'] = true;
if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || !$noBreaks($old['email'])) $errors['email'] = true;
$digits = preg_replace('/\D/', '', $old['phone']);
if (strlen($digits) < 10 || strlen($digits) > 15 || !$noBreaks($old['phone'])) $errors['phone'] = true;
if (!in_array($old['service'], FORM_SERVICE_KEYS, true)) $errors['service'] = true;
$validDevices = ['1 – 5', '6 – 10', '11 – 20', '21 – 50', '51 – 100', '101+'];
if (!in_array($old['devices'], $validDevices, true)) $errors['devices'] = true;
$validContactPref = ['whatsapp', 'llamada'];
if (!in_array($old['contact_pref'], $validContactPref, true)) $errors['contact_pref'] = true;
if (mb_strlen($old['message']) < 10) $errors['message'] = true;
if ($errors) respond('invalid', $errors, $old);

// ---- Envío por SMTP (PHPMailer) ----
$smtp = $CONFIG['smtp'] ?? null;
$autoload = $rootDir . '/vendor/autoload.php';
if (!$smtp || empty($smtp['host']) || empty($smtp['username']) || empty($CONFIG['mail_to']) || !is_file($autoload)) {
    error_log('[GeoDisIA] Formulario sin configurar: falta config/config.php o vendor/ (composer install).');
    respond('not_configured', [], $old);
}
require $autoload;

$serviceName = $ALL['es']['services']['items'][$old['service']]['title'];
try {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $smtp['host'];
    $mail->Port = (int) ($smtp['port'] ?? 25);
    $mail->SMTPAuth = true;
    $mail->Username = $smtp['username'];
    $mail->Password = $smtp['password'];
    
    // Configuración de cifrado (STARTTLS, SSL o sin cifrado directo)
    if (($smtp['secure'] ?? '') === 'ssl') {
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
    } elseif (($smtp['secure'] ?? '') === 'tls') {
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        $mail->SMTPSecure = false;
        $mail->SMTPAutoTLS = false;
    }

    $mail->CharSet = 'UTF-8';
    $mail->setFrom($CONFIG['mail_from'] ?? $smtp['username'], $CONFIG['mail_from_name'] ?? 'GeoDisIA - Notificaciones Web');
    $mail->addAddress($CONFIG['mail_to']);
    $mail->addReplyTo($old['email'], $old['name']);

    $contactPrefLabel = match ($old['contact_pref']) {
        'whatsapp' => 'WhatsApp',
        'llamada' => 'Llamada telefónica',
        default => $old['contact_pref'],
    };

    $safeName = htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8');
    $safeEmail = htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8');
    $safePhone = htmlspecialchars($old['phone'], ENT_QUOTES, 'UTF-8');
    $cleanDigits = preg_replace('/\D/', '', $old['phone']);
    $waPhone = str_starts_with($cleanDigits, '52') ? $cleanDigits : '52' . $cleanDigits;
    $safeContactPref = htmlspecialchars($contactPrefLabel, ENT_QUOTES, 'UTF-8');
    $safeService = htmlspecialchars($serviceName, ENT_QUOTES, 'UTF-8');
    $safeDevices = htmlspecialchars($old['devices'], ENT_QUOTES, 'UTF-8');
    $safeMessage = nl2br(htmlspecialchars($old['message'], ENT_QUOTES, 'UTF-8'));
    $now = date('d/m/Y H:i:s') . ' (hora local)';

    $mail->isHTML(true);
    $mail->Subject = 'Nueva solicitud: ' . $serviceName . ' - ' . $old['name'];
    $mail->Body = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Solicitud de Contacto - GeoDisIA</title>
</head>
<body style="margin:0;padding:24px;background-color:#0f172a;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#334155;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:0 auto;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.25);">
    <!-- Encabezado -->
    <tr>
      <td style="background:linear-gradient(135deg, #0f172a 0%, #1e293b 100%);padding:28px 32px;border-bottom:3px solid #dc2626;">
        <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;letter-spacing:-0.5px;">GeoDisIA</h1>
        <p style="margin:4px 0 0;color:#94a3b8;font-size:13px;">Nueva solicitud de información desde el sitio web</p>
      </td>
    </tr>
    <!-- Contenido -->
    <tr>
      <td style="padding:32px;">
        <div style="background-color:#fef2f2;border-left:4px solid #dc2626;padding:12px 16px;border-radius:6px;margin-bottom:24px;">
          <strong style="color:#991b1b;font-size:14px;">Servicio de interés:</strong>
          <span style="color:#b91c1c;font-size:15px;font-weight:700;margin-left:6px;">{$safeService}</span>
        </div>

        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;line-height:1.6;border-collapse:collapse;">
          <tr style="border-bottom:1px solid #e2e8f0;">
            <td style="padding:10px 0;color:#64748b;width:40%;font-weight:600;">Nombre completo:</td>
            <td style="padding:10px 0;color:#0f172a;font-weight:700;">{$safeName}</td>
          </tr>
          <tr style="border-bottom:1px solid #e2e8f0;">
            <td style="padding:10px 0;color:#64748b;font-weight:600;">Correo electrónico:</td>
            <td style="padding:10px 0;"><a href="mailto:{$safeEmail}" style="color:#0284c7;text-decoration:none;font-weight:600;">{$safeEmail}</a></td>
          </tr>
          <tr style="border-bottom:1px solid #e2e8f0;">
            <td style="padding:10px 0;color:#64748b;font-weight:600;">Teléfono (WhatsApp):</td>
            <td style="padding:10px 0;"><a href="tel:{$safePhone}" style="color:#0f172a;text-decoration:none;font-weight:600;">{$safePhone}</a></td>
          </tr>
          <tr style="border-bottom:1px solid #e2e8f0;">
            <td style="padding:10px 0;color:#64748b;font-weight:600;">Preferencia de contacto:</td>
            <td style="padding:10px 0;">
              <span style="display:inline-block;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:700;background-color:#ecfdf5;color:#047857;">{$safeContactPref}</span>
            </td>
          </tr>
          <tr style="border-bottom:1px solid #e2e8f0;">
            <td style="padding:10px 0;color:#64748b;font-weight:600;">Cantidad de dispositivos:</td>
            <td style="padding:10px 0;color:#0f172a;font-weight:600;">{$safeDevices}</td>
          </tr>
          <tr style="border-bottom:1px solid #e2e8f0;">
            <td style="padding:10px 0;color:#64748b;font-weight:600;">Fecha y hora de envío:</td>
            <td style="padding:10px 0;color:#64748b;">{$now}</td>
          </tr>
        </table>

        <!-- Mensaje -->
        <div style="margin-top:24px;">
          <h2 style="margin:0 0 8px;font-size:14px;color:#0f172a;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Mensaje o consulta:</h2>
          <div style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:16px;color:#1e293b;font-size:14px;line-height:1.6;">
            {$safeMessage}
          </div>
        </div>

        <!-- Acciones rápidas -->
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:28px;">
          <tr>
            <td align="center" style="padding-right:8px;">
              <a href="https://wa.me/{$waPhone}" target="_blank" style="display:inline-block;padding:12px 20px;background-color:#16a34a;color:#ffffff;text-decoration:none;border-radius:6px;font-size:13px;font-weight:700;text-align:center;">Contactar por WhatsApp</a>
            </td>
            <td align="center" style="padding-left:8px;">
              <a href="mailto:{$safeEmail}?subject=GeoDisIA%20-%20Informaci%C3%B3n%20sobre%20{$safeService}" style="display:inline-block;padding:12px 20px;background-color:#0f172a;color:#ffffff;text-decoration:none;border-radius:6px;font-size:13px;font-weight:700;text-align:center;">Responder por Correo</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
    <!-- Pie -->
    <tr>
      <td style="background-color:#f1f5f9;padding:16px 32px;text-align:center;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;">
        Notificación automática generada desde el formulario de contacto de <a href="https://www.geodisia.com" style="color:#0284c7;text-decoration:none;">www.geodisia.com</a>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;

    $mail->AltBody = "NUEVA SOLICITUD DE CONTACTO - GEODISIA\n\n"
        . "Servicio de interés: {$serviceName}\n"
        . "Nombre completo: {$old['name']}\n"
        . "Correo electrónico: {$old['email']}\n"
        . "Teléfono (WhatsApp): {$old['phone']}\n"
        . "Preferencia de contacto: {$contactPrefLabel}\n"
        . "Cantidad de dispositivos: {$old['devices']}\n"
        . "Fecha: {$now}\n\n"
        . "Mensaje:\n{$old['message']}\n\n"
        . "---\nEnviado desde www.geodisia.com";

    $mail->send();
} catch (Throwable $ex) {
    error_log('[GeoDisIA] Error SMTP: ' . $ex->getMessage());
    respond('error', [], $old);
}

$hits[] = time();
@file_put_contents($rateFile, json_encode(array_values($hits)), LOCK_EX);
$_SESSION['csrf'] = bin2hex(random_bytes(32));
respond('ok');

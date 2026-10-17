<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
$lang = in_array($_POST['lang'] ?? '', ['es', 'en'], true) ? $_POST['lang'] : $lang;

function respond(string $status, array $errors = [], array $old = []): never {
    global $isAjax, $lang;
    if ($isAjax) {
        http_response_code($status === 'ok' ? 200 : ($status === 'invalid' ? 422 : ($status === 'rate' ? 429 : ($status === 'not_configured' ? 503 : 400))));
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => $status, 'errors' => array_keys($errors)]);
        exit;
    }
    $_SESSION['flash'] = ['status' => $status, 'errors' => $errors, 'old' => $status === 'ok' ? [] : $old];
    header('Location: index.php?lang=' . $lang . '#contacto', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Location: index.php', true, 303); exit; }

// ---- Anti-spam: CSRF, honeypot, tiempo mínimo ----
if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) respond('spam');
if (trim((string) ($_POST['website'] ?? '')) !== '') respond('ok'); // bot: respuesta silenciosa, no se envía nada
$ts = (int) ($_POST['ts'] ?? 0);
if ($ts <= 0 || time() - $ts < 3 || time() - $ts > 7200) respond('spam');

// ---- Límite: 5 envíos por IP cada hora ----
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . '/geodisia_rate_' . hash('sha256', $ip);
$hits = array_filter(is_file($rateFile) ? (array) json_decode((string) file_get_contents($rateFile), true) : [], fn ($x) => $x > time() - 3600);
if (count($hits) >= 5) respond('rate');

// ---- Validación en servidor ----
$clean = fn (string $k, int $max) => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max);
$old = [
    'name' => $clean('name', 100), 'email' => $clean('email', 150), 'phone' => $clean('phone', 25),
    'service' => $clean('service', 20), 'message' => $clean('message', 2000),
];
$errors = [];
$noBreaks = fn (string $s) => !preg_match('/[\r\n\0]/', $s); // evita inyección en encabezados
if (mb_strlen($old['name']) < 2 || !$noBreaks($old['name'])) $errors['name'] = true;
if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || !$noBreaks($old['email'])) $errors['email'] = true;
$digits = preg_replace('/\D/', '', $old['phone']);
if (strlen($digits) < 10 || strlen($digits) > 15 || !$noBreaks($old['phone'])) $errors['phone'] = true;
if (!in_array($old['service'], SERVICE_KEYS, true)) $errors['service'] = true;
if (mb_strlen($old['message']) < 10) $errors['message'] = true;
if ($errors) respond('invalid', $errors, $old);

// ---- Envío por SMTP (PHPMailer) ----
$smtp = $CONFIG['smtp'] ?? null;
$autoload = dirname(__DIR__) . '/vendor/autoload.php';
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
    $mail->Port = (int) ($smtp['port'] ?? 587);
    $mail->SMTPAuth = true;
    $mail->Username = $smtp['username'];
    $mail->Password = $smtp['password'];
    $mail->SMTPSecure = ($smtp['secure'] ?? 'tls') === 'ssl' ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($CONFIG['mail_from'] ?? $smtp['username'], 'Sitio web GeoDisIA');
    $mail->addAddress($CONFIG['mail_to']);
    $mail->addReplyTo($old['email'], $old['name']);
    $mail->Subject = 'Nueva solicitud: ' . $serviceName;
    $mail->Body = "Nombre: {$old['name']}\nCorreo: {$old['email']}\nTeléfono: {$old['phone']}\nServicio: {$serviceName}\nIdioma: {$lang}\n\nMensaje:\n{$old['message']}\n";
    $mail->send();
} catch (Throwable $ex) {
    error_log('[GeoDisIA] Error SMTP: ' . $ex->getMessage());
    respond('error', [], $old);
}

$hits[] = time();
@file_put_contents($rateFile, json_encode(array_values($hits)), LOCK_EX);
$_SESSION['csrf'] = bin2hex(random_bytes(32));
respond('ok');

<?php
declare(strict_types=1);

// ---- Sesión segura ----
ini_set('session.gc_maxlifetime', '604800');
session_set_cookie_params([
    'lifetime' => 604800, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']),
    'httponly' => true, 'samesite' => 'Lax',
]);
session_start();

// ---- Configuración (fuera de la carpeta pública) ----
$configFile = dirname(__DIR__) . '/config/config.php';
$CONFIG = is_file($configFile) ? require $configFile : [];

// ---- Idioma: ?lang= > cookie > español ----
$SUPPORTED = ['es', 'en'];
$lang = 'es';
if (isset($_GET['lang']) && in_array($_GET['lang'], $SUPPORTED, true)) {
    $lang = $_GET['lang'];
    setcookie('geodisia_lang', $lang, [
        'expires' => time() + 31536000, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']),
        'httponly' => true, 'samesite' => 'Lax',
    ]);
} elseif (isset($_COOKIE['geodisia_lang']) && in_array($_COOKIE['geodisia_lang'], $SUPPORTED, true)) {
    $lang = $_COOKIE['geodisia_lang'];
}

$ALL = json_decode((string) file_get_contents(dirname(__DIR__) . '/lang/i18n.json'), true, 512, JSON_THROW_ON_ERROR);
$t = $ALL[$lang];
$ICONS = require __DIR__ . '/icons.php';
const SERVICE_KEYS = ['carga', 'auto', 'moto', 'personas', 'mascotas'];

function e(?string $s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path, string $lang, string $hash = ''): string {
    return $path . '?lang=' . $lang . ($hash !== '' ? '#' . $hash : '');
}
function wa_link(string $msg): string { return 'https://wa.me/524426794874?text=' . rawurlencode($msg); }

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }

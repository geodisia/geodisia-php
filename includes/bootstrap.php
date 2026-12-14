<?php
declare(strict_types=1);

// ---- Reemplazos para servidores sin la extensión mbstring ----
if (!function_exists('mb_strlen')) {
    function mb_strlen(string $s, ?string $encoding = null): int {
        $n = preg_match_all('/./us', $s);
        return $n === false ? strlen($s) : $n;
    }
}
if (!function_exists('mb_substr')) {
    function mb_substr(string $s, int $start, ?int $length = null, ?string $encoding = null): string {
        $chars = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY);
        if ($chars === false) return substr($s, $start, $length ?? PHP_INT_MAX);
        return implode('', array_slice($chars, $start, $length));
    }
}

// ---- Seguridad y Ocultación de Errores ----
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

// ---- Sesión segura ----
ini_set('session.gc_maxlifetime', '604800');
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 604800, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    @session_start();
}

// ---- Detección de directorio base y configuración ----
$baseDir = is_dir(__DIR__ . '/../config') ? dirname(__DIR__) : (is_dir(__DIR__ . '/config') ? __DIR__ : dirname(__DIR__));
$configFile = $baseDir . '/config/config.php';
$CONFIG = is_file($configFile) ? require $configFile : [];

// ---- Idioma: ?lang= > cookie > español ----
$SUPPORTED = ['es', 'en'];
$lang = 'es';
if (isset($_GET['lang']) && in_array($_GET['lang'], $SUPPORTED, true)) {
    $lang = $_GET['lang'];
    setcookie('geodisia_lang', $lang, [
        'expires' => time() + 31536000, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true, 'samesite' => 'Lax',
    ]);
} elseif (isset($_COOKIE['geodisia_lang']) && in_array($_COOKIE['geodisia_lang'], $SUPPORTED, true)) {
    $lang = $_COOKIE['geodisia_lang'];
}

$langFile = is_file($baseDir . '/lang/i18n.json') ? $baseDir . '/lang/i18n.json' : __DIR__ . '/../lang/i18n.json';
$rawJson = is_file($langFile) ? (string) @file_get_contents($langFile) : '';
$ALL = !empty($rawJson) ? (json_decode($rawJson, true) ?: []) : [];
$t = $ALL[$lang] ?? ($ALL['es'] ?? []);
$ICONS = require __DIR__ . '/icons.php';
const SERVICE_KEYS = ['carga', 'auto', 'moto', 'personas', 'mascotas'];
const FORM_SERVICE_KEYS = ['carga', 'video', 'auto', 'moto', 'personas', 'mascotas'];

function e(?string $s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path, string $lang, string $hash = ''): string {
    return $path . '?lang=' . $lang . ($hash !== '' ? '#' . $hash : '');
}
function wa_link(string $msg): string { return 'https://wa.me/524426794874?text=' . rawurlencode($msg); }

if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }

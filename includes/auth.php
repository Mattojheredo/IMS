<?php
// Login helpers. Pages are locked with:  require_once __DIR__ . '/auth.php'; require_login();

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_name('ims_session');

    $sessionDir = __DIR__ . '/../database/sessions';
    if (!is_dir($sessionDir)) { @mkdir($sessionDir, 0700, true); }
    if (is_dir($sessionDir) && is_writable($sessionDir)) { session_save_path($sessionDir); }

    session_set_cookie_params([
        'lifetime' => 0,                       // ends when the browser closes
        'path'     => '/',
        'httponly' => true,                    // JavaScript cannot read the cookie
        'samesite' => 'Lax',                   // blocks cross-site form posts
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

const AUTH_CONFIG   = __DIR__ . '/auth-config.php';
const THROTTLE_FILE = __DIR__ . '/../database/login-attempts.json';
const SESSION_IDLE  = 60 * 60 * 8;            // signed out after 8 hours of no activity

// Switch for the whole login: true = pages need a sign-in, false = login is turned off
const LOGIN_REQUIRED = true;

function auth_config(): ?array {
    return is_file(AUTH_CONFIG) ? (require AUTH_CONFIG) : null;
}

function is_logged_in(): bool {
    if (empty($_SESSION['user'])) return false;
    if (time() - ($_SESSION['last'] ?? 0) > SESSION_IDLE) { $_SESSION = []; return false; }
    $_SESSION['last'] = time();
    return true;
}

function require_login(): void {
    if (!LOGIN_REQUIRED || PHP_SAPI === 'cli' || is_logged_in()) return;
    $next = $_SERVER['REQUEST_URI'] ?? '';
    header('Location: index.php' . ($next ? '?next=' . urlencode($next) : ''));
    exit;
}

function safe_next(?string $n): string {
    $n = (string)$n;
    if ($n !== '' && preg_match('#^/[A-Za-z0-9_\-./]*(\?[A-Za-z0-9_%&=+.\-]*)?$#', $n)
        && !str_contains($n, '//') && !str_contains($n, 'index.php') && !str_contains($n, 'logout.php')) {
        return $n;
    }
    return '';
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_ok(?string $t): bool {
    return is_string($t) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t);
}

// ---- Slows down password guessing: 5 wrong tries in 10 minutes = 10 minute lock ----
function throttle_read(): array {
    $d = is_file(THROTTLE_FILE) ? json_decode((string)file_get_contents(THROTTLE_FILE), true) : [];
    return is_array($d) ? $d : [];
}
function throttle_write(array $d): void {
    @file_put_contents(THROTTLE_FILE, json_encode($d), LOCK_EX);
}
function throttle_ip(): string {
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}
function throttle_wait(): int {               // seconds until the next try is allowed (0 = allowed now)
    $recent = array_filter(throttle_read()[throttle_ip()] ?? [], fn($t) => $t > time() - 600);
    return count($recent) >= 5 ? max(1, min($recent) + 600 - time()) : 0;
}
function throttle_fail(): void {
    $d = throttle_read();
    $ip = throttle_ip();
    $d[$ip] = array_values(array_filter($d[$ip] ?? [], fn($t) => $t > time() - 600));
    $d[$ip][] = time();
    throttle_write($d);
}
function throttle_clear(): void {
    $d = throttle_read();
    unset($d[throttle_ip()]);
    throttle_write($d);
}
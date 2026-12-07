<?php
// Loaded at the top of every page: sessions, cookies, CSRF and small helpers.

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/booking.php';

// ---------- settings (admin_settings table) ----------
function setting(string $key, string $default = ''): string
{
    static $all = null;
    if ($all === null) {
        $all = [];
        try {
            foreach (db()->query('SELECT setting_key, setting_value FROM admin_settings') as $row) {
                $all[$row['setting_key']] = $row['setting_value'];
            }
        } catch (PDOException $e) {
            log_error('settings: ' . $e->getMessage());
        }
    }
    return $all[$key] ?? $default;
}

// ---------- session and cookie control ----------
session_name('campus_sid');
session_set_cookie_params([
    'lifetime' => 0,                       // session cookie: gone when the browser closes
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,                    // JavaScript cannot read the session id
    'samesite' => 'Lax',
]);
session_start();

// log out users who have been idle longer than the admin setting
$timeout = max(1, (int) setting('session_timeout_minutes', '30')) * 60;
if (isset($_SESSION['user_id'], $_SESSION['last_active']) && time() - $_SESSION['last_active'] > $timeout) {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['flash'] = ['error', 'You were logged out because you were idle. Please log in again.'];
}
$_SESSION['last_active'] = time();

// ---------- output and redirects ----------
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = [$type, $message];
}

function take_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function format_when(string $datetime): string
{
    return date('D, M j, Y \a\t g:i A', strtotime($datetime));
}

// ---------- CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

// call at the top of every POST handler
function csrf_check(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit('Security check failed. Go back, reload the page and try again.');
    }
}

// ---------- who is logged in ----------
function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return ['id' => (int) $_SESSION['user_id'], 'name' => $_SESSION['name'], 'role' => $_SESSION['role']];
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        $_SESSION['next'] = $_SERVER['REQUEST_URI'];
        if (empty($_SESSION['flash'])) {   // keep the "you were idle" message if there is one
            flash('error', 'Please log in first.');
        }
        redirect('login.php');
    }
    return $user;
}

function require_admin(): array
{
    $user = require_login();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Administrators only.');
    }
    return $user;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function post(string $name): string
{
    return trim((string) ($_POST[$name] ?? ''));
}

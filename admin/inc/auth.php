<?php
/**
 * Admin authentication, sessions and CSRF.
 *
 * Every admin page must require this file and call require_login() before it
 * prints anything.
 */

require_once dirname(__DIR__, 2) . '/includes/db.php';

// ---------------------------------------------------------------------------
// Error display: verbose locally, silent in production
// ---------------------------------------------------------------------------
if (env('APP_ENV') === 'local') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

// ---------------------------------------------------------------------------
// Session
// ---------------------------------------------------------------------------
function admin_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // Detect HTTPS, including when Hostinger terminates TLS at a proxy.
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_name('sma_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE . '/admin',
        'secure'   => $https,   // cookie is HTTPS-only once the site has SSL
        'httponly' => true,     // JavaScript cannot read the session cookie
        'samesite' => 'Lax',    // blocks cross-site POSTs carrying the cookie
    ]);
    session_start();
}

/** Redirect to a path under the site base and stop. */
function redirect(string $path): void
{
    header('Location: ' . BASE . $path);
    exit;
}

/** True when someone is logged in. */
function is_logged_in(): bool
{
    admin_session_start();

    if (empty($_SESSION['admin_id'])) {
        return false;
    }

    // Idle timeout: 2 hours without a request ends the session.
    if (isset($_SESSION['last_seen']) && (time() - $_SESSION['last_seen']) > 7200) {
        admin_logout();
        return false;
    }
    $_SESSION['last_seen'] = time();

    return true;
}

/** Gate a page. Sends anyone not signed in to the login screen. */
function require_login(): void
{
    if (!is_logged_in()) {
        admin_session_start();
        // remember where they were headed so login can bounce them back
        $_SESSION['intended'] = $_SERVER['REQUEST_URI'] ?? '';
        redirect('/admin/login.php');
    }
}

/** The signed-in user's row, or null. */
function current_admin(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    static $user = null;
    if ($user === null) {
        $stmt = db()->prepare('SELECT * FROM admin_users WHERE id = ? AND is_active = 1');
        $stmt->execute([$_SESSION['admin_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}

/** Restrict an action to the admin role. */
function require_admin_role(): void
{
    $user = current_admin();
    if (!$user || $user['role'] !== 'admin') {
        http_response_code(403);
        exit('Forbidden. This action requires an administrator account.');
    }
}

// ---------------------------------------------------------------------------
// Login / logout
// ---------------------------------------------------------------------------

/**
 * Verify credentials and start a session.
 * Returns an error string on failure, or null on success.
 */
function admin_login(string $email, string $password): ?string
{
    admin_session_start();

    $stmt = db()->prepare('SELECT * FROM admin_users WHERE email = ?');
    $stmt->execute([strtolower(trim($email))]);
    $user = $stmt->fetch();

    // Same message whether the address is unknown or the password is wrong,
    // so the form cannot be used to discover which emails exist.
    $generic = 'Email or password is incorrect.';

    if (!$user || !$user['is_active']) {
        // Spend roughly the same time as a real verify to blur timing differences.
        password_verify($password, '$2y$12$usesomesillystringforsalt0123456789abcdefghijklmnopqr');
        return $generic;
    }

    // Locked out after repeated failures?
    if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
        $mins = max(1, (int) ceil((strtotime($user['locked_until']) - time()) / 60));
        return "Too many failed attempts. Try again in {$mins} minute(s).";
    }

    if (!password_verify($password, $user['password_hash'])) {
        $attempts = (int) $user['failed_attempts'] + 1;
        // Five strikes locks the account for 15 minutes.
        $lockUntil = $attempts >= 5 ? date('Y-m-d H:i:s', time() + 900) : null;
        $upd = db()->prepare('UPDATE admin_users SET failed_attempts = ?, locked_until = ? WHERE id = ?');
        $upd->execute([$attempts >= 5 ? 0 : $attempts, $lockUntil, $user['id']]);
        return $generic;
    }

    // Success: clear the counters and rotate the session id to stop fixation.
    db()->prepare('UPDATE admin_users SET failed_attempts = 0, locked_until = NULL, last_login_at = NOW() WHERE id = ?')
        ->execute([$user['id']]);

    session_regenerate_id(true);
    $_SESSION['admin_id']  = (int) $user['id'];
    $_SESSION['admin_name'] = $user['name'];
    $_SESSION['admin_role'] = $user['role'];
    $_SESSION['last_seen']  = time();

    // Upgrade the stored hash if PHP's default cost has moved on.
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        db()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }

    return null;
}

function admin_logout(): void
{
    admin_session_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// ---------------------------------------------------------------------------
// CSRF
//
// Every state-changing form must print csrf_field() and every POST handler
// must call csrf_check() before touching the database.
// ---------------------------------------------------------------------------
function csrf_token(): string
{
    admin_session_start();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    admin_session_start();
    $sent = $_POST['csrf'] ?? '';
    if (!$sent || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(419);
        exit('Your session expired. Please go back, reload the page and try again.');
    }
}

// ---------------------------------------------------------------------------
// One-shot flash messages
// ---------------------------------------------------------------------------
function flash(string $message, string $type = 'success'): void
{
    admin_session_start();
    $_SESSION['flash'][] = ['msg' => $message, 'type' => $type];
}

function take_flashes(): array
{
    admin_session_start();
    $out = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $out;
}

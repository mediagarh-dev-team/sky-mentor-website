<?php
/* ============================================================
   Sky Mentors Academy - configuration

   EDIT ONLY THIS FILE. Nothing else needs changing.

   In cPanel, database and user names are PREFIXED with your
   account name. If your cPanel user is "skymen5" and you created
   a database called "landingpage" with user "skymentor", the real
   values are:
       DB_NAME = 'skymen5_landingpage'
       DB_USER = 'skymen5_skymentor'
   Copy the exact names shown on the MySQL Databases page.

   After creating the user you MUST also click
   "Add User To Database" and grant ALL PRIVILEGES.
   ============================================================ */

// ---- Database ------------------------------------------------
// >>> FILL THESE THREE FROM cPanel > MySQL Databases <<<
//
// Use the FULL names cPanel shows, including the account prefix.
// If you created "landingpage" and "skymentor", they will look like
// "skymen5_landingpage" and "skymen5_skymentor".
//
// For DB_PASS, click Password Generator in cPanel and paste the new
// password straight in here. Do not reuse a password you have shared
// in chat, email or a screenshot.

define('DB_HOST', 'localhost');
define('DB_NAME', 'landingpage');   // e.g. skymen5_landingpage
define('DB_USER', 'skymentor');   // e.g. skymen5_skymentor
define('DB_PASS', 'q$Z;;]d9q0E7_@to');   // the generated password

// ---- Admin login ---------------------------------------------
// Set the username and password you want for the admin panel.
// Use a strong password: 12+ characters, mixed case, a number and a symbol.
define('ADMIN_USER', 'admin');
define('ADMIN_PASSWORD', 'ChangeThisPassword!2026');

// ---- Notifications -------------------------------------------
// Email alert on every new enquiry. Set to '' to switch off.
define('NOTIFY_EMAIL', 'admissions@skymentorsacademy.com');

// The From address must be on your own domain or the mail will be
// treated as spam. Create this mailbox in cPanel > Email Accounts.
define('MAIL_FROM', 'no-reply@skymentorsacademy.com');

// ---- Odoo CRM -------------------------------------------------
// Every enquiry is also pushed into Odoo as a CRM lead.
// Leave ODOO_DB or ODOO_API_KEY as the placeholder to switch this off;
// enquiries still save to the database and still email you.

define('ODOO_URL',  'https://crm.skymentorsacademy.com');
define('ODOO_DB',   'skymentors');
define('ODOO_USER', 'Skymentorsacademy@gmail.com');

// The API user's numeric id, confirmed against this database. Lets each
// enquiry skip the login round trip. Set to 0 if you change ODOO_USER.
define('ODOO_UID', 5);

// NOT your Odoo login password. Generate a key in Odoo:
// avatar (top right) > My Profile > Account Security > New API Key.
define('ODOO_API_KEY', 'db8dd7aaa0a3906524f5affcc131b6021a8b06cb');

// true  = create an Opportunity (shows on the sales pipeline at once)
// false = create a raw Lead (has to be qualified before it enters the pipeline)
define('ODOO_CREATE_AS_OPPORTUNITY', true);

// Optional. Exact names as they appear in Odoo, or '' to let Odoo decide.
// Looking a name up costs an extra call per enquiry, so if you know the
// numeric id put it in the _ID constant and leave the name blank.
define('ODOO_SALES_TEAM',  '');
define('ODOO_SALESPERSON', '');

// Resolved ids, confirmed against this database. 0 = fall back to the
// name lookup above, or to Odoo's own default when that is blank too.
define('ODOO_SALES_TEAM_ID',  1);   // "Sales"
define('ODOO_SALESPERSON_ID', 0);   // 0 = Odoo assigns (currently Chhavi)

// Seconds to wait for Odoo. This runs after the visitor has their
// reply, so a slow Odoo never slows the form down.
define('ODOO_TIMEOUT', 15);

// ---- Security ------------------------------------------------
// Domain the landing page is served from, used to reject foreign
// POSTs. Include the scheme, no trailing slash.
// Example: 'https://skymentorsacademy.com'
// Leave as '' to allow same-origin only (recommended).
define('SITE_ORIGIN', '');

// Show detailed errors on screen. MUST be false in production.
define('DEBUG', false);


/* ============================================================
   Below this line: nothing to configure.
   ============================================================ */

date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/odoo.php';

if (DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

/**
 * Shared PDO connection.
 */
function db() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/**
 * Escape for safe HTML output.
 */
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * True when the request arrived over HTTPS (proxy aware).
 */
function is_https() {
    if (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') return true;
    if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') return true;
    if (($_SERVER['SERVER_PORT'] ?? '') === '443') return true;
    return false;
}

/**
 * Start a session with hardened cookie flags.
 */
function boot_session() {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => is_https(),
    ]);
    session_name('SMAADMIN');
    session_start();

    // Expire an idle session after 2 hours.
    $now = time();
    if (isset($_SESSION['last_seen']) && ($now - $_SESSION['last_seen']) > 7200) {
        $_SESSION = [];
        session_destroy();
        session_start();
    }
    $_SESSION['last_seen'] = $now;
}

/**
 * Redirect to the login page unless signed in.
 */
function require_login() {
    boot_session();
    if (empty($_SESSION['sma_admin'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * CSRF token helpers.
 */
function csrf_token() {
    boot_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check($token) {
    boot_session();
    return !empty($_SESSION['csrf']) && is_string($token)
        && hash_equals($_SESSION['csrf'], $token);
}

/**
 * Send common security headers.
 */
function security_headers() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    header('X-Robots-Tag: noindex, nofollow');
}

/**
 * True when configuration still holds placeholder values.
 */
function config_incomplete() {
    return DB_NAME === '' || DB_USER === '' || DB_PASS === ''
        || DB_NAME === 'PREFIX_landingpage'
        || DB_USER === 'PREFIX_skymentor'
        || DB_PASS === 'PASTE_YOUR_DB_PASSWORD_HERE';
}

/**
 * True while the default admin password is still in place.
 */
function using_default_password() {
    return ADMIN_PASSWORD === 'ChangeThisPassword!2026';
}

/**
 * WHERE clause and its parameters for the admin search box.
 *
 * Shared by the enquiry list and the export, so a download always
 * holds the same rows the search is showing.
 */
function enquiry_search_where($search) {
    if ($search === '') return ['', []];

    $cols = ['name', 'phone', 'email', 'city', 'course', 'education',
             'looking_for', 'timeline', 'utm_source', 'utm_campaign'];

    return [
        ' WHERE ' . implode(' LIKE ? OR ', $cols) . ' LIKE ?',
        array_fill(0, count($cols), '%' . $search . '%'),
    ];
}

/**
 * Add the qualifying-question columns to an existing installation.
 *
 * Same shape as ensure_odoo_columns(): one cheap SELECT to see whether
 * the work is already done, and the ALTER only when it is not.
 */
function ensure_question_columns() {
    static $done = false;
    if ($done) return;
    $done = true;

    try {
        db()->query('SELECT education FROM `enquiries` LIMIT 1');
    } catch (Throwable $needsSetup) {
        try {
            db()->exec(
                "ALTER TABLE `enquiries`
                   ADD COLUMN `education`        VARCHAR(60) NOT NULL DEFAULT '',
                   ADD COLUMN `looking_for`      VARCHAR(60) NOT NULL DEFAULT '',
                   ADD COLUMN `investment_ready` VARCHAR(10) NOT NULL DEFAULT ''"
            );
        } catch (Throwable $ex) {
            error_log('[SMA enquiry] could not add question columns: ' . $ex->getMessage());
        }
    }

    // Campaign attribution, added alongside the Odoo Source field.
    try {
        db()->query('SELECT utm_source FROM `enquiries` LIMIT 1');
    } catch (Throwable $needsSetup) {
        try {
            db()->exec(
                "ALTER TABLE `enquiries`
                   ADD COLUMN `utm_source`   VARCHAR(120) NOT NULL DEFAULT '',
                   ADD COLUMN `utm_medium`   VARCHAR(120) NOT NULL DEFAULT '',
                   ADD COLUMN `utm_campaign` VARCHAR(120) NOT NULL DEFAULT '',
                   ADD COLUMN `referrer`     VARCHAR(200) NOT NULL DEFAULT ''"
            );
        } catch (Throwable $ex) {
            error_log('[SMA enquiry] could not add campaign columns: ' . $ex->getMessage());
        }
    }

    // Three more qualifying questions, added when the form grew from 3 to 6.
    try {
        db()->query('SELECT timeline FROM `enquiries` LIMIT 1');
    } catch (Throwable $needsSetup) {
        try {
            db()->exec(
                "ALTER TABLE `enquiries`
                   ADD COLUMN `timeline`         VARCHAR(60) NOT NULL DEFAULT '',
                   ADD COLUMN `financing`        VARCHAR(40) NOT NULL DEFAULT '',
                   ADD COLUMN `parental_support` VARCHAR(40) NOT NULL DEFAULT ''"
            );
        } catch (Throwable $ex) {
            error_log('[SMA enquiry] could not add the timeline/financing/parental support columns: ' . $ex->getMessage());
        }
    }
}

/**
 * Create the enquiries table on first run so there is no
 * separate SQL import step during setup.
 */
function ensure_schema() {
    static $done = false;
    if ($done) return;
    $done = true;

    // Fast path: once the table exists, skip the DDL entirely. A missing
    // table is the only case worth paying for, and it happens once.
    try {
        db()->query('SELECT 1 FROM `enquiries` LIMIT 1');
        ensure_odoo_columns();       // added after the original release
        ensure_question_columns();   // qualifying questions, added later still
        return;
    } catch (Throwable $needsSetup) {
        // fall through and create it
    }

    db()->exec(
        "CREATE TABLE IF NOT EXISTS `enquiries` (
          `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
          `name`       VARCHAR(120)  NOT NULL,
          `phone`      VARCHAR(20)   NOT NULL,
          `email`      VARCHAR(190)  NOT NULL,
          `city`       VARCHAR(120)  NOT NULL,
          `course`     VARCHAR(120)  NOT NULL,
          `education`        VARCHAR(60) NOT NULL DEFAULT '',
          `looking_for`      VARCHAR(60) NOT NULL DEFAULT '',
          `investment_ready` VARCHAR(10) NOT NULL DEFAULT '',
          `timeline`         VARCHAR(60) NOT NULL DEFAULT '',
          `financing`        VARCHAR(40) NOT NULL DEFAULT '',
          `parental_support` VARCHAR(40) NOT NULL DEFAULT '',
          `utm_source`   VARCHAR(120) NOT NULL DEFAULT '',
          `utm_medium`   VARCHAR(120) NOT NULL DEFAULT '',
          `utm_campaign` VARCHAR(120) NOT NULL DEFAULT '',
          `referrer`     VARCHAR(200) NOT NULL DEFAULT '',
          `source`     VARCHAR(40)   NOT NULL DEFAULT '',
          `page_url`   VARCHAR(500)  NOT NULL DEFAULT '',
          `ip`         VARCHAR(45)   NOT NULL DEFAULT '',
          `user_agent` VARCHAR(255)  NOT NULL DEFAULT '',
          `created_at` DATETIME      NOT NULL,
          `odoo_lead_id`   INT UNSIGNED NULL,
          `odoo_error`     VARCHAR(255) NULL,
          `odoo_synced_at` DATETIME     NULL,
          PRIMARY KEY (`id`),
          KEY `idx_created` (`created_at`),
          KEY `idx_phone`   (`phone`, `created_at`),
          KEY `idx_ip`      (`ip`, `created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
}

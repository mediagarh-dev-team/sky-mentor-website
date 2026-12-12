<?php
/**
 * Database connection and shared helpers.
 *
 * Credentials are read from env.php, which stays out of version control.
 * Copy env.example.php to env.php and fill in the Hostinger values on deploy.
 */

require_once __DIR__ . '/config.php';

// ---------------------------------------------------------------------------
// Environment
// ---------------------------------------------------------------------------
$envFile = __DIR__ . '/env.php';
if (!is_file($envFile)) {
    http_response_code(500);
    exit('Configuration missing. Copy includes/env.example.php to includes/env.php and set your database credentials.');
}
$ENV = require $envFile;

/** Read a setting from env.php with a fallback. */
function env(string $key, $default = null)
{
    global $ENV;
    return array_key_exists($key, $ENV) ? $ENV[$key] : $default;
}

// ---------------------------------------------------------------------------
// PDO connection (created once, reused for the whole request)
// ---------------------------------------------------------------------------
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        env('DB_HOST', 'localhost'),
        env('DB_PORT', '3306'),
        env('DB_NAME', '')
    );

    try {
        $pdo = new PDO($dsn, env('DB_USER', ''), env('DB_PASS', ''), [
            // real prepared statements, so user input can never become SQL
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        // keep MySQL's clock aligned with the site's timezone
        $pdo->exec("SET time_zone = '+05:30'");
    } catch (PDOException $e) {
        error_log('DB connection failed: ' . $e->getMessage());
        http_response_code(500);
        // never leak credentials or DSN details to the browser
        exit('Database unavailable. Please try again shortly.');
    }

    return $pdo;
}

// ---------------------------------------------------------------------------
// Output escaping
// ---------------------------------------------------------------------------

/** Escape for HTML output. Use on every dynamic value printed in a page. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Escape a value for embedding inside a JSON-LD <script> block.
 * Prevents a stray "</script>" in post text from breaking out of the tag.
 */
function json_ld_escape($value): string
{
    return (string) json_encode(
        (string) $value,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
}

/**
 * Print a whole JSON-LD object or array as the body of a <script> block.
 * Same escaping as json_ld_escape(), but for structured data (an author's
 * pasted schema, decoded back from storage) rather than a single string.
 */
function json_ld_escape_value($value): string
{
    return (string) json_encode(
        $value,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
}

// ---------------------------------------------------------------------------
// Misc helpers
// ---------------------------------------------------------------------------

/** Turn a title into a URL-safe slug: "DGCA Exams 2026" -> "dgca-exams-2026". */
function slugify(string $text): string
{
    $text = trim($text);
    // strip accents where the intl-free transliteration can manage it
    $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    if ($converted !== false) {
        $text = $converted;
    }
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string) $text, '-');
    return $text !== '' ? $text : 'item';
}

/** Absolute public URL for canonical tags and emails. */
function site_url(string $path = '/'): string
{
    return rtrim((string) env('SITE_URL', 'https://skymentorsacademy.com'), '/') . $path;
}

/** Estimate reading time from article HTML, at ~200 words per minute. */
function reading_minutes(string $html): int
{
    $words = str_word_count(strip_tags($html));
    return max(1, (int) ceil($words / 200));
}

/** Format a date for display: "14 July 2026". */
function fmt_date(?string $date): string
{
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    return $ts ? date('j F Y', $ts) : '';
}

/** The visitor's IP, accounting for Hostinger sitting behind a proxy. */
function client_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            // X-Forwarded-For can be a list; the client is the first entry
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}

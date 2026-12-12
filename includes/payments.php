<?php
/**
 * Payment screenshots attached to enquiries (the ₹99 live session form).
 *
 * Files live in uploads/payments/, which is locked against direct web access
 * because a UPI screenshot carries the payer's name and UPI id. Admins view
 * them through admin/payment-file.php, which checks the login first.
 */

const PAYMENT_MAX_BYTES = 5 * 1024 * 1024;   // 5 MB

// Extension is decided from the real MIME type, never the filename the
// browser sent, so "shell.php" renamed to "shell.jpg" cannot slip through.
const PAYMENT_MIME = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];

/** Folder that holds the screenshots, created and locked on first use. */
function payment_dir(): string
{
    $dir = ROOT . '/uploads/payments';

    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    // deny direct requests even if the folder was created by hand
    if (!is_file($dir . '/.htaccess')) {
        @file_put_contents($dir . '/.htaccess', "Require all denied\n");
    }

    return $dir;
}

/** Full path of a stored screenshot, or null if the name is not one of ours. */
function payment_path(?string $name): ?string
{
    // only names this file generated: 32 hex characters plus a known extension
    if (!$name || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp|gif)$/', $name)) {
        return null;
    }
    $path = payment_dir() . '/' . $name;
    return is_file($path) ? $path : null;
}

/**
 * Add the payment_file column to an existing installation.
 *
 * One cheap SELECT to see whether the work is already done, and the ALTER
 * only when it is not, so the live database needs no manual SQL step.
 */
function ensure_payment_column(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        db()->query('SELECT payment_file FROM enquiries LIMIT 1');
    } catch (Throwable $needsSetup) {
        try {
            db()->exec('ALTER TABLE enquiries ADD COLUMN payment_file VARCHAR(64) DEFAULT NULL AFTER message');
        } catch (Throwable $e) {
            error_log('Could not add enquiries.payment_file: ' . $e->getMessage());
        }
    }
}

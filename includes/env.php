<?php
/**
 * LIVE configuration for Hostinger.
 *
 * DEPLOY: upload this file to the server as includes/env.php
 * (rename it — the app reads env.php, not env.production.php).
 *
 * Keep it out of any public repository: it holds the database password.
 */

return [
    // --- Database (Hostinger MySQL) -----------------------------------------
    'DB_HOST' => 'localhost',
    'DB_PORT' => '3306',
    'DB_NAME' => 'redesigned_dynamic_website',
    'DB_USER' => 'dynamic_website',
    'DB_PASS' => 'dynamic@website',

    // --- Site ---------------------------------------------------------------
    // No trailing slash. Used for canonical URLs, the sitemap and OG tags.
    // If the site launches on a different domain, change this one line.
    'SITE_URL' => 'https://skymentorsacademy.com',

    // --- Enquiries ----------------------------------------------------------
    // Every enquiry is written to the database (Admin > Enquiries) and a copy
    // is emailed to NOTIFY_EMAIL. Set NOTIFY_EMAIL to '' to switch email off.
    // MAIL_FROM must be a mailbox on your own domain (Hostinger > Emails),
    // otherwise the alert is likely to land in spam or be rejected.
    'NOTIFY_EMAIL' => 'admissions@skymentorsacademy.com',
    'MAIL_FROM'    => 'no-reply@skymentorsacademy.com',

    // --- Environment --------------------------------------------------------
    // 'production' hides PHP errors from visitors. Never set this to 'local'
    // on the live site.
    'APP_ENV' => 'production',
];

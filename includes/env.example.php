<?php
/**
 * Environment template.
 *
 * DEPLOY: copy this file to includes/env.php and fill in the real values.
 * Never commit env.php and never let it hold live passwords in a repo.
 */

return [
    // --- Database (Hostinger: hPanel > Databases > MySQL) --------------------
    'DB_HOST' => 'localhost',
    'DB_PORT' => '3306',
    'DB_NAME' => 'skymentors',      // Hostinger prefixes these, e.g. u123456789_skymentors
    'DB_USER' => 'root',            // locally "root"; on Hostinger u123456789_admin
    'DB_PASS' => '',                // locally empty on XAMPP; a real password on Hostinger

    // --- Site ---------------------------------------------------------------
    // No trailing slash. Used for canonical URLs and OG tags.
    'SITE_URL' => 'https://skymentorsacademy.com',

    // --- Enquiries ----------------------------------------------------------
    // No email is sent by design. Every enquiry is written to the database and
    // read from Admin > Enquiries, which is the single source of truth.
    // Counsellors follow up from there using the call and WhatsApp links.

    // --- Environment --------------------------------------------------------
    // 'local' shows PHP errors on screen. Use 'production' on the live site so
    // visitors never see a stack trace.
    'APP_ENV' => 'production',
];

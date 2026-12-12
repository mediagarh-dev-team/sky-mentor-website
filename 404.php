<?php
/**
 * Site-wide 404 handler, wired up via ErrorDocument in .htaccess.
 */
http_response_code(404);
require __DIR__ . '/includes/404.php';

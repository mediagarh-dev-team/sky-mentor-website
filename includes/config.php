<?php
/**
 * Path configuration.
 *
 * Works whether the site is served from the domain root
 * (https://skymentorsacademy.com/) or from a subfolder during local
 * development (http://localhost/Skymentor/).
 *
 * BASE  - URL prefix for links and assets. "" at domain root, "/Skymentor"
 *         when served from a subfolder. Never has a trailing slash.
 * ROOT  - filesystem path to this site, used for include statements.
 */

// Filesystem root of the site: one level up from /includes.
define('ROOT', dirname(__DIR__));

// Work out the URL prefix by comparing the site folder against the web root.
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$siteDir = str_replace('\\', '/', realpath(ROOT));

$base = '';
if ($docRoot && $siteDir && strpos($siteDir, $docRoot) === 0) {
    $base = substr($siteDir, strlen($docRoot));   // e.g. "/Skymentor" or ""
}
define('BASE', rtrim($base, '/'));

/** Build a site URL: url('/about-us/') -> "/Skymentor/about-us/" locally. */
function url($path = '/') {
    return BASE . $path;
}

/** Build an asset URL: asset('img/logo.png') -> "/Skymentor/assets/img/logo.png". */
function asset($path) {
    $path = ltrim($path, '/');
    $url  = BASE . '/assets/' . $path;

    // .htaccess lets browsers cache CSS and JS for a month, so stamp each one
    // with its last-modified time: an edited file gets a new URL and every
    // browser fetches it straight away instead of running a stale copy.
    if (preg_match('/\.(css|js)$/i', $path)) {
        $file = ROOT . '/assets/' . $path;
        if (is_file($file)) {
            $url .= '?v=' . filemtime($file);
        }
    }
    return $url;
}

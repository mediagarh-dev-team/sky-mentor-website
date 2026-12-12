<?php
/**
 * AJAX image upload for the post body editor.
 *
 * Same validation as media.php (real MIME sniffing, safe slugged filename,
 * 5 MB cap) but answers with JSON instead of a redirect, so the editor's
 * "Insert image" dialog can upload without leaving the page.
 */

require_once __DIR__ . '/auth.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

/** Send a JSON response and stop. */
function respond_json(bool $ok, array $data = [], int $code = 200): void
{
    http_response_code($code);
    echo json_encode(array_merge(['ok' => $ok], $data), JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond_json(false, ['error' => 'Method not allowed.'], 405);
}

csrf_check();

$uploadDir = ROOT . '/assets/img/';

// Extension is decided from the real MIME type, never the filename the
// browser sent, so "shell.php" renamed to "shell.jpg" cannot slip through.
$allowedMime = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/avif' => 'avif',
    'image/gif'  => 'gif',
];

const UPLOAD_IMAGE_MAX_BYTES = 5 * 1024 * 1024;   // 5 MB

if (empty($_FILES['image']['name'])) {
    respond_json(false, ['error' => 'No file was received.'], 422);
}

$tmp    = $_FILES['image']['tmp_name'];
$error  = (int) $_FILES['image']['error'];
$size   = (int) $_FILES['image']['size'];
$origin = (string) $_FILES['image']['name'];

if ($error !== UPLOAD_ERR_OK) {
    $msg = $error === UPLOAD_ERR_INI_SIZE ? 'That file is too large for the server limit.' : 'The upload failed. Please try again.';
    respond_json(false, ['error' => $msg], 422);
}

if ($size > UPLOAD_IMAGE_MAX_BYTES) {
    respond_json(false, ['error' => 'Images must be 5 MB or smaller.'], 422);
}

// Verify it really is an image by reading the file itself.
$info = @getimagesize($tmp);
$mime = $info['mime'] ?? '';

if (!isset($allowedMime[$mime])) {
    respond_json(false, ['error' => 'That file is not a supported image type (JPG, PNG, WebP, AVIF or GIF).'], 422);
}

// Build a safe name: slug of the original, plus the real extension.
$stem = slugify(pathinfo($origin, PATHINFO_FILENAME));
$ext  = $allowedMime[$mime];
$name = $stem . '.' . $ext;

// never silently overwrite an existing image
$n = 2;
while (is_file($uploadDir . $name)) {
    $name = $stem . '-' . $n++ . '.' . $ext;
}

if (!move_uploaded_file($tmp, $uploadDir . $name)) {
    respond_json(false, ['error' => 'Could not save the file. Check folder permissions.'], 500);
}
@chmod($uploadDir . $name, 0644);

$path = 'img/' . $name;
respond_json(true, [
    'path' => $path,
    'url'  => asset($path),
    'name' => $name,
]);

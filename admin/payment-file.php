<?php
/**
 * Serve an enquiry's payment screenshot to a signed-in admin.
 *
 * The files sit in a folder the web server refuses to expose, so this is the
 * only way to see one. Looked up by enquiry id, never by a filename from the
 * URL, so nobody can walk the folder.
 */

require_once __DIR__ . '/inc/auth.php';
require_once ROOT . '/includes/payments.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);

ensure_payment_column();
$stmt = db()->prepare('SELECT payment_file FROM enquiries WHERE id = ?');
$stmt->execute([$id]);
$path = payment_path($stmt->fetchColumn() ?: null);

if (!$path) {
    http_response_code(404);
    exit('Screenshot not found.');
}

$ext = pathinfo($path, PATHINFO_EXTENSION);

header('Content-Type: ' . array_search($ext, PAYMENT_MIME, true));
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=3600');
// ?download=1 saves the file instead of opening it in the browser
header('Content-Disposition: ' . (!empty($_GET['download']) ? 'attachment' : 'inline')
     . '; filename="payment-' . $id . '.' . $ext . '"');

readfile($path);

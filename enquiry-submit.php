<?php
/**
 * Public enquiry endpoint.
 *
 * Every website form POSTs here with fetch(). Responds with JSON so the
 * existing front-end success and error branches keep working unchanged.
 *
 * The row in `enquiries` is the source of truth and the team works the list
 * from Admin > Enquiries. A copy of each lead is also emailed to NOTIFY_EMAIL
 * (env.php) after the visitor already has their reply.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/locations.php';
require_once __DIR__ . '/includes/payments.php';

// The captcha answer lives in the session, so it has to be started before
// anything is echoed.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');
// this endpoint is never a page, so keep it out of search results
header('X-Robots-Tag: noindex');

/** Send a JSON response and stop. */
function respond(bool $ok, string $message, int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

// ---------------------------------------------------------------------------
// Only POST
// ---------------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(false, 'Method not allowed.', 405);
}

// ---------------------------------------------------------------------------
// Honeypot
//
// The forms carry a hidden "website" field. A human never sees it, so anything
// filled in is a bot. Answer with the normal success message so the bot has no
// signal that it was rejected, and save nothing.
// ---------------------------------------------------------------------------
if (!empty($_POST['website'])) {
    respond(true, 'Thank you. Our admissions team will call you shortly.');
}

// ---------------------------------------------------------------------------
// Collect and trim
// ---------------------------------------------------------------------------
$field = static function (string $key, int $max): string {
    $value = trim((string) ($_POST[$key] ?? ''));
    // strip control characters that have no business in a lead record
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    return mb_substr($value, 0, $max);
};

$name          = $field('name', 160);
$phone         = $field('phone', 40);
$email         = $field('email', 190);
$course        = $field('course', 160);
$qualification = $field('qualification', 160);
$message       = $field('message', 4000);
$source        = $field('source', 80) ?: 'website';
$state         = $field('state', 80);
$city          = $field('city', 80);
$dialCode      = $field('dial_code', 8) ?: '+91';
$captchaInput  = $field('captcha', 12);
$consent       = !empty($_POST['consent']);

// ---------------------------------------------------------------------------
// Validate. These rules mirror the HTML attributes on the forms, because
// client-side validation is a convenience and can always be bypassed.
// ---------------------------------------------------------------------------
$errors = [];

if (mb_strlen($name) < 2) {
    $errors[] = 'Please enter your name.';
}

// Indian mobile numbers: 10 digits, optionally with +91 or 0 in front.
$digits = preg_replace('/\D/', '', $phone) ?? '';
if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
    $digits = substr($digits, 2);
} elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
    $digits = substr($digits, 1);
}
if (!preg_match('/^[6-9]\d{9}$/', $digits)) {
    $errors[] = 'Enter a valid 10-digit Indian mobile number.';
} else {
    $phone = $digits;   // store normalised, so duplicates are easy to spot
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}

// Captcha. Only enforced when the form actually sent one, so the older
// inline forms keep working unchanged.
if ($captchaInput !== '') {
    $expected = $_SESSION['captcha'] ?? '';
    $issued   = (int) ($_SESSION['captcha_time'] ?? 0);

    // A code is good for 15 minutes.
    if ($expected === '' || (time() - $issued) > 900) {
        $errors[] = 'The security code expired. Please refresh it and try again.';
    } elseif (strtolower($captchaInput) !== $expected) {
        $errors[] = 'The security code did not match.';
    }

    // Burn the code either way, so it can never be replayed.
    unset($_SESSION['captcha'], $_SESSION['captcha_time']);
}

// Consent is only required when the form presented the checkbox.
if (isset($_POST['consent_required']) && !$consent) {
    $errors[] = 'Please tick the consent box so we may contact you.';
}

// State and city must be real, and the city must belong to the state.
if ($state !== '' && !is_valid_state($state)) {
    $errors[] = 'Please choose a state from the list.';
    $state = '';
} elseif ($state !== '' && $city !== '' && !is_valid_city($state, $city)) {
    $errors[] = 'Please choose a city that belongs to the selected state.';
    $city = '';
}

// Payment screenshot. Only the live session form sends one, and there it is
// mandatory. The real image type is read from the file, never trusted from
// the browser.
$upload     = $_FILES['payment'] ?? null;
$hasUpload  = $upload && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
$paymentExt = null;

if ($hasUpload) {
    $uploadError = (int) $upload['error'];
    if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE
        || (int) $upload['size'] > PAYMENT_MAX_BYTES) {
        $errors[] = 'The payment screenshot must be 5 MB or smaller.';
    } elseif ($uploadError !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
        $errors[] = 'The payment screenshot did not upload. Please try again.';
    } else {
        $mime       = (@getimagesize($upload['tmp_name']))['mime'] ?? '';
        $paymentExt = PAYMENT_MIME[$mime] ?? null;
        if ($paymentExt === null) {
            $errors[] = 'Please upload the payment screenshot as a JPG or PNG image.';
        }
    }
} elseif ($source === 'live-session') {
    $errors[] = 'Please attach your payment screenshot.';
}

if ($errors) {
    respond(false, implode(' ', $errors), 422);
}

// ---------------------------------------------------------------------------
// Rate limit: max 5 submissions from one IP in 10 minutes.
// ---------------------------------------------------------------------------
$ip = client_ip();

try {
    $pdo = db();

    // tidy old rows now and then so the table cannot grow without bound
    if (random_int(1, 20) === 1) {
        $pdo->exec('DELETE FROM form_throttle WHERE created_at < (NOW() - INTERVAL 1 DAY)');
    }

    $recent = $pdo->prepare(
        'SELECT COUNT(*) FROM form_throttle
          WHERE ip_address = ? AND created_at > (NOW() - INTERVAL 10 MINUTE)'
    );
    $recent->execute([$ip]);

    if ((int) $recent->fetchColumn() >= 5) {
        respond(false, 'You have sent several enquiries already. Please call us on +91 70230 22520.', 429);
    }

    // -----------------------------------------------------------------------
    // Store the screenshot under a random name, so files cannot be guessed
    // -----------------------------------------------------------------------
    $paymentFile = null;
    if ($paymentExt !== null) {
        ensure_payment_column();
        $paymentFile = bin2hex(random_bytes(16)) . '.' . $paymentExt;
        if (!move_uploaded_file($upload['tmp_name'], payment_dir() . '/' . $paymentFile)) {
            throw new RuntimeException('Could not move the payment screenshot into uploads/payments');
        }
        @chmod(payment_dir() . '/' . $paymentFile, 0644);
    }

    // -----------------------------------------------------------------------
    // Save
    // -----------------------------------------------------------------------
    $insert = $pdo->prepare(
        'INSERT INTO enquiries
            (name, phone, email, course, state, city, qualification, message, consent,
             source, page_url, ip_address, user_agent' . ($paymentFile ? ', payment_file' : '') . ')
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?' . ($paymentFile ? ', ?' : '') . ')'
    );
    $insert->execute([
        $name,
        // keep a non +91 dial code with the number so it is not lost
        $dialCode !== '+91' ? $dialCode . ' ' . $phone : $phone,
        $email !== '' ? $email : null,
        $course !== '' ? $course : null,
        $state !== '' ? $state : null,
        $city !== '' ? $city : null,
        $qualification !== '' ? $qualification : null,
        $message !== '' ? $message : null,
        $consent ? 1 : 0,
        $source,
        mb_substr((string) ($_SERVER['HTTP_REFERER'] ?? ''), 0, 255),
        $ip,
        mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ...($paymentFile ? [$paymentFile] : []),
    ]);

    $pdo->prepare('INSERT INTO form_throttle (ip_address) VALUES (?)')->execute([$ip]);

} catch (Throwable $e) {
    // no row points at the screenshot, so do not leave it orphaned on disk
    if (!empty($paymentFile)) {
        @unlink(payment_dir() . '/' . $paymentFile);
    }
    // Log the detail for us; show the visitor a phone number, never an error.
    error_log('Enquiry save failed: ' . $e->getMessage());
    respond(false, 'Something went wrong. Please call us on +91 70230 22520.', 500);
}

// ---------------------------------------------------------------------------
// Answer the browser now. The lead is saved, so the visitor should not wait
// on mail(), which can block for several seconds on shared hosting.
// ---------------------------------------------------------------------------
$notifyTo = trim((string) env('NOTIFY_EMAIL', 'admissions@skymentorsacademy.com'));

if ($notifyTo === '') {
    respond(true, 'Thank you. Our admissions team will call you within one working day.');
}

$response = json_encode(
    ['ok' => true, 'message' => 'Thank you. Our admissions team will call you within one working day.'],
    JSON_UNESCAPED_UNICODE
);

ignore_user_abort(true);
session_write_close();
if (function_exists('fastcgi_finish_request')) {
    echo $response;
    fastcgi_finish_request();
} else {
    // mod_php / LiteSpeed fallback: declare the length and close the connection
    header('Content-Length: ' . strlen($response));
    header('Connection: close');
    echo $response;
    while (ob_get_level() > 0) {
        ob_end_flush();
    }
    flush();
}

// ---------------------------------------------------------------------------
// Email the team (the visitor is no longer waiting)
// ---------------------------------------------------------------------------
// a newline in any header value would allow header injection
$oneLine = static fn (string $s): string => preg_replace('/[\r\n]+/', ' ', $s) ?? '';

$subject = 'New website enquiry: ' . $oneLine($name) . ($course !== '' ? ' (' . $oneLine($course) . ')' : '');
$body    = "New enquiry from the website\n\n"
         . 'Name          : ' . $name . "\n"
         . 'Phone         : ' . ($dialCode !== '+91' ? $dialCode . ' ' : '') . $phone . "\n"
         . 'Email         : ' . ($email !== '' ? $email : '-') . "\n"
         . 'Course        : ' . ($course !== '' ? $course : '-') . "\n"
         . 'Qualification : ' . ($qualification !== '' ? $qualification : '-') . "\n"
         . 'State / City  : ' . (trim($state . ' / ' . $city, ' /') ?: '-') . "\n"
         . 'Message       : ' . ($message !== '' ? $message : '-') . "\n"
         . 'Form          : ' . $source . "\n"
         . 'Page          : ' . ($_SERVER['HTTP_REFERER'] ?? '-') . "\n"
         . 'Time          : ' . (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('d M Y, g:i a') . " IST\n";

$headers = 'From: Sky Mentors Website <' . $oneLine((string) env('MAIL_FROM', 'no-reply@skymentorsacademy.com')) . ">\r\n"
         . ($email !== '' ? 'Reply-To: ' . str_replace(' ', '', $oneLine($email)) . "\r\n" : '')
         . "MIME-Version: 1.0\r\n";

$paymentPath = payment_path($paymentFile ?? null);

if ($paymentPath) {
    // multipart message: the details as text, the screenshot as an attachment
    $boundary = 'sma-' . bin2hex(random_bytes(12));
    $mimeType = array_search(pathinfo($paymentPath, PATHINFO_EXTENSION), PAYMENT_MIME, true);
    $fileName = 'payment-' . $phone . '.' . pathinfo($paymentPath, PATHINFO_EXTENSION);

    $headers .= 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';
    $body = '--' . $boundary . "\r\n"
          . "Content-Type: text/plain; charset=utf-8\r\n"
          . "Content-Transfer-Encoding: 8bit\r\n\r\n"
          . $body . "\nPayment screenshot attached.\n\r\n"
          . '--' . $boundary . "\r\n"
          . 'Content-Type: ' . $mimeType . '; name="' . $fileName . "\"\r\n"
          . "Content-Transfer-Encoding: base64\r\n"
          . 'Content-Disposition: attachment; filename="' . $fileName . "\"\r\n\r\n"
          . chunk_split(base64_encode((string) file_get_contents($paymentPath)))
          . '--' . $boundary . "--\r\n";
} else {
    $headers .= 'Content-Type: text/plain; charset=utf-8';
}

if (!@mail($notifyTo, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers)) {
    error_log('Enquiry email failed for ' . $phone);
}
exit;

<?php
/* ============================================================
   Receives an enquiry from the landing page forms and stores it.
   Responds with JSON: {"ok":true} or {"ok":false,"error":"..."}
   ============================================================ */

require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Only allow the configured site (or same origin) to post here.
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (SITE_ORIGIN !== '') {
    header('Access-Control-Allow-Origin: ' . SITE_ORIGIN);
    header('Vary: Origin');
} elseif ($origin !== '') {
    $self = (is_https() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? '');
    if ($origin === $self) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
    }
}
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, OPTIONS');

// browser preflight
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Use POST.']);
    exit;
}

function fail($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

if (config_incomplete()) {
    error_log('[SMA enquiry] config.php still has placeholder values');
    fail('The enquiry form is not configured yet. Please call +91 70230 22520.', 503);
}

// ---- read the payload (JSON or normal form post) -------------
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$get = function ($key) use ($data) {
    return trim((string)($data[$key] ?? ''));
};

// Honeypot: real users never fill a hidden field. Bots do.
// Accept silently so the bot believes it succeeded.
if ($get('company') !== '') {
    echo json_encode(['ok' => true]);
    exit;
}

$name   = $get('name');
$phone  = preg_replace('/\D/', '', $get('phone'));
$email  = $get('email');
$city   = $get('city');
$course = $get('course');
$education       = $get('education');
$lookingFor      = $get('looking_for');
$investmentReady = $get('investment_ready');
$timeline        = $get('timeline');
$financing       = $get('financing');
$parentalSupport = $get('parental_support');
$source = $get('source');
$page   = $get('page');

// Campaign attribution. Free text from the URL, so it is length-capped
// rather than validated against a list; it only ever ends up as a label.
$utmSource   = mb_substr($get('utm_source'),   0, 120);
$utmMedium   = mb_substr($get('utm_medium'),   0, 120);
$utmCampaign = mb_substr($get('utm_campaign'), 0, 120);
$referrer    = mb_substr($get('referrer'),     0, 200);

// ---- validate (mirrors the client-side rules) ----------------
if ($name === '' || mb_strlen($name) > 120) {
    fail('Please enter your name.');
}
if (strlen($phone) > 10) {
    $phone = substr($phone, -10);          // tolerate +91 / 0 prefixes
}
if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
    fail('Enter a valid 10-digit Indian mobile number.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
    fail('Enter a valid email address.');
}
if ($city === '' || mb_strlen($city) > 120) {
    fail('Please enter your city.');
}
if ($course === '' || mb_strlen($course) > 120) {
    fail('Please choose a program.');
}

// The qualifying questions are radio groups, so only the values the form
// actually offers are accepted. Anything else is a tampered payload.
$EDUCATION_OPTIONS   = ['In 12th', 'Completed 12th', 'Graduate', 'Drop Year'];
$LOOKING_FOR_OPTIONS = [
    'DGCA Ground Classes', 'Full Commercial Pilot License Training', 'General Enquiry',
];
$INVESTMENT_OPTIONS  = ['Yes', 'No'];
$TIMELINE_OPTIONS    = ['Immediately', '1 to 3 months', 'Just exploring for now'];
$FINANCING_OPTIONS   = ['Self Funded', 'Bank (Education Loan)'];
$PARENTAL_SUPPORT_OPTIONS = ['Yes', 'Not Fully', 'Still convincing them', 'Prefer not to say'];

if (!in_array($education, $EDUCATION_OPTIONS, true)) {
    fail('Please select your education level.');
}
if (!in_array($lookingFor, $LOOKING_FOR_OPTIONS, true)) {
    fail('Please tell us what you are looking for.');
}
if (!in_array($investmentReady, $INVESTMENT_OPTIONS, true)) {
    fail('Please answer the investment question.');
}
if (!in_array($timeline, $TIMELINE_OPTIONS, true)) {
    fail('Please tell us your timeline.');
}
if (!in_array($financing, $FINANCING_OPTIONS, true)) {
    fail('Please tell us how you plan to finance your training.');
}
if (!in_array($parentalSupport, $PARENTAL_SUPPORT_OPTIONS, true)) {
    fail('Please answer the parental support question.');
}

try {
    $pdo = db();
    ensure_schema();          // creates the table on first run

    $ip = mb_substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);

    // Rate limit: max 5 enquiries from one IP per hour. Stops form spam
    // without blocking a family sharing a connection.
    if ($ip !== '') {
        $rl = $pdo->prepare(
            'SELECT COUNT(*) FROM enquiries
              WHERE ip = ? AND created_at > (NOW() - INTERVAL 1 HOUR)'
        );
        $rl->execute([$ip]);
        if ((int)$rl->fetchColumn() >= 5) {
            fail('Too many requests. Please call us on +91 70230 22520.', 429);
        }
    }

    // Light duplicate guard: same phone within 2 minutes is almost always
    // a double submit, not a second genuine enquiry.
    $dupe = $pdo->prepare(
        'SELECT id FROM enquiries
          WHERE phone = ? AND created_at > (NOW() - INTERVAL 2 MINUTE)
          LIMIT 1'
    );
    $dupe->execute([$phone]);
    if ($dupe->fetch()) {
        echo json_encode(['ok' => true, 'duplicate' => true]);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO enquiries
            (name, phone, email, city, course, education, looking_for,
             investment_ready, timeline, financing, parental_support,
             utm_source, utm_medium, utm_campaign, referrer,
             source, page_url, ip, user_agent, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
    );
    $stmt->execute([
        $name,
        $phone,
        $email,
        $city,
        $course,
        $education,
        $lookingFor,
        $investmentReady,
        $timeline,
        $financing,
        $parentalSupport,
        $utmSource,
        $utmMedium,
        $utmCampaign,
        $referrer,
        mb_substr($source, 0, 40),
        mb_substr($page, 0, 500),
        $ip,
        mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);

    $enquiryId = (int) $pdo->lastInsertId();
} catch (Throwable $ex) {
    // Never leak database details to the browser.
    error_log('[SMA enquiry] ' . $ex->getMessage());
    fail('Could not save your request. Please call us on +91 70230 22520.', 500);
}

/* ------------------------------------------------------------
   Answer the browser NOW.

   The lead is already saved, so the visitor should not wait for
   anything else. mail() on shared hosting regularly blocks for
   several seconds while it hands off to the mail server, which is
   what made submissions feel slow. Everything below runs after the
   connection is closed.
   ------------------------------------------------------------ */
$response = json_encode(['ok' => true]);

// Flush the response and let the browser move on.
ignore_user_abort(true);
if (function_exists('fastcgi_finish_request')) {
    echo $response;
    session_write_close();
    fastcgi_finish_request();               // PHP-FPM: cleanest option
} else {
    // mod_php / CGI fallback: declare the length and close the connection.
    header('Content-Length: ' . strlen($response));
    header('Connection: close');
    echo $response;
    while (ob_get_level() > 0) { ob_end_flush(); }
    flush();
}

// ---- notify the team (visitor is no longer waiting) ----------
if (NOTIFY_EMAIL !== '') {
    $strip   = function ($s) { return preg_replace('/[\r\n]+/', ' ', $s); };
    $subject = 'New enquiry: ' . $strip($name) . ' (' . $strip($course) . ')';
    $body    = "New enquiry from the landing page\n\n"
             . "Name    : $name\n"
             . "Phone   : $phone\n"
             . "Email   : $email\n"
             . "City    : $city\n"
             . "Program : $course\n"
             . "Education       : $education\n"
             . "Looking for     : $lookingFor\n"
             . "Timeline        : $timeline\n"
             . "Ready to invest : $investmentReady\n"
             . "Financing       : $financing\n"
             . "Parental support: $parentalSupport\n"
             . "Form    : $source\n"
             . "Page    : $page\n"
             . "Time    : " . date('d M Y, g:i a') . "\n";
    // Reply-To is sanitised: a newline here would allow header injection.
    $safeReply = preg_replace('/[\r\n]+/', '', $email);
    $headers = 'From: ' . MAIL_FROM . "\r\n"
             . 'Reply-To: ' . $safeReply . "\r\n"
             . 'Content-Type: text/plain; charset=utf-8';
    @mail(NOTIFY_EMAIL, $subject, $body, $headers);
}

// ---- push the lead into Odoo CRM -----------------------------
// Also after the flush: Odoo being slow or down must never cost the
// visitor a failed submission. The lead is safe in our database either
// way, and a failure is recorded on the row so it can be retried.
if (odoo_configured()) {
    try {
        $leadId = odoo_create_lead([
            'name'   => $name,
            'phone'  => $phone,
            'email'  => $email,
            'city'   => $city,
            'course' => $course,
            'education'        => $education,
            'looking_for'      => $lookingFor,
            'investment_ready' => $investmentReady,
            'timeline'         => $timeline,
            'financing'        => $financing,
            'parental_support' => $parentalSupport,
            'utm_source'   => $utmSource,
            'utm_medium'   => $utmMedium,
            'utm_campaign' => $utmCampaign,
            'referrer'     => $referrer,
            'source' => $source,
            'page'   => $page,
        ]);
        odoo_mark_synced($enquiryId, $leadId);
    } catch (Throwable $ex) {
        error_log('[SMA odoo] lead ' . $enquiryId . ' did not sync: ' . $ex->getMessage());
        odoo_mark_synced($enquiryId, null, $ex->getMessage());
    }
}

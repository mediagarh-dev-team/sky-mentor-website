<?php
/* ============================================================
   Odoo CRM integration - pushes enquiries into Odoo as leads.

   Talks to Odoo over JSON-RPC using cURL only, so it works on
   shared cPanel hosting with no Composer packages and no
   php-xmlrpc extension.

   Nothing here is configured. See the ODOO_* constants in
   config.php.
   ============================================================ */

/**
 * True when the Odoo settings are still placeholders.
 */
function odoo_configured() {
    return defined('ODOO_URL') && ODOO_URL !== ''
        && defined('ODOO_DB') && ODOO_DB !== '' && ODOO_DB !== 'PASTE_YOUR_DATABASE_NAME'
        && defined('ODOO_USER') && ODOO_USER !== ''
        && defined('ODOO_API_KEY') && ODOO_API_KEY !== '' && ODOO_API_KEY !== 'PASTE_YOUR_API_KEY';
}

/**
 * One JSON-RPC call to Odoo.
 *
 * Throws RuntimeException on transport failure or an Odoo-side error,
 * so every caller can rely on a usable return value.
 */
function odoo_rpc($service, $method, array $args, $timeout = ODOO_TIMEOUT) {
    $payload = json_encode([
        'jsonrpc' => '2.0',
        'method'  => 'call',
        'params'  => [
            'service' => $service,
            'method'  => $method,
            'args'    => $args,
        ],
        'id' => null,
    ]);

    $ch = curl_init(rtrim(ODOO_URL, '/') . '/jsonrpc');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    $body = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false) {
        throw new RuntimeException('Could not reach Odoo: ' . $err);
    }
    if ($code >= 500 && $body === '') {
        throw new RuntimeException('Odoo returned HTTP ' . $code);
    }

    $json = json_decode($body, true);
    if (!is_array($json)) {
        throw new RuntimeException('Odoo sent a reply we could not read (HTTP ' . $code . ')');
    }
    if (isset($json['error'])) {
        // Odoo nests the useful text a few levels down; fall back gracefully.
        $msg = $json['error']['data']['message']
            ?? $json['error']['message']
            ?? 'unknown Odoo error';
        throw new RuntimeException(trim($msg));
    }

    return $json['result'] ?? null;
}

/**
 * Log in and return the numeric user id.
 *
 * Cached for the life of the request: a single enquiry needs the uid
 * twice (authenticate + create) and there is no reason to pay for two
 * round trips.
 */
function odoo_uid() {
    static $uid = null;
    if ($uid !== null) return $uid;

    $result = odoo_rpc('common', 'authenticate', [
        ODOO_DB, ODOO_USER, ODOO_API_KEY, new stdClass(),
    ]);

    // Odoo answers `false` for bad credentials rather than raising.
    if (!is_int($result) || $result <= 0) {
        throw new RuntimeException(
            'Odoo rejected the login. Check ODOO_DB, ODOO_USER and ODOO_API_KEY.'
        );
    }

    $uid = $result;
    return $uid;
}

/**
 * Call a method on an Odoo model as the configured user.
 */
function odoo_execute($model, $method, array $args, array $kwargs = []) {
    return odoo_rpc('object', 'execute_kw', [
        ODOO_DB, odoo_uid(), ODOO_API_KEY, $model, $method, $args, (object) $kwargs,
    ]);
}

/**
 * Resolve a record id by name, e.g. a sales team or a salesperson.
 *
 * Returns null when the name is blank or nothing matches, which the
 * caller treats as "leave the field to Odoo's own default".
 */
function odoo_find_id($model, $name, $field = 'name') {
    $name = trim((string) $name);
    if ($name === '') return null;

    try {
        $ids = odoo_execute($model, 'search', [[[$field, '=', $name]]], ['limit' => 1]);
        if (is_array($ids) && $ids) return (int) $ids[0];

        // Fall back to a loose match so a small spelling difference in
        // config.php does not silently drop the assignment.
        $ids = odoo_execute($model, 'search', [[[$field, 'ilike', $name]]], ['limit' => 1]);
        if (is_array($ids) && $ids) return (int) $ids[0];
    } catch (Throwable $ex) {
        error_log('[SMA odoo] lookup failed for ' . $model . ' "' . $name . '": ' . $ex->getMessage());
    }

    return null;
}

/**
 * Find a UTM record by name, creating it when it does not exist yet.
 *
 * Odoo's Source / Medium / Campaign fields are many2one links to the utm.*
 * tables, not free text, so a name has to be resolved to an id before it
 * can be stored. A brand new source (a fresh campaign, say) is created on
 * first use rather than silently dropped.
 *
 * Results are cached per request, and a failure returns null so that a
 * missing source can never cost us the lead itself.
 */
function odoo_utm_id($model, $name) {
    static $cache = [];

    $name = trim((string) $name);
    if ($name === '') return null;

    $key = $model . '|' . mb_strtolower($name);
    if (array_key_exists($key, $cache)) return $cache[$key];

    try {
        // Exact match first, then case-insensitive, so "Website" and
        // "website" do not end up as two separate sources.
        $ids = odoo_execute($model, 'search', [[['name', '=', $name]]], ['limit' => 1]);
        if (!is_array($ids) || !$ids) {
            $ids = odoo_execute($model, 'search', [[['name', 'ilike', $name]]], ['limit' => 1]);
        }

        if (is_array($ids) && $ids) {
            return $cache[$key] = (int) $ids[0];
        }

        $newId = odoo_execute($model, 'create', [['name' => $name]]);
        if (is_int($newId) && $newId > 0) {
            return $cache[$key] = $newId;
        }
    } catch (Throwable $ex) {
        error_log('[SMA odoo] could not resolve ' . $model . ' "' . $name . '": ' . $ex->getMessage());
    }

    return $cache[$key] = null;
}

/**
 * Human-readable source name for the form the enquiry came from.
 *
 * These are the values submit.php sends as `source`, i.e. the
 * data-lead-form attribute on each form in index.html.
 */
function odoo_form_label($source) {
    $map = [
        'enquiry' => 'Website - Enquiry Form',
        'footer'  => 'Website - Footer Form',
        'modal'   => 'Website - Popup Form',
    ];
    $key = mb_strtolower(trim((string) $source));
    return $map[$key] ?? 'Website';
}

/**
 * Push one enquiry into Odoo CRM and return the new lead id.
 *
 * $lead expects the same keys submit.php already has in scope:
 * name, phone, email, city, course, source, page.
 */
function odoo_create_lead(array $lead) {
    if (!odoo_configured()) {
        throw new RuntimeException('Odoo is not configured in config.php.');
    }

    $name   = trim((string) ($lead['name'] ?? ''));
    $course = trim((string) ($lead['course'] ?? ''));
    $phone  = trim((string) ($lead['phone'] ?? ''));
    $email  = trim((string) ($lead['email'] ?? ''));
    $city   = trim((string) ($lead['city'] ?? ''));
    $source = trim((string) ($lead['source'] ?? ''));
    $education       = trim((string) ($lead['education'] ?? ''));
    $lookingFor      = trim((string) ($lead['looking_for'] ?? ''));
    $investmentReady = trim((string) ($lead['investment_ready'] ?? ''));
    $timeline        = trim((string) ($lead['timeline'] ?? ''));
    $financing       = trim((string) ($lead['financing'] ?? ''));
    $parentalSupport = trim((string) ($lead['parental_support'] ?? ''));
    $page   = trim((string) ($lead['page'] ?? ''));
    // Ad-campaign values, when the visitor arrived from a tagged link.
    $utmSource   = trim((string) ($lead['utm_source'] ?? ''));
    $utmMedium   = trim((string) ($lead['utm_medium'] ?? ''));
    $utmCampaign = trim((string) ($lead['utm_campaign'] ?? ''));
    $referrer    = trim((string) ($lead['referrer'] ?? ''));

    // Where the lead came from: a tagged ad link wins, otherwise the
    // form they used. Needed by both the description and source_id below.
    $sourceName = $utmSource !== '' ? $utmSource : odoo_form_label($source);

    // The opportunity title is what the sales team sees on the Kanban
    // card, so it carries the two things they need at a glance.
    $title = $course !== ''
        ? $course . ' - ' . $name
        : 'Website enquiry - ' . $name;

    // Odoo has no course field out of the box, so the full enquiry goes
    // in the description where nothing is lost.
    $description = "Enquiry from the website\n\n"
        . "Program : " . ($course !== '' ? $course : '-') . "\n"
        . "City    : " . ($city !== '' ? $city : '-') . "\n"
        . "Education      : " . ($education !== '' ? $education : '-') . "\n"
        . "Looking for    : " . ($lookingFor !== '' ? $lookingFor : '-') . "\n"
        . "Timeline       : " . ($timeline !== '' ? $timeline : '-') . "\n"
        . "Ready to invest: " . ($investmentReady !== '' ? $investmentReady : '-') . "\n"
        . "Financing      : " . ($financing !== '' ? $financing : '-') . "\n"
        . "Parental support: " . ($parentalSupport !== '' ? $parentalSupport : '-') . "\n"
        . "Form    : " . ($source !== '' ? $source : '-') . "\n"
        . "Source  : " . $sourceName . "\n"
        . ($utmCampaign !== '' ? "Campaign: " . $utmCampaign . "\n" : '')
        . ($referrer !== '' ? "Referrer: " . $referrer . "\n" : '')
        . "Page    : " . ($page !== '' ? $page : '-') . "\n"
        . "Time    : " . date('d M Y, g:i a') . "\n";

    $values = [
        'name'          => $title,
        'contact_name'  => $name,
        'phone'         => $phone,
        'email_from'    => $email,
        'city'          => $city,
        'description'   => $description,
        // 1 = a lead in the pipeline, which is what the sales team works.
        'type'          => ODOO_CREATE_AS_OPPORTUNITY ? 'opportunity' : 'lead',
    ];

    /* ---- Source / Medium / Campaign -------------------------------
       These are the fields the sales team filters and reports on, so
       they get real values rather than being left blank.

       utm_source wins when the visitor came from a tagged ad link;
       otherwise the source is the form they filled in. Either way the
       lead is attributed to something meaningful. */
    $sourceId = odoo_utm_id('utm.source', $sourceName);
    if ($sourceId) $values['source_id'] = $sourceId;

    // Medium is how they reached us. An untagged visit is the website itself.
    $mediumId = odoo_utm_id('utm.medium', $utmMedium !== '' ? $utmMedium : 'Website');
    if ($mediumId) $values['medium_id'] = $mediumId;

    if ($utmCampaign !== '') {
        $campaignId = odoo_utm_id('utm.campaign', $utmCampaign);
        if ($campaignId) $values['campaign_id'] = $campaignId;
    }

    // "Referred By" is a plain text field, so the raw referrer fits here.
    if ($referrer !== '') {
        $values['referred'] = mb_substr($referrer, 0, 200);
    }

    if (defined('ODOO_SALES_TEAM') && ODOO_SALES_TEAM !== '') {
        $teamId = odoo_find_id('crm.team', ODOO_SALES_TEAM);
        if ($teamId) $values['team_id'] = $teamId;
    }
    if (defined('ODOO_SALESPERSON') && ODOO_SALESPERSON !== '') {
        $userId = odoo_find_id('res.users', ODOO_SALESPERSON);
        if ($userId) $values['user_id'] = $userId;
    }

    $id = odoo_execute('crm.lead', 'create', [$values]);

    if (!is_int($id) || $id <= 0) {
        throw new RuntimeException('Odoo did not return a lead id.');
    }

    return $id;
}

/**
 * Record the outcome of a sync attempt against the stored enquiry.
 *
 * Best effort by design: a bookkeeping failure must never turn into a
 * failed enquiry, because the lead itself is already saved.
 */
function odoo_mark_synced($enquiryId, $odooLeadId, $error = null) {
    if (!$enquiryId) return;
    try {
        $stmt = db()->prepare(
            'UPDATE enquiries
                SET odoo_lead_id = ?, odoo_error = ?, odoo_synced_at = NOW()
              WHERE id = ?'
        );
        $stmt->execute([
            $odooLeadId ?: null,
            $error !== null ? mb_substr($error, 0, 255) : null,
            (int) $enquiryId,
        ]);
    } catch (Throwable $ex) {
        error_log('[SMA odoo] could not record sync status: ' . $ex->getMessage());
    }
}

/**
 * Add the sync-tracking columns to the enquiries table.
 *
 * Called once from ensure_schema(); safe to run repeatedly.
 */
function ensure_odoo_columns() {
    static $done = false;
    if ($done) return;
    $done = true;

    try {
        // Cheap existence check: only pay for the ALTER when it is missing.
        db()->query('SELECT odoo_lead_id FROM `enquiries` LIMIT 1');
        return;
    } catch (Throwable $needsSetup) {
        // fall through and add them
    }

    try {
        db()->exec(
            'ALTER TABLE `enquiries`
               ADD COLUMN `odoo_lead_id`   INT UNSIGNED NULL,
               ADD COLUMN `odoo_error`     VARCHAR(255) NULL,
               ADD COLUMN `odoo_synced_at` DATETIME     NULL'
        );
    } catch (Throwable $ex) {
        error_log('[SMA odoo] could not add sync columns: ' . $ex->getMessage());
    }
}

<?php
/* ============================================================
   Odoo connection test.

   Open this in a browser AFTER filling in the ODOO_* settings in
   config.php:   https://yoursite.com/admin/test-odoo.php

   It checks the connection step by step and tells you exactly which
   part is wrong. Sign in to the admin panel first.

   DELETE THIS FILE once the integration works.
   ============================================================ */

require __DIR__ . '/config.php';
security_headers();
require_login();               // no anonymous probing of your Odoo setup

header('Content-Type: text/html; charset=utf-8');

$steps = [];
$stop  = false;

function step(&$steps, $label, $ok, $detail = '') {
    $steps[] = ['label' => $label, 'ok' => $ok, 'detail' => $detail];
    return $ok;
}

/* ---- 1. settings present ---- */
if (!step($steps, 'Odoo settings filled in', odoo_configured(),
    odoo_configured() ? ODOO_URL . '  (database: ' . ODOO_DB . ')'
                      : 'ODOO_DB or ODOO_API_KEY in config.php is still a placeholder.')) {
    $stop = true;
}

/* ---- 2. server reachable ---- */
if (!$stop) {
    try {
        $v = odoo_rpc('common', 'version', []);
        step($steps, 'Odoo server reachable', true,
            'Odoo ' . ($v['server_version'] ?? 'unknown'));
    } catch (Throwable $ex) {
        step($steps, 'Odoo server reachable', false, $ex->getMessage());
        $stop = true;
    }
}

/* ---- 3. credentials ---- */
if (!$stop) {
    try {
        $uid = odoo_uid();
        step($steps, 'Login accepted', true, 'Connected as user id ' . $uid);
    } catch (Throwable $ex) {
        step($steps, 'Login accepted', false, $ex->getMessage());
        $stop = true;
    }
}

/* ---- 4. CRM reachable ---- */
if (!$stop) {
    try {
        $count = odoo_execute('crm.lead', 'search_count', [[]]);
        step($steps, 'CRM app reachable', true,
            'The pipeline currently holds ' . (int) $count . ' record(s).');
    } catch (Throwable $ex) {
        step($steps, 'CRM app reachable', false, $ex->getMessage());
        $stop = true;
    }
}

/* ---- 5. optional assignment targets ---- */
if (!$stop && defined('ODOO_SALES_TEAM') && ODOO_SALES_TEAM !== '') {
    $id = odoo_find_id('crm.team', ODOO_SALES_TEAM);
    step($steps, 'Sales team "' . ODOO_SALES_TEAM . '" found', (bool) $id,
        $id ? 'id ' . $id : 'Not found. Leads will use Odoo\'s default team.');
}
if (!$stop && defined('ODOO_SALESPERSON') && ODOO_SALESPERSON !== '') {
    $id = odoo_find_id('res.users', ODOO_SALESPERSON);
    step($steps, 'Salesperson "' . ODOO_SALESPERSON . '" found', (bool) $id,
        $id ? 'id ' . $id : 'Not found. Leads will be left unassigned.');
}

/* ---- 6. create a real test lead on request ---- */
$created = null;
$createError = '';
if (!$stop && ($_GET['create'] ?? '') === '1') {
    try {
        $created = odoo_create_lead([
            'name'   => 'TEST - please delete',
            'phone'  => '9999999999',
            'email'  => 'test@example.com',
            'city'   => 'Jaipur',
            'course' => 'Connection test',
            'source' => 'test-odoo.php',
            'page'   => 'admin/test-odoo.php',
        ]);
    } catch (Throwable $ex) {
        $createError = $ex->getMessage();
    }
}

$allOk = !$stop;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Odoo connection test</title>
<style>
  body { font: 15px/1.6 system-ui, -apple-system, Segoe UI, sans-serif;
         max-width: 720px; margin: 40px auto; padding: 0 20px; color: #1a1a1a; }
  h1 { font-size: 22px; margin-bottom: 4px; }
  .sub { color: #666; margin-top: 0; }
  ul { list-style: none; padding: 0; }
  li { padding: 12px 14px; border: 1px solid #e3e3e3; border-radius: 8px; margin-bottom: 8px; }
  li.ok  { border-left: 4px solid #17904d; background: #f6fbf8; }
  li.bad { border-left: 4px solid #c0392b; background: #fdf7f6; }
  .lbl { font-weight: 600; }
  .detail { color: #555; font-size: 14px; word-break: break-word; }
  .box { padding: 14px 16px; border-radius: 8px; margin: 20px 0; }
  .good { background: #e8f6ee; border: 1px solid #b7e0c8; }
  .warn { background: #fdf3e7; border: 1px solid #f0d3a8; }
  .bad2 { background: #fdecea; border: 1px solid #f5c2bc; }
  a.btn { display: inline-block; background: #1a1a1a; color: #fff; padding: 9px 16px;
          border-radius: 6px; text-decoration: none; font-size: 14px; }
  code { background: #f0f0f0; padding: 1px 5px; border-radius: 3px; font-size: 13px; }
</style>
</head>
<body>

<h1>Odoo connection test</h1>
<p class="sub">Sky Mentors Academy &rarr; Odoo CRM</p>

<ul>
<?php foreach ($steps as $s): ?>
  <li class="<?= $s['ok'] ? 'ok' : 'bad' ?>">
    <div class="lbl"><?= $s['ok'] ? '&#10003;' : '&#10007;' ?> <?= e($s['label']) ?></div>
    <?php if ($s['detail'] !== ''): ?>
      <div class="detail"><?= e($s['detail']) ?></div>
    <?php endif; ?>
  </li>
<?php endforeach; ?>
</ul>

<?php if ($created): ?>
  <div class="box good">
    <strong>Test lead created in Odoo &mdash; id <?= (int) $created ?>.</strong><br>
    Open your CRM pipeline, confirm <em>"Connection test - TEST - please delete"</em>
    is there, then delete it. The integration is working.
  </div>
<?php elseif ($createError !== ''): ?>
  <div class="box bad2">
    <strong>Could not create the test lead.</strong><br>
    <span class="detail"><?= e($createError) ?></span>
  </div>
<?php elseif ($allOk): ?>
  <div class="box good">
    <strong>All checks passed.</strong> Create one test lead to confirm end to end.
  </div>
  <p><a class="btn" href="?create=1">Create a test lead in Odoo</a></p>
<?php else: ?>
  <div class="box bad2">
    <strong>Not connected yet.</strong> Fix the failed step above and reload.
    Enquiries are still being saved to the database and emailed in the meantime.
  </div>
<?php endif; ?>

<?php if ($allOk): ?>
  <div class="box warn">
    <strong>Last step:</strong> delete <code>admin/test-odoo.php</code> from the
    server once you are happy. It is not needed after setup.
  </div>
<?php endif; ?>

</body>
</html>

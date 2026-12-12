<?php
/* ============================================================
   Backfill: push enquiries that never reached Odoo.

   Any enquiry whose Odoo push failed - because the API key had
   expired, the CRM was down, or the network hiccuped - is still
   sitting in our database with odoo_lead_id NULL. This sends them
   across.

   Open in a browser:  https://yoursite.com/admin/sync-odoo.php
   Sign in to the admin panel first.

   Safe to run as often as you like: an enquiry that already has an
   odoo_lead_id is never sent twice, and each send is recorded before
   the next one starts.
   ============================================================ */

require __DIR__ . '/config.php';
security_headers();
require_login();

@ini_set('zlib.output_compression', '0');
set_time_limit(0);

const SYNC_BATCH = 25;          // per run, so a shared host never times out

$ran     = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'sync';
$results = [];
$sent    = 0;
$failed  = 0;
$fatal   = '';
$pending = 0;
$synced  = 0;

/* ---- current state ---- */
try {
    ensure_schema();
    $pdo = db();
    $pending = (int) $pdo->query(
        'SELECT COUNT(*) FROM enquiries WHERE odoo_lead_id IS NULL'
    )->fetchColumn();
    $synced = (int) $pdo->query(
        'SELECT COUNT(*) FROM enquiries WHERE odoo_lead_id IS NOT NULL'
    )->fetchColumn();
} catch (Throwable $ex) {
    $fatal = 'Could not read the enquiries table: ' . $ex->getMessage();
}

/* ---- do the work ---- */
if ($ran && $fatal === '') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $fatal = 'Security check failed. Reload the page and try again.';
    } elseif (!odoo_configured()) {
        $fatal = 'Odoo is not configured in config.php.';
    } else {
        try {
            // Oldest first: enquiries reach the sales team in the order
            // they actually arrived.
            $rows = $pdo->query(
                'SELECT id, name, phone, email, city, course, education, looking_for,
                        investment_ready, utm_source, utm_medium, utm_campaign,
                        referrer, source, page_url
                   FROM enquiries
                  WHERE odoo_lead_id IS NULL
                  ORDER BY created_at ASC
                  LIMIT ' . SYNC_BATCH
            )->fetchAll();

            foreach ($rows as $row) {
                try {
                    $leadId = odoo_create_lead([
                        'name'   => $row['name'],
                        'phone'  => $row['phone'],
                        'email'  => $row['email'],
                        'city'   => $row['city'],
                        'course' => $row['course'],
                        'education'        => $row['education'] ?? '',
                        'looking_for'      => $row['looking_for'] ?? '',
                        'investment_ready' => $row['investment_ready'] ?? '',
                        'utm_source'   => $row['utm_source'] ?? '',
                        'utm_medium'   => $row['utm_medium'] ?? '',
                        'utm_campaign' => $row['utm_campaign'] ?? '',
                        'referrer'     => $row['referrer'] ?? '',
                        'source' => $row['source'],
                        'page'   => $row['page_url'],
                    ]);
                    // Recorded immediately, so a crash mid-batch cannot
                    // cause the same enquiry to be sent twice.
                    odoo_mark_synced($row['id'], $leadId);
                    $results[] = ['row' => $row, 'ok' => true, 'msg' => 'Odoo lead #' . $leadId];
                    $sent++;
                } catch (Throwable $ex) {
                    odoo_mark_synced($row['id'], null, $ex->getMessage());
                    $results[] = ['row' => $row, 'ok' => false, 'msg' => $ex->getMessage()];
                    $failed++;

                    // A rejected login fails for every row; stop rather
                    // than hammering Odoo 25 times with the same bad key.
                    if (stripos($ex->getMessage(), 'rejected the login') !== false) {
                        $fatal = 'Odoo rejected the login. Update ODOO_API_KEY in config.php, then run this again.';
                        break;
                    }
                }
            }

            $pending = (int) $pdo->query(
                'SELECT COUNT(*) FROM enquiries WHERE odoo_lead_id IS NULL'
            )->fetchColumn();
            $synced = (int) $pdo->query(
                'SELECT COUNT(*) FROM enquiries WHERE odoo_lead_id IS NOT NULL'
            )->fetchColumn();
        } catch (Throwable $ex) {
            $fatal = 'Sync stopped: ' . $ex->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sync enquiries to Odoo</title>
<style>
  body { font: 15px/1.6 system-ui, -apple-system, Segoe UI, sans-serif;
         max-width: 820px; margin: 40px auto; padding: 0 20px; color: #1a1a1a; }
  h1 { font-size: 22px; margin-bottom: 4px; }
  .sub { color: #666; margin-top: 0; }
  .cards { display: flex; gap: 12px; margin: 22px 0; flex-wrap: wrap; }
  .card { flex: 1; min-width: 150px; border: 1px solid #e3e3e3; border-radius: 10px; padding: 14px 16px; }
  .card .n { font-size: 26px; font-weight: 600; }
  .card .l { color: #666; font-size: 13px; }
  .card.warn { border-color: #f0d3a8; background: #fdf9f3; }
  .card.good { border-color: #b7e0c8; background: #f7fbf9; }
  .box { padding: 14px 16px; border-radius: 8px; margin: 18px 0; }
  .good { background: #e8f6ee; border: 1px solid #b7e0c8; }
  .bad  { background: #fdecea; border: 1px solid #f5c2bc; }
  .warn2{ background: #fdf3e7; border: 1px solid #f0d3a8; }
  button { background: #1a1a1a; color: #fff; border: 0; padding: 11px 20px;
           border-radius: 6px; font-size: 15px; cursor: pointer; }
  button:disabled { background: #999; cursor: default; }
  table { border-collapse: collapse; width: 100%; margin-top: 18px; font-size: 14px; }
  th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #ececec; vertical-align: top; }
  th { color: #666; font-weight: 600; font-size: 13px; }
  .ok  { color: #17904d; }
  .err { color: #c0392b; word-break: break-word; }
  a { color: #1a5fd0; }
  code { background: #f0f0f0; padding: 1px 5px; border-radius: 3px; font-size: 13px; }
</style>
</head>
<body>

<h1>Sync enquiries to Odoo</h1>
<p class="sub">Sends enquiries that never made it into the CRM.</p>

<?php if ($fatal !== ''): ?>
  <div class="box bad"><strong>Stopped.</strong><br><?= e($fatal) ?></div>
<?php endif; ?>

<div class="cards">
  <div class="card <?= $pending > 0 ? 'warn' : 'good' ?>">
    <div class="n"><?= (int) $pending ?></div>
    <div class="l">waiting to be sent</div>
  </div>
  <div class="card good">
    <div class="n"><?= (int) $synced ?></div>
    <div class="l">already in Odoo</div>
  </div>
</div>

<?php if ($ran): ?>
  <div class="box <?= $failed === 0 && $sent > 0 ? 'good' : ($sent > 0 ? 'warn2' : 'bad') ?>">
    <strong>Sent <?= (int) $sent ?>.</strong>
    <?php if ($failed): ?> <?= (int) $failed ?> failed &mdash; see below.<?php endif; ?>
    <?php if ($pending > 0 && $fatal === ''): ?>
      <br><?= (int) $pending ?> still waiting. Click again to send the next batch.
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php if ($pending > 0 && $fatal === ''): ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="sync">
    <button type="submit">
      Send <?= min($pending, SYNC_BATCH) ?> to Odoo now
    </button>
  </form>
<?php elseif ($fatal === ''): ?>
  <div class="box good"><strong>Nothing waiting.</strong> Every enquiry is in Odoo.</div>
<?php endif; ?>

<?php if ($results): ?>
  <table>
    <tr><th>#</th><th>Name</th><th>Phone</th><th>Program</th><th>Result</th></tr>
    <?php foreach ($results as $r): ?>
      <tr>
        <td><?= (int) $r['row']['id'] ?></td>
        <td><?= e($r['row']['name']) ?></td>
        <td><?= e($r['row']['phone']) ?></td>
        <td><?= e($r['row']['course']) ?></td>
        <td class="<?= $r['ok'] ? 'ok' : 'err' ?>">
          <?= $r['ok'] ? '&#10003; ' : '&#10007; ' ?><?= e($r['msg']) ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<p style="margin-top:26px"><a href="index.php">&larr; Back to enquiries</a></p>

</body>
</html>

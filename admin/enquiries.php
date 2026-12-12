<?php
/**
 * Enquiries: list, filter, update status, add notes, export, delete.
 *
 * Every lead is also emailed to the team, but this page is the source of
 * truth. It is built to be worked top to bottom every morning.
 */

require_once __DIR__ . '/inc/auth.php';
require_once ROOT . '/includes/payments.php';
require_login();
ensure_payment_column();

// ---------------------------------------------------------------------------
// POST actions
// ---------------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);

    if ($action === 'status' && $id) {
        $status = (string) ($_POST['status'] ?? '');
        // whitelist: never write an arbitrary string into the enum
        if (in_array($status, ['new', 'contacted', 'converted', 'closed'], true)) {
            db()->prepare('UPDATE enquiries SET status = ? WHERE id = ?')->execute([$status, $id]);
            flash('Enquiry status updated.');
        }
    }

    if ($action === 'note' && $id) {
        $note = trim((string) ($_POST['admin_notes'] ?? ''));
        db()->prepare('UPDATE enquiries SET admin_notes = ? WHERE id = ?')
            ->execute([$note !== '' ? $note : null, $id]);
        flash('Note saved.');
    }

    if ($action === 'delete' && $id) {
        require_admin_role();   // only a full admin may erase a lead
        $file = db()->prepare('SELECT payment_file FROM enquiries WHERE id = ?');
        $file->execute([$id]);
        if ($path = payment_path($file->fetchColumn() ?: null)) {
            @unlink($path);
        }
        db()->prepare('DELETE FROM enquiries WHERE id = ?')->execute([$id]);
        flash('Enquiry deleted.', 'warning');
    }

    // Redirect after POST so a refresh cannot repeat the action.
    $qs = $_POST['return_qs'] ?? '';
    redirect('/admin/enquiries.php' . ($qs ? '?' . ltrim($qs, '?') : ''));
}

// ---------------------------------------------------------------------------
// Filters
// ---------------------------------------------------------------------------
$status = (string) ($_GET['status'] ?? '');
$search = trim((string) ($_GET['q'] ?? ''));
$from   = (string) ($_GET['from'] ?? '');
$to     = (string) ($_GET['to'] ?? '');

$where  = [];
$params = [];

if (in_array($status, ['new', 'contacted', 'converted', 'closed'], true)) {
    $where[] = 'status = ?';
    $params[] = $status;
}
if ($search !== '') {
    $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR message LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like);
}
// date filters are inclusive of the whole day
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $where[] = 'created_at >= ?';
    $params[] = $from . ' 00:00:00';
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $where[] = 'created_at <= ?';
    $params[] = $to . ' 23:59:59';
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// ---------------------------------------------------------------------------
// CSV export honours the current filters
// ---------------------------------------------------------------------------
if (($_GET['export'] ?? '') === 'csv') {
    $rows = db()->prepare("SELECT name, phone, email, course, state, city, qualification, message,
                                    consent, source, page_url, status, admin_notes, created_at,
                                    IF(payment_file IS NULL, '', 'Yes') AS payment
                             FROM enquiries {$whereSql} ORDER BY created_at DESC");
    $rows->execute($params);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');

    $out = fopen('php://output', 'w');
    // BOM so Excel opens UTF-8 names correctly
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Name', 'Phone', 'Email', 'Course', 'State', 'City', 'Qualification', 'Message',
                   'Consent', 'Source', 'Page URL', 'Status', 'Notes', 'Received', 'Payment screenshot']);
    while ($r = $rows->fetch()) {
        // A leading =, +, - or @ makes Excel treat the cell as a formula.
        // Prefix those with a quote so exported data cannot execute.
        $r = array_map(static function ($v) {
            $v = (string) $v;
            return preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v;
        }, $r);
        fputcsv($out, $r);
    }
    fclose($out);
    exit;
}

// ---------------------------------------------------------------------------
// Pagination
// ---------------------------------------------------------------------------
$perPage = 25;
$page    = max(1, (int) ($_GET['page'] ?? 1));

$countStmt = db()->prepare("SELECT COUNT(*) FROM enquiries {$whereSql}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();

$pages  = max(1, (int) ceil($total / $perPage));
$page   = min($page, $pages);
$offset = ($page - 1) * $perPage;

// LIMIT/OFFSET are integers we computed, so inlining them is safe here.
$listStmt = db()->prepare("SELECT * FROM enquiries {$whereSql} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}");
$listStmt->execute($params);
$enquiries = $listStmt->fetchAll();

// preserve filters across links and form posts
$qs = http_build_query(array_filter([
    'status' => $status, 'q' => $search, 'from' => $from, 'to' => $to, 'page' => $page > 1 ? $page : null,
]));

$pageTitle = 'Enquiries';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<h1 class="page-title">Enquiries</h1>
<p class="page-sub"><?= number_format($total) ?> enquiry<?= $total === 1 ? '' : 's' ?> matching the current filters.</p>

<div class="card-panel mb-3">
  <div class="card-panel-body">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-lg-3 col-md-6">
        <label class="form-label" for="q">Search</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= e($search) ?>" placeholder="Name, phone, email or message">
      </div>
      <div class="col-lg-2 col-md-6">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">All statuses</option>
          <?php foreach (['new' => 'New', 'contacted' => 'Contacted', 'converted' => 'Converted', 'closed' => 'Closed'] as $k => $label): ?>
            <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-lg-2 col-6">
        <label class="form-label" for="from">From</label>
        <input type="date" class="form-control" id="from" name="from" value="<?= e($from) ?>">
      </div>
      <div class="col-lg-2 col-6">
        <label class="form-label" for="to">To</label>
        <input type="date" class="form-control" id="to" name="to" value="<?= e($to) ?>">
      </div>
      <div class="col-lg-3 d-flex gap-2">
        <button class="btn btn-brand flex-grow-1" type="submit">Filter</button>
        <a class="btn btn-outline-secondary" href="<?= url('/admin/enquiries.php') ?>">Reset</a>
        <a class="btn btn-outline-success" href="<?= url('/admin/enquiries.php?') . e($qs ? $qs . '&' : '') ?>export=csv">CSV</a>
      </div>
    </form>
  </div>
</div>

<?php if (!$enquiries): ?>
  <div class="card-panel"><div class="empty-state">
    <h3>No enquiries found</h3>
    <p class="mb-0">When someone submits a form on the website it appears here straight away.</p>
  </div></div>
<?php else: ?>

  <div class="card-panel">
    <div class="table-responsive">
      <table class="table table-admin align-middle">
        <thead>
          <tr>
            <th>Received</th>
            <th>Name and contact</th>
            <th>Interest</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($enquiries as $row): ?>
          <?php
            // strip non-digits for the WhatsApp deep link and assume +91
            $waNumber = preg_replace('/\D/', '', (string) $row['phone']);
            if (strlen((string) $waNumber) === 10) {
                $waNumber = '91' . $waNumber;
            }
          ?>
          <tr class="<?= $row['status'] === 'new' ? 'is-new' : '' ?>">
            <td class="text-muted-sm" style="white-space:nowrap">
              <?= e(date('j M Y', strtotime($row['created_at']))) ?><br>
              <?= e(date('g:i a', strtotime($row['created_at']))) ?>
            </td>
            <td>
              <div class="fw-semibold"><?= e($row['name']) ?></div>
              <div class="text-muted-sm">
                <a href="tel:+91<?= e($row['phone']) ?>"><?= e($row['phone']) ?></a>
                <?php if ($row['email']): ?>
                  &middot; <a href="mailto:<?= e($row['email']) ?>"><?= e($row['email']) ?></a>
                <?php endif; ?>
              </div>
              <?php if ($row['source']): ?>
                <div class="text-muted-sm">via <?= e($row['source']) ?></div>
              <?php endif; ?>
              <?php
                // page_url comes from the visitor's Referer header, so it is
                // never trusted as a safe link target without checking the
                // scheme first: only a real http(s) URL is rendered as a
                // clickable <a>, anything else (or malformed) is plain text.
                $pageUrl = (string) ($row['page_url'] ?? '');
                $isHttpUrl = $pageUrl !== '' && preg_match('#^https?://#i', $pageUrl) === 1;
              ?>
              <?php if ($pageUrl !== ''): ?>
                <div class="text-muted-sm text-truncate" style="max-width:260px" title="<?= e($pageUrl) ?>">
                  <?php if ($isHttpUrl): ?>
                    <a href="<?= e($pageUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($pageUrl) ?></a>
                  <?php else: ?>
                    <?= e($pageUrl) ?>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($row['course']): ?><div><?= e($row['course']) ?></div><?php endif; ?>
              <?php if ($row['qualification']): ?><div class="text-muted-sm"><?= e($row['qualification']) ?></div><?php endif; ?>
              <?php if (!empty($row['city']) || !empty($row['state'])): ?>
                <div class="text-muted-sm">
                  <?= e(trim(($row['city'] ?? '') . (!empty($row['city']) && !empty($row['state']) ? ', ' : '') . ($row['state'] ?? ''))) ?>
                </div>
              <?php endif; ?>
              <?php if (!empty($row['consent'])): ?>
                <span class="pill pill-converted" title="Agreed to SMS, email and WhatsApp updates">Consent</span>
              <?php endif; ?>
              <?php if (!empty($row['payment_file'])): ?>
                <a class="pill pill-converted" href="<?= url('/admin/payment-file.php?id=' . (int) $row['id']) ?>"
                   target="_blank" rel="noopener" title="Open the payment screenshot">Payment screenshot</a>
              <?php endif; ?>
              <?php if ($row['message']): ?>
                <div class="text-muted-sm fst-italic">
                  "<?= e(mb_strimwidth($row['message'], 0, 90, '...')) ?>"
                </div>
              <?php endif; ?>
            </td>
            <td>
              <form method="post" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="status">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <input type="hidden" name="return_qs" value="<?= e($qs) ?>">
                <select name="status" class="form-select form-select-sm" style="width:auto;display:inline-block"
                        onchange="this.form.submit()">
                  <?php foreach (['new' => 'New', 'contacted' => 'Contacted', 'converted' => 'Converted', 'closed' => 'Closed'] as $k => $label): ?>
                    <option value="<?= $k ?>" <?= $row['status'] === $k ? 'selected' : '' ?>><?= $label ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
            <td class="text-end" style="white-space:nowrap">
              <a class="btn btn-sm btn-outline-success"
                 href="https://wa.me/<?= e($waNumber) ?>" target="_blank" rel="noopener">WhatsApp</a>
              <button class="btn btn-sm btn-outline-secondary" type="button"
                      data-bs-toggle="collapse" data-bs-target="#note<?= (int) $row['id'] ?>">Notes</button>
              <?php if (($admin['role'] ?? '') === 'admin'): ?>
                <form method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <input type="hidden" name="return_qs" value="<?= e($qs) ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit"
                          data-confirm="Delete this enquiry permanently? This cannot be undone.">Delete</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
          <tr class="collapse" id="note<?= (int) $row['id'] ?>">
            <td colspan="5" style="background:#fbfcfe">
              <?php if ($row['message']): ?>
                <div class="mb-2"><span class="text-muted-sm d-block">Full message</span><?= nl2br(e($row['message'])) ?></div>
              <?php endif; ?>
              <?php if (!empty($row['payment_file'])): ?>
                <?php $payUrl = url('/admin/payment-file.php?id=' . (int) $row['id']); ?>
                <div class="mb-3">
                  <span class="text-muted-sm d-block">Payment screenshot</span>
                  <a href="<?= $payUrl ?>" target="_blank" rel="noopener">
                    <img src="<?= $payUrl ?>" alt="Payment screenshot from <?= e($row['name']) ?>" loading="lazy"
                         style="max-width:260px;max-height:360px;border:1px solid #dde3ec;border-radius:8px">
                  </a>
                  <div class="text-muted-sm mt-1">
                    <a href="<?= $payUrl ?>" target="_blank" rel="noopener">Open full size</a>
                    &middot; <a href="<?= $payUrl ?>&amp;download=1">Download</a>
                  </div>
                </div>
              <?php endif; ?>
              <form method="post" class="row g-2 align-items-end">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="note">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <input type="hidden" name="return_qs" value="<?= e($qs) ?>">
                <div class="col-md-9">
                  <label class="form-label" for="notes<?= (int) $row['id'] ?>">Counsellor notes</label>
                  <textarea class="form-control" id="notes<?= (int) $row['id'] ?>" name="admin_notes" rows="2"
                            placeholder="What was discussed, next follow-up date..."><?= e((string) $row['admin_notes']) ?></textarea>
                </div>
                <div class="col-md-3">
                  <button class="btn btn-brand w-100" type="submit">Save note</button>
                </div>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if ($pages > 1): ?>
    <nav class="mt-3" aria-label="Enquiry pages">
      <ul class="pagination pagination-sm">
        <?php for ($p = 1; $p <= $pages; $p++): ?>
          <?php $link = http_build_query(array_filter(['status' => $status, 'q' => $search, 'from' => $from, 'to' => $to, 'page' => $p])); ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= url('/admin/enquiries.php?') . e($link) ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>

<?php endif; ?>

<?php admin_footer(); ?>

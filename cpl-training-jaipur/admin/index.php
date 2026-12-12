<?php
require __DIR__ . '/config.php';
security_headers();
require_login();

$notice = '';
$noticeType = 'ok';
$setupWarn = [];

if (config_incomplete()) {
  $setupWarn[] = 'Database settings in config.php still contain placeholder values.';
}
if (using_default_password()) {
  $setupWarn[] = 'The default admin password is still active. Change ADMIN_PASSWORD in config.php.';
}

/* ---------- delete a fake enquiry ---------- */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'delete') {
  if (!csrf_check($_POST['csrf'] ?? '')) {
    $notice = 'Security check failed. Please try again.';
    $noticeType = 'err';
  } else {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
      try {
        $stmt = db()->prepare('DELETE FROM enquiries WHERE id = ?');
        $stmt->execute([$id]);
        $notice = $stmt->rowCount()
          ? 'Enquiry deleted.'
          : 'That enquiry no longer exists.';
        if (!$stmt->rowCount())
          $noticeType = 'err';
      } catch (Throwable $ex) {
        error_log('[SMA admin delete] ' . $ex->getMessage());
        $notice = 'Could not delete. Please try again.';
        $noticeType = 'err';
      }
    }
  }
  // Redirect after POST so a refresh does not repeat the delete.
  $qs = http_build_query(['m' => $notice, 't' => $noticeType, 'q' => $_GET['q'] ?? '']);
  header('Location: index.php?' . $qs);
  exit;
}

if (isset($_GET['m'])) {
  $notice = (string) $_GET['m'];
  $noticeType = (($_GET['t'] ?? '') === 'err') ? 'err' : 'ok';
}

/* ---------- fetch ---------- */
$search = trim((string) ($_GET['q'] ?? ''));
$dbError = '';
$rows = [];
$total = 0;
$today = 0;

try {
  $pdo = db();
  ensure_schema();

  list($where, $params) = enquiry_search_where($search);
  $stmt = $pdo->prepare(
    'SELECT * FROM enquiries' . $where . ' ORDER BY created_at DESC, id DESC LIMIT 500'
  );
  $stmt->execute($params);
  $rows = $stmt->fetchAll();

  $total = (int) $pdo->query('SELECT COUNT(*) FROM enquiries')->fetchColumn();
  $today = (int) $pdo->query(
    'SELECT COUNT(*) FROM enquiries WHERE DATE(created_at) = CURDATE()'
  )->fetchColumn();
} catch (Throwable $ex) {
  error_log('[SMA admin] ' . $ex->getMessage());
  $dbError = 'Could not reach the database. Check DB_NAME, DB_USER and DB_PASS '
    . 'in config.php, and that the user is added to the database with ALL PRIVILEGES.';
}

$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Enquiries | Sky Mentors Admin</title>
  <link rel="icon" href="../Images/Sky-Mentors-Academy-Logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #0B2545;
      --navy-2: #123A63;
      --paper: #F5F8FB;
      --paper-2: #EDF3F8;
      --line: #DCE6EF;
      --line-strong: #C3D3E1;
      --fg: #0B2545;
      --fg-2: #4A6480;
      --fg-3: #66809A;
      --amber: #E08A00;
      --amber-soft: #FFF4E0;
      --green: #1EA34F;
      --danger: #C0392B;
      --ease: cubic-bezier(.16, 1, .3, 1);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box
    }

    body {
      margin: 0;
      background: var(--paper);
      font-family: 'Outfit', system-ui, sans-serif;
      color: var(--fg);
      font-size: 15px
    }

    a {
      color: inherit
    }

    .wrap {
      max-width: 1280px;
      margin-inline: auto;
      padding: 0 20px
    }

    header {
      background: var(--navy);
      color: #fff;
      padding: .9rem 0
    }

    .hrow {
      display: flex;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap
    }

    .hrow img {
      height: 44px;
      width: auto;
      background: #fff;
      border-radius: 8px;
      padding: 5px 9px
    }

    .htitle {
      font-weight: 600;
      font-size: 1.02rem;
      margin-left: .2rem
    }

    .hspacer {
      margin-left: auto
    }

    .out {
      color: #fff;
      text-decoration: none;
      font-size: .87rem;
      font-weight: 500;
      border: 1px solid rgba(255, 255, 255, .3);
      padding: .45rem 1rem;
      border-radius: 999px;
      transition: background .2s, border-color .2s;
    }

    .out:hover {
      background: rgba(255, 255, 255, .12);
      border-color: #fff
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
      margin: 1.6rem 0
    }

    .stat {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 1.1rem 1.25rem
    }

    .stat b {
      display: block;
      font-size: 1.75rem;
      font-weight: 700;
      letter-spacing: -.02em;
      line-height: 1.1
    }

    .stat span {
      font-size: .83rem;
      color: var(--fg-3)
    }

    .bar {
      display: flex;
      gap: .7rem;
      flex-wrap: wrap;
      align-items: center;
      margin-bottom: 1.1rem
    }

    .bar form {
      display: flex;
      gap: .6rem;
      flex: 1;
      min-width: 0;
      flex-wrap: wrap
    }

    .bar input {
      flex: 1 1 200px;
      min-width: 0;
      padding: .72rem .95rem;
      border-radius: 10px;
      font: inherit;
      border: 1px solid var(--line-strong);
      background: #fff;
      color: var(--fg);
    }

    .bar input:focus {
      outline: none;
      border-color: var(--amber);
      box-shadow: 0 0 0 3px rgba(224, 138, 0, .16)
    }

    .btn {
      padding: .72rem 1.25rem;
      border-radius: 999px;
      border: 1px solid transparent;
      cursor: pointer;
      font: inherit;
      font-weight: 600;
      font-size: .9rem;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      transition: background .2s, transform .15s var(--ease);
    }

    .btn:active {
      transform: translateY(1px)
    }

    .btn-primary {
      background: var(--amber);
      color: #fff
    }

    .btn-primary:hover {
      background: #C97C00
    }

    .btn-ghost {
      background: #fff;
      color: var(--fg);
      border-color: var(--line-strong)
    }

    .btn-ghost:hover {
      background: var(--paper-2)
    }

    .notice {
      padding: .8rem 1rem;
      border-radius: 10px;
      font-size: .9rem;
      margin-bottom: 1.1rem
    }

    .notice.ok {
      background: #EEF9F1;
      border: 1px solid #BFE4CB;
      color: #14682F
    }

    .notice.err {
      background: #FDF2F1;
      border: 1px solid #F0C8C3;
      color: var(--danger)
    }

    .notice.warn {
      background: #FFF8E8;
      border: 1px solid #F0DCB0;
      color: #8A5A00
    }

    .panel {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 14px;
      overflow: hidden
    }

    .scroll {
      overflow-x: auto
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 920px
    }

    th,
    td {
      padding: .85rem 1rem;
      text-align: left;
      vertical-align: top
    }

    thead th {
      background: var(--paper-2);
      font-size: .74rem;
      text-transform: uppercase;
      letter-spacing: .09em;
      color: var(--fg-3);
      font-weight: 600;
      white-space: nowrap;
      border-bottom: 1px solid var(--line);
    }

    tbody tr {
      border-bottom: 1px solid var(--line)
    }

    tbody tr:last-child {
      border-bottom: 0
    }

    tbody tr:hover {
      background: var(--paper)
    }

    .nm {
      font-weight: 600
    }

    .muted {
      color: var(--fg-3);
      font-size: .84rem
    }

    .tag {
      display: inline-block;
      padding: .24rem .6rem;
      border-radius: 999px;
      font-size: .76rem;
      font-weight: 600;
      background: var(--amber-soft);
      color: #8A5A00;
      white-space: nowrap;
    }

    .src {
      display: inline-block;
      padding: .2rem .55rem;
      border-radius: 6px;
      font-size: .72rem;
      background: var(--paper-2);
      color: var(--fg-2);
      white-space: nowrap;
    }

    /* qualifying answers: three short lines stacked inside one cell */
    .qa {
      display: block;
      font-size: .78rem;
      color: #4A6480;
      line-height: 1.5;
      white-space: nowrap;
    }

    .qa b {
      font-weight: 600;
      color: var(--navy);
    }

    /* campaign source chip, so paid leads stand out from organic ones */
    .src.camp {
      margin-top: .25rem;
      background: #EAF3FB;
      color: #14507F;
      border: 1px solid #C6DCF0;
    }

    /* the budget answer is what the team scans for, so it carries colour */
    .qa.budget.yes,
    .qa.budget.yes b {
      color: #157F3C;
    }

    .qa.budget.no,
    .qa.budget.no b {
      color: #B3401F;
    }


    .acts {
      display: flex;
      gap: .4rem;
      white-space: nowrap
    }

    .ico {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      display: grid;
      place-items: center;
      border: 1px solid var(--line-strong);
      background: #fff;
      cursor: pointer;
      text-decoration: none;
      transition: background .2s, border-color .2s;
    }

    .ico svg {
      width: 16px;
      height: 16px
    }

    .ico.call:hover {
      background: var(--amber-soft);
      border-color: var(--amber)
    }

    .ico.wa:hover {
      background: #E8F7EE;
      border-color: var(--green)
    }

    .ico.del:hover {
      background: #FDF2F1;
      border-color: var(--danger)
    }

    .ico.del svg {
      stroke: var(--danger)
    }

    .ico.call svg {
      stroke: var(--amber)
    }

    .ico.wa svg {
      fill: var(--green)
    }

    .empty {
      padding: 3.5rem 1.5rem;
      text-align: center;
      color: var(--fg-3)
    }

    .empty svg {
      width: 44px;
      height: 44px;
      stroke: var(--line-strong);
      margin-bottom: .9rem
    }

    .empty b {
      display: block;
      color: var(--fg);
      font-size: 1.05rem;
      margin-bottom: .3rem
    }

    footer {
      padding: 1.6rem 0 2.5rem;
      color: var(--fg-3);
      font-size: .83rem;
      text-align: center
    }

    /* stack the table into cards on small screens */
    @media (max-width:820px) {
      .stats {
        grid-template-columns: 1fr
      }

      table,
      thead,
      tbody,
      tr,
      td {
        display: block;
        min-width: 0
      }

      thead {
        display: none
      }

      tbody tr {
        padding: .9rem 1rem;
        border-bottom: 1px solid var(--line)
      }

      td {
        padding: .22rem 0
      }

      td::before {
        content: attr(data-l);
        display: block;
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--fg-3);
        margin-bottom: .15rem
      }

      td.no-l::before {
        content: none
      }

      .acts {
        margin-top: .7rem
      }
    }
  </style>
</head>

<body>

  <header>
    <div class="wrap hrow">
      <img src="../Images/Sky-Mentors-Academy-Logo.png" alt="Sky Mentors Academy">
      <span class="htitle">Enquiries</span>
      <span class="hspacer"></span>
      <a class="out" href="logout.php">Sign out</a>
    </div>
  </header>

  <main class="wrap">

    <?php if ($dbError !== ''): ?>
      <div class="notice err" style="margin-top:1.6rem"><?= e($dbError) ?></div>
    <?php endif; ?>

    <?php if ($setupWarn): ?>
      <div class="notice warn" style="margin-top:1.6rem">
        <strong>Finish setting up:</strong>
        <ul style="margin:.5rem 0 0;padding-left:1.1rem">
          <?php foreach ($setupWarn as $w): ?>
            <li><?= e($w) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="stats">
      <div class="stat"><b><?= (int) $total ?></b><span>Total enquiries</span></div>
      <div class="stat"><b><?= (int) $today ?></b><span>Received today</span></div>
      <div class="stat"><b><?= count($rows) ?></b><span>Showing<?= $search !== '' ? ' (filtered)' : '' ?></span></div>
    </div>

    <?php if ($notice !== ''): ?>
      <div class="notice <?= $noticeType === 'err' ? 'err' : 'ok' ?>"><?= e($notice) ?></div>
    <?php endif; ?>

    <div class="bar">
      <form method="get">
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search name, phone, email, city or program">
        <button class="btn btn-primary" type="submit">Search</button>
        <?php if ($search !== ''): ?>
          <a class="btn btn-ghost" href="index.php">Clear</a>
        <?php endif; ?>
      </form>
      <?php if ($dbError === '' && $total > 0): ?>
        <?php $exportQs = $search !== '' ? '&amp;q=' . e(rawurlencode($search)) : ''; ?>
        <?php $exportTip = $search !== '' ? 'Download the enquiries matching this search' : 'Download every enquiry'; ?>
        <a class="btn btn-ghost" href="export.php?format=csv<?= $exportQs ?>" title="<?= e($exportTip) ?>">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3v12M7 10l5 5 5-5M5 21h14" />
          </svg>
          CSV
        </a>
        <a class="btn btn-ghost" href="export.php?format=xlsx<?= $exportQs ?>" title="<?= e($exportTip) ?>">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3v12M7 10l5 5 5-5M5 21h14" />
          </svg>
          Excel
        </a>
      <?php endif; ?>
    </div>

    <div class="panel">
      <?php if (!$rows): ?>
        <div class="empty">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M4 4h16v16H4z" />
            <path d="M4 9h16M9 9v11" />
          </svg>
          <b><?= $search !== '' ? 'No matching enquiries' : 'No enquiries yet' ?></b>
          <?= $search !== ''
            ? 'Try a different search term.'
            : 'New enquiries from the landing page will appear here.' ?>
        </div>
      <?php else: ?>
        <div class="scroll">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Contact</th>
                <th>City</th>
                <th>Program</th>
                <th>Qualifying</th>
                <th>Form</th>
                <th>Received</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $r): ?>
                <?php
                $wa = 'https://wa.me/91' . preg_replace('/\D/', '', $r['phone']);
                $ts = strtotime($r['created_at']);
                ?>
                <tr>
                  <td data-l="Name"><span class="nm"><?= e($r['name']) ?></span></td>
                  <td data-l="Contact">
                    <a href="tel:+91<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a><br>
                    <span class="muted"><?= e($r['email']) ?></span>
                  </td>
                  <td data-l="City"><?= e($r['city']) ?></td>
                  <td data-l="Program"><span class="tag"><?= e($r['course']) ?></span></td>
                  <td data-l="Qualifying">
                    <span class="qa"><b>Education:</b> <?= e(($r['education'] ?? '') !== '' ? $r['education'] : '-') ?></span>
                    <span class="qa"><b>Wants:</b> <?= e(($r['looking_for'] ?? '') !== '' ? $r['looking_for'] : '-') ?></span>
                    <span class="qa"><b>Timeline:</b> <?= e(($r['timeline'] ?? '') !== '' ? $r['timeline'] : '-') ?></span>
                    <span class="qa budget <?= ($r['investment_ready'] ?? '') === 'Yes' ? 'yes' : (($r['investment_ready'] ?? '') === 'No' ? 'no' : '') ?>">
                      <b>50-65L ready:</b> <?= e(($r['investment_ready'] ?? '') !== '' ? $r['investment_ready'] : '-') ?>
                    </span>
                    <span class="qa"><b>Financing:</b> <?= e(($r['financing'] ?? '') !== '' ? $r['financing'] : '-') ?></span>
                    <span class="qa"><b>Parental support:</b> <?= e(($r['parental_support'] ?? '') !== '' ? $r['parental_support'] : '-') ?></span>
                  </td>
                  <td data-l="Form">
                    <span class="src"><?= e($r['source'] !== '' ? $r['source'] : 'n/a') ?></span>
                    <?php if (($r['utm_source'] ?? '') !== ''): ?>
                      <span class="src camp" title="Campaign source"><?= e($r['utm_source']) ?></span>
                      <?php if (($r['utm_campaign'] ?? '') !== ''): ?>
                        <span class="qa"><?= e($r['utm_campaign']) ?></span>
                      <?php endif; ?>
                    <?php endif; ?>
                  </td>
                  <td data-l="Received">
                    <?= $ts ? e(date('d M Y', $ts)) : '' ?><br>
                    <span class="muted"><?= $ts ? e(date('g:i a', $ts)) : '' ?></span>
                  </td>
                  <td class="no-l">
                    <div class="acts">
                      <a class="ico call" href="tel:+91<?= e($r['phone']) ?>" title="Call">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round"
                          stroke-linejoin="round">
                          <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.2 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                      </a>
                      <a class="ico wa" href="<?= e($wa) ?>" target="_blank" rel="noopener" title="WhatsApp">
                        <svg viewBox="0 0 24 24" stroke="none">
                          <path
                            d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.15h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24a8.2 8.2 0 0 1 8.24 8.25c0 4.54-3.7 8.23-8.24 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.13-.17.24-.64.8-.79.97-.14.16-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.16 0-.43.06-.65.31-.23.25-.86.84-.86 2.05s.88 2.38 1 2.54c.13.17 1.73 2.64 4.19 3.7.59.26 1.04.41 1.4.52.59.19 1.12.16 1.55.1.47-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.15-1.18-.06-.11-.22-.17-.47-.29z" />
                        </svg>
                      </a>
                      <form method="post" style="display:inline"
                        onsubmit="return confirm('Delete this enquiry from <?= e(addslashes($r['name'])) ?>? This cannot be undone.')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="csrf" value="<?= e($token) ?>">
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button class="ico del" type="submit" title="Delete fake enquiry">
                          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                              d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                          </svg>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <footer>Showing the 500 most recent enquiries. CSV and Excel downloads are not capped at 500.</footer>
  </main>

</body>

</html>
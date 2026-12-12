<?php
/**
 * Dashboard: what needs attention today.
 *
 * Because there are no email alerts, this page leads with unactioned leads.
 */

require_once __DIR__ . '/inc/auth.php';
require_login();

$pdo = db();

$stats = [
    'new'       => (int) $pdo->query("SELECT COUNT(*) FROM enquiries WHERE status = 'new'")->fetchColumn(),
    'today'     => (int) $pdo->query("SELECT COUNT(*) FROM enquiries WHERE DATE(created_at) = CURDATE()")->fetchColumn(),
    'week'      => (int) $pdo->query("SELECT COUNT(*) FROM enquiries WHERE created_at >= (NOW() - INTERVAL 7 DAY)")->fetchColumn(),
    'total'     => (int) $pdo->query("SELECT COUNT(*) FROM enquiries")->fetchColumn(),
    'published' => (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn(),
    'drafts'    => (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn(),
];

$recent = $pdo->query(
    "SELECT id, name, phone, course, status, created_at
       FROM enquiries ORDER BY created_at DESC LIMIT 8"
)->fetchAll();

$recentPosts = $pdo->query(
    "SELECT p.id, p.title, p.slug, p.status, p.published_at, p.updated_at
       FROM posts p ORDER BY p.updated_at DESC LIMIT 5"
)->fetchAll();

// Which programmes are actually pulling enquiries, over the last 30 days.
$byCourse = $pdo->query(
    "SELECT COALESCE(NULLIF(course, ''), 'Not specified') AS course, COUNT(*) AS n
       FROM enquiries
      WHERE created_at >= (NOW() - INTERVAL 30 DAY)
      GROUP BY course ORDER BY n DESC LIMIT 6"
)->fetchAll();

$pageTitle = 'Dashboard';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<h1 class="page-title">Welcome back, <?= e(explode(' ', (string) $admin['name'])[0]) ?></h1>
<p class="page-sub">Enquiries are not emailed anywhere, so this panel is the record. Work the "New" list first.</p>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <a class="text-decoration-none" href="<?= url('/admin/enquiries.php?status=new') ?>">
      <div class="stat-tile <?= $stats['new'] > 0 ? 'is-alert' : '' ?>">
        <div class="stat-label">Awaiting follow-up</div>
        <div class="stat-value"><?= number_format($stats['new']) ?></div>
      </div>
    </a>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-tile">
      <div class="stat-label">Received today</div>
      <div class="stat-value"><?= number_format($stats['today']) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-tile">
      <div class="stat-label">Last 7 days</div>
      <div class="stat-value"><?= number_format($stats['week']) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-tile">
      <div class="stat-label">Total enquiries</div>
      <div class="stat-value"><?= number_format($stats['total']) ?></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card-panel">
      <div class="card-panel-head d-flex justify-content-between align-items-center">
        <span>Latest enquiries</span>
        <a class="row-link" href="<?= url('/admin/enquiries.php') ?>">View all</a>
      </div>
      <?php if (!$recent): ?>
        <div class="empty-state">
          <h3>No enquiries yet</h3>
          <p class="mb-0">Submissions from the website forms will appear here.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-admin">
            <thead><tr><th>Name</th><th>Phone</th><th>Interest</th><th>Status</th><th>When</th></tr></thead>
            <tbody>
              <?php foreach ($recent as $r): ?>
                <tr class="<?= $r['status'] === 'new' ? 'is-new' : '' ?>">
                  <td class="fw-semibold"><?= e($r['name']) ?></td>
                  <td><a href="tel:+91<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a></td>
                  <td class="text-muted-sm"><?= e($r['course'] ?: '—') ?></td>
                  <td><span class="pill pill-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                  <td class="text-muted-sm"><?= e(date('j M, g:i a', strtotime($r['created_at']))) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card-panel">
      <div class="card-panel-head d-flex justify-content-between align-items-center">
        <span>Blog posts</span>
        <a class="row-link" href="<?= url('/admin/post-edit.php') ?>">Write new</a>
      </div>
      <div class="card-panel-body">
        <p class="mb-3">
          <span class="pill pill-published"><?= (int) $stats['published'] ?> published</span>
          <span class="pill pill-draft ms-1"><?= (int) $stats['drafts'] ?> draft</span>
        </p>
        <?php if ($recentPosts): ?>
          <ul class="list-unstyled mb-0">
            <?php foreach ($recentPosts as $p): ?>
              <li class="mb-2">
                <a class="row-link" href="<?= url('/admin/post-edit.php?id=' . (int) $p['id']) ?>"><?= e($p['title']) ?></a>
                <div class="text-muted-sm">
                  <?= $p['status'] === 'published' ? 'Published ' . e(fmt_date($p['published_at'])) : 'Draft' ?>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="text-muted-sm mb-0">No posts yet.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="card-panel">
      <div class="card-panel-head">Interest by programme (30 days)</div>
      <div class="card-panel-body">
        <?php if (!$byCourse): ?>
          <p class="text-muted-sm mb-0">No enquiries in the last 30 days.</p>
        <?php else: ?>
          <?php $max = max(array_column($byCourse, 'n')); ?>
          <?php foreach ($byCourse as $c): ?>
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="text-muted-sm"><?= e($c['course']) ?></span>
              <span class="fw-semibold"><?= (int) $c['n'] ?></span>
            </div>
            <div class="progress mb-2" style="height:6px">
              <div class="progress-bar" style="width:<?= $max ? round($c['n'] / $max * 100) : 0 ?>%;background:var(--navy)"></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php admin_footer(); ?>

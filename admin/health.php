<?php
/**
 * Deployment health check.
 *
 * Run this once after uploading to confirm the server is configured correctly.
 * It reports on the database, permissions, PHP extensions and the security
 * settings that matter, without exposing anything sensitive.
 *
 * Requires a signed-in admin, so it cannot be used to fingerprint the server.
 */

require_once __DIR__ . '/inc/auth.php';
require_login();
require_admin_role();

$checks = [];

/** Record one check result. */
function check(string $label, bool $pass, string $detail, bool $warnOnly = false): array
{
    return ['label' => $label, 'pass' => $pass, 'detail' => $detail, 'warn' => $warnOnly];
}

// --- PHP --------------------------------------------------------------------
$checks[] = check(
    'PHP version',
    PHP_VERSION_ID >= 80100,
    PHP_VERSION . (PHP_VERSION_ID >= 80100 ? ' — supported' : ' — upgrade to PHP 8.1 or newer in hPanel')
);

foreach (['pdo_mysql' => 'Database access', 'mbstring' => 'Unicode text handling', 'dom' => 'HTML sanitising', 'fileinfo' => 'Upload validation'] as $ext => $why) {
    $checks[] = check(
        'Extension: ' . $ext,
        extension_loaded($ext),
        extension_loaded($ext) ? $why . ' available' : 'MISSING — ' . $why . ' will fail'
    );
}

// --- Database ---------------------------------------------------------------
try {
    $pdo = db();
    $checks[] = check('Database connection', true, 'Connected to ' . e((string) env('DB_NAME')));

    $tables = ['admin_users', 'authors', 'categories', 'posts', 'enquiries', 'form_throttle'];
    $found = [];
    foreach ($pdo->query('SHOW TABLES') as $row) {
        $found[] = array_values($row)[0];
    }
    $missing = array_diff($tables, $found);
    $checks[] = check(
        'Tables present',
        !$missing,
        $missing ? 'Missing: ' . implode(', ', $missing) . ' — import sql/schema.sql' : 'All six tables found'
    );

    $postCount = (int) $pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
    $checks[] = check(
        'Blog posts',
        $postCount > 0,
        $postCount > 0 ? $postCount . ' post(s) in the database' : 'No posts — run sql/migrate-posts.php or import sql/posts-seed.sql',
        true
    );

    $adminCount = (int) $pdo->query("SELECT COUNT(*) FROM admin_users WHERE is_active = 1")->fetchColumn();
    $checks[] = check('Admin accounts', $adminCount > 0, $adminCount . ' active account(s)');

} catch (Throwable $e) {
    $checks[] = check('Database connection', false, 'FAILED — check the credentials in includes/env.php');
}

// --- Configuration ----------------------------------------------------------
$isProd = env('APP_ENV') === 'production';
$checks[] = check(
    'Environment',
    $isProd,
    $isProd ? 'production — PHP errors are hidden from visitors'
            : "APP_ENV is '" . e((string) env('APP_ENV')) . "' — set it to 'production' in includes/env.php"
);

$siteUrl = (string) env('SITE_URL');
$checks[] = check(
    'Site URL',
    str_starts_with($siteUrl, 'https://'),
    $siteUrl !== '' ? e($siteUrl) : 'Not set',
    !str_starts_with($siteUrl, 'https://')
);

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$checks[] = check(
    'HTTPS',
    $https,
    $https ? 'This page was served over HTTPS' : 'Not HTTPS — enable SSL in hPanel, then reload this page',
    true
);

// --- Files and permissions --------------------------------------------------
$uploadDir = ROOT . '/assets/img';
$checks[] = check(
    'Uploads writable',
    is_writable($uploadDir),
    is_writable($uploadDir) ? 'assets/img is writable' : 'assets/img is NOT writable — set it to 755'
);

$checks[] = check(
    'Upload guard in place',
    is_file($uploadDir . '/.htaccess'),
    is_file($uploadDir . '/.htaccess') ? 'assets/img/.htaccess blocks script execution' : 'MISSING — upload assets/img/.htaccess'
);

$checks[] = check(
    'Root .htaccess',
    is_file(ROOT . '/.htaccess'),
    is_file(ROOT . '/.htaccess') ? 'Present — clean blog URLs and security headers active' : 'MISSING — blog URLs will 404'
);

$setupExists = is_file(__DIR__ . '/setup.php');
$checks[] = check(
    'Setup script removed',
    !$setupExists,
    $setupExists ? 'admin/setup.php still on the server — delete it now' : 'Deleted, as it should be',
    true
);

$archiveExists = is_dir(ROOT . '/_archive');
$checks[] = check(
    'Archive folder',
    !$archiveExists,
    $archiveExists ? '_archive/ is on the server — safe, but it does not need to be uploaded' : 'Not uploaded',
    true
);

// Is env.php reachable from a browser? Warn loudly if the deny rule is missing.
$checks[] = check(
    'Config file protected',
    !is_file(ROOT . '/includes/env.php') || is_file(ROOT . '/.htaccess'),
    'Open ' . e(site_url('/includes/env.php')) . ' in a browser — it must show 403 Forbidden, never your password',
    true
);

$passed = count(array_filter($checks, static fn($c) => $c['pass']));
$failed = array_filter($checks, static fn($c) => !$c['pass'] && !$c['warn']);
$warned = array_filter($checks, static fn($c) => !$c['pass'] && $c['warn']);

$pageTitle = 'Health check';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<h1 class="page-title">Deployment health check</h1>
<p class="page-sub">Run this after uploading to confirm the server is set up correctly.</p>

<?php if ($failed): ?>
  <div class="alert alert-danger">
    <strong><?= count($failed) ?> problem(s) need fixing</strong> before the site is production ready.
  </div>
<?php elseif ($warned): ?>
  <div class="alert alert-warning">
    <strong>Everything essential passed</strong>, with <?= count($warned) ?> item(s) worth reviewing below.
  </div>
<?php else: ?>
  <div class="alert alert-success">
    <strong>All checks passed.</strong> The site is correctly configured.
  </div>
<?php endif; ?>

<div class="card-panel">
  <div class="card-panel-head"><?= $passed ?> of <?= count($checks) ?> checks passing</div>
  <div class="table-responsive">
    <table class="table table-admin">
      <thead><tr><th style="width:34%">Check</th><th style="width:10%">Result</th><th>Detail</th></tr></thead>
      <tbody>
        <?php foreach ($checks as $c): ?>
          <tr>
            <td class="fw-semibold"><?= e($c['label']) ?></td>
            <td>
              <?php if ($c['pass']): ?>
                <span class="pill pill-published">Pass</span>
              <?php elseif ($c['warn']): ?>
                <span class="pill pill-new">Check</span>
              <?php else: ?>
                <span class="pill" style="background:#f8d7da;color:#842029">Fail</span>
              <?php endif; ?>
            </td>
            <td class="text-muted-sm"><?= $c['detail'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<p class="text-muted-sm mt-3">
  Once every row passes, you can delete <code>admin/health.php</code> — or leave it,
  since it requires an administrator sign-in.
</p>

<?php admin_footer(); ?>

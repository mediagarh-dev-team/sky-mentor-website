<?php
/**
 * Admin shell: header, sidebar navigation and page footer.
 *
 * Usage inside a page:
 *   $pageTitle = 'Enquiries';
 *   require __DIR__ . '/inc/layout.php';   // opens the shell
 *   ... page content ...
 *   admin_footer();                        // closes it
 */

require_once __DIR__ . '/auth.php';
require_login();

$admin = current_admin();

// Unread enquiry count for the sidebar badge. With no email alerts, this
// badge is how the team notices a new lead has arrived.
$newEnquiries = 0;
try {
    $newEnquiries = (int) db()->query("SELECT COUNT(*) FROM enquiries WHERE status = 'new'")->fetchColumn();
} catch (Throwable $e) {
    // a count failure must never take the whole panel down
    error_log('Enquiry badge count failed: ' . $e->getMessage());
}

/** Mark the current nav item. */
function nav_active(string $file): string
{
    return basename($_SERVER['PHP_SELF']) === $file ? ' active' : '';
}

$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en-IN" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Sky Mentors Admin</title>
<!-- the admin panel must never be indexed -->
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="<?= asset('img/fevi-270x270.jpg') ?>" sizes="any">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="admin-body">

<nav class="admin-topbar">
  <button class="btn btn-sm btn-light d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminNav" aria-label="Open menu">
    <span class="navbar-toggler-icon" style="width:1rem;height:1rem"></span>
  </button>
  <a class="admin-brand" href="<?= url('/admin/') ?>">
    Sky Mentors <span>Admin</span>
  </a>
  <div class="ms-auto d-flex align-items-center gap-3">
    <a class="admin-viewsite" href="<?= url('/') ?>" target="_blank" rel="noopener">View site</a>
    <div class="dropdown">
      <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <?= e($admin['name']) ?>
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><span class="dropdown-item-text small text-muted"><?= e($admin['email']) ?></span></li>
        <li><span class="dropdown-item-text small text-muted text-capitalize"><?= e($admin['role']) ?></span></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="<?= url('/admin/account.php') ?>">Change password</a></li>
        <li><a class="dropdown-item text-danger" href="<?= url('/admin/logout.php') ?>">Sign out</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="admin-shell">

  <!-- sidebar: offcanvas on small screens, fixed column on desktop -->
  <aside class="admin-side offcanvas-lg offcanvas-start" tabindex="-1" id="adminNav">
    <div class="offcanvas-header d-lg-none">
      <h5 class="offcanvas-title">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminNav"></button>
    </div>
    <div class="offcanvas-body d-block p-0">
      <ul class="admin-nav">
        <li><a class="<?= nav_active('index.php') ?>" href="<?= url('/admin/') ?>">Dashboard</a></li>
        <li>
          <a class="<?= nav_active('enquiries.php') ?>" href="<?= url('/admin/enquiries.php') ?>">
            Enquiries
            <?php if ($newEnquiries > 0): ?>
              <span class="badge rounded-pill text-bg-danger ms-1"><?= (int) $newEnquiries ?></span>
            <?php endif; ?>
          </a>
        </li>
        <li><a class="<?= nav_active('posts.php') . nav_active('post-edit.php') ?>" href="<?= url('/admin/posts.php') ?>">Blog posts</a></li>
        <li><a class="<?= nav_active('categories.php') ?>" href="<?= url('/admin/categories.php') ?>">Categories</a></li>
        <li><a class="<?= nav_active('authors.php') ?>" href="<?= url('/admin/authors.php') ?>">Authors</a></li>
        <li><a class="<?= nav_active('media.php') ?>" href="<?= url('/admin/media.php') ?>">Media</a></li>
        <?php if ($admin['role'] === 'admin'): ?>
          <li><a class="<?= nav_active('users.php') ?>" href="<?= url('/admin/users.php') ?>">Admin users</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </aside>

  <main class="admin-main">
    <?php foreach (take_flashes() as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($f['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endforeach; ?>

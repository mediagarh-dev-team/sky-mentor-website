<?php
/**
 * Admin sign-in.
 */

require_once __DIR__ . '/inc/auth.php';

admin_session_start();

// Already signed in? Go straight to the dashboard.
if (is_logged_in()) {
    redirect('/admin/');
}

$error = null;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();

    $email    = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $error = admin_login($email, $password);

    if ($error === null) {
        // Send them where they were originally headed, but only if it is a
        // path on this site. Never redirect to an attacker-supplied host.
        $intended = (string) ($_SESSION['intended'] ?? '');
        unset($_SESSION['intended']);

        if ($intended !== '' && str_starts_with($intended, BASE . '/admin') && !str_contains($intended, '//')) {
            header('Location: ' . $intended);
            exit;
        }
        redirect('/admin/');
    }
}
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in | Sky Mentors Admin</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="<?= asset('img/fevi-270x270.jpg') ?>" sizes="any">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>

<div class="login-wrap">
  <div class="login-card">
    <h1>Sky Mentors Admin</h1>
    <p class="login-sub">Sign in to manage blog posts and enquiries.</p>

    <?php if ($error): ?>
      <div class="alert alert-danger py-2" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <?= csrf_field() ?>

      <div class="mb-3">
        <label class="form-label" for="email">Email address</label>
        <input type="email" class="form-control" id="email" name="email" required autocomplete="username"
               value="<?= e($_POST['email'] ?? '') ?>" autofocus>
      </div>

      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
      </div>

      <button type="submit" class="btn btn-brand w-100">Sign in</button>
    </form>

    <p class="text-muted-sm mt-3 mb-0 text-center">
      Five wrong attempts locks the account for 15 minutes.
    </p>
  </div>
</div>

</body>
</html>

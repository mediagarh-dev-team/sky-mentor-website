<?php
/**
 * One-time setup: create the first administrator account.
 *
 * This page refuses to run once an admin user exists, so it cannot be used to
 * add a back door later. Delete it after the first run anyway.
 */

require_once __DIR__ . '/inc/auth.php';

admin_session_start();

$pdo = db();

// Already set up? Send them to the login screen.
$existing = (int) $pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
if ($existing > 0) {
    http_response_code(403);
    exit('Setup has already been completed. Delete admin/setup.php from the server and sign in at /admin/login.php.');
}

$errors = [];
$name = $email = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();

    $name     = trim((string) ($_POST['name'] ?? ''));
    $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm'] ?? '');

    if ($name === '') {
        $errors[] = 'Enter your name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 10) {
        $errors[] = 'The password must be at least 10 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    if (!$errors) {
        $pdo->prepare('INSERT INTO admin_users (name, email, role, is_active, password_hash) VALUES (?,?,?,1,?)')
            ->execute([$name, $email, 'admin', password_hash($password, PASSWORD_DEFAULT)]);

        flash('Account created. Please sign in, then delete admin/setup.php from the server.');
        redirect('/admin/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Setup | Sky Mentors Admin</title>
<meta name="robots" content="noindex, nofollow">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>

<div class="login-wrap">
  <div class="login-card">
    <h1>Create your admin account</h1>
    <p class="login-sub">This runs once. Afterwards, delete <code>admin/setup.php</code> from the server.</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger py-2">
        <ul class="mb-0 ps-3"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label class="form-label" for="name">Your name</label>
        <input type="text" class="form-control" id="name" name="name" required value="<?= e($name) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">Email address</label>
        <input type="email" class="form-control" id="email" name="email" required value="<?= e($email) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required minlength="10"
               autocomplete="new-password">
        <div class="form-hint">At least 10 characters.</div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="confirm">Confirm password</label>
        <input type="password" class="form-control" id="confirm" name="confirm" required minlength="10"
               autocomplete="new-password">
      </div>

      <button type="submit" class="btn btn-brand w-100">Create account</button>
    </form>
  </div>
</div>

</body>
</html>

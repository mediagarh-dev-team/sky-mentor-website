<?php
/**
 * Change your own password.
 */

require_once __DIR__ . '/inc/auth.php';
require_login();

$me = current_admin();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();

    $current = (string) ($_POST['current_password'] ?? '');
    $new     = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if (!password_verify($current, $me['password_hash'])) {
        flash('Your current password is not correct.', 'danger');
    } elseif (strlen($new) < 10) {
        flash('The new password must be at least 10 characters.', 'danger');
    } elseif ($new !== $confirm) {
        flash('The two new passwords do not match.', 'danger');
    } elseif ($new === $current) {
        flash('The new password must be different from the current one.', 'danger');
    } else {
        db()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), $me['id']]);
        // a password change should invalidate any other stolen session
        session_regenerate_id(true);
        flash('Password changed.');
    }

    redirect('/admin/account.php');
}

$pageTitle = 'My account';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<h1 class="page-title">My account</h1>
<p class="page-sub">Signed in as <?= e($me['email']) ?> (<span class="text-capitalize"><?= e($me['role']) ?></span>).</p>

<div class="row">
  <div class="col-lg-6">
    <div class="card-panel">
      <div class="card-panel-head">Change password</div>
      <div class="card-panel-body">
        <form method="post" autocomplete="off">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label" for="current_password">Current password</label>
            <input type="password" class="form-control" id="current_password" name="current_password"
                   required autocomplete="current-password">
          </div>

          <div class="mb-3">
            <label class="form-label" for="new_password">New password</label>
            <input type="password" class="form-control" id="new_password" name="new_password"
                   required minlength="10" autocomplete="new-password">
            <div class="form-hint">At least 10 characters. A passphrase of a few words works well.</div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="confirm_password">Confirm new password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                   required minlength="10" autocomplete="new-password">
          </div>

          <button class="btn btn-brand" type="submit">Change password</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php admin_footer(); ?>

<?php
/**
 * Admin users. Restricted to the admin role.
 */

require_once __DIR__ . '/inc/auth.php';
require_login();
require_admin_role();

$pdo = db();
$me  = current_admin();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);

    if ($action === 'save') {
        $name     = trim((string) ($_POST['name'] ?? ''));
        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $role     = ($_POST['role'] ?? 'editor') === 'admin' ? 'admin' : 'editor';
        $password = (string) ($_POST['password'] ?? '');
        $active   = isset($_POST['is_active']) ? 1 : 0;

        $problems = [];
        if ($name === '') {
            $problems[] = 'a name';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $problems[] = 'a valid email address';
        }
        // Password is required for a new user, optional when editing.
        if (!$id && strlen($password) < 10) {
            $problems[] = 'a password of at least 10 characters';
        }
        if ($id && $password !== '' && strlen($password) < 10) {
            $problems[] = 'a password of at least 10 characters';
        }

        $dupe = $pdo->prepare('SELECT id FROM admin_users WHERE email = ? AND id <> ?');
        $dupe->execute([$email, $id]);
        if ($dupe->fetch()) {
            $problems[] = 'an email address not already in use';
        }

        if ($problems) {
            flash('Please provide ' . implode(', ', $problems) . '.', 'danger');
        } else {
            // Never let an admin lock everyone out by demoting or disabling
            // the last remaining active administrator.
            if ($id) {
                $admins = (int) $pdo->query("SELECT COUNT(*) FROM admin_users WHERE role = 'admin' AND is_active = 1")->fetchColumn();
                $wasAdmin = $pdo->prepare("SELECT role, is_active FROM admin_users WHERE id = ?");
                $wasAdmin->execute([$id]);
                $before = $wasAdmin->fetch();

                $losingAnAdmin = $before && $before['role'] === 'admin' && $before['is_active']
                                 && ($role !== 'admin' || !$active);

                if ($losingAnAdmin && $admins <= 1) {
                    flash('This is the only active administrator. Promote someone else first.', 'danger');
                    redirect('/admin/users.php');
                }

                if ($password !== '') {
                    $pdo->prepare('UPDATE admin_users SET name=?, email=?, role=?, is_active=?, password_hash=?, failed_attempts=0, locked_until=NULL WHERE id=?')
                        ->execute([$name, $email, $role, $active, password_hash($password, PASSWORD_DEFAULT), $id]);
                } else {
                    $pdo->prepare('UPDATE admin_users SET name=?, email=?, role=?, is_active=? WHERE id=?')
                        ->execute([$name, $email, $role, $active, $id]);
                }
                flash('User updated.');
            } else {
                $pdo->prepare('INSERT INTO admin_users (name, email, role, is_active, password_hash) VALUES (?,?,?,?,?)')
                    ->execute([$name, $email, $role, $active, password_hash($password, PASSWORD_DEFAULT)]);
                flash('User created.');
            }
        }
    }

    if ($action === 'delete' && $id) {
        if ($id === (int) $me['id']) {
            flash('You cannot delete your own account.', 'danger');
        } else {
            $admins = (int) $pdo->query("SELECT COUNT(*) FROM admin_users WHERE role = 'admin' AND is_active = 1")->fetchColumn();
            $target = $pdo->prepare('SELECT role FROM admin_users WHERE id = ?');
            $target->execute([$id]);
            $row = $target->fetch();

            if ($row && $row['role'] === 'admin' && $admins <= 1) {
                flash('That is the last administrator account and cannot be deleted.', 'danger');
            } else {
                $pdo->prepare('DELETE FROM admin_users WHERE id = ?')->execute([$id]);
                flash('User deleted.', 'warning');
            }
        }
    }

    redirect('/admin/users.php');
}

$users = $pdo->query('SELECT * FROM admin_users ORDER BY name')->fetchAll();

$editId  = (int) ($_GET['edit'] ?? 0);
$editing = null;
foreach ($users as $u) {
    if ((int) $u['id'] === $editId) {
        $editing = $u;
        break;
    }
}

$pageTitle = 'Admin users';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<h1 class="page-title">Admin users</h1>
<p class="page-sub">Administrators can delete content and manage users. Editors can write posts and work enquiries.</p>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card-panel">
      <div class="card-panel-head"><?= $editing ? 'Edit user' : 'Add a user' ?></div>
      <div class="card-panel-body">
        <form method="post" autocomplete="off">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

          <div class="mb-3">
            <label class="form-label" for="name">Name</label>
            <input type="text" class="form-control" id="name" name="name" required maxlength="120"
                   value="<?= e((string) ($editing['name'] ?? '')) ?>">
          </div>

          <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input type="email" class="form-control" id="email" name="email" required maxlength="190"
                   value="<?= e((string) ($editing['email'] ?? '')) ?>">
          </div>

          <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password"
                   autocomplete="new-password" minlength="10"
                   placeholder="<?= $editing ? 'Leave blank to keep the current password' : 'At least 10 characters' ?>">
            <div class="form-hint">Use a long, unique password. At least 10 characters.</div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="role">Role</label>
            <select class="form-select" id="role" name="role">
              <option value="editor" <?= ($editing['role'] ?? '') === 'editor' ? 'selected' : '' ?>>Editor</option>
              <option value="admin" <?= ($editing['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrator</option>
            </select>
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                   <?= !$editing || $editing['is_active'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Account is active</label>
          </div>

          <button class="btn btn-brand" type="submit"><?= $editing ? 'Save changes' : 'Create user' ?></button>
          <?php if ($editing): ?>
            <a class="btn btn-outline-secondary" href="<?= url('/admin/users.php') ?>">Cancel</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card-panel">
      <div class="table-responsive">
        <table class="table table-admin">
          <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Last sign-in</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= e($u['name']) ?>
                    <?php if ((int) $u['id'] === (int) $me['id']): ?>
                      <span class="text-muted-sm">(you)</span>
                    <?php endif; ?>
                  </div>
                  <div class="text-muted-sm"><?= e($u['email']) ?></div>
                </td>
                <td class="text-capitalize"><?= e($u['role']) ?></td>
                <td>
                  <span class="pill <?= $u['is_active'] ? 'pill-published' : 'pill-closed' ?>">
                    <?= $u['is_active'] ? 'Active' : 'Disabled' ?>
                  </span>
                </td>
                <td class="text-muted-sm"><?= $u['last_login_at'] ? e(date('j M Y, g:i a', strtotime($u['last_login_at']))) : 'Never' ?></td>
                <td class="text-end" style="white-space:nowrap">
                  <a class="btn btn-sm btn-outline-secondary" href="<?= url('/admin/users.php?edit=' . (int) $u['id']) ?>">Edit</a>
                  <?php if ((int) $u['id'] !== (int) $me['id']): ?>
                    <form method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                      <button class="btn btn-sm btn-outline-danger" type="submit"
                              data-confirm="Delete the account for <?= e($u['name']) ?>?">Delete</button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php admin_footer(); ?>

<?php
/**
 * Authors: the public by-line on an article.
 *
 * Separate from admin_users because these carry a bio and photo used for
 * E-E-A-T signals and the /author/<slug>/ pages.
 */

require_once __DIR__ . '/inc/auth.php';
require_login();

$pdo = db();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);

    if ($action === 'save') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = slugify(trim((string) ($_POST['slug'] ?? '')) ?: $name);
        $role = trim((string) ($_POST['role_title'] ?? ''));
        $bio  = trim((string) ($_POST['bio'] ?? ''));
        $photo = trim((string) ($_POST['photo'] ?? ''));

        if ($name === '') {
            flash('An author needs a name.', 'danger');
        } else {
            $dupe = $pdo->prepare('SELECT id FROM authors WHERE slug = ? AND id <> ?');
            $dupe->execute([$slug, $id]);

            if ($dupe->fetch()) {
                flash('Another author already uses that slug.', 'danger');
            } elseif ($id) {
                $pdo->prepare('UPDATE authors SET name=?, slug=?, role_title=?, bio=?, photo=? WHERE id=?')
                    ->execute([$name, $slug, $role ?: null, $bio ?: null, $photo ?: null, $id]);
                flash('Author updated.');
            } else {
                $pdo->prepare('INSERT INTO authors (name, slug, role_title, bio, photo) VALUES (?,?,?,?,?)')
                    ->execute([$name, $slug, $role ?: null, $bio ?: null, $photo ?: null]);
                flash('Author added.');
            }
        }
    }

    if ($action === 'delete' && $id) {
        require_admin_role();
        $pdo->prepare('DELETE FROM authors WHERE id = ?')->execute([$id]);
        flash('Author deleted. Their posts now show no by-line.', 'warning');
    }

    redirect('/admin/authors.php');
}

$rows = $pdo->query(
    'SELECT a.*, (SELECT COUNT(*) FROM posts p WHERE p.author_id = a.id) AS post_count
       FROM authors a ORDER BY a.name'
)->fetchAll();

$editId  = (int) ($_GET['edit'] ?? 0);
$editing = null;
foreach ($rows as $r) {
    if ((int) $r['id'] === $editId) {
        $editing = $r;
        break;
    }
}

$pageTitle = 'Authors';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<h1 class="page-title">Authors</h1>
<p class="page-sub">Shown as the by-line and author box on each article. Real, credentialed authors help articles rank.</p>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card-panel">
      <div class="card-panel-head"><?= $editing ? 'Edit author' : 'Add an author' ?></div>
      <div class="card-panel-body">
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

          <div class="mb-3">
            <label class="form-label" for="name">Full name</label>
            <input type="text" class="form-control" id="name" name="name" required maxlength="160"
                   value="<?= e((string) ($editing['name'] ?? '')) ?>"
                   placeholder="e.g. Senior Commander Siddharth Sharma">
          </div>

          <div class="mb-3">
            <label class="form-label" for="slug">URL slug</label>
            <input type="text" class="form-control" id="slug" name="slug" maxlength="160"
                   value="<?= e((string) ($editing['slug'] ?? '')) ?>" placeholder="Leave blank to generate">
            <div class="form-hint">Used for /author/&lt;slug&gt;/.</div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="role_title">Role or title</label>
            <input type="text" class="form-control" id="role_title" name="role_title" maxlength="190"
                   value="<?= e((string) ($editing['role_title'] ?? '')) ?>"
                   placeholder="Chief Mentor, Sky Mentors Academy">
          </div>

          <div class="mb-3">
            <label class="form-label" for="bio">Short biography</label>
            <textarea class="form-control" id="bio" name="bio" rows="4"
                      placeholder="Experience and credentials that make them worth listening to."><?= e((string) ($editing['bio'] ?? '')) ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label" for="photo">Photo path</label>
            <div class="input-group">
              <span class="input-group-text">assets/</span>
              <input type="text" class="form-control" id="photo" name="photo" maxlength="255"
                     value="<?= e((string) ($editing['photo'] ?? '')) ?>" placeholder="img/mentor-siddharth.png">
            </div>
          </div>

          <button class="btn btn-brand" type="submit"><?= $editing ? 'Save changes' : 'Add author' ?></button>
          <?php if ($editing): ?>
            <a class="btn btn-outline-secondary" href="<?= url('/admin/authors.php') ?>">Cancel</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card-panel">
      <div class="table-responsive">
        <table class="table table-admin">
          <thead><tr><th>Name</th><th>Role</th><th>Posts</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            <?php if (!$rows): ?>
              <tr><td colspan="4" class="text-center text-muted-sm py-4">No authors yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= e($r['name']) ?></div>
                  <div class="text-muted-sm">/author/<?= e($r['slug']) ?>/</div>
                </td>
                <td class="text-muted-sm"><?= e($r['role_title'] ?: '—') ?></td>
                <td><?= (int) $r['post_count'] ?></td>
                <td class="text-end" style="white-space:nowrap">
                  <a class="btn btn-sm btn-outline-secondary" href="<?= url('/admin/authors.php?edit=' . (int) $r['id']) ?>">Edit</a>
                  <?php if (($admin['role'] ?? '') === 'admin'): ?>
                    <form method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                      <button class="btn btn-sm btn-outline-danger" type="submit"
                              data-confirm="Delete this author? <?= (int) $r['post_count'] ?> post(s) will lose their by-line.">Delete</button>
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

<?php
/**
 * Blog categories.
 */

require_once __DIR__ . '/inc/auth.php';
require_login();

$pdo = db();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);
    $name   = trim((string) ($_POST['name'] ?? ''));
    $slug   = slugify(trim((string) ($_POST['slug'] ?? '')) ?: $name);

    if ($action === 'save' && $name !== '') {
        $dupe = $pdo->prepare('SELECT id FROM categories WHERE slug = ? AND id <> ?');
        $dupe->execute([$slug, $id]);

        if ($dupe->fetch()) {
            flash('Another category already uses that slug.', 'danger');
        } elseif ($id) {
            $pdo->prepare('UPDATE categories SET name = ?, slug = ? WHERE id = ?')->execute([$name, $slug, $id]);
            flash('Category updated.');
        } else {
            $pdo->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)')->execute([$name, $slug]);
            flash('Category added.');
        }
    }

    if ($action === 'delete' && $id) {
        require_admin_role();
        // posts.category_id is ON DELETE SET NULL, so articles survive this
        $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
        flash('Category deleted. Posts in it are now uncategorised.', 'warning');
    }

    redirect('/admin/categories.php');
}

$rows = $pdo->query(
    'SELECT c.*, (SELECT COUNT(*) FROM posts p WHERE p.category_id = c.id) AS post_count
       FROM categories c ORDER BY c.name'
)->fetchAll();

$editId = (int) ($_GET['edit'] ?? 0);
$editing = null;
if ($editId) {
    foreach ($rows as $r) {
        if ((int) $r['id'] === $editId) {
            $editing = $r;
            break;
        }
    }
}

$pageTitle = 'Categories';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<h1 class="page-title">Categories</h1>
<p class="page-sub">Used to group blog posts and shown on each article card.</p>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card-panel">
      <div class="card-panel-head"><?= $editing ? 'Edit category' : 'Add a category' ?></div>
      <div class="card-panel-body">
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

          <div class="mb-3">
            <label class="form-label" for="name">Name</label>
            <input type="text" class="form-control" id="name" name="name" required maxlength="160"
                   value="<?= e((string) ($editing['name'] ?? '')) ?>" placeholder="e.g. DGCA exams">
          </div>

          <div class="mb-3">
            <label class="form-label" for="slug">URL slug</label>
            <input type="text" class="form-control" id="slug" name="slug" maxlength="160"
                   value="<?= e((string) ($editing['slug'] ?? '')) ?>" placeholder="Leave blank to generate">
          </div>

          <button class="btn btn-brand" type="submit"><?= $editing ? 'Save changes' : 'Add category' ?></button>
          <?php if ($editing): ?>
            <a class="btn btn-outline-secondary" href="<?= url('/admin/categories.php') ?>">Cancel</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card-panel">
      <div class="table-responsive">
        <table class="table table-admin">
          <thead><tr><th>Name</th><th>Slug</th><th>Posts</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            <?php if (!$rows): ?>
              <tr><td colspan="4" class="text-center text-muted-sm py-4">No categories yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td class="fw-semibold"><?= e($r['name']) ?></td>
                <td class="text-muted-sm"><?= e($r['slug']) ?></td>
                <td><?= (int) $r['post_count'] ?></td>
                <td class="text-end" style="white-space:nowrap">
                  <a class="btn btn-sm btn-outline-secondary" href="<?= url('/admin/categories.php?edit=' . (int) $r['id']) ?>">Edit</a>
                  <?php if (($admin['role'] ?? '') === 'admin'): ?>
                    <form method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                      <button class="btn btn-sm btn-outline-danger" type="submit"
                              data-confirm="Delete this category? <?= (int) $r['post_count'] ?> post(s) will become uncategorised.">Delete</button>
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

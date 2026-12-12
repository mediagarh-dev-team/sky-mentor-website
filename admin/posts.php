<?php
/**
 * Blog post list: search, filter, publish/unpublish, duplicate, delete.
 */

require_once __DIR__ . '/inc/auth.php';
require_login();

$pdo = db();

// ---------------------------------------------------------------------------
// Row actions
// ---------------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id     = (int) ($_POST['id'] ?? 0);

    if ($action === 'toggle' && $id) {
        $row = $pdo->prepare('SELECT status, published_at FROM posts WHERE id = ?');
        $row->execute([$id]);
        if ($current = $row->fetch()) {
            $next = $current['status'] === 'published' ? 'draft' : 'published';
            // stamp a publish date the first time it goes live
            $when = $current['published_at'] ?: date('Y-m-d H:i:s');
            $pdo->prepare('UPDATE posts SET status = ?, published_at = ? WHERE id = ?')
                ->execute([$next, $next === 'published' ? $when : $current['published_at'], $id]);
            flash($next === 'published' ? 'Post is now live.' : 'Post moved back to draft.');
        }
    }

    if ($action === 'duplicate' && $id) {
        $row = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
        $row->execute([$id]);
        if ($src = $row->fetch()) {
            // a copy must never collide with the original's URL
            $base = $src['slug'] . '-copy';
            $slug = $base;
            $n = 2;
            $check = $pdo->prepare('SELECT id FROM posts WHERE slug = ?');
            $check->execute([$slug]);
            while ($check->fetch()) {
                $slug = $base . '-' . $n++;
                $check->execute([$slug]);
            }

            $pdo->prepare(
                'INSERT INTO posts (slug, title, excerpt, body, hero_image, hero_alt, author_id, category_id,
                    meta_title, meta_description, meta_keywords, og_image, noindex, read_minutes, status)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            )->execute([
                $slug, $src['title'] . ' (copy)', $src['excerpt'], $src['body'],
                $src['hero_image'], $src['hero_alt'], $src['author_id'], $src['category_id'],
                $src['meta_title'], $src['meta_description'], $src['meta_keywords'],
                $src['og_image'], $src['noindex'], $src['read_minutes'], 'draft',
            ]);
            flash('Post duplicated as a draft.');
        }
    }

    if ($action === 'delete' && $id) {
        require_admin_role();
        $pdo->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
        flash('Post deleted.', 'warning');
    }

    redirect('/admin/posts.php' . (!empty($_POST['return_qs']) ? '?' . ltrim($_POST['return_qs'], '?') : ''));
}

// ---------------------------------------------------------------------------
// Filters
// ---------------------------------------------------------------------------
$status = (string) ($_GET['status'] ?? '');
$search = trim((string) ($_GET['q'] ?? ''));
$cat    = (int) ($_GET['cat'] ?? 0);

$where = [];
$params = [];

if (in_array($status, ['draft', 'published'], true)) {
    $where[] = 'p.status = ?';
    $params[] = $status;
}
if ($search !== '') {
    $where[] = '(p.title LIKE ? OR p.slug LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($cat) {
    $where[] = 'p.category_id = ?';
    $params[] = $cat;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare(
    "SELECT p.*, a.name AS author_name, c.name AS category_name
       FROM posts p
       LEFT JOIN authors a ON a.id = p.author_id
       LEFT JOIN categories c ON c.id = p.category_id
       {$whereSql}
      ORDER  BY p.status = 'draft' DESC, COALESCE(p.published_at, p.created_at) DESC"
);
$stmt->execute($params);
$posts = $stmt->fetchAll();

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$qs = http_build_query(array_filter(['status' => $status, 'q' => $search, 'cat' => $cat ?: null]));

$pageTitle = 'Blog posts';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h1 class="page-title mb-0">Blog posts</h1>
    <p class="page-sub mb-0"><?= count($posts) ?> post<?= count($posts) === 1 ? '' : 's' ?></p>
  </div>
  <a class="btn btn-brand" href="<?= url('/admin/post-edit.php') ?>">Write new post</a>
</div>

<div class="card-panel mb-3">
  <div class="card-panel-body">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-lg-5 col-md-6">
        <label class="form-label" for="q">Search</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= e($search) ?>" placeholder="Title or URL slug">
      </div>
      <div class="col-lg-3 col-md-6">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">All</option>
          <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
          <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>
      </div>
      <div class="col-lg-2 col-md-6">
        <label class="form-label" for="cat">Category</label>
        <select class="form-select" id="cat" name="cat">
          <option value="">All</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= $cat === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-lg-2 col-md-6 d-flex gap-2">
        <button class="btn btn-brand flex-grow-1" type="submit">Filter</button>
        <a class="btn btn-outline-secondary" href="<?= url('/admin/posts.php') ?>">Reset</a>
      </div>
    </form>
  </div>
</div>

<?php if (!$posts): ?>
  <div class="card-panel"><div class="empty-state">
    <h3>No posts yet</h3>
    <p>Write your first article, or paste one across from Google Docs.</p>
    <a class="btn btn-brand" href="<?= url('/admin/post-edit.php') ?>">Write new post</a>
  </div></div>
<?php else: ?>
  <div class="card-panel">
    <div class="table-responsive">
      <table class="table table-admin">
        <thead>
          <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Author</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($posts as $p): ?>
          <tr>
            <td>
              <a class="row-link" href="<?= url('/admin/post-edit.php?id=' . (int) $p['id']) ?>"><?= e($p['title']) ?></a>
              <?php if ($p['is_featured']): ?>
                <span class="pill pill-new ms-1">Featured</span>
              <?php endif; ?>
              <?php if ($p['noindex']): ?>
                <span class="pill pill-closed ms-1" title="Hidden from Google">noindex</span>
              <?php endif; ?>
              <div class="text-muted-sm">/blog/<?= e($p['slug']) ?>/</div>
            </td>
            <td class="text-muted-sm"><?= e($p['category_name'] ?: '—') ?></td>
            <td class="text-muted-sm"><?= e($p['author_name'] ?: '—') ?></td>
            <td><span class="pill pill-<?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
            <td class="text-muted-sm"><?= e(fmt_date($p['published_at'] ?: $p['created_at'])) ?></td>
            <td class="text-end" style="white-space:nowrap">
              <a class="btn btn-sm btn-outline-secondary" href="<?= url('/admin/post-edit.php?id=' . (int) $p['id']) ?>">Edit</a>

              <form method="post" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <input type="hidden" name="return_qs" value="<?= e($qs) ?>">
                <button class="btn btn-sm btn-outline-<?= $p['status'] === 'published' ? 'warning' : 'success' ?>" type="submit">
                  <?= $p['status'] === 'published' ? 'Unpublish' : 'Publish' ?>
                </button>
              </form>

              <form method="post" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="duplicate">
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <input type="hidden" name="return_qs" value="<?= e($qs) ?>">
                <button class="btn btn-sm btn-outline-secondary" type="submit">Duplicate</button>
              </form>

              <?php if (($admin['role'] ?? '') === 'admin'): ?>
                <form method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                  <input type="hidden" name="return_qs" value="<?= e($qs) ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit"
                          data-confirm="Delete &quot;<?= e($p['title']) ?>&quot; permanently? Any Google ranking for this URL will be lost.">Delete</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php admin_footer(); ?>

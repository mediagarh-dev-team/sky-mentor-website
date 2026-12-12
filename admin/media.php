<?php
/**
 * Media library: upload and browse images used by posts and the gallery.
 *
 * Uploads land in /assets/img so they sit alongside the existing artwork and
 * are referenced the same way ("img/filename.jpg").
 */

require_once __DIR__ . '/inc/auth.php';
require_login();

$uploadDir = ROOT . '/assets/img/';

// Extension is decided from the real MIME type, never from the filename the
// browser sent, so "shell.php" renamed to "shell.jpg" cannot slip through.
$allowedMime = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/avif' => 'avif',
    'image/gif'  => 'gif',
];

const MAX_UPLOAD_BYTES = 5 * 1024 * 1024;   // 5 MB

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();

    if (($_POST['action'] ?? '') === 'delete') {
        require_admin_role();

        // basename() strips any ../ so a delete cannot escape the images folder
        $file = basename((string) ($_POST['file'] ?? ''));
        $path = $uploadDir . $file;

        if ($file !== '' && is_file($path)) {
            // Refuse to delete an image a post still points at.
            $inUse = db()->prepare('SELECT COUNT(*) FROM posts WHERE hero_image = ? OR og_image = ?');
            $inUse->execute(['img/' . $file, 'img/' . $file]);

            if ((int) $inUse->fetchColumn() > 0) {
                flash('That image is still used by a post. Change the post first.', 'danger');
            } else {
                @unlink($path);
                flash('Image deleted.', 'warning');
            }
        }
        redirect('/admin/media.php');
    }

    // --- upload -----------------------------------------------------------
    if (!empty($_FILES['images']['name'][0])) {
        $ok = 0;
        $failed = [];

        foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
            $originalName = (string) $_FILES['images']['name'][$i];
            $error        = (int) $_FILES['images']['error'][$i];
            $size         = (int) $_FILES['images']['size'][$i];

            if ($error !== UPLOAD_ERR_OK) {
                // a file larger than php.ini's limit arrives as an error, not a file
                $failed[] = $originalName . ($error === UPLOAD_ERR_INI_SIZE ? ' (too large for the server limit)' : '');
                continue;
            }
            if ($size > MAX_UPLOAD_BYTES) {
                $failed[] = $originalName . ' (over 5 MB)';
                continue;
            }

            // Verify it really is an image by reading the file itself.
            $info = @getimagesize($tmp);
            $mime = $info['mime'] ?? '';

            if (!isset($allowedMime[$mime])) {
                $failed[] = $originalName . ' (not a supported image)';
                continue;
            }

            // Build a safe name: slug of the original, plus the real extension.
            $stem = slugify(pathinfo($originalName, PATHINFO_FILENAME));
            $ext  = $allowedMime[$mime];
            $name = $stem . '.' . $ext;

            // never silently overwrite an existing image
            $n = 2;
            while (is_file($uploadDir . $name)) {
                $name = $stem . '-' . $n++ . '.' . $ext;
            }

            if (move_uploaded_file($tmp, $uploadDir . $name)) {
                @chmod($uploadDir . $name, 0644);
                $ok++;
            } else {
                $failed[] = $originalName . ' (could not be saved, check folder permissions)';
            }
        }

        if ($ok) {
            flash($ok . ' image' . ($ok === 1 ? '' : 's') . ' uploaded.');
        }
        if ($failed) {
            flash('Skipped: ' . implode('; ', $failed), 'danger');
        }
        redirect('/admin/media.php');
    }

    flash('No files were selected.', 'warning');
    redirect('/admin/media.php');
}

// ---------------------------------------------------------------------------
// Listing, newest first
// ---------------------------------------------------------------------------
$files = glob($uploadDir . '*.{jpg,jpeg,png,webp,avif,gif}', GLOB_BRACE) ?: [];
usort($files, static fn($a, $b) => filemtime($b) <=> filemtime($a));

$search = trim((string) ($_GET['q'] ?? ''));
if ($search !== '') {
    $files = array_filter($files, static fn($f) => stripos(basename($f), $search) !== false);
}

$pageTitle = 'Media';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';
?>

<h1 class="page-title">Media library</h1>
<p class="page-sub">Images available to blog posts and the gallery. Click any path to copy it.</p>

<div class="card-panel mb-3">
  <div class="card-panel-head">Upload images</div>
  <div class="card-panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-2 align-items-end">
      <?= csrf_field() ?>
      <div class="col-md-8">
        <label class="form-label" for="images">Choose one or more images</label>
        <input type="file" class="form-control" id="images" name="images[]" multiple required
               accept="image/jpeg,image/png,image/webp,image/avif,image/gif">
        <div class="form-hint">
          JPG, PNG, WebP, AVIF or GIF. Up to 5 MB each.
          Photos straight off a phone are often 4 to 8 MB, so resize large ones before uploading.
        </div>
      </div>
      <div class="col-md-4">
        <button class="btn btn-brand w-100" type="submit">Upload</button>
      </div>
    </form>
  </div>
</div>

<div class="card-panel mb-3">
  <div class="card-panel-body">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-md-9">
        <label class="form-label" for="q">Search by filename</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= e($search) ?>" placeholder="e.g. simulator">
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-brand flex-grow-1" type="submit">Search</button>
        <a class="btn btn-outline-secondary" href="<?= url('/admin/media.php') ?>">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="card-panel">
  <div class="card-panel-head"><?= count($files) ?> image<?= count($files) === 1 ? '' : 's' ?></div>
  <div class="card-panel-body">
    <?php if (!$files): ?>
      <div class="empty-state">
        <h3>No images found</h3>
        <p class="mb-0">Upload campus photos above to use them in posts and the gallery.</p>
      </div>
    <?php else: ?>
      <div class="media-grid">
        <?php foreach ($files as $file): ?>
          <?php
            $name = basename($file);
            $rel  = 'img/' . $name;
            $kb   = round(filesize($file) / 1024);
          ?>
          <div class="media-item">
            <img src="<?= e(asset($rel)) ?>" alt="<?= e($name) ?>" loading="lazy">
            <div class="media-meta">
              <button type="button" class="btn btn-sm btn-outline-secondary w-100 mb-1 copy-path"
                      data-path="<?= e($rel) ?>" title="Copy path for use in a post"><?= e($rel) ?></button>
              <div class="d-flex justify-content-between align-items-center">
                <span><?= $kb ?> KB</span>
                <?php if (($admin['role'] ?? '') === 'admin'): ?>
                  <form method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="file" value="<?= e($name) ?>">
                    <button class="btn btn-sm btn-link text-danger p-0" type="submit"
                            data-confirm="Delete <?= e($name) ?> permanently?">Delete</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
/* Click a path to copy it, so it can be pasted into a post's image field. */
document.querySelectorAll('.copy-path').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var path = btn.dataset.path;
    var done = function () {
      var original = btn.textContent;
      btn.textContent = 'Copied';
      setTimeout(function () { btn.textContent = original; }, 1200);
    };
    if (navigator.clipboard) {
      navigator.clipboard.writeText(path).then(done, done);
    } else {
      // clipboard API needs HTTPS; fall back for plain-http local testing
      var t = document.createElement('textarea');
      t.value = path;
      document.body.appendChild(t);
      t.select();
      try { document.execCommand('copy'); } catch (err) {}
      document.body.removeChild(t);
      done();
    }
  });
});
</script>

<?php admin_footer(); ?>

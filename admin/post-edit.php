<?php
/**
 * Create or edit a blog post.
 *
 * Carries the full SEO field set (meta title, meta description, keywords,
 * canonical, OG image, noindex) so a post published here is as well optimised
 * as the hand-built pages it replaces.
 */

require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/sanitize.php';
require_login();

$pdo = db();
$id  = (int) ($_GET['id'] ?? 0);

// Blank record for a new post.
$post = [
    'id' => 0, 'slug' => '', 'title' => '', 'excerpt' => '', 'body' => '',
    'hero_image' => '', 'hero_alt' => '', 'author_id' => null, 'category_id' => null,
    'meta_title' => '', 'meta_description' => '', 'meta_keywords' => '',
    'canonical_url' => '', 'og_image' => '', 'noindex' => 0, 'custom_schema' => '',
    'read_minutes' => null, 'is_featured' => 0,
    'status' => 'draft', 'published_at' => null,
];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        flash('That post no longer exists.', 'warning');
        redirect('/admin/posts.php');
    }
    $post = $found;
}

$errors = [];

// ---------------------------------------------------------------------------
// Save
// ---------------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();

    // Re-populate from input so a validation failure never loses the author's work.
    $post['title']            = trim((string) ($_POST['title'] ?? ''));
    $post['slug']             = trim((string) ($_POST['slug'] ?? ''));
    $post['excerpt']          = trim((string) ($_POST['excerpt'] ?? ''));
    $post['body']             = (string) ($_POST['body'] ?? '');
    $post['hero_image']       = trim((string) ($_POST['hero_image'] ?? ''));
    $post['hero_alt']         = trim((string) ($_POST['hero_alt'] ?? ''));
    $post['author_id']        = ($_POST['author_id'] ?? '') !== '' ? (int) $_POST['author_id'] : null;
    $post['category_id']      = ($_POST['category_id'] ?? '') !== '' ? (int) $_POST['category_id'] : null;
    $post['meta_title']       = trim((string) ($_POST['meta_title'] ?? ''));
    $post['meta_description'] = trim((string) ($_POST['meta_description'] ?? ''));
    $post['meta_keywords']    = trim((string) ($_POST['meta_keywords'] ?? ''));
    $post['canonical_url']    = trim((string) ($_POST['canonical_url'] ?? ''));
    $post['og_image']         = trim((string) ($_POST['og_image'] ?? ''));
    $post['custom_schema']    = trim((string) ($_POST['custom_schema'] ?? ''));
    $post['noindex']          = isset($_POST['noindex']) ? 1 : 0;
    $post['is_featured']      = isset($_POST['is_featured']) ? 1 : 0;
    $post['status']           = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
    $publishedInput           = trim((string) ($_POST['published_at'] ?? ''));

    // --- validate ---------------------------------------------------------
    if ($post['title'] === '') {
        $errors[] = 'The post needs a title.';
    }

    // Derive the slug from the title when left blank.
    if ($post['slug'] === '') {
        $post['slug'] = slugify($post['title']);
    } else {
        $post['slug'] = slugify($post['slug']);
    }

    // Slugs are URLs, so they must be unique.
    $dupe = $pdo->prepare('SELECT id FROM posts WHERE slug = ? AND id <> ?');
    $dupe->execute([$post['slug'], $id]);
    if ($dupe->fetch()) {
        $errors[] = 'Another post already uses that URL slug. Choose a different one.';
    }

    if ($post['canonical_url'] !== '' && !filter_var($post['canonical_url'], FILTER_VALIDATE_URL)) {
        $errors[] = 'The canonical URL is not a valid web address.';
    }

    // A pasted schema is either cleaned to well-formed JSON or rejected
    // outright: nothing invalid is ever allowed to reach the page's <head>.
    [$cleanSchema, $schemaError] = clean_custom_schema($post['custom_schema']);
    if ($schemaError) {
        $errors[] = 'Custom schema: ' . $schemaError;
    }

    // --- clean and derive -------------------------------------------------
    $post['body'] = sanitize_post_html($post['body']);

    if ($post['excerpt'] === '' && $post['body'] !== '') {
        $post['excerpt'] = excerpt_from_html($post['body'], 200);
    }
    // An empty meta description is a wasted ranking signal, so fall back.
    if ($post['meta_description'] === '') {
        $post['meta_description'] = excerpt_from_html($post['excerpt'] ?: $post['body'], 155);
    }

    $post['read_minutes'] = $post['body'] !== '' ? reading_minutes($post['body']) : null;

    // Publishing date: keep an existing one, otherwise stamp now.
    if ($publishedInput !== '') {
        $ts = strtotime($publishedInput);
        $post['published_at'] = $ts ? date('Y-m-d H:i:s', $ts) : null;
    } elseif ($post['status'] === 'published' && empty($post['published_at'])) {
        $post['published_at'] = date('Y-m-d H:i:s');
    }

    if (!$errors) {
        $post['custom_schema'] = $cleanSchema ?? '';

        $fields = [
            $post['slug'], $post['title'], $post['excerpt'] ?: null, $post['body'] ?: null,
            $post['hero_image'] ?: null, $post['hero_alt'] ?: null,
            $post['author_id'], $post['category_id'],
            $post['meta_title'] ?: null, $post['meta_description'] ?: null, $post['meta_keywords'] ?: null,
            $post['canonical_url'] ?: null, $post['og_image'] ?: null,
            $post['noindex'], $cleanSchema, $post['read_minutes'], $post['is_featured'],
            $post['status'], $post['published_at'],
        ];

        if ($id) {
            $sql = 'UPDATE posts SET slug=?, title=?, excerpt=?, body=?, hero_image=?, hero_alt=?,
                        author_id=?, category_id=?, meta_title=?, meta_description=?, meta_keywords=?,
                        canonical_url=?, og_image=?, noindex=?, custom_schema=?, read_minutes=?, is_featured=?,
                        status=?, published_at=? WHERE id=?';
            $fields[] = $id;
            $pdo->prepare($sql)->execute($fields);
            flash('Post updated.');
        } else {
            $sql = 'INSERT INTO posts (slug, title, excerpt, body, hero_image, hero_alt,
                        author_id, category_id, meta_title, meta_description, meta_keywords,
                        canonical_url, og_image, noindex, custom_schema, read_minutes, is_featured,
                        status, published_at)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
            $pdo->prepare($sql)->execute($fields);
            $id = (int) $pdo->lastInsertId();
            flash('Post created.');
        }

        redirect('/admin/post-edit.php?id=' . $id);
    }
}

$authors    = $pdo->query('SELECT id, name FROM authors ORDER BY name')->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

// Media library, so hero images can be picked instead of typed.
$images = [];
foreach (glob(ROOT . '/assets/img/*.{jpg,jpeg,png,webp,avif}', GLOB_BRACE) ?: [] as $file) {
    $images[] = 'img/' . basename($file);
}
sort($images);

$pageTitle = $id ? 'Edit post' : 'New post';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/footer.php';

// Values used by the live SEO preview.
$previewTitle = $post['meta_title'] ?: $post['title'];
$publicUrl    = site_url('/blog/' . ($post['slug'] ?: 'your-post-url') . '/');
?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h1 class="page-title mb-0"><?= $id ? 'Edit post' : 'Write a new post' ?></h1>
    <p class="page-sub mb-0">
      <?php if ($id && $post['status'] === 'published'): ?>
        Live at <a href="<?= e($publicUrl) ?>" target="_blank" rel="noopener"><?= e($publicUrl) ?></a>
      <?php else: ?>
        Paste straight from Word or Google Docs. Formatting is cleaned automatically.
      <?php endif; ?>
    </p>
  </div>
  <a class="btn btn-outline-secondary" href="<?= url('/admin/posts.php') ?>">Back to posts</a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <ul class="mb-0 ps-3">
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" id="postForm">
  <?= csrf_field() ?>

  <div class="row g-3">
    <!-- ============================= main column ============================ -->
    <div class="col-lg-8">

      <div class="card-panel">
        <div class="card-panel-body">
          <div class="mb-3">
            <label class="form-label" for="title">Post title</label>
            <input type="text" class="form-control form-control-lg" id="title" name="title"
                   value="<?= e($post['title']) ?>" required maxlength="255"
                   placeholder="e.g. DGCA Ground Classes: What the Six Subjects Cover">
          </div>

          <div class="mb-3">
            <label class="form-label" for="slug">URL slug</label>
            <div class="input-group">
              <span class="input-group-text text-muted-sm"><?= e(rtrim((string) env('SITE_URL'), '/')) ?>/blog/</span>
              <input type="text" class="form-control" id="slug" name="slug" value="<?= e($post['slug']) ?>" maxlength="190">
              <span class="input-group-text">/</span>
            </div>
            <div class="form-hint">
              Fills in from the title automatically.
              <?php if ($id): ?>
                <strong>Changing this on a published post breaks its existing Google ranking and any shared links.</strong>
              <?php endif; ?>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="excerpt">Short summary</label>
            <textarea class="form-control" id="excerpt" name="excerpt" rows="2" maxlength="500"
                      placeholder="One or two lines shown on the blog listing card."><?= e((string) $post['excerpt']) ?></textarea>
            <div class="form-hint">Left blank, this is generated from the first lines of the article.</div>
          </div>
        </div>
      </div>

      <!-- ---------------------------- editor ---------------------------- -->
      <div class="card-panel">
        <div class="card-panel-head d-flex justify-content-between align-items-center flex-wrap gap-2">
          <span>Article content</span>
          <span class="text-muted-sm" id="editorStats"></span>
        </div>
        <div class="card-panel-body">

          <div class="alert alert-info py-2 px-3 text-muted-sm">
            <strong>Pasting from Word or Google Docs?</strong>
            Just select all, copy and paste here. Headings, bold, lists, tables and links are kept.
            Fonts, colours and sizes are removed so the article matches the rest of the site.
          </div>

          <div class="btn-toolbar gap-1 mb-2 flex-wrap">
            <div class="btn-group btn-group-sm">
              <button class="btn btn-outline-secondary" data-cmd="formatBlock" data-value="<h2>" title="Main heading">H2</button>
              <button class="btn btn-outline-secondary" data-cmd="formatBlock" data-value="<h3>" title="Sub heading">H3</button>
              <button class="btn btn-outline-secondary" data-cmd="formatBlock" data-value="<h4>" title="Minor heading">H4</button>
              <button class="btn btn-outline-secondary" data-cmd="formatBlock" data-value="<p>" title="Normal text (remove heading)">Normal</button>
            </div>
            <div class="btn-group btn-group-sm">
              <button class="btn btn-outline-secondary fw-bold" data-cmd="bold" title="Bold">B</button>
              <button class="btn btn-outline-secondary fst-italic" data-cmd="italic" title="Italic">I</button>
            </div>
            <div class="btn-group btn-group-sm">
              <button class="btn btn-outline-secondary" data-cmd="insertUnorderedList" title="Bullet list">&bull; List</button>
              <button class="btn btn-outline-secondary" data-cmd="insertOrderedList" title="Numbered list">1. List</button>
              <button class="btn btn-outline-secondary" data-cmd="formatBlock" data-value="<blockquote>" title="Quote">Quote</button>
            </div>
            <div class="btn-group btn-group-sm">
              <button class="btn btn-outline-secondary" data-cmd="createLink" title="Insert link">Link</button>
              <button class="btn btn-outline-secondary" data-cmd="unlink" title="Remove link">Unlink</button>
              <button class="btn btn-outline-secondary" data-cmd="insertImage" title="Insert image">Image</button>
            </div>
            <div class="btn-group btn-group-sm">
              <button class="btn btn-outline-secondary" id="btnClearFormat" title="Strip formatting">Clear</button>
              <button class="btn btn-outline-secondary" id="btnSource" title="Edit raw HTML">HTML source</button>
            </div>
          </div>

          <div class="alert alert-success py-2 px-3 d-none text-muted-sm" id="editorNotice" role="status"></div>

          <!-- visual editor -->
          <div class="form-control editor-area" id="bodyEditor" contenteditable="true"
               style="overflow-y:auto" aria-label="Article content"><?= $post['body'] ?: '<p></p>' ?></div>

          <!-- the real submitted value; also doubles as the HTML source view -->
          <textarea class="form-control editor-area code-area d-none" id="body" name="body"><?= e((string) $post['body']) ?></textarea>
        </div>
      </div>

      <!-- ------------------------------ SEO ----------------------------- -->
      <div class="card-panel">
        <div class="card-panel-head">Search engine optimisation</div>
        <div class="card-panel-body">

          <!-- how the page will look on Google -->
          <div class="mb-3 p-3" style="background:#f8fafd;border:1px solid var(--line);border-radius:8px">
            <div class="text-muted-sm mb-1">Google result preview</div>
            <div style="color:#1a0dab;font-size:1.05rem;line-height:1.3" id="seoPrevTitle"><?= e($previewTitle) ?></div>
            <div style="color:#006621;font-size:.82rem" id="seoPrevUrl"><?= e($publicUrl) ?></div>
            <div style="color:#545454;font-size:.85rem" id="seoPrevDesc"><?= e((string) $post['meta_description']) ?></div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="meta_title">Meta title</label>
            <input type="text" class="form-control" id="meta_title" name="meta_title"
                   value="<?= e((string) $post['meta_title']) ?>" maxlength="255"
                   placeholder="Leave blank to use the post title">
            <div class="form-hint">
              Aim for 50 to 60 characters. <span id="countMetaTitle" class="count-ok"></span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="meta_description">Meta description</label>
            <textarea class="form-control" id="meta_description" name="meta_description" rows="2" maxlength="320"
                      placeholder="The sentence Google shows under the title."><?= e((string) $post['meta_description']) ?></textarea>
            <div class="form-hint">
              Aim for 140 to 160 characters. <span id="countMetaDesc" class="count-ok"></span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="meta_keywords">Focus keywords</label>
            <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                   value="<?= e((string) $post['meta_keywords']) ?>" maxlength="320"
                   placeholder="dgca ground classes, cpl training jaipur">
            <div class="form-hint">Comma separated. Minor ranking factor, but useful for your own reference.</div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="canonical_url">Canonical URL</label>
            <input type="url" class="form-control" id="canonical_url" name="canonical_url"
                   value="<?= e((string) $post['canonical_url']) ?>" maxlength="255"
                   placeholder="Leave blank unless this content is published elsewhere too">
            <div class="form-hint">Only set this if the same article lives on another URL.</div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="og_image">Social share image</label>
            <div class="input-group">
              <span class="input-group-text">assets/</span>
              <input type="text" class="form-control" id="og_image" name="og_image"
                     value="<?= e((string) $post['og_image']) ?>" maxlength="255"
                     placeholder="img/your-image.jpg">
            </div>
            <div class="form-hint">Shown when the post is shared on WhatsApp, Facebook or LinkedIn. Falls back to the hero image.</div>
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="noindex" name="noindex" value="1" <?= $post['noindex'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="noindex">
              Hide from Google (noindex)
            </label>
            <div class="form-hint">Tick only for thin or duplicate pages you do not want ranked.</div>
          </div>

          <div class="mb-0">
            <label class="form-label" for="custom_schema">Custom schema (JSON-LD)</label>
            <textarea class="form-control" id="custom_schema" name="custom_schema" rows="6"
                      style="font-family:ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size:.82rem"
                      placeholder='Paste the schema from an online generator here, e.g. an FAQ or HowTo schema. Either the full &lt;script type="application/ld+json"&gt;...&lt;/script&gt; block or just the JSON is fine.'><?= e((string) $post['custom_schema']) ?></textarea>
            <div class="form-hint">
              Added to the page alongside the schema this site already generates automatically
              (article, breadcrumb, publisher). It is validated as JSON on save; anything that
              does not parse is rejected rather than published broken.
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================== sidebar ============================== -->
    <div class="col-lg-4">

      <div class="card-panel">
        <div class="card-panel-head">Publishing</div>
        <div class="card-panel-body">
          <div class="mb-3">
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status">
              <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft (not visible)</option>
              <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published (live)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label" for="published_at">Publish date</label>
            <input type="datetime-local" class="form-control" id="published_at" name="published_at"
                   value="<?= $post['published_at'] ? e(date('Y-m-d\TH:i', strtotime((string) $post['published_at']))) : '' ?>">
            <div class="form-hint">Left blank, today's date is used when you publish.</div>
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= $post['is_featured'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_featured">Feature at the top of the blog page</label>
          </div>

          <button type="submit" class="btn btn-brand w-100">
            <?= $id ? 'Save changes' : 'Create post' ?>
          </button>

          <?php if ($id): ?>
            <a class="btn btn-outline-secondary w-100 mt-2" target="_blank" rel="noopener"
               href="<?= url('/blog/' . e($post['slug']) . '/') ?><?= $post['status'] === 'draft' ? '?preview=1' : '' ?>">
              <?= $post['status'] === 'draft' ? 'Preview draft' : 'View live post' ?>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <div class="card-panel">
        <div class="card-panel-head">Organisation</div>
        <div class="card-panel-body">
          <div class="mb-3">
            <label class="form-label" for="category_id">Category</label>
            <select class="form-select" id="category_id" name="category_id">
              <option value="">Uncategorised</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (int) $post['category_id'] === (int) $c['id'] ? 'selected' : '' ?>>
                  <?= e($c['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-0">
            <label class="form-label" for="author_id">Author</label>
            <select class="form-select" id="author_id" name="author_id">
              <option value="">No author</option>
              <?php foreach ($authors as $a): ?>
                <option value="<?= (int) $a['id'] ?>" <?= (int) $post['author_id'] === (int) $a['id'] ? 'selected' : '' ?>>
                  <?= e($a['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <div class="card-panel">
        <div class="card-panel-head">Hero image</div>
        <div class="card-panel-body">
          <div class="mb-2">
            <label class="form-label" for="hero_image">Image path</label>
            <div class="input-group">
              <span class="input-group-text">assets/</span>
              <input type="text" class="form-control" id="hero_image" name="hero_image"
                     value="<?= e((string) $post['hero_image']) ?>" placeholder="img/2254.jpg" list="imgList">
            </div>
            <datalist id="imgList">
              <?php foreach ($images as $img): ?><option value="<?= e($img) ?>"></option><?php endforeach; ?>
            </datalist>
            <div class="form-hint"><a href="<?= url('/admin/media.php') ?>" target="_blank">Upload a new image</a></div>
          </div>

          <div class="mb-2">
            <label class="form-label" for="hero_alt">Image description (alt text)</label>
            <input type="text" class="form-control" id="hero_alt" name="hero_alt"
                   value="<?= e((string) $post['hero_alt']) ?>" maxlength="255"
                   placeholder="What the photo shows">
            <div class="form-hint">Needed for accessibility and image search.</div>
          </div>

          <img id="heroPreview" class="w-100 mt-2 rounded <?= $post['hero_image'] ? '' : 'd-none' ?>"
               src="<?= $post['hero_image'] ? e(asset((string) $post['hero_image'])) : '' ?>" alt="">
        </div>
      </div>
    </div>
  </div>
</form>

<!-- ============ Insert image modal (used by the article editor toolbar) ============ -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imageModalTitle">Insert image</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <ul class="nav nav-tabs mb-3" id="imageModalTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="imgTabUploadBtn" data-bs-toggle="tab" data-bs-target="#imgTabUpload" type="button" role="tab" aria-selected="true">Upload new</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="imgTabLibraryBtn" data-bs-toggle="tab" data-bs-target="#imgTabLibrary" type="button" role="tab" aria-selected="false">Choose existing</button>
          </li>
        </ul>

        <div class="tab-content">
          <!-- upload -->
          <div class="tab-pane fade show active" id="imgTabUpload" role="tabpanel">
            <div class="mb-2">
              <label class="form-label" for="imgUploadInput">Choose an image to upload</label>
              <input type="file" class="form-control" id="imgUploadInput"
                     accept="image/jpeg,image/png,image/webp,image/avif,image/gif">
              <div class="form-hint">JPG, PNG, WebP, AVIF or GIF. Up to 5 MB.</div>
            </div>
            <div class="alert alert-danger py-2 px-3 d-none text-muted-sm" id="imgUploadError"></div>
          </div>

          <!-- library -->
          <div class="tab-pane fade" id="imgTabLibrary" role="tabpanel">
            <input type="search" class="form-control mb-2" id="imgLibrarySearch" placeholder="Search by filename">
            <div class="media-grid" id="imgLibraryGrid" style="max-height:340px;overflow-y:auto">
              <?php foreach ($images as $img): ?>
                <div class="media-item image-pick-item" data-path="<?= e($img) ?>" role="button" tabindex="0">
                  <img src="<?= e(asset($img)) ?>" alt="" loading="lazy">
                </div>
              <?php endforeach; ?>
              <?php if (!$images): ?>
                <p class="text-muted-sm mb-0">No images uploaded yet. Use the Upload tab.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- shared preview + alt text, once an image is chosen either way -->
        <div class="mt-3 d-none" id="imgPickedPreviewWrap">
          <div class="d-flex align-items-start gap-3">
            <img id="imgPickedPreview" src="" alt="" style="width:96px;height:96px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
            <div class="flex-grow-1">
              <label class="form-label" for="imgAltInput">Image description (alt text)</label>
              <input type="text" class="form-control" id="imgAltInput" maxlength="255"
                     placeholder="What the photo shows, for accessibility and image search">
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-brand" id="imgInsertBtn" disabled>Insert image</button>
      </div>
    </div>
  </div>
</div>

<script>
window.SMA_ADMIN = {
  uploadImageUrl: <?= json_encode(url('/admin/inc/upload-image.php')) ?>,
  csrf: <?= json_encode(csrf_token()) ?>
};
</script>
<script src="<?= asset('js/admin-editor.js') ?>" defer></script>
<script>
/* Live SEO preview and character counters. */
(function () {
  var title = document.getElementById('title');
  var slug  = document.getElementById('slug');
  var mTitle = document.getElementById('meta_title');
  var mDesc  = document.getElementById('meta_description');

  var pTitle = document.getElementById('seoPrevTitle');
  var pUrl   = document.getElementById('seoPrevUrl');
  var pDesc  = document.getElementById('seoPrevDesc');

  var siteUrl = <?= json_encode(rtrim((string) env('SITE_URL'), '/')) ?>;

  /** Colour a counter by how close it is to the useful range. */
  function counter(el, value, min, max) {
    if (!el) return;
    var n = value.length;
    el.textContent = n + ' characters';
    el.className = n === 0 ? 'count-ok' : (n > max ? 'count-over' : (n < min ? 'count-warn' : 'count-ok'));
    if (n > max) el.textContent += ' — Google will cut this off';
    else if (n > 0 && n < min) el.textContent += ' — could be longer';
  }

  function refresh() {
    var t = (mTitle.value || title.value || 'Your post title').trim();
    // shown exactly as entered: the page title gets no site-name suffix
    pTitle.textContent = t;
    pUrl.textContent = siteUrl + '/blog/' + (slug.value || 'your-post-url') + '/';
    pDesc.textContent = mDesc.value || 'Add a meta description to control what Google shows here.';

    counter(document.getElementById('countMetaTitle'), mTitle.value || title.value, 50, 60);
    counter(document.getElementById('countMetaDesc'), mDesc.value, 140, 160);
  }

  [title, slug, mTitle, mDesc].forEach(function (el) {
    if (el) el.addEventListener('input', refresh);
  });
  refresh();

  /* Hero image preview */
  var hero = document.getElementById('hero_image');
  var prev = document.getElementById('heroPreview');
  if (hero && prev) {
    hero.addEventListener('input', function () {
      if (hero.value.trim()) {
        prev.src = <?= json_encode(BASE . '/assets/') ?> + hero.value.trim();
        prev.classList.remove('d-none');
      } else {
        prev.classList.add('d-none');
      }
    });
  }
})();
</script>

<?php admin_footer(); ?>

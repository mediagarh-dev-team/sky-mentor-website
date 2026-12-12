<?php
/**
 * Dynamic blog article.
 *
 * Serves /blog/<slug>/ from the posts table. The head section reproduces the
 * same meta tags and JSON-LD the hand-built pages emitted, so migrated posts
 * keep every ranking signal they had as static files.
 */

require_once __DIR__ . '/../includes/db.php';

$slug = trim((string) ($_GET['slug'] ?? ''), '/');

if ($slug === '') {
    header('Location: ' . url('/blog/'));
    exit;
}

$stmt = db()->prepare(
    'SELECT p.*, a.name AS author_name, a.slug AS author_slug, a.role_title AS author_role,
            a.bio AS author_bio, a.photo AS author_photo, c.name AS category_name, c.slug AS category_slug
       FROM posts p
       LEFT JOIN authors a ON a.id = p.author_id
       LEFT JOIN categories c ON c.id = p.category_id
      WHERE p.slug = ?'
);
$stmt->execute([$slug]);
$post = $stmt->fetch();

// A draft is reachable only with ?preview=1, and only by a signed-in user.
$isPreview = false;
if ($post && $post['status'] !== 'published') {
    if (isset($_GET['preview'])) {
        require_once __DIR__ . '/../admin/inc/auth.php';
        $isPreview = is_logged_in();
    }
    if (!$isPreview) {
        $post = false;
    }
}

if (!$post) {
    http_response_code(404);
    require __DIR__ . '/../includes/404.php';
    exit;
}

// ---------------------------------------------------------------------------
// Derived values
// ---------------------------------------------------------------------------
$postUrl     = site_url('/blog/' . $post['slug'] . '/');
$metaTitle   = $post['meta_title'] ?: $post['title'];
$metaDesc    = $post['meta_description'] ?: excerpt_from_html_safe((string) $post['body']);
$heroPath    = $post['hero_image'] ?: 'img/2254.jpg';
$heroUrl     = site_url('/assets/' . ltrim($heroPath, '/'));
$shareImage  = $post['og_image'] ? site_url('/assets/' . ltrim((string) $post['og_image'], '/')) : $heroUrl;
$canonical   = $post['canonical_url'] ?: $postUrl;
$published   = $post['published_at'] ?: $post['created_at'];
$wordCount   = str_word_count(strip_tags((string) $post['body']));


/** Small local fallback so this file works even if sanitize.php is not loaded. */
function excerpt_from_html_safe(string $html): string
{
    $text = trim(preg_replace('/\s+/', ' ', strip_tags($html)) ?? '');
    return mb_substr($text, 0, 155);
}

/**
 * Give every H2 in the article body a stable id (keeping one the author
 * already set), and return the same HTML alongside a table of contents built
 * from those main headings. H3s get no entry: the sidebar list is meant to
 * be a short jump list of sections, not a full outline. Skipped entirely on
 * a short post, where a one-line jump list is more clutter than help.
 *
 * @return array{0: string, 1: list<array{id: string, text: string}>}
 */
function add_heading_ids_and_toc(string $html): array
{
    if (trim($html) === '' || !preg_match('/<h2[ >]/i', $html)) {
        return [$html, []];
    }

    $doc = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML(
        '<?xml encoding="UTF-8"><div id="sma-toc-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $root = $doc->getElementById('sma-toc-root');
    if (!$root) {
        return [$html, []];
    }

    $used = [];   // de-duplicate slugs when two headings share the same text
    $entries = [];

    foreach ($root->getElementsByTagName('h2') as $heading) {
        $text = trim($heading->textContent);
        if ($text === '') {
            continue;
        }

        $id = trim($heading->getAttribute('id'));
        if ($id === '') {
            $id = slugify($text);
        }
        $slug = $id;
        for ($n = 2; isset($used[$slug]); $n++) {
            $slug = $id . '-' . $n;
        }
        $used[$slug] = true;
        $heading->setAttribute('id', $slug);

        $entries[] = ['id' => $slug, 'text' => $text];
    }

    // A single section heading is not worth a jump list.
    if (count($entries) < 2) {
        return [$html, []];
    }

    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }

    return [trim($out), $entries];
}

/**
 * Tables pasted from Word or Google Docs arrive without a <thead> and are
 * often wider than a phone. Wrap each one so it scrolls sideways instead of
 * breaking the layout, and when there is no header row, treat the first row
 * as the header so it is styled like one.
 */
function prepare_article_tables(string $html): string
{
    if (stripos($html, '<table') === false) {
        return $html;
    }

    $doc = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML(
        '<?xml encoding="UTF-8"><div id="sma-table-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $root = $doc->getElementById('sma-table-root');
    if (!$root) {
        return $html;
    }

    foreach (iterator_to_array($root->getElementsByTagName('table')) as $table) {
        if ($table->getElementsByTagName('thead')->length === 0) {
            $firstRow = $table->getElementsByTagName('tr')->item(0);
            if ($firstRow) {
                // the header goes directly under <table>, ahead of the <tbody>
                // the row came from, never inside it
                $section = $firstRow->parentNode;
                $before  = $section->nodeName === 'table' ? $firstRow : $section;
                $thead = $doc->createElement('thead');
                $table->insertBefore($thead, $before);
                $thead->appendChild($firstRow);
                foreach (iterator_to_array($firstRow->childNodes) as $cell) {
                    if ($cell->nodeName !== 'td') {
                        continue;
                    }
                    $th = $doc->createElement('th');
                    $th->setAttribute('scope', 'col');
                    foreach (['colspan', 'rowspan'] as $attr) {
                        if ($cell->hasAttribute($attr)) {
                            $th->setAttribute($attr, $cell->getAttribute($attr));
                        }
                    }
                    while ($cell->firstChild) {
                        $th->appendChild($cell->firstChild);
                    }
                    $firstRow->replaceChild($th, $cell);
                }
            }
        }

        $wrap = $doc->createElement('div');
        $wrap->setAttribute('class', 'article-table');
        $table->parentNode->insertBefore($wrap, $table);
        $wrap->appendChild($table);

        // phones only (CSS hides it elsewhere): tell readers the table scrolls
        $hint = $doc->createElement('p', "Swipe sideways to see the full table →");
        $hint->setAttribute('class', 'article-table-hint');
        $hint->setAttribute('aria-hidden', 'true');
        $wrap->parentNode->insertBefore($hint, $wrap);
    }

    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim($out);
}

/**
 * A heading that is really a paragraph (a body sentence that was set as H2/H3
 * by mistake in the editor) is shown as normal text instead, so it neither
 * looks like a heading nor lands in the "In this article" list. A real heading
 * is short; anything longer than ~110 characters that reads as a sentence is
 * treated as body text. Fixes existing posts without anyone re-editing them.
 */
function demote_paragraph_headings(string $html): string
{
    if (!preg_match('/<h[2-4][ >]/i', $html)) {
        return $html;
    }

    $doc = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML(
        '<?xml encoding="UTF-8"><div id="sma-demote-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $root = $doc->getElementById('sma-demote-root');
    if (!$root) {
        return $html;
    }

    $changed = false;
    foreach (['h2', 'h3', 'h4'] as $tag) {
        foreach (iterator_to_array($root->getElementsByTagName($tag)) as $heading) {
            $text = trim(preg_replace('/\s+/u', ' ', $heading->textContent) ?? '');
            // ends like a sentence, or holds more than one sentence
            $isSentence = preg_match('/[.!?]["\x{201D}\')]?$/u', $text) || preg_match('/[.!?] \S/u', $text);
            if (mb_strlen($text) <= 110 || !$isSentence) {
                continue;
            }
            $p = $doc->createElement('p');
            while ($heading->firstChild) {
                $p->appendChild($heading->firstChild);
            }
            $heading->parentNode->replaceChild($p, $heading);
            $changed = true;
        }
    }
    if (!$changed) {
        return $html;
    }

    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim($out);
}

/**
 * Table of contents. The same list is printed twice: a collapsible panel
 * above the article on phones and a sticky card in the sidebar on desktop.
 */
function render_toc(array $toc, bool $collapsible): void
{
    $count = count($toc);
    $icon  = '<svg class="toc-icon" width="18" height="18" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M224,128a8,8,0,0,1-8,8H104a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM104,72H216a8,8,0,0,0,0-16H104a8,8,0,0,0,0,16ZM216,184H104a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16ZM56,52A12,12,0,1,0,68,64,12,12,0,0,0,56,52Zm0,64a12,12,0,1,0,12,12A12,12,0,0,0,56,116Zm0,64a12,12,0,1,0,12,12A12,12,0,0,0,56,180Z"/></svg>';
    $head  = $icon . '<h3>In this article</h3><span class="toc-count">' . $count . ' sections</span>';
    ?>
    <nav class="toc<?= $collapsible ? ' toc-mobile d-lg-none' : ' toc-side d-none d-lg-block' ?>" aria-label="Table of contents">
      <?php if ($collapsible): ?>
        <details>
          <summary class="toc-head"><?= $head ?><span class="toc-chevron" aria-hidden="true"></span></summary>
      <?php else: ?>
          <div class="toc-head"><?= $head ?></div>
      <?php endif; ?>
          <ol class="toc-list">
            <?php foreach ($toc as $item): ?>
              <li><a href="#<?= e($item['id']) ?>"><?= e($item['text']) ?></a></li>
            <?php endforeach; ?>
          </ol>
      <?php if ($collapsible): ?>
        </details>
      <?php endif; ?>
    </nav>
    <?php
}

/**
 * Markup for one in-article call-to-action banner. Button labels match the
 * CTA list in main.js, so they open the site's callback popup, and each href
 * names its banner so the enquiry records which one the lead came from.
 * Written as well-formed XML because it is inserted with appendXML().
 */
function blog_cta_html(string $kind): string
{
    // kind => [tag, title, text, button label, ...]. Button labels must stay
    // in the CTA list in main.js or the button will not open the popup.
    $designs = [
        'demo' => ['Free demo class',
            'See how Sky Mentors teaches before you decide',
            'Sit in on a live DGCA ground school session in Jaipur, taught by a serving airline Senior Commander, and ask the mentors anything.',
            'Book a Live Session'],
        'fees' => ['Plan your budget',
            'Get a written fee breakdown for your pilot training',
            'Tell us where you are starting from, and a mentor will send a stage-by-stage cost and timeline, with loan and EMI options.',
            'Request a Callback'],
        'institutes' => ['Talk to a mentor',
            'Not sure which institute is right for you?',
            'Get honest, one-to-one advice on eligibility, medicals, costs and choosing a flying school, at no charge.',
            'Request a Callback'],
        'callback' => ['Talk to a mentor',
            'Have a question about your pilot training?',
            'Get honest, one-to-one advice on eligibility, medicals, costs and the DGCA process from our mentors, at no charge.',
            'Request a Callback'],
        'egca' => ['Stuck on eGCA?',
            'Get help with your eGCA registration and computer number',
            'Our team walks cadets through eGCA registration, document uploads and the DGCA computer number every week. Tell us where you are stuck.',
            'Request a Callback'],
        'eligibility' => ['Free eligibility check',
            'Find out where you stand on the 14-step path',
            'Share your 10+2 subjects, age and medical status, and a mentor will tell you exactly which step you can start from.',
            'Check Your Eligibility'],
        'cadet' => ['Selection prep',
            'Prepare for ADAPT, COMPASS and airline interviews',
            'Mentor-led mock assessments and interview boards, run by people who have sat on the other side of the table.',
            'Request a Callback'],
        'medical' => ['Medical guidance',
            'Worried about your DGCA medical?',
            'Talk to a mentor before you book your Class 2 or Class 1 medical: what to carry, what is tested and how to handle common concerns.',
            'Request a Callback'],
        'career' => ['Career counselling',
            'Is a pilot career right for you?',
            'Get an honest one-to-one session on costs, timelines and job prospects before you commit, at no charge.',
            'Talk to a Mentor'],
    ];
    [$tag, $title, $text, $label] = $designs[$kind] ?? $designs['callback'];
    if (!isset($designs[$kind])) {
        $kind = 'callback';
    }

    $esc = static function (string $v): string {
        return htmlspecialchars($v, ENT_QUOTES | ENT_XML1, 'UTF-8');
    };
    return '<aside class="article-cta">'
        . '<span class="article-cta-tag">' . $esc($tag) . '</span>'
        . '<p class="article-cta-title">' . $esc($title) . '</p>'
        . '<p class="article-cta-text">' . $esc($text) . '</p>'
        . '<div class="article-cta-actions">'
        . '<a class="btn btn-brand" href="#cta-' . $esc($kind) . '">' . $esc($label) . '</a>'
        . '<a class="btn btn-outline-light" href="tel:+917023022520">Call +91 70230 22520</a>'
        . '</div>'
        . '</aside>';
}

/**
 * Insert the banners configured for this post in includes/blog-ctas.php,
 * each directly before the first H2/H3 whose text starts with its 'before'.
 */
function insert_blog_ctas(string $html, string $slug): string
{
    $all   = require __DIR__ . '/../includes/blog-ctas.php';
    $rules = $all[$slug] ?? [];
    if (!$rules || trim($html) === '') {
        return $html;
    }

    $doc = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML(
        '<?xml encoding="UTF-8"><div id="sma-cta-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $root = $doc->getElementById('sma-cta-root');
    if (!$root) {
        return $html;
    }

    $headings = [];
    foreach ((new DOMXPath($doc))->query('.//h2 | .//h3', $root) as $h) {
        $headings[] = $h;
    }

    $changed = false;
    foreach ($rules as $rule) {
        $want = mb_strtolower(trim((string) ($rule['before'] ?? '')));
        if ($want === '') {
            continue;
        }
        foreach ($headings as $h) {
            $text = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $h->textContent) ?? ''));
            if (strpos($text, $want) !== 0) {
                continue;
            }
            $frag = $doc->createDocumentFragment();
            if ($frag->appendXML(blog_cta_html((string) ($rule['cta'] ?? 'callback')))) {
                $h->parentNode->insertBefore($frag, $h);
                $changed = true;
            }
            break;   // first matching heading only
        }
    }
    if (!$changed) {
        return $html;
    }

    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim($out);
}

[$post['body'], $toc] = add_heading_ids_and_toc(insert_blog_ctas(prepare_article_tables(demote_paragraph_headings((string) $post['body'])), (string) $post['slug']));

// Recent posts for the sticky sidebar, newest first, this article excluded.
// Replaces the old end-of-article "Continue reading" list now that the
// sidebar carries this job instead.
$recentStmt = db()->prepare(
    "SELECT slug, title, hero_image, published_at FROM posts
      WHERE status = 'published' AND id <> ? AND (published_at IS NULL OR published_at <= NOW())
      ORDER BY published_at DESC LIMIT 5"
);
$recentStmt->execute([$post['id']]);
$recentPosts = $recentStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<?php require __DIR__ . '/../includes/gtag.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($metaTitle) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<?php if ($post['meta_keywords']): ?>
<meta name="keywords" content="<?= e($post['meta_keywords']) ?>">
<?php endif; ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if ($post['noindex'] || $isPreview): ?>
<meta name="robots" content="noindex, nofollow">
<?php else: ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<?php endif; ?>
<?php if ($post['author_name']): ?>
<meta name="author" content="<?= e($post['author_name']) ?>">
<?php endif; ?>
<meta property="og:type" content="article">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Sky Mentors Academy">
<meta property="og:title" content="<?= e($metaTitle) ?>">
<meta property="og:description" content="<?= e($metaDesc) ?>">
<meta property="og:url" content="<?= e($postUrl) ?>">
<meta property="og:image" content="<?= e($shareImage) ?>">
<meta property="article:published_time" content="<?= e(date('Y-m-d', strtotime((string) $published))) ?>">
<?php if ($post['category_name']): ?>
<meta property="article:section" content="<?= e($post['category_name']) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= asset('img/fevi-270x270.jpg') ?>" sizes="any">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "headline": <?= json_ld_escape($post['title']) ?>,
      "description": <?= json_ld_escape($metaDesc) ?>,
      "image": <?= json_ld_escape($shareImage) ?>,
      "datePublished": <?= json_ld_escape(date('Y-m-d', strtotime((string) $published))) ?>,
      "dateModified": <?= json_ld_escape(date('Y-m-d', strtotime((string) ($post['updated_at'] ?: $published)))) ?>,
      <?php if ($post['author_name']): ?>
      "author": {
        "@type": "Person",
        "name": <?= json_ld_escape($post['author_name']) ?>,
        "url": <?= json_ld_escape(site_url('/author/' . $post['author_slug'] . '/')) ?>,
        <?php if ($post['author_role']): ?>
        "jobTitle": <?= json_ld_escape($post['author_role']) ?>,
        <?php endif; ?>
        "worksFor": {
          "@type": "EducationalOrganization",
          "name": "Sky Mentors Academy"
        }
      },
      <?php endif; ?>
      "publisher": {
        "@type": "EducationalOrganization",
        "name": "Sky Mentors Academy",
        "logo": {
          "@type": "ImageObject",
          "url": <?= json_ld_escape(site_url('/assets/img/Sky-Mentors-Academy-Logo.png')) ?>
        }
      },
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": <?= json_ld_escape($postUrl) ?>
      },
      <?php if ($post['category_name']): ?>
      "articleSection": <?= json_ld_escape($post['category_name']) ?>,
      <?php endif; ?>
      <?php if ($post['meta_keywords']): ?>
      "keywords": <?= json_ld_escape($post['meta_keywords']) ?>,
      <?php endif; ?>
      "wordCount": <?= (int) $wordCount ?>
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": <?= json_ld_escape(site_url('/')) ?> },
        { "@type": "ListItem", "position": 2, "name": "Blog", "item": <?= json_ld_escape(site_url('/blog/')) ?> },
        { "@type": "ListItem", "position": 3, "name": <?= json_ld_escape($post['title']) ?>, "item": <?= json_ld_escape($postUrl) ?> }
      ]
    }
  ]
}
</script>
<?php
  // A schema pasted from an online generator (FAQ, HowTo, Product, etc.),
  // validated and re-encoded to clean JSON when the post was saved. Printed
  // as its own <script> block, alongside the schema built above, never
  // merged into it: the two are independent and either can be wrong without
  // taking the other down.
  $customSchema = $post['custom_schema'] ?? null;
  $customSchemaValue = $customSchema ? json_decode((string) $customSchema, true) : null;
?>
<?php if ($customSchemaValue !== null): ?>
<script type="application/ld+json">
<?= json_ld_escape_value($customSchemaValue) ?>
</script>
<?php endif; ?>
</head>
<body>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main id="main">

<?php if ($isPreview): ?>
  <div class="container mt-3">
    <div class="alert alert-warning mb-0">
      <strong>Draft preview.</strong> This post is not published, so visitors and Google cannot see it.
      <a href="<?= url('/admin/post-edit.php?id=' . (int) $post['id']) ?>">Edit this post</a>
    </div>
  </div>
<?php endif; ?>

<section class="page-head page-head-post">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url('/') ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('/blog/') ?>">Blog</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($post['title']) ?></li>
      </ol>
    </nav>
    <h1><?= e($post['title']) ?></h1>
    <?php if ($post['excerpt']): ?>
      <p><?= e($post['excerpt']) ?></p>
    <?php endif; ?>
  </div>
</section>

<section class="section-pad has-sticky-aside">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">

        <?php if ($toc) { render_toc($toc, true); } ?>

        <?php if ($post['hero_image']): ?>
          <div class="article-hero-frame mb-4">
            <img src="<?= e(asset((string) $post['hero_image'])) ?>"
                 alt="<?= e((string) $post['hero_alt']) ?>"
                 fetchpriority="high" decoding="async">
          </div>
        <?php endif; ?>

        <div class="post-meta mb-4" style="border-top:0;padding-top:0">
          <time datetime="<?= e(date('Y-m-d', strtotime((string) $published))) ?>"><?= e(fmt_date($published)) ?></time>
          <?php if ($post['read_minutes']): ?>
            <span aria-hidden="true">&middot;</span>
            <span><?= (int) $post['read_minutes'] ?> min read</span>
          <?php endif; ?>
          <?php if ($post['author_name']): ?>
            <span aria-hidden="true">&middot;</span>
            <span> Written By:-<a href="<?= url('/author/' . e((string) $post['author_slug']) . '/') ?>" rel="author" class="author-link"><?= e($post['author_name']) ?></a></span>
          <?php endif; ?>
        </div>

        <div class="article-body">
          <?= $post['body'] /* sanitised on save in admin/inc/sanitize.php */ ?>
        </div>

        <?php if ($post['author_name'] && $post['author_bio']): ?>
          <div class="author-box">
            <?php if ($post['author_photo']): ?>
              <img src="<?= e(asset((string) $post['author_photo'])) ?>" alt="<?= e($post['author_name']) ?>"
                   width="96" height="96" loading="lazy" decoding="async">
            <?php endif; ?>
            <div>
              <h3><a href="<?= url('/author/' . e((string) $post['author_slug']) . '/') ?>" rel="author" class="author-link"><?= e($post['author_name']) ?></a></h3>
              <?php if ($post['author_role']): ?>
                <div class="author-role"><?= e($post['author_role']) ?></div>
              <?php endif; ?>
              <p><?= e($post['author_bio']) ?></p>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <aside class="col-lg-4">
        <div class="article-aside">
          <?php if ($toc) { render_toc($toc, false); } ?>

          <div class="cta-band p-4" style="border-radius:14px">
            <h2 style="font-size:1.3rem" class="mb-2">Talk to a mentor</h2>
            <p class="mb-3">Get batch dates, fee structure and a free counselling session.</p>
            <a href="<?= url('/contact-us/') ?>" class="btn btn-brand w-100">Request a callback</a>
          </div>

          <?php if ($recentPosts): ?>
            <div class="aside-card">
              <h3>Recent posts</h3>
              <ul class="aside-list">
                <?php foreach ($recentPosts as $rp): ?>
                  <li>
                    <a href="<?= url('/blog/' . e($rp['slug']) . '/') ?>"><?= e($rp['title']) ?></a>
                    <?php if ($rp['published_at']): ?>
                      <div style="font-weight:400;font-size:.8rem;color:#5b6478;margin-top:.2rem">
                        <?= e(fmt_date($rp['published_at'])) ?>
                      </div>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>
      </aside>
    </div>
  </div>
</section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

<?php
/**
 * One-time migration: hand-built blog post files -> the posts table.
 *
 * Reads each /blog/<slug>/index.php, pulls out the SEO metadata and the
 * article body, and inserts a matching row. Existing slugs are skipped, so
 * running this twice is harmless.
 *
 * Run from the command line:
 *     php sql/migrate-posts.php
 *
 * Add --dry to see what would happen without writing anything.
 */

require_once __DIR__ . '/../includes/db.php';

$dryRun = in_array('--dry', $argv ?? [], true);

/** Pull the first capture group out of a pattern, or return a default. */
function grab(string $pattern, string $subject, string $default = ''): string
{
    return preg_match($pattern, $subject, $m) ? html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8') : $default;
}

$pdo = db();

// Look up the seeded authors and categories by slug.
$authorIds = [];
$authorRows = $pdo->query('SELECT id, slug, name FROM authors')->fetchAll();
foreach ($authorRows as $row) {
    $authorIds[$row['slug']] = (int) $row['id'];
    $authorIds[$row['name']] = (int) $row['id'];
}

/**
 * Match a by-line to an author record.
 *
 * The pages say "Siddharth Sharma" while the database holds the fuller
 * "Senior Commander Siddharth Sharma", so an exact match is not enough:
 * fall back to checking whether one name contains the other.
 */
function match_author(string $needle, array $map, array $rows): ?int
{
    if ($needle === '') {
        return null;
    }
    if (isset($map[$needle])) {
        return $map[$needle];
    }
    $needleLower = strtolower($needle);
    foreach ($rows as $row) {
        $nameLower = strtolower($row['name']);
        if (str_contains($nameLower, $needleLower) || str_contains($needleLower, $nameLower)) {
            return (int) $row['id'];
        }
    }
    return null;
}

$categoryIds = [];
foreach ($pdo->query('SELECT id, slug, name FROM categories') as $row) {
    $categoryIds[strtolower($row['name'])] = (int) $row['id'];
}

$blogDir = dirname(__DIR__) . '/blog';
$dirs = glob($blogDir . '/*', GLOB_ONLYDIR) ?: [];

$done = 0;
$skipped = 0;

foreach ($dirs as $dir) {
    $slug = basename($dir);
    $file = $dir . '/index.php';

    if (!is_file($file)) {
        continue;
    }

    $html = (string) file_get_contents($file);

    // ---- already migrated? -------------------------------------------------
    $check = $pdo->prepare('SELECT id FROM posts WHERE slug = ?');
    $check->execute([$slug]);
    if ($check->fetch()) {
        echo "SKIP   {$slug} (already in the database)\n";
        $skipped++;
        continue;
    }

    // ---- SEO metadata ------------------------------------------------------
    $fullTitle = grab('/<title>(.*?)<\/title>/s', $html);
    // strip the " | Sky Mentors Academy" suffix for the post title
    $title = trim((string) preg_replace('/\s*\|\s*Sky Mentors Academy\s*$/', '', $fullTitle));

    // og:title is the cleanest source when present
    $ogTitle = grab('/<meta property="og:title" content="(.*?)"/s', $html);
    if ($ogTitle !== '') {
        $title = $ogTitle;
    }

    $metaDesc     = grab('/<meta name="description" content="(.*?)"/s', $html);
    $metaKeywords = grab('/<meta name="keywords" content="(.*?)"/s', $html);
    $canonical    = grab('/<link rel="canonical" href="(.*?)"/s', $html);
    $ogImageFull  = grab('/<meta property="og:image" content="(.*?)"/s', $html);
    $authorName   = grab('/<meta name="author" content="(.*?)"/s', $html);
    $section      = grab('/<meta property="article:section" content="(.*?)"/s', $html);
    $published    = grab('/<meta property="article:published_time" content="(.*?)"/s', $html);

    // og:image is absolute on the live site; store the path relative to /assets
    $ogImage = '';
    if ($ogImageFull !== '' && preg_match('#/assets/(.+)$#', $ogImageFull, $m)) {
        $ogImage = $m[1];
    }

    // ---- hero image --------------------------------------------------------
    $heroImage = grab("/<div class=\"media-frame[^\"]*\"[^>]*>\s*<img src=\"<\?= asset\('([^']+)'\) \?>\"/s", $html);
    $heroAlt   = grab("/<div class=\"media-frame[^\"]*\"[^>]*>\s*<img src=\"<\?= asset\('[^']+'\) \?>\" alt=\"(.*?)\"/s", $html);

    // ---- reading time and body --------------------------------------------
    $readMins = (int) grab('/<span>(\d+) min read<\/span>/', $html, '0');

    // The article body sits in <div class="article-body"> ... up to the author box.
    $body = '';
    if (preg_match('/<div class="article-body">(.*?)<div class="author-box">/s', $html, $m)) {
        $body = $m[1];
    } elseif (preg_match('/<div class="article-body">(.*?)<\/div>\s*<\/div>\s*<\/div>/s', $html, $m)) {
        $body = $m[1];
    }

    // Close the stray wrapper the first pattern leaves behind, then tidy.
    $body = preg_replace('/\s*<\/div>\s*$/', '', trim($body)) ?? $body;

    // Convert the PHP asset() calls into plain paths, since the body is stored
    // as HTML and rendered as-is.
    $body = preg_replace_callback(
        "/<\?=\s*asset\('([^']+)'\)\s*\?>/",
        static fn($m) => '/assets/' . $m[1],
        (string) $body
    ) ?? '';
    $body = preg_replace_callback(
        "/<\?=\s*url\('([^']+)'\)\s*\?>/",
        static fn($m) => $m[1],
        $body
    ) ?? '';

    // Anything else dynamic would not survive as static HTML, so flag it.
    if (str_contains($body, '<?')) {
        echo "WARN   {$slug}: body still contains PHP, check it after migrating\n";
    }

    // ---- excerpt -----------------------------------------------------------
    // The blog listing card summary is the best excerpt we have.
    $excerpt = $metaDesc;

    // ---- relations ---------------------------------------------------------
    $authorId   = match_author($authorName, $authorIds, $authorRows);
    $categoryId = $categoryIds[strtolower($section)] ?? null;

    if ($section !== '' && $categoryId === null) {
        // create any category the pages reference but the seed missed
        $pdo->prepare('INSERT IGNORE INTO categories (slug, name) VALUES (?, ?)')
            ->execute([slugify($section), $section]);
        $categoryId = (int) $pdo->lastInsertId() ?: null;
        if ($categoryId) {
            $categoryIds[strtolower($section)] = $categoryId;
        }
    }

    $publishedAt = $published !== '' ? date('Y-m-d H:i:s', (int) strtotime($published)) : date('Y-m-d H:i:s');

    echo ($dryRun ? 'DRY    ' : 'IMPORT ') . $slug
        . "\n         title: " . mb_strimwidth($title, 0, 70, '...')
        . "\n         body:  " . strlen($body) . " bytes, {$readMins} min read"
        . "\n         author: " . ($authorName ?: 'none') . ' | category: ' . ($section ?: 'none')
        . "\n";

    if ($title === '' || $body === '') {
        echo "ERROR  {$slug}: could not extract " . ($title === '' ? 'title' : 'body') . ", skipping\n";
        $skipped++;
        continue;
    }

    if ($dryRun) {
        $done++;
        continue;
    }

    $pdo->prepare(
        'INSERT INTO posts
            (slug, title, excerpt, body, hero_image, hero_alt, author_id, category_id,
             meta_title, meta_description, meta_keywords, canonical_url, og_image,
             read_minutes, status, published_at)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
    )->execute([
        $slug,
        $title,
        $excerpt ?: null,
        $body,
        $heroImage ?: null,
        $heroAlt ?: null,
        $authorId,
        $categoryId,
        // keep the exact original <title> so search results do not shift
        $fullTitle !== '' ? preg_replace('/\s*\|\s*Sky Mentors Academy\s*$/', '', $fullTitle) : null,
        $metaDesc ?: null,
        $metaKeywords ?: null,
        $canonical ?: null,
        $ogImage ?: null,
        $readMins ?: null,
        'published',
        $publishedAt,
    ]);

    $done++;
}

echo "\n" . ($dryRun ? 'Dry run complete. ' : 'Migration complete. ')
    . "{$done} post(s) processed, {$skipped} skipped.\n";

if (!$dryRun && $done > 0) {
    echo "Check them at /admin/posts.php, then compare a few live URLs before removing the old folders.\n";
}

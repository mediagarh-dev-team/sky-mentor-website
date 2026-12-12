<?php
/**
 * Generates sql/posts-seed.sql from the local database.
 *
 * This lets the six migrated articles be imported through phpMyAdmin on hosts
 * with no terminal access, instead of running migrate-posts.php there.
 *
 *     php sql/export-posts.php
 */

require_once __DIR__ . '/../includes/db.php';

$pdo = db();
$out = [];

$out[] = '-- ---------------------------------------------------------------------------';
$out[] = '-- Sky Mentors Academy - blog content seed';
$out[] = '--';
$out[] = '-- Import AFTER schema.sql. Contains the authors, categories and blog posts';
$out[] = '-- migrated from the original hand-built pages, with their SEO metadata.';
$out[] = '--';
$out[] = '-- Safe to re-import: existing rows are left untouched.';
$out[] = '-- ---------------------------------------------------------------------------';
$out[] = '';
$out[] = 'SET NAMES utf8mb4;';
$out[] = '';

/** Quote a value for SQL, or NULL. */
$q = static function ($v) use ($pdo): string {
    return $v === null || $v === '' ? 'NULL' : $pdo->quote((string) $v);
};

// --- authors ---------------------------------------------------------------
$out[] = '-- Authors';
foreach ($pdo->query('SELECT * FROM authors ORDER BY id') as $a) {
    $out[] = sprintf(
        'INSERT IGNORE INTO authors (slug, name, role_title, bio, photo) VALUES (%s, %s, %s, %s, %s);',
        $q($a['slug']), $q($a['name']), $q($a['role_title']), $q($a['bio']), $q($a['photo'])
    );
}
$out[] = '';

// --- categories ------------------------------------------------------------
$out[] = '-- Categories';
foreach ($pdo->query('SELECT * FROM categories ORDER BY id') as $c) {
    $out[] = sprintf(
        'INSERT IGNORE INTO categories (slug, name) VALUES (%s, %s);',
        $q($c['slug']), $q($c['name'])
    );
}
$out[] = '';

// --- posts -----------------------------------------------------------------
// Author and category are resolved by slug inside the statement, so the seed
// does not depend on auto-increment ids matching between servers.
$out[] = '-- Blog posts';
$posts = $pdo->query(
    'SELECT p.*, a.slug AS author_slug, c.slug AS category_slug
       FROM posts p
       LEFT JOIN authors a ON a.id = p.author_id
       LEFT JOIN categories c ON c.id = p.category_id
      ORDER BY p.id'
)->fetchAll();

foreach ($posts as $p) {
    $authorLookup = $p['author_slug']
        ? '(SELECT id FROM authors WHERE slug = ' . $q($p['author_slug']) . ')'
        : 'NULL';
    $categoryLookup = $p['category_slug']
        ? '(SELECT id FROM categories WHERE slug = ' . $q($p['category_slug']) . ')'
        : 'NULL';

    $out[] = sprintf(
        "INSERT IGNORE INTO posts\n"
        . "  (slug, title, excerpt, body, hero_image, hero_alt, author_id, category_id,\n"
        . "   meta_title, meta_description, meta_keywords, canonical_url, og_image,\n"
        . "   noindex, read_minutes, is_featured, status, published_at)\n"
        . "VALUES\n  (%s, %s, %s, %s, %s, %s, %s, %s,\n   %s, %s, %s, %s, %s,\n   %d, %s, %d, %s, %s);",
        $q($p['slug']), $q($p['title']), $q($p['excerpt']), $q($p['body']),
        $q($p['hero_image']), $q($p['hero_alt']), $authorLookup, $categoryLookup,
        $q($p['meta_title']), $q($p['meta_description']), $q($p['meta_keywords']),
        $q($p['canonical_url']), $q($p['og_image']),
        (int) $p['noindex'], $q($p['read_minutes']), (int) $p['is_featured'],
        $q($p['status']), $q($p['published_at'])
    );
    $out[] = '';
}

$file = __DIR__ . '/posts-seed.sql';
file_put_contents($file, implode("\n", $out) . "\n");

printf("Wrote %s (%d posts, %s)\n", basename($file), count($posts), number_format(filesize($file)) . ' bytes');

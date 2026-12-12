<?php
/**
 * XML sitemap.
 *
 * Static marketing pages are listed explicitly; blog posts and author pages
 * come from the database, so publishing an article in the admin panel puts it
 * in the sitemap automatically with no manual step.
 *
 * .htaccess maps /sitemap.xml to this file.
 */

require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/xml; charset=utf-8');

/** Static pages and their crawl priority. */
$static = [
    '/'                                              => ['weekly',  '1.0'],
    '/about-us/'                                     => ['monthly', '0.8'],
    '/courses-we-offer/'                             => ['monthly', '0.9'],
    '/sma-edge/'                                     => ['monthly', '0.7'],
    '/career-as-a-pilot/'                            => ['monthly', '0.7'],
    '/gallery/'                                      => ['monthly', '0.6'],
    '/faqs/'                                         => ['monthly', '0.7'],
    '/contact-us/'                                   => ['monthly', '0.8'],
    '/blog/'                                         => ['weekly',  '0.9'],
    '/experience-a-live-dgca-ground-school-session/' => ['monthly', '0.8'],
    '/pilot-training-institute-jaipur/'              => ['monthly', '0.8'],
    '/dgca-ground-classes-jaipur/'                   => ['monthly', '0.8'],
    '/commercial-pilot-training-jaipur/'             => ['monthly', '0.8'],
    '/cadet-pilot-program-jaipur/'                   => ['monthly', '0.8'],
    '/commercial-pilot-training-india/'              => ['monthly', '0.9'],
    '/cadet-pilot-preparation-india/'                => ['monthly', '0.8'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($static as $path => [$freq, $priority]): ?>
  <url>
    <loc><?= e(site_url($path)) ?></loc>
    <changefreq><?= $freq ?></changefreq>
    <priority><?= $priority ?></priority>
  </url>
<?php endforeach; ?>
<?php
// Published posts only, and never anything marked noindex.
$posts = db()->query(
    "SELECT slug, published_at, updated_at
       FROM posts
      WHERE status = 'published'
        AND noindex = 0
        AND (published_at IS NULL OR published_at <= NOW())
      ORDER BY published_at DESC"
)->fetchAll();

foreach ($posts as $post):
    $modified = $post['updated_at'] ?: $post['published_at'];
?>
  <url>
    <loc><?= e(site_url('/blog/' . $post['slug'] . '/')) ?></loc>
    <?php if ($modified): ?>
    <lastmod><?= e(date('Y-m-d', strtotime((string) $modified))) ?></lastmod>
    <?php endif; ?>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
  </url>
<?php endforeach; ?>
<?php
// Author pages, but only for authors who actually have published articles.
$authors = db()->query(
    "SELECT DISTINCT a.slug
       FROM authors a
       JOIN posts p ON p.author_id = a.id AND p.status = 'published' AND p.noindex = 0
      ORDER BY a.slug"
)->fetchAll();

foreach ($authors as $author):
?>
  <url>
    <loc><?= e(site_url('/author/' . $author['slug'] . '/')) ?></loc>
    <changefreq>monthly</changefreq>
    <priority>0.5</priority>
  </url>
<?php endforeach; ?>
</urlset>

<?php
/**
 * Blog listing. Driven by the posts table so anything published in the admin
 * panel appears here automatically.
 */
require __DIR__ . '/../includes/db.php';

$rows = db()->query(
    "SELECT p.*, c.name AS category_name
       FROM posts p
       LEFT JOIN categories c ON c.id = p.category_id
      WHERE p.status = 'published'
        AND (p.published_at IS NULL OR p.published_at <= NOW())
      ORDER BY p.published_at DESC"
)->fetchAll();

// The featured post headlines the page; the rest fill the grid below it.
$featured = null;
foreach ($rows as $i => $row) {
    if ($row['is_featured']) {
        $featured = $row;
        unset($rows[$i]);
        break;
    }
}
// Nothing explicitly featured: lead with the newest article.
if (!$featured && $rows) {
    $featured = array_shift($rows);
}
$posts = array_values($rows);
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<?php require __DIR__ . '/../includes/gtag.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pilot Training Blog | DGCA, CPL & Aviation Career Guides | Sky Mentors Academy</title>
<meta name="description" content="Practical guides on becoming a pilot in India: the DGCA process, ground school subjects, training costs, medicals, cadet selection and aviation career prospects.">
<link rel="canonical" href="https://skymentorsacademy.com/blog/">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Sky Mentors Academy">
<meta property="og:title" content="Pilot Training Blog | DGCA, CPL & Aviation Career Guides | Sky Mentors Academy">
<meta property="og:description" content="Practical guides on becoming a pilot in India: the DGCA process, ground school subjects, training costs, medicals, cadet selection and aviation career prospects.">
<meta property="og:url" content="https://skymentorsacademy.com/blog/">
<meta property="og:image" content="https://skymentorsacademy.com/assets/img/7915.webp">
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
  "@type": "Blog",
  "name": "Sky Mentors Academy Blog",
  "description": "Guides on DGCA exams, CPL training, medicals, cadet pilot selection and aviation careers in India.",
  "url": "https://skymentorsacademy.com/blog/",
  "publisher": {
    "@type": "EducationalOrganization",
    "name": "Sky Mentors Academy",
    "url": "https://skymentorsacademy.com/"
  },
  "blogPost": [
<?php foreach (array_filter(array_merge([$featured], $posts)) as $i => $bp): ?>
    <?= $i > 0 ? ',' : '' ?>{
      "@type": "BlogPosting",
      "headline": <?= json_ld_escape($bp['title']) ?>,
      "description": <?= json_ld_escape((string) $bp['excerpt']) ?>,
      "datePublished": <?= json_ld_escape(date('Y-m-d', strtotime((string) $bp['published_at']))) ?>,
      "url": <?= json_ld_escape(site_url('/blog/' . $bp['slug'] . '/')) ?>,
      "image": <?= json_ld_escape(site_url('/assets/' . ltrim((string) ($bp['hero_image'] ?: 'img/2254.jpg'), '/'))) ?>,
      "author": {
        "@type": "Organization",
        "name": "Sky Mentors Academy"
      }
    }
<?php endforeach; ?>
  ]
}
</script>
</head>
<body>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main id="main">

<section class="page-head page-head-post">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url('/') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Blog</li>
      </ol>
    </nav>
    <h1>Pilot training guides</h1>
    <p>Straight answers on the DGCA process, costs, medicals and airline selection, written by the mentors who teach it.</p>
  </div>
</section>


<!-- featured -->
<?php if ($featured): ?>
<section class="section-pad pb-0">
  <div class="container">
    <article class="post-feature">
      <div class="post-feature-media">
        <img src="<?= e(asset((string) ($featured['hero_image'] ?: 'img/2254.jpg'))) ?>"
             alt="<?= e((string) $featured['hero_alt']) ?>"
             width="1600" height="900" fetchpriority="high" decoding="async">
      </div>
      <div class="post-feature-body">
        <span class="post-feature-badge">Featured</span>
        <?php if ($featured['category_name']): ?>
          <span class="post-cat" style="color:var(--orange-soft)"><?= e($featured['category_name']) ?></span>
        <?php endif; ?>
        <h2><a class="stretched-link" href="<?= url('/blog/' . e($featured['slug']) . '/') ?>"><?= e($featured['title']) ?></a></h2>
        <?php if ($featured['excerpt']): ?>
          <p><?= e($featured['excerpt']) ?></p>
        <?php endif; ?>
        <div class="post-meta">
          <time datetime="<?= e(date('Y-m-d', strtotime((string) $featured['published_at']))) ?>"><?= e(fmt_date($featured['published_at'])) ?></time>
          <?php if ($featured['read_minutes']): ?>
            <span aria-hidden="true">&middot;</span>
            <span><?= (int) $featured['read_minutes'] ?> min read</span>
          <?php endif; ?>
        </div>
        <span class="post-feature-cta" aria-hidden="true">Read article &rarr;</span>
      </div>
    </article>
  </div>
</section>
<?php endif; ?>

<!-- grid -->
<section class="section-pad">
  <div class="bg-el bg-plane-b" aria-hidden="true">
    <img src="<?= asset('img/Plane-1.png') ?>" alt="" width="220" height="147" loading="lazy" decoding="async">
  </div>
  <div class="container position-relative" style="z-index:1">
    <h2 class="mb-4" style="font-size:clamp(1.6rem,3vw,2.1rem)">Latest articles</h2>

    <?php if (!$posts): ?>
      <p class="lede">New guides are on the way. Check back shortly.</p>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($posts as $p): ?>
          <div class="col-md-6 col-lg-4">
            <article class="post-card">
              <a href="<?= url('/blog/' . e($p['slug']) . '/') ?>" class="post-thumb" aria-hidden="true" tabindex="-1">
                <img src="<?= e(asset((string) ($p['hero_image'] ?: 'img/7915.jpg'))) ?>"
                     alt="<?= e((string) $p['hero_alt']) ?>"
                     width="1920" height="800" loading="lazy" decoding="async">
              </a>
              <div class="post-body">
                <?php if ($p['category_name']): ?>
                  <span class="post-cat"><?= e($p['category_name']) ?></span>
                <?php endif; ?>
                <h3><a href="<?= url('/blog/' . e($p['slug']) . '/') ?>"><?= e($p['title']) ?></a></h3>
                <?php if ($p['excerpt']): ?>
                  <p><?= e($p['excerpt']) ?></p>
                <?php endif; ?>
                <div class="post-meta">
                  <time datetime="<?= e(date('Y-m-d', strtotime((string) $p['published_at']))) ?>"><?= e(fmt_date($p['published_at'])) ?></time>
                  <?php if ($p['read_minutes']): ?>
                    <span aria-hidden="true">&middot;</span>
                    <span><?= (int) $p['read_minutes'] ?> min read</span>
                  <?php endif; ?>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section-pad cta-band">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <h2 style="font-size:clamp(1.7rem,3vw,2.3rem)" class="mb-2">Still have questions about the path?</h2>
        <p class="mb-0" style="max-width:60ch">Sit in on a live DGCA ground school session, or talk
        to a mentor about eligibility, cost and timelines.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="<?= url('/experience-a-live-dgca-ground-school-session/') ?>" class="btn btn-brand btn-lg">Book a live session</a>
      </div>
    </div>
  </div>
</section>


</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

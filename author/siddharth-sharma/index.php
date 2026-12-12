<?php
/**
 * Author page. The article list is pulled from the database so it stays in
 * step with whatever is published in the admin panel.
 */
require __DIR__ . '/../../includes/db.php';

$authorSlug = 'siddharth-sharma';

$stmt = db()->prepare(
    "SELECT p.*, c.name AS category_name
       FROM posts p
       JOIN authors a ON a.id = p.author_id
       LEFT JOIN categories c ON c.id = p.category_id
      WHERE a.slug = ?
        AND p.status = 'published'
        AND (p.published_at IS NULL OR p.published_at <= NOW())
      ORDER BY p.published_at DESC"
);
$stmt->execute([$authorSlug]);
$authorPosts = $stmt->fetchAll();
?><!DOCTYPE html>
<html lang="en-IN">
<head>
<?php require __DIR__ . '/../../includes/gtag.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Senior Commander Siddharth Sharma | Chief Mentor | Sky Mentors Academy</title>
<meta name="description" content="Senior Commander Siddharth Sharma is Chief Mentor at Sky Mentors Academy, with over 21 years in aviation and nearly 9,000 cockpit hours on Boeing 777 and 737 aircraft.">
<link rel="canonical" href="https://skymentorsacademy.com/author/siddharth-sharma/">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="profile">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Sky Mentors Academy">
<meta property="og:title" content="Senior Commander Siddharth Sharma | Chief Mentor">
<meta property="og:description" content="Over 21 years in aviation and nearly 9,000 cockpit hours across three Indian airlines.">
<meta property="og:url" content="https://skymentorsacademy.com/author/siddharth-sharma/">
<meta property="og:image" content="https://skymentorsacademy.com/assets/img/mentor-siddharth.png">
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
      "@type": "ProfilePage",
      "@id": "https://skymentorsacademy.com/author/siddharth-sharma/",
      "url": "https://skymentorsacademy.com/author/siddharth-sharma/",
      "name": "Senior Commander Siddharth Sharma",
      "mainEntity": {
        "@id": "https://skymentorsacademy.com/#chief-mentor"
      }
    },
    {
      "@type": "Person",
      "@id": "https://skymentorsacademy.com/#chief-mentor",
      "name": "Siddharth Sharma",
      "jobTitle": "Chief Mentor, Senior Commander",
      "description": "Senior Commander with over 21 years of aviation experience and nearly 9,000 cockpit hours across three Indian airlines, operating Boeing 777 and Boeing 737 aircraft on domestic and international routes.",
      "image": "https://skymentorsacademy.com/assets/img/mentor-siddharth.png",
      "url": "https://skymentorsacademy.com/author/siddharth-sharma/",
      "knowsAbout": [
        "DGCA ground school",
        "Commercial pilot licence training",
        "Airline cadet selection",
        "Boeing 737",
        "Boeing 777",
        "Crew resource management",
        "Type rating"
      ],
      "worksFor": {
        "@type": "EducationalOrganization",
        "name": "Sky Mentors Academy",
        "url": "https://skymentorsacademy.com/"
      },
      "alumniOf": {
        "@type": "Organization",
        "name": "Indian commercial aviation"
      }
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://skymentorsacademy.com/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Blog",
          "item": "https://skymentorsacademy.com/blog/"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Senior Commander Siddharth Sharma",
          "item": "https://skymentorsacademy.com/author/siddharth-sharma/"
        }
      ]
    }
  ]
}
</script>
</head>
<body>
<?php require __DIR__ . '/../../includes/header.php'; ?>

<main id="main">

<section class="page-head">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url('/') ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= url('/blog/') ?>">Blog</a></li>
        <li class="breadcrumb-item active" aria-current="page">Siddharth Sharma</li>
      </ol>
    </nav>
    <h1>Senior Commander Siddharth Sharma</h1>
    <p>Chief Mentor at Sky Mentors Academy. Over 21 years in aviation, nearly 9,000 cockpit hours,
    and the person who sets what gets taught here.</p>
  </div>
</section>

<section class="section-pad">
  <div class="bg-el bg-plane-a" aria-hidden="true">
    <img src="<?= asset('img/Plane-1.png') ?>" alt="" width="300" height="200" loading="lazy" decoding="async">
  </div>
  <div class="container position-relative" style="z-index:1">
    <div class="row g-5">
      <div class="col-lg-4">
        <div class="mentor-photo mb-4">
          <img src="<?= asset('img/mentor-siddharth.png') ?>"
               alt="Senior Commander Siddharth Sharma in airline uniform"
               width="520" height="690" fetchpriority="high" decoding="async">
        </div>
        <div class="aside-card">
          <h3>At a glance</h3>
          <ul class="session-facts mb-0">
            <li><span>Experience</span><span>21+ years</span></li>
            <li><span>Cockpit hours</span><span>~9,000</span></li>
            <li><span>Airlines flown for</span><span>3 Indian carriers</span></li>
            <li><span>Aircraft</span><span>B777, B737</span></li>
            <li><span>Role</span><span>Chief Mentor</span></li>
          </ul>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="article-body">
          <p class="article-lead">Captain Siddharth Sharma navigated the entire pilot journey
          himself, from the initial hiccups of CPL exams to clearing his ATPL in one go. He realised
          early that theoretical knowledge alone is not enough to survive a professional cockpit.</p>

          <h2 id="experience">Flying experience</h2>
          <p>With over 21 years in aviation and nearly 9,000 flying hours, Captain Sharma brings a
          depth of experience that cannot be downloaded. He has operated both wide-body Boeing 777
          and narrow-body Boeing 737 aircraft across continents for three leading airlines of India,
          which gives him a global perspective on cockpit maturity.</p>

          <h2 id="mentorship">Approach to mentorship</h2>
          <p>His mentorship goes beyond textbooks and checklists. By focusing on the personality
          attributes and technical discipline he mastered to reach the rank of Senior Commander, he
          has built a legacy of mentorship spanning aviation aspirants, CPL holders, airline first
          officers and even other aviation ground schools.</p>
          <blockquote><p>The goal is simple: to share the wisdom of the journey and shape competent
          pilots who think, act and command like professionals from day one.</p></blockquote>

          <h2 id="teaching">What he sets at the academy</h2>
          <p>Every instructor at Sky Mentors is trained under his command through our Train the
          Trainer programme, which is how teaching stays consistent and airline-oriented no matter
          who takes your class. He also shapes the simulator progression, from basic aircraft
          handling through to jet-level procedures.</p>
          <p>You can <a href="<?= url('/experience-a-live-dgca-ground-school-session/') ?>">attend a
          live session</a> to see the teaching approach directly, or read more
          <a href="<?= url('/about-us/#mentors') ?>">about the mentors behind the academy</a>.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-pad bg-tint">
  <div class="container">
    <h2 class="mb-4" style="font-size:clamp(1.6rem,3vw,2.1rem)">Articles by Siddharth Sharma</h2>
    <div class="row g-4">
<?php foreach ($authorPosts as $p): ?>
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
  </div>
</section>

<section class="section-pad cta-band">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <h2 style="font-size:clamp(1.7rem,3vw,2.3rem)" class="mb-2">Learn directly from the flight deck</h2>
        <p class="mb-0" style="max-width:60ch">Sit in on a live DGCA ground school session and see
        how command experience changes the way a syllabus is taught.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="<?= url('/experience-a-live-dgca-ground-school-session/') ?>" class="btn btn-brand btn-lg">Book a live session</a>
      </div>
    </div>
  </div>
</section>

</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>

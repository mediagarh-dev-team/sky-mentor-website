<?php
/**
 * Author page. The article list is pulled from the database so it stays in
 * step with whatever is published in the admin panel.
 */
require __DIR__ . '/../../includes/db.php';

$authorSlug = 'chhavi-sharma';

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
<title>Major Chhavi Sharma | Founder &amp; Leadership Mentor | Sky Mentors Academy</title>
<meta name="description" content="Major Chhavi Sharma is the Founder of Sky Mentors Academy, with 12 years of distinguished service in the Indian Army and an alumna of the Officers Training Academy, Chennai.">
<link rel="canonical" href="https://skymentorsacademy.com/author/chhavi-sharma/">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="profile">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Sky Mentors Academy">
<meta property="og:title" content="Major Chhavi Sharma | Founder &amp; Leadership Mentor">
<meta property="og:description" content="12 years in the Indian Army, OTA Chennai alumna, leading command persona and leadership mentorship for cadets.">
<meta property="og:url" content="https://skymentorsacademy.com/author/chhavi-sharma/">
<meta property="og:image" content="https://skymentorsacademy.com/assets/img/mentor-chhavi.png">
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
      "@id": "https://skymentorsacademy.com/author/chhavi-sharma/",
      "url": "https://skymentorsacademy.com/author/chhavi-sharma/",
      "name": "Major Chhavi Sharma",
      "mainEntity": {
        "@id": "https://skymentorsacademy.com/#leadership-mentor"
      }
    },
    {
      "@type": "Person",
      "@id": "https://skymentorsacademy.com/#leadership-mentor",
      "name": "Chhavi Sharma",
      "jobTitle": "Founder and Leadership Mentor",
      "description": "Major Chhavi Sharma has 12 years of distinguished service in the Indian Army and is an alumna of the Officers Training Academy, Chennai. She founded Sky Mentors Academy and leads its command persona, leadership and CRM mentorship.",
      "image": "https://skymentorsacademy.com/assets/img/mentor-chhavi.png",
      "url": "https://skymentorsacademy.com/author/chhavi-sharma/",
      "knowsAbout": [
        "DGCA ground school",
        "Airline cadet selection",
        "Crew resource management",
        "Command presence and leadership",
        "Group discussion and interview preparation"
      ],
      "worksFor": {
        "@type": "EducationalOrganization",
        "name": "Sky Mentors Academy",
        "url": "https://skymentorsacademy.com/"
      },
      "alumniOf": {
        "@type": "Organization",
        "name": "Officers Training Academy, Chennai"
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
          "name": "Major Chhavi Sharma",
          "item": "https://skymentorsacademy.com/author/chhavi-sharma/"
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
        <li class="breadcrumb-item active" aria-current="page">Chhavi Sharma</li>
      </ol>
    </nav>
    <h1>Major Chhavi Sharma</h1>
    <p>Founder of Sky Mentors Academy and its Leadership Mentor. 12 years of distinguished service
    in the Indian Army, an alumna of the Officers Training Academy, Chennai, and the person who sets
    the leadership and CRM standard cadets train against here.</p>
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
          <img src="<?= asset('img/mentor-chhavi.png') ?>"
               alt="Major Chhavi Sharma, Founder of Sky Mentors Academy, in Indian Army uniform"
               width="520" height="690" fetchpriority="high" decoding="async">
        </div>
        <div class="aside-card">
          <h3>At a glance</h3>
          <ul class="session-facts mb-0">
            <li><span>Service</span><span>12 years, Indian Army</span></li>
            <li><span>Alma mater</span><span>OTA, Chennai</span></li>
            <li><span>Focus areas</span><span>CRM, interviews</span></li>
            <li><span>Role</span><span>Founder &amp; Leadership Mentor</span></li>
          </ul>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="article-body">
          <p class="article-lead">Major Chhavi Sharma founded Sky Mentors Academy after 12 years of distinguished service in
          the Indian Army. An alumna of the Officers Training Academy, Chennai,
          she has led teams through demanding environments where clarity of thought and decision-making
          under pressure were absolute requirements.</p>

          <h2 id="experience">Service and command experience</h2>
          <p>Her years in uniform built a foundation of elite discipline and operational grit that
          most ground schools simply cannot teach from a textbook. At the academy she translates that
          military precision into aviation, focusing on the non-technical competencies that separate a
          licence holder from an airline-ready pilot.</p>

          <h2 id="mentorship">Approach to mentorship</h2>
          <p>Her mentorship goes beyond textbooks and checklists. By drawing on the leadership and
          communication standards she held her own teams to, she has built a legacy of mentorship
          spanning aviation aspirants, CPL holders, airline first officers and even other aviation
          ground schools.</p>
          <blockquote><p>The goal is simple: to give every cadet the composure, confidence and command
          presence required to navigate high-pressure airline assessments.</p></blockquote>

          <h2 id="teaching">What she sets at the academy</h2>
          <p>Every instructor at Sky Mentors is trained under her command through our Train the
          Trainer programme, which is how teaching stays consistent and airline-oriented no matter
          who takes your class. She also runs the mock selection boards, CRM and human factors
          training, and group discussion and interview preparation that cadets go through before
          facing a real airline panel.</p>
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
    <h2 class="mb-4" style="font-size:clamp(1.6rem,3vw,2.1rem)">Articles by Major Chhavi Sharma</h2>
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
        <h2 style="font-size:clamp(1.7rem,3vw,2.3rem)" class="mb-2">Learn command presence from someone who has led under pressure</h2>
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

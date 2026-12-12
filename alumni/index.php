<?php
require __DIR__ . '/../includes/config.php';

// Hidden until the placeholder alumni below are replaced with real, consenting
// cadets. A temporary (302) redirect keeps the URL free to come back later.
// To publish the page again, delete these two lines and re-add /alumni/ to
// sitemap.php.
header('Location: ' . url('/#testimonials'), true, 302);
exit;
?><!DOCTYPE html>
<html lang="en-IN">
<head>
<?php require __DIR__ . '/../includes/gtag.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Alumni | Where Our Cadets Fly | Sky Mentors Academy</title>
<meta name="description" content="Cadets who trained at Sky Mentors Academy and where their aviation careers have taken them, from DGCA ground school to the flight deck.">
<link rel="canonical" href="https://skymentorsacademy.com/alumni/">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Sky Mentors Academy">
<meta property="og:title" content="Alumni | Sky Mentors Academy">
<meta property="og:description" content="Where our cadets are now, from ground school to the flight deck.">
<meta property="og:url" content="https://skymentorsacademy.com/alumni/">
<meta property="og:image" content="https://skymentorsacademy.com/assets/img/7841.jpg">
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
      "@type": "CollectionPage",
      "@id": "https://skymentorsacademy.com/alumni/",
      "url": "https://skymentorsacademy.com/alumni/",
      "name": "Alumni | Sky Mentors Academy",
      "description": "Cadets who trained at Sky Mentors Academy and where their aviation careers have taken them.",
      "isPartOf": {
        "@type": "WebSite",
        "url": "https://skymentorsacademy.com/"
      }
    },
    {
      "@type": "EducationalOrganization",
      "name": "Sky Mentors Academy",
      "url": "https://skymentorsacademy.com/",
      "logo": "https://skymentorsacademy.com/assets/img/Sky-Mentors-Academy-Logo.png"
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
          "name": "Alumni",
          "item": "https://skymentorsacademy.com/alumni/"
        }
      ]
    }
  ]
}
</script>
</head>
<body>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main id="main">

<section class="page-head">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= url('/') ?>">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Alumni</li>
      </ol>
    </nav>
    <h1>Where our cadets fly</h1>
    <p>Aspirants who trained with us, and where their aviation careers have taken them since.</p>
  </div>
</section>

<!-- TODO: every alumnus below is a PLACEHOLDER. Replace with real people who
     have given written consent to be named, and confirm each role before
     publishing. No airline logos or placement guarantees are used here. -->
<section class="section-pad">
  <div class="bg-el bg-plane-a" aria-hidden="true">
    <img src="<?= asset('img/Plane-1.png') ?>" alt="" width="300" height="200" loading="lazy" decoding="async">
  </div>
  <div class="container position-relative" style="z-index:1">
    <div class="row mb-5">
      <div class="col-lg-8">
        <h2 class="mb-3" style="font-size:clamp(1.7rem,3vw,2.2rem)">Our alumni community</h2>
        <p class="lede mb-0">Our alumni stay part of the academy long after they finish ground
        school. They return for mentorship sessions, share what airline assessments are really
        like, and guide the cadets coming up behind them.</p>
      </div>
    </div>

    <div class="alum-grid">
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">AM</span>
        </div>
        <div class="alum-body">
          <h3>Aarav Mehta</h3>
          <p class="alum-role">First Officer, narrow-body</p>
          <p class="alum-meta">DGCA Ground Training &middot; Batch of 2026</p>
        </div>
      </article>
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">IR</span>
        </div>
        <div class="alum-body">
          <h3>Ishaan Rathore</h3>
          <p class="alum-role">First Officer, regional turboprop</p>
          <p class="alum-meta">Cadet Pilot Program &middot; Batch of 2026</p>
        </div>
      </article>
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">NB</span>
        </div>
        <div class="alum-body">
          <h3>Nikhil Bhandari</h3>
          <p class="alum-role">CPL holder, building hours</p>
          <p class="alum-meta">DGCA Ground Training &middot; Batch of 2026</p>
        </div>
      </article>
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">RK</span>
        </div>
        <div class="alum-body">
          <h3>Rhea Kulkarni</h3>
          <p class="alum-role">First Officer, narrow-body</p>
          <p class="alum-meta">Cadet Pilot Program &middot; Batch of 2026</p>
        </div>
      </article>
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">KS</span>
        </div>
        <div class="alum-body">
          <h3>Kabir Sanghvi</h3>
          <p class="alum-role">Type rating, A320</p>
          <p class="alum-meta">Airline Prep &middot; Batch of 2026</p>
        </div>
      </article>
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">AD</span>
        </div>
        <div class="alum-body">
          <h3>Ananya Deshpande</h3>
          <p class="alum-role">CPL holder, airline assessment stage</p>
          <p class="alum-meta">DGCA Ground Training &middot; Batch of 2026</p>
        </div>
      </article>
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">VC</span>
        </div>
        <div class="alum-body">
          <h3>Vikram Chauhan</h3>
          <p class="alum-role">First Officer, narrow-body</p>
          <p class="alum-meta">Airline Prep &middot; Batch of 2026</p>
        </div>
      </article>
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">MI</span>
        </div>
        <div class="alum-body">
          <h3>Meera Iyer</h3>
          <p class="alum-role">Flight instructor, DGCA approved school</p>
          <p class="alum-meta">DGCA Ground Training &middot; Batch of 2026</p>
        </div>
      </article>
      <article class="alum-card">
        <div class="alum-photo">
          <span class="alum-initials">RM</span>
        </div>
        <div class="alum-body">
          <h3>Rohan Malhotra</h3>
          <p class="alum-role">Type rating, B737</p>
          <p class="alum-meta">Cadet Pilot Program &middot; Batch of 2026</p>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section-pad bg-tint">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <h2 class="mb-3" style="font-size:clamp(1.7rem,3vw,2.2rem)">Aircraft our alumni fly</h2>
        <p class="mb-4">From single-engine trainers through to narrow-body jets, our alumni
        operate across the types used in Indian commercial aviation and flight training.</p>
        <div class="fleet-chips">
        <span class="fleet-chip">Airbus A320</span>
        <span class="fleet-chip">Boeing 737</span>
        <span class="fleet-chip">ATR 72</span>
        <span class="fleet-chip">Cessna 172</span>
        <span class="fleet-chip">Diamond DA40</span>
        <span class="fleet-chip">Piper PA-34</span>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="media-frame ratio-4x3">
          <img src="<?= asset('img/sky-alum-aircraft-banner.jpg') ?>" alt="Pilots operating the flight deck during a training sortie"
               width="1920" height="800" loading="lazy" decoding="async">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-pad cta-band">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <h2 style="font-size:clamp(1.7rem,3vw,2.3rem)" class="mb-2">Start your own journey</h2>
        <p class="mb-0" style="max-width:60ch">Every alumnus started with the same first step. Sit
        in on a live DGCA ground school session and see how the training works.</p>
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

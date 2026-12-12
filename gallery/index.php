<?php require __DIR__ . '/../includes/config.php'; ?><!DOCTYPE html>
<html lang="en-IN">
<head>
<?php require __DIR__ . '/../includes/gtag.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gallery | Campus, Classes and Simulator | Sky Mentors Academy</title>
<meta name="description" content="Inside Sky Mentors Academy: DGCA ground school classes, integrated smart simulator sessions, mentorship and airline preparation in Jaipur.">
<link rel="canonical" href="https://skymentorsacademy.com/gallery/">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Sky Mentors Academy">
<meta property="og:title" content="Gallery | Sky Mentors Academy">
<meta property="og:description" content="Inside the academy: ground school, simulator sessions and mentorship.">
<meta property="og:url" content="https://skymentorsacademy.com/gallery/">
<meta property="og:image" content="https://skymentorsacademy.com/assets/img/2254.jpg">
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
      "@id": "https://skymentorsacademy.com/gallery/",
      "url": "https://skymentorsacademy.com/gallery/",
      "name": "Gallery | Sky Mentors Academy",
      "description": "Photographs from Sky Mentors Academy: ground school classes, simulator sessions, mentorship and airline preparation.",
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
          "name": "Gallery",
          "item": "https://skymentorsacademy.com/gallery/"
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
        <li class="breadcrumb-item active" aria-current="page">Gallery</li>
      </ol>
    </nav>
    <h1>Inside the academy</h1>
    <p>Ground school classes, simulator sessions, mentorship and airline preparation at our
    Tonk Road campus in Jaipur.</p>
  </div>
</section>

<!--
  Video tiles are still the placeholder clips: swap data-video/data-poster/data-caption
  for real walkthrough footage once it exists. Everything else below is now real campus
  photography from the Tonk Road site.
-->
<section class="section-pad">
  <div class="bg-el bg-plane-a" aria-hidden="true">
    <img src="<?= asset('img/Plane-1.png') ?>" alt="" width="300" height="200" loading="lazy" decoding="async">
  </div>
  <div class="container position-relative" style="z-index:1">

    <div class="gal-filters" role="group" aria-label="Filter gallery by category">
        <button class="gal-filter is-on" type="button" data-cat="All">All</button>
        <button class="gal-filter" type="button" data-cat="Campus">Campus</button>
        <button class="gal-filter" type="button" data-cat="Simulator">Simulator</button>
        <button class="gal-filter" type="button" data-cat="Mentorship">Mentorship</button>
    </div>

    <div class="gal-grid" id="galGrid">
        
          <figure class="gal-item gal-tall" data-cat="Campus">
            <img src="<?= asset('img/classroom_1.webp') ?>" alt="Sky Mentors Academy entrance, Tonk Road campus" width="765" height="1020" loading="lazy" decoding="async">
          </figure>

          <figure class="gal-item gal-tall" data-cat="Campus">
            <img src="<?= asset('img/classroom_2.webp') ?>" alt="Sky Mentors Academy entrance, Tonk Road campus" width="765" height="1020" loading="lazy" decoding="async">
          </figure>

          <figure class="gal-item gal-tall" data-cat="Campus">
            <img src="<?= asset('img/classroom_3.webp') ?>" alt="Sky Mentors Academy entrance, Tonk Road campus" width="765" height="1020" loading="lazy" decoding="async">
          </figure>

          <figure class="gal-item gal-tall" data-cat="Campus">
            <img src="<?= asset('img/classroom_4.webp') ?>" alt="Sky Mentors Academy entrance, Tonk Road campus" width="765" height="1020" loading="lazy" decoding="async">
          </figure>

          <figure class="gal-item gal-tall" data-cat="Campus">
            <img src="<?= asset('img/classroom_5.webp') ?>" alt="Sky Mentors Academy entrance, Tonk Road campus" width="765" height="1020" loading="lazy" decoding="async">
          </figure>


          <figure class="gal-item gal-tall" data-cat="Simulator">
            <img src="<?= asset('img/Simulatorroom_1.webp') ?>" alt="Integrated smart simulator rig at the academy" width="765" height="1020" loading="lazy" decoding="async">
          </figure>
        
        
        
        <figure class="gal-item gal-tall" data-cat="Campus">
          <img src="<?= asset('img/campus-entrance-door-branding.webp') ?>" alt="Sky Mentors Academy entrance, Tonk Road campus" width="765" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-tall" data-cat="Simulator">
          <img src="<?= asset('img/campus-flight-simulator-rig.webp') ?>" alt="Integrated smart simulator rig at the academy" width="765" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-tall" data-cat="Campus">
          <img src="<?= asset('img/campus-reception-desk.webp') ?>" alt="Sky Mentors Academy reception desk" width="765" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-wide" data-cat="Mentorship">
          <img src="<?= asset('img/campus-mentor-session-lounge.webp') ?>" alt="A mentorship conversation in the academy lounge" width="1360" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-tall" data-cat="Campus">
          <img src="<?= asset('img/campus-lounge-branding-wall.webp') ?>" alt="Student waiting lounge at Sky Mentors Academy" width="765" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-tall" data-cat="Campus">
          <img src="<?= asset('img/campus-model-aircraft-display.webp') ?>" alt="Model aircraft display shelf at the academy" width="873" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-tall" data-cat="Campus">
          <img src="<?= asset('img/campus-flight-planning-corridor.webp') ?>" alt="Flight planning corridor at Sky Mentors Academy" width="765" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-wide" data-cat="Campus">
          <img src="<?= asset('img/campus-reception-team.webp') ?>" alt="The team at Sky Mentors Academy reception" width="1360" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-tall" data-cat="Campus">
          <img src="<?= asset('img/campus-corridor-pilot-dream-wall.webp') ?>" alt="Corridor wall art at Sky Mentors Academy" width="765" height="1020" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item" data-cat="Mentorship">
          <img src="<?= asset('img/mentor-siddharth.png') ?>" alt="Senior Commander Siddharth Sharma, Chief Mentor" width="1200" height="800" loading="lazy" decoding="async">
        </figure>
        <figure class="gal-item gal-tall" data-cat="Campus">
          <img src="<?= asset('img/campus-lounge-wide.webp') ?>" alt="The academy lounge, viewed from the entrance" width="765" height="1020" loading="lazy" decoding="async">
        </figure>
    </div>
  </div>
</section>

<section class="section-pad cta-band">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <h2 style="font-size:clamp(1.7rem,3vw,2.3rem)" class="mb-2">See it for yourself</h2>
        <p class="mb-0" style="max-width:60ch">Photographs only tell you so much. Sit in on a live
        DGCA ground school session and see how the syllabus is actually taught.</p>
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

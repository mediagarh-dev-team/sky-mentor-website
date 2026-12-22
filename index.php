<?php

require __DIR__ . '/includes/db.php';



// The 3 newest published posts for the homepage blog teaser, strictly by

// date. "Featured" is deliberately ignored here: it only picks the headline

// post on /blog/, and must never push a newer article off the home page.

$homeBlogPosts = [];

try {

  $homeBlogPosts = db()->query(

    "SELECT p.*, c.name AS category_name

           FROM posts p

           LEFT JOIN categories c ON c.id = p.category_id

          WHERE p.status = 'published'

            AND (p.published_at IS NULL OR p.published_at <= NOW())

          ORDER BY p.published_at DESC, p.id DESC

          LIMIT 3"

  )->fetchAll();

} catch (Throwable $e) {

  // If DB is offline or table missing during local preview, show page with empty posts

  $homeBlogPosts = [];

}

?>

<!DOCTYPE html>

<html lang="en-IN">



<head>

  <?php require __DIR__ . '/includes/gtag.php'; ?>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">



  <!-- Primary keyword: "Best Pilot Training Institute in India" (homepage target from keyword sheet) -->

  <title>Best Pilot Training Institute in India | Sky Mentors</title>

  <meta name="description" content="Best pilot training institute in India: Sky Mentors Jaipur offers DGCA ground classes, cadet pilot prep, airline coaching and mentoring. Enquiry now!">

  <meta name="keywords" content="best pilot training institute in India, best pilot training academy in india, DGCA ground school, commercial pilot training, cadet pilot preparation, pilot training institute in Jaipur, DGCA ground classes Jaipur">

  <link rel="canonical" href="https://skymentorsacademy.com/">

  <meta name="robots" content="index, follow, max-image-preview:large">



  <meta property="og:type" content="website">

  <meta property="og:locale" content="en_IN">

  <meta property="og:site_name" content="Sky Mentors Academy">

  <meta property="og:title" content="Best Pilot Training Institute in India | Sky Mentors Academy">

  <meta property="og:description" content="Looking for the best pilot training institute or academy in India? Get ground classes based on the DGCA syllabus and cadet pilot prep from a Senior Commander.">

  <meta property="og:url" content="https://skymentorsacademy.com/">

  <meta property="og:image" content="https://skymentorsacademy.com/assets/img/7915.webp">

  <meta name="twitter:card" content="summary_large_image">



  <link rel="icon" href="<?= asset('img/fevi-270x270.jpg') ?>" sizes="any">

  <link rel="apple-touch-icon" href="<?= asset('img/fevi-270x270.jpg') ?>">



  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">



  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">



  <link rel="preload" as="image" href="<?= asset('img/7915.webp') ?>" fetchpriority="high">



  <!-- Structured data: Organization, FAQ, WebPage, WebSite -->

  <script type="application/ld+json">

    {

      "@context": "https://schema.org",

      "@type": "EducationalOrganization",

      "@id": "https://skymentorsacademy.com/#organization",

      "name": "Sky Mentors Academy",

      "alternateName": ["Sky Mentors"],

      "url": "https://skymentorsacademy.com/",

      "description": "Sky Mentors Academy is a mentor-led pilot training academy and one of the best pilot training institutes in India, offering DGCA syllabus based ground classes, commercial pilot training guidance, cadet pilot preparation and airline interview coaching. Our office and classroom campus is in Jaipur, Rajasthan, and aspiring pilots from all corners of India join us to train for a career in commercial aviation.",

      "slogan": "From Aspirations to Airlines",

      "logo": {

        "@type": "ImageObject",

        "url": "https://skymentorsacademy.com/assets/img/Sky-Mentors-Academy-Logo.png"

      },

      "image": "https://skymentorsacademy.com/assets/img/major-chhavi-sharma-guiding-cadets.webp",

      "email": "admissions@skymentorsacademy.com",

      "telephone": "+917023022520",

      "foundingDate": "2025-12-19",

      "founder": {

        "@type": "Person",

        "@id": "https://skymentorsacademy.com/#leadership-mentor",

        "name": "Major Chhavi Sharma",

        "jobTitle": "Founder and Leadership Mentor",

        "url": "https://skymentorsacademy.com/author/chhavi-sharma/"

      },

      "employee": [{

          "@type": "Person",

          "@id": "https://skymentorsacademy.com/#leadership-mentor",

          "name": "Major Chhavi Sharma",

          "jobTitle": "Founder and Leadership Mentor",

          "url": "https://skymentorsacademy.com/author/chhavi-sharma/"

        },

        {

          "@type": "Person",

          "@id": "https://skymentorsacademy.com/#chief-mentor",

          "name": "Senior Commander Siddharth Sharma",

          "jobTitle": "Chief Mentor",

          "url": "https://skymentorsacademy.com/author/siddharth-sharma/"

        }

      ],

      "address": {

        "@type": "PostalAddress",

        "streetAddress": "303, 3rd Floor, Golden Leaf, Gate No. 2, Gandhinagar Railway Station, Tonk Road",

        "addressLocality": "Jaipur",

        "addressRegion": "Rajasthan",

        "postalCode": "302018",

        "addressCountry": "IN"

      },

      "geo": {

        "@type": "GeoCoordinates",

        "latitude": 26.8717888,

        "longitude": 75.7978408

      },

      "hasMap": "https://maps.app.goo.gl/hu65MF6uBfuD5idS9",

      "areaServed": [{

          "@type": "Country",

          "name": "India"

        },

        {

          "@type": "AdministrativeArea",

          "name": "Rajasthan"

        },

        {

          "@type": "City",

          "name": "Jaipur"

        }

      ],

      "knowsAbout": [

        "Best pilot training academy in India",

        "Pilot training academy in India",

        "DGCA ground classes",

        "Commercial pilot training in India",

        "Cadet pilot preparation in India",

        "ADAPT and COMPASS preparation",

        "Airline interview preparation"

      ],

      "sameAs": [

        "https://www.facebook.com/people/Sky-Mentors-Academy/61586650992530/",

        "https://www.instagram.com/skymentorsacademy/",

        "https://www.linkedin.com/company/skymentorsacademy",

        "https://www.youtube.com/channel/UC9--R-vR7wh8a3Lmzqsvl_w",

        "https://maps.app.goo.gl/hu65MF6uBfuD5idS9",

        "https://www.justdial.com/Jaipur/Sky-Mentors-Academy-Tonk-Road/0141PX141-X141-260425012012-N9H1_BZDET",

        "https://www.sulekha.com/sky-mentors-academy-railway-station-jaipur-contact-address"

      ]

    }

  </script>





  <script type="application/ld+json">

    {

      "@context": "https://schema.org",

      "@type": "FAQPage",

      "mainEntity": [{

          "@type": "Question",

          "name": "Which is the best pilot training institute in India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Sky Mentors Academy is one of the best pilot training institutes in India. We offer DGCA-based syllabus training through mentor-led ground school taught by an active Senior Commander with 21+ years and roughly 9,000 flying hours, with batches capped at 10-15 cadets and over 1000 topic-wise mock tests. Our campus is in Jaipur, and aspiring pilots from across India join us."

          }

        },

        {

          "@type": "Question",

          "name": "Do I need any flying experience before joining?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "No prior flying experience is required. The best pilot training institute in India accepts complete beginners and trains them up to CPL or ATPL standard, building both theoretical and practical foundations from scratch."

          }

        },

        {

          "@type": "Question",

          "name": "Can I join if I do not have 10+2 Physics or Math?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes. Physics and Maths can be completed through NIOS or another recognised open school board to meet the DGCA 10+2 requirement at a minimum 50% aggregate, and the academy guides you through registration, subject selection and timelines for that."

          }

        },

        {

          "@type": "Question",

          "name": "Can a 12th pass apply for pilot training?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes, as long as you've completed 10+2 with Physics and Mathematics at a minimum 50% aggregate and are at least 17 years old. If your 12th didn't cover PCM, NIOS remains a recognised way to complete it separately."

          }

        },

        {

          "@type": "Question",

          "name": "How much does pilot training cost in India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "The full CPL pathway, ground school plus the mandatory 200 flying hours, typically costs ₹60L to ₹80L in India, before an optional type rating. Actual cost depends on the flying school, number of exam attempts and hours needed, so it's worth getting a written breakdown from admissions. Education loan and EMI options are available through admissions for eligible cadets."

          }

        },

        {

          "@type": "Question",

          "name": "Which state is best for pilot training in India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "States with fewer monsoon disruptions and lighter air traffic tend to offer more consistent flying days; Rajasthan and Gujarat bases commonly log 300+ flying days a year, which is part of why our Jaipur campus works well for uninterrupted hour-building."

          }

        },

        {

          "@type": "Question",

          "name": "How long does the training usually take?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Ground school generally takes 6 to 12 months on its own. Completing the full CPL programme, ground school plus flying, usually takes 18 to 24 months in total, depending on exam attempts, weather and individual progress."

          }

        },

        {

          "@type": "Question",

          "name": "What is a typical day like for a student?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "A typical day includes 3 to 6 hours of classroom sessions, along with breaks and time set aside for self-study or doubt clearing. As exams get closer, students get extra revision classes and mock tests."

          }

        },

        {

          "@type": "Question",

          "name": "Can I study while in college or working?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes. Plenty of students balance aviation studies with college or a job by joining weekend or evening batches. Recorded sessions plus a structured study plan make that manageable."

          }

        },

        {

          "@type": "Question",

          "name": "Is online or hybrid training available?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Core training happens offline, using smart boards and simulators. On top of that, students get recorded lectures, live online doubt-clearing sessions and access to a question-bank app."

          }

        },

        {

          "@type": "Question",

          "name": "Where is your office located?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Our office and classroom campus is at 303, 3rd Floor, Golden Leaf, Gate No. 2, Gandhinagar Railway Station, Tonk Road, Jaipur, Rajasthan 302018. We are based in Jaipur, and aspiring pilots from across India join our classes here. For flight training, we also guide students from every part of India in choosing the right career path"

          }

        }

      ]

    }

  </script>





  <script type="application/ld+json">

    {

      "@context": "https://schema.org",

      "@type": "WebPage",

      "@id": "https://skymentorsacademy.com/#webpage",

      "url": "https://skymentorsacademy.com/",

      "name": "Best Pilot Training Institute in India | Sky Mentors Academy",

      "description": "Looking for the best pilot training institute or academy in India? Get ground classes on the DGCA syllabus and cadet pilot prep from a Senior Commander.",

      "inLanguage": "en-IN",

      "isPartOf": {

        "@id": "https://skymentorsacademy.com/#website"

      },

      "about": {

        "@id": "https://skymentorsacademy.com/#organization"

      },

      "primaryImageOfPage": {

        "@type": "ImageObject",

        "url": "https://skymentorsacademy.com/assets/img/major-chhavi-sharma-guiding-cadets.webp"

      }

    }

  </script>





  <script type="application/ld+json">

    {

      "@context": "https://schema.org",

      "@type": "WebSite",

      "@id": "https://skymentorsacademy.com/#website",

      "url": "https://skymentorsacademy.com/",

      "name": "Sky Mentors Academy",

      "alternateName": ["Sky Mentors"],

      "description": "Mentor-led pilot training institute and academy in India offering ground classes on the DGCA syllabus, cadet pilot preparation and airline interview coaching.",

      "inLanguage": "en-IN",

      "publisher": {

        "@id": "https://skymentorsacademy.com/#organization"

      }

    }

  </script>



</head>



<body>



  <?php require __DIR__ . '/includes/header.php'; ?>



  <main id="main">



    <!-- ============ HERO: full-bleed brand film, left scrim keeps navy copy legible ============ -->

    <section class="hero">

      <div class="hero-media" aria-hidden="true">

        <video id="heroVideo" autoplay muted loop playsinline preload="auto"

          poster="<?= asset('img/hero-poster.jpg') ?>">

          <source src="<?= asset('video/home-page-video-1.mp4') ?>" type="video/mp4">

        </video>

      </div>

      <div class="hero-scrim" aria-hidden="true"></div>



      <div class="container hero-inner">

        <div class="row">

          <div class="col-lg-7 col-xl-6">

            <h1 class="hero-title mb-3">

              Best Pilot Training Academy in India:<br>From Aspirations to <span class="hl">Airlines</span>

            </h1>



            <p class="hero-sub mb-4">

              Sky Mentors Academy is a mentor-led pilot training academy in India, where active airline

              pilots guide you through your DGCA ground school, flying training and airline selection

              preparations.

            </p>



            <div class="d-flex flex-wrap gap-3">

              <a href="#enroll" class="btn btn-brand btn-lg">Enroll Now</a>

              <a href="https://learn.skymentorsacademy.com/courses" target="_blank" rel="noopener" class="btn btn-outline-navy btn-lg">Explore Courses</a>

            </div>

          </div>

        </div>

      </div>

    </section>



    <!-- ============ ACHIEVEMENTS ============ -->

    <!-- Every figure here is already published elsewhere on the site. Do not add

     placement or alumni-employed counts without verifiable data. -->

    <section class="stats-band" id="achievements">

      <div class="container">

        <div class="stats-grid">

          <div class="stat"><span class="stat-n">1,000+</span><span class="stat-l">DGCA Mock Tests</span></div>

          <div class="stat"><span class="stat-n">5+</span><span class="stat-l">Partner Flying Schools</span></div>

          <div class="stat"><span class="stat-n">10</span><span class="stat-l">Simulator Sessions</span></div>

          <div class="stat"><span class="stat-n">10-15</span><span class="stat-l">Cadets Per Batch</span></div>

          <div class="stat"><span class="stat-n">3</span><span class="stat-l">Airlines Flown by senior mentor</span></div>

          <div class="stat"><span class="stat-n">99%</span><span class="stat-l">Pass Rate</span></div>

        </div>

      </div>

    </section>



    <!-- ============ ABOUT: split with image + three pillars ============ -->

    <section class="section-pad" id="about">

      <div class="bg-el bg-plane-a" aria-hidden="true">

        <img src="<?= asset('img/Plane-1.png') ?>" alt="" width="300" height="200" loading="lazy" decoding="async">

      </div>

      <div class="container position-relative" style="z-index:1">

        <div class="row g-5 align-items-center">

          <div class="col-lg-5">

            <div class="media-frame ratio-4x3">

              <img src="<?= asset('img/major-chhavi-sharma-guiding-cadets.webp') ?>"

                alt="Major Chhavi Sharma, Founder of Sky Mentors Academy, leading a time management session with pilot cadets"

                width="1280" height="720" loading="lazy" decoding="async">

            </div>

          </div>



          <div class="col-lg-7">

            <span class="eyebrow">About the academy</span>

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.9rem,3.4vw,2.7rem)">

              Mentor-led DGCA ground school, built around the cockpit

            </h2>

            <p class="lede mb-0">

              Sky Mentors Academy is a Pilot Training Institute in India for aspirants who treat

              aviation as a profession of real responsibility, not just a career choice. Instructors here

              don't just get you through DGCA exams; they build the professional mindset a commercial cockpit

              actually demands, drawing on their own line experience to do it.

            </p>

          </div>

        </div>



        <div class="row g-4 mt-1">

          <div class="col-md-4">

            <img src="<?= asset('img/Commander-Led-Training.png') ?>" alt="" width="40" height="40" loading="lazy" class="mb-3">

            <h3 style="font-size:1.02rem">Commander-Led Training</h3>

            <p style="font-size:.9rem;line-height:1.6;margin:0">

              Real operational insight into cockpit decision-making, the kind of readiness a standard

              ground school simply can't teach from a textbook.

            </p>

          </div>

          <div class="col-md-4">

            <img src="<?= asset('img/Military-Grade-Resilience-1.png') ?>" alt="Military-grade resilience and discipline training for aspiring pilots" width="40" height="40" loading="lazy" class="mb-3">

            <h3 style="font-size:1.02rem">Military-Grade Resilience</h3>

            <p style="font-size:.9rem;line-height:1.6;margin:0">

              Build the leadership and communication traits airlines actually assess during cadet and

              CPL interviews.

            </p>

          </div>

          <div class="col-md-4">

            <img src="<?= asset('img/Advanced-Technical-Exposure.png') ?>" alt="Advanced technical exposure for aspiring airline pilots" width="40" height="40" loading="lazy" class="mb-3">

            <h3 style="font-size:1.02rem">Advanced Technical Exposure</h3>

            <p style="font-size:.9rem;line-height:1.6;margin:0">

              Connect theory to flight through 10 integrated smart-simulator sessions, progressing

              from basic handling to jet-level procedures.

            </p>

          </div>

        </div>



        <a href="<?= url('/about-us/') ?>" class="btn btn-outline-navy mt-4">More About the Academy &rarr;</a>

      </div>

    </section>



    <!-- ============ PROGRAMS: tabbed panels (Bootstrap tabs) ============ -->

    <section class="section-pad bg-tint" id="programs">

      <div class="container">

        <div class="row mb-4">

          <div class="col-lg-8">

            <h2 style="font-size:clamp(1.9rem,3.4vw,2.7rem)" class="mb-3">

              Our mentor-led pilot training programs

            </h2>

            <p class="lede mb-0">

              Sky Mentors pilot training academy in India runs five training tracks: DGCA Ground Training,

              Cadet Pilot Program, Flight Training Guidance, Airline Prep and Type Rating, each built around

              technical mastery and cockpit confidence, whichever stage you're starting from.

            </p>

          </div>

        </div>



        <ul class="nav prog-tabs mb-4" id="progTabs" role="tablist">

          <li class="nav-item" role="presentation">

            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#p-ground" type="button" role="tab" aria-controls="p-ground" aria-selected="true">Ground Training</button>

          </li>

          <li class="nav-item" role="presentation">

            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#p-cadet" type="button" role="tab" aria-controls="p-cadet" aria-selected="false">Cadet Pilot Program</button>

          </li>

          <li class="nav-item" role="presentation">

            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#p-flight" type="button" role="tab" aria-controls="p-flight" aria-selected="false">Flight Training</button>

          </li>

          <li class="nav-item" role="presentation">

            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#p-airline" type="button" role="tab" aria-controls="p-airline" aria-selected="false">Airline Prep</button>

          </li>

          <li class="nav-item" role="presentation">

            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#p-type" type="button" role="tab" aria-controls="p-type" aria-selected="false">Type Rating</button>

          </li>

        </ul>



        <div class="tab-content">



          <!-- Ground -->

          <div class="tab-pane fade show active" id="p-ground" role="tabpanel">

            <div class="row g-4 g-lg-5 align-items-center">

              <div class="col-lg-6">

                <div class="prog-panel-img">

                  <img src="<?= asset('img/sky-prog-dgca-ground-training.webp') ?>" alt="Mentor-led DGCA ground training briefing" width="1920" height="800" loading="lazy" decoding="async">

                </div>

              </div>

              <div class="col-lg-6">

                <h3 class="mb-3" style="font-size:1.6rem">DGCA Ground Training</h3>

                <p class="mb-4">Work through DGCA subjects for conceptual clarity, mentored by experienced professionals rather than rote memorisation.</p>

                <ul class="prog-points mb-4">

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>1000+ topic-wise mock tests</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>In-house 24/7 LMS</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>10-15 cadet batches</li>

                </ul>

              </div>

            </div>

            <div class="d-flex flex-wrap gap-3 mt-4">

              <a href="#enroll" class="btn btn-navy">Enroll Now</a>

              <button type="button" class="btn btn-outline-navy">Full ground school breakdown &rarr;</button>

            </div>

          </div>



          <!-- Cadet -->

          <div class="tab-pane fade" id="p-cadet" role="tabpanel">

            <div class="row g-4 g-lg-5 align-items-center">

              <div class="col-lg-6">

                <div class="prog-panel-img">

                  <img src="<?= asset('img/sky-prog-cadet-pilot-program.webp') ?>" alt="Airline crew walking to the aircraft before departure" width="1920" height="800" loading="lazy" decoding="async">

                </div>

              </div>

              <div class="col-lg-6">

                <h3 class="mb-3" style="font-size:1.6rem">Cadet Pilot Program</h3>

                <p class="mb-4">Get through the competitive airline induction process, from ADAPT screening to the final interview.</p>

                <ul class="prog-points mb-4">

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>Mental resilience training</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>Group discussion mastery</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>One-on-one interviews</li>

                </ul>

              </div>

            </div>

            <div class="d-flex flex-wrap gap-3 mt-4">

              <a href="#enroll" class="btn btn-navy">Enroll Now</a>

              <button type="button" class="btn btn-outline-navy">Cadet program details &rarr;</button>

            </div>

          </div>



          <!-- Flight -->

          <div class="tab-pane fade" id="p-flight" role="tabpanel">

            <div class="row g-4 g-lg-5 align-items-center">

              <div class="col-lg-6">

                <div class="prog-panel-img">

                  <img src="<?= asset('img/sky-prog-flight-training-guidance.webp') ?>" alt="Pilot in uniform at the airport before a training flight" width="1920" height="800" loading="lazy" decoding="async">

                </div>

              </div>

              <div class="col-lg-6">

                <h3 class="mb-3" style="font-size:1.6rem">Flight Training Guidance</h3>

                <p class="mb-4">Find the right base for your flying hours, whether that's in India or abroad.</p>

                <ul class="prog-points mb-4">

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>Global training locations</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>Safety-first flight schools</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>End-to-end CPL support</li>

                </ul>

              </div>

            </div>

            <div class="d-flex flex-wrap gap-3 mt-4">

              <a href="#enroll" class="btn btn-navy">Enroll Now</a>

              <button type="button" class="btn btn-outline-navy">200-hour pathway explained &rarr;</button>

            </div>

          </div>



          <!-- Airline prep -->

          <div class="tab-pane fade" id="p-airline" role="tabpanel">

            <div class="row g-4 g-lg-5 align-items-center">

              <div class="col-lg-6">

                <div class="prog-panel-img">

                  <img src="<?= asset('img/sky-prog-airline-prep.webp') ?>" alt="Airline preparation briefing covering CRM and human factors" width="1920" height="800" loading="lazy" decoding="async">

                </div>

              </div>

              <div class="col-lg-6">

                <h3 class="mb-3" style="font-size:1.6rem">Airline Prep</h3>

                <p class="mb-4">Close the gap between holding a licence and actually getting hired by an airline.</p>

                <ul class="prog-points mb-4">

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>CRM and human factors</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>CV and LinkedIn optimisation</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>Mock airline selections</li>

                </ul>

              </div>

            </div>

            <div class="d-flex flex-wrap gap-3 mt-4">

              <a href="#enroll" class="btn btn-navy">Enroll Now</a>

              <button type="button" class="btn btn-outline-navy">See mentor-led selection prep &rarr;</button>

            </div>

          </div>



          <!-- Type rating -->

          <div class="tab-pane fade" id="p-type" role="tabpanel">

            <div class="row g-4 g-lg-5 align-items-center">

              <div class="col-lg-6">

                <div class="prog-panel-img">

                  <img src="<?= asset('img/sky-prog-type-rating.webp') ?>" alt="Flight deck during type rating scenario training" width="1920" height="800" loading="lazy" decoding="async">

                </div>

              </div>

              <div class="col-lg-6">

                <h3 class="mb-3" style="font-size:1.6rem">Type Rating</h3>

                <p class="mb-4">Build aircraft-specific mastery on the commercial jets airlines actually fly.</p>

                <ul class="prog-points mb-4">

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>A320, B737, ATR 72</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>45-60 day timeline</li>

                  <li><svg width="18" height="18" viewBox="0 0 256 256" fill="#f67801">

                      <path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z" />

                    </svg>Line-oriented training</li>

                </ul>

              </div>

            </div>

            <div class="d-flex flex-wrap gap-3 mt-4">

              <a href="#enroll" class="btn btn-navy">Enroll Now</a>

              <button type="button" class="btn btn-outline-navy">Type rating cost &amp; timeline &rarr;</button>

            </div>

          </div>



        </div>

      </div>

    </section>





    <!-- ============ WHY SKY MENTORS: horizontal accordion ============ -->

    <section class="section-pad" id="why">

      <div class="container">

        <div class="row g-4 align-items-end mb-5">

          <div class="col-lg-7">

            <span class="eyebrow">Why Sky Mentors</span>

            <h2 class="mt-3 mb-0" style="font-size:clamp(1.9rem,3.4vw,2.7rem)">

              The preferred choice for DGCA training

            </h2>

          </div>

          <div class="col-lg-5">

            <p class="lede mb-0">Seven differences between a mentor-led academy and a conventional

              ground school; select any panel for the details.</p>

          </div>

        </div>



        <div class="hacc">

          <div class="hacc-panel is-open" role="button" tabindex="0" aria-expanded="true">

            <img src="<?= asset('img/sky-why-concept-first-learning.webp') ?>" alt="sky why concept first learning" width="1200" height="800" loading="lazy" decoding="async">

            <span class="hacc-label">Concept-first learning</span>

            <span class="hacc-content">

              <span class="hacc-n">01</span>

              <span class="hacc-h">Concept-first learning</span>

              <span class="hacc-p">We teach all six DGCA subjects the way a check-ride examiner actually thinks, through scenario-based questions, not recall drills, so what you learn holds up past the exam and into the cockpit.</span>

            </span>

          </div>

          <div class="hacc-panel" role="button" tabindex="0" aria-expanded="false">

            <img src="<?= asset('img/Integrated-Smart-Simulator-Training.webp') ?>" alt="Integrated smart simulator training for pilot cadets" width="1200" height="800" loading="lazy" decoding="async">

            <span class="hacc-label">Simulator-integrated training</span>

            <span class="hacc-content">

              <span class="hacc-n">02</span>

              <span class="hacc-h">Simulator-integrated training</span>

              <span class="hacc-p">Ten simulator sessions run alongside ground school, not after it, so cadets build real cockpit awareness, from basic handling to jet-level procedures, while the theory is still fresh in their heads.</span>

            </span>

          </div>

          <div class="hacc-panel" role="button" tabindex="0" aria-expanded="false">

            <img src="<?= asset('img/sky-why-direct-pilot-mentorship.webp') ?>" alt="Direct mentorship from an airline pilot at Sky Mentors Academy" width="1200" height="800" loading="lazy" decoding="async">

            <span class="hacc-label">Direct pilot mentorship</span>

            <span class="hacc-content">

              <span class="hacc-n">03</span>

              <span class="hacc-h">Direct pilot mentorship</span>

              <span class="hacc-p">Every batch is taught by instructors who are still flying the line, not career ground-school teachers, so the examples in class come from last month's flight rather than an old textbook.</span>

            </span>

          </div>

          <div class="hacc-panel" role="button" tabindex="0" aria-expanded="false">

            <img src="<?= asset('img/Personality-Enhancement.webp') ?>" alt="Personality enhancement programme for aspiring pilots" width="1200" height="800" loading="lazy" decoding="async">

            <span class="hacc-label">Airline behaviour and readiness</span>

            <span class="hacc-content">

              <span class="hacc-n">04</span>

              <span class="hacc-h">Airline behaviour and readiness</span>

              <span class="hacc-p">Mock selection boards follow the same format as ADAPT, COMPASS and other airline psychometric assessments, so cadets rehearse actually being evaluated, not just being taught.</span>

            </span>

          </div>

          <div class="hacc-panel" role="button" tabindex="0" aria-expanded="false">

            <img src="<?= asset('img/Exam-Oriented-Structure.webp') ?>" alt="Exam-oriented structure of DGCA ground classes" width="1200" height="800" loading="lazy" decoding="async">

            <span class="hacc-label">DGCA precision prep</span>

            <span class="hacc-content">

              <span class="hacc-n">05</span>

              <span class="hacc-h">DGCA precision prep</span>

              <span class="hacc-p">Our 1000+ topic-wise mock tests are tagged by weak-area pattern, so revision time goes toward whatever subject is actually costing a cadet marks, rather than a blanket re-read of everything.</span>

            </span>

          </div>

          <div class="hacc-panel" role="button" tabindex="0" aria-expanded="false">

            <img src="<?= asset('img/Safety-First-Mindset.webp') ?>" alt="Safety-first mindset training for aspiring pilots" width="1200" height="800" loading="lazy" decoding="async">

            <span class="hacc-label">Safety as a habit</span>

            <span class="hacc-content">

              <span class="hacc-n">06</span>

              <span class="hacc-h">Safety as a habit</span>

              <span class="hacc-p">Every technical subject is taught alongside the safety reasoning behind it, why a regulation exists, not just what it states, so that reasoning becomes automatic instead of a separate module to cram.</span>

            </span>

          </div>

          <div class="hacc-panel" role="button" tabindex="0" aria-expanded="false">

            <img src="<?= asset('img/sky-why-train-the-trainer.webp') ?>" alt="Train the Trainer programme for Sky Mentors Academy instructors" width="1200" height="800" loading="lazy" decoding="async">

            <span class="hacc-label">Train the trainer</span>

            <span class="hacc-content">

              <span class="hacc-n">07</span>

              <span class="hacc-h">Train the trainer</span>

              <span class="hacc-p">Every instructor is certified under senior command before they're allowed to lead a batch, which keeps teaching quality consistent no matter which mentor takes your class on a given day.</span>

            </span>

          </div>

        </div>



        <a class="btn btn-outline-navy mt-4" href="<?= url('/sma-edge/') ?>">See the full SMA Edge &rarr;</a>

      </div>

    </section>



    <!-- ============ MENTOR: two mentors, side by side on navy ============ -->

    <section class="section-pad section-navy" id="mentor">

      <div class="container">

        <div class="row g-4 align-items-end mb-5">

          <div class="col-lg-6">

            <span class="eyebrow">Founder &amp; Chief Mentor</span>

            <h2 class="mt-3 mb-0" style="font-size:clamp(1.9rem,3.4vw,2.7rem);color:#fff">

              Learn From Pilots Who Fly the Line

            </h2>

          </div>

          <div class="col-lg-6">

            <p class="lede mb-0" style="color:rgba(255,255,255,.78)">This is pilot training led by a

              Senior Commander on one side and a decorated Army officer on the other - two people who

              shape the foundation of every cadet at Sky Mentors.</p>

          </div>

        </div>



        <div class="mentor-grid">

          <a class="mentor-card mentor-card-dark" href="<?= url('/author/siddharth-sharma/') ?>">

            <div class="mentor-photo-frame">

              <img src="<?= asset('img/mentor-siddharth.webp') ?>" alt="Senior Commander Siddharth Sharma" loading="lazy" decoding="async">

            </div>

            <div class="mentor-copy">

              <span class="mentor-role">Chief Mentor</span>

              <h3>Senior Commander Siddharth Sharma</h3>

              <p>Siddharth Sharma has spent over 21 years in the cockpit, logging nearly 9,000 hours

                across three Indian airlines. He's flown the wide-body 777 and the narrow-body 737,

                both on domestic and international routes.</p>

              <ul class="mentor-stats">

                <li>Command Experience</li>

                <li>Wide &amp; Narrow Body</li>

                <li>ATPL First Attempt</li>

              </ul>

              <span class="mentor-view-link">View Full Profile &rarr;</span>

            </div>

          </a>



          <a class="mentor-card mentor-card-dark" href="<?= url('/author/chhavi-sharma/') ?>">

            <div class="mentor-photo-frame">

              <img src="<?= asset('img/mentor-chhavi.webp') ?>" alt="Major Chhavi Sharma, Founder of Sky Mentors Academy" loading="lazy" decoding="async">

            </div>

            <div class="mentor-copy">

              <span class="mentor-role">Founder &amp; Leadership Mentor</span>

              <h3>Major Chhavi Sharma</h3>

              <p>Major Chhavi Sharma spent 12 years in the Indian Army and trained at the Officers

                Training Academy in Chennai. She now leads CRM, communication and command-presence

                training &mdash; the parts of airline selection that go beyond just knowing the material.</p>

              <ul class="mentor-stats">

                <li>Army Leadership</li>

                <li>OTA Chennai</li>

                <li>CRM &amp; Selection Prep</li>

              </ul>

              <span class="mentor-view-link">View Full Profile &rarr;</span>

            </div>

          </a>

        </div>



        <div class="d-flex flex-wrap gap-3 mt-4">

          <a class="btn btn-outline-light" href="<?= url('/#testimonials') ?>">Read cadet reviews &rarr;</a>

          <button type="button" class="btn btn-brand">Speak to our Mentor</button>

        </div>

      </div>

    </section>



    <!-- ============ ROADMAP: sticky split journey ============ -->

    <section class="journey" id="roadmap">

      <div class="container">

        <div class="row mb-5">

          <div class="col-lg-7">

            <span class="eyebrow">The process</span>

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.9rem,3.4vw,2.7rem)">Complete airline pilot roadmap in India</h2>

            <p class="lede mb-0">This pilot training roadmap takes you through fourteen steps, from your

              10+2 result to a first officer seat, with the academy alongside you at every one of them.</p>

          </div>

        </div>



        <div class="journey-grid">

          <!-- left: the visual that swaps as you scroll -->

          <div class="journey-visual" aria-hidden="true">

            <div class="jstage">

              <figure class="jframe" data-i="0">

                <img src="<?= asset('img/sky-roadmap-01-ground-school-begins.webp') ?>" alt="Step 1 of the pilot roadmap: Ground school begins" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 1</span>Ground school begins</figcaption>

              </figure>

              <figure class="jframe" data-i="1">

                <img src="<?= asset('img/sky-roadmap-02-dgca-record-opens.webp') ?>" alt="Step 2 of the pilot roadmap: DGCA record opens" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 2</span>Your DGCA record opens</figcaption>

              </figure>

              <figure class="jframe" data-i="2">

                <img src="<?= asset('img/sky-roadmap-03-exam-registration.webp') ?>" alt="Step 3 of the pilot roadmap: Exam registration" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 3</span>Exam registration</figcaption>

              </figure>

              <figure class="jframe" data-i="3">

                <img src="<?= asset('img/sky-roadmap-04-medical-clearance.webp') ?>" alt="Step 4 of the pilot roadmap: Medical clearance" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 4</span>Medical clearance</figcaption>

              </figure>

              <figure class="jframe" data-i="4">

                <img src="<?= asset('img/book-step-5.webp') ?>" alt="Sky Mentors Academy aviation training books and pilot study materials" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 5</span>Six subjects, one foundation</figcaption>

              </figure>

              <figure class="jframe" data-i="5">

                <img src="<?= asset('img/sky-roadmap-06-written-exams.webp') ?>" alt="Step 6 of the pilot roadmap: DGCA written exams" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 6</span>Written exams</figcaption>

              </figure>

              <figure class="jframe" data-i="6">

                <img src="<?= asset('img/sky-roadmap-07-class-1-clearance.webp') ?>" alt="Step 7 of the pilot roadmap: Class 1 medical clearance" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 7</span>Class 1 clearance</figcaption>

              </figure>

              <figure class="jframe" data-i="7">

                <img src="<?= asset('img/sky-roadmap-08-choosing-your-runway.webp') ?>" alt="Step 8 of the pilot roadmap: Choosing your flying school" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 8</span>Choosing your runway</figcaption>

              </figure>

              <figure class="jframe" data-i="8">

                <img src="<?= asset('img/sky-roadmap-09-200-hours-flying.webp') ?>" alt="Step 9 of the pilot roadmap: 200 hours of flying" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 9</span>200 hours of flying</figcaption>

              </figure>

              <figure class="jframe" data-i="9">

                <img src="<?= asset('img/sky-roadmap-10-check-ride.webp') ?>" alt="Step 10 of the pilot roadmap: Skill test and check ride" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 10</span>The check ride</figcaption>

              </figure>

              <figure class="jframe" data-i="10">

                <img src="<?= asset('img/sky-roadmap-11-licence-in-hand.webp') ?>" alt="Step 11 of the pilot roadmap: Pilot licence in hand" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 11</span>Licence in hand</figcaption>

              </figure>

              <figure class="jframe" data-i="11">

                <img src="<?= asset('img/sky-roadmap-12-type-rating.webp') ?>" alt="Step 12 of the pilot roadmap: Type rating" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 12</span>Type rating</figcaption>

              </figure>

              <figure class="jframe" data-i="12">

                <img src="<?= asset('img/sky-roadmap-13-airline-selection.webp') ?>" alt="Step 13 of the pilot roadmap: Airline selection" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 13</span>Airline selection</figcaption>

              </figure>

              <figure class="jframe" data-i="13">

                <img src="<?= asset('img/sky-roadmap-14-right-seat.webp') ?>" alt="Step 14 of the pilot roadmap: Taking the right seat as a first officer" width="1920" height="800" loading="lazy" decoding="async">

                <figcaption><span class="jframe-n">Step 14</span>The right seat</figcaption>

              </figure>

              <div class="jprogress"><span class="jprogress-fill"></span></div>

              <div class="jplane">

                <img src="<?= asset('img/Plane-1.png') ?>" alt="dummy plain" width="150" height="100" loading="lazy">

              </div>

            </div>

          </div>



          <!-- right: the steps -->

          <div class="journey-steps">

            <article class="jstep" data-i="0">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-1-Educational-Qualification-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 1</div>

                <h3>Educational qualification</h3>

                <p>10+2 with Physics and Maths at a minimum of 50% or the <a href="https://www.nios.ac.in/">NIOS</a> equivalent. You must be at least 17.</p>

              </div>

            </article>

            <article class="jstep" data-i="1">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-2-eGCA-Registration-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 2</div>

                <h3>eGCA registration</h3>

                <p><a href="https://www.dgca.gov.in/digigov-portal/jsp/dgca/common/login.jsp">Set up your profile</a>, upload the required documents, and open your official DGCA record.</p>

              </div>

            </article>

            <article class="jstep" data-i="2">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-3-DGCA-Computer-Number-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 3</div>

                <h3>DGCA computer number</h3>

                <p>Apply through the <a href="https://pariksha.dgca.gov.in/home">Pariksha portal</a> to get your exam computer number.</p>

              </div>

            </article>

            <article class="jstep" data-i="3">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-4-Class-2-Medical-Examination-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 4</div>

                <h3>Class 2 medical</h3>

                <p><a href="https://www.dgca.gov.in/digigov-portal/?page=jsp/dgca/InventoryList/personal/medical/class2/Class2.pdf">Complete DGCA-approved tests</a>, including vision, hearing, ECG and blood work, to obtain your initial medical clearance.</p>

              </div>

            </article>

            <article class="jstep" data-i="4">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-5-DGCA-Ground-Training-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 5</div>

                <h3>DGCA ground training</h3>

                <p>Structured instruction covering every DGCA theoretical subject.</p>

              </div>

            </article>

            <article class="jstep" data-i="5">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-6-DGCA-Written-Exams-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 6</div>

                <h3>DGCA written exams</h3>

                <p>Clear every subject at a minimum of 70% to stay eligible for your CPL.</p>

              </div>

            </article>

            <article class="jstep" data-i="6">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-7-Class-1-Medical-Examination-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 7</div>

                <h3>Class 1 medical</h3>

                <p>More advanced testing at an IAF- or <a href="https://www.dgca.gov.in/digigov-portal/?baseLocale=en_US?page=jsp/dgca/InventoryList/personal/medical/class1/Class1.pdf">DGCA-approved centre</a>, required before your CPL can be issued.</p>

              </div>

            </article>

            <article class="jstep" data-i="7">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-8-Join-Flying-School-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 8</div>

                <h3>Join flying school</h3>

                <p>Enrol at a DGCA-approved FTO, chosen for its safety record and aircraft fleet.</p>

              </div>

            </article>

            <article class="jstep" data-i="8">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-9-Flight-Training-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 9</div>

                <h3>Flight training</h3>

                <p>Dual, solo, instrument and night flying, building up to 200 total hours.</p>

              </div>

            </article>

            <article class="jstep" data-i="9">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-10-Skill-Test-_-Check-Ride.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 10</div>

                <h3>Skill test/check ride</h3>

                <p>A DGCA examiner assesses your handling and navigation skills directly.</p>

              </div>

            </article>

            <article class="jstep" data-i="10">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-11-CPL-Application-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 11</div>

                <h3>CPL application</h3>

                <p>Apply once your hours, exams, medical, and RTR are all complete.</p>

              </div>

            </article>

            <article class="jstep" data-i="11">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-12-Type-Rating-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 12</div>

                <h3>Type rating</h3>

                <p>Aircraft-specific training on the A320 or B737, including simulator sessions.</p>

              </div>

            </article>

            <article class="jstep" data-i="12">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-13-Airline-Preparation-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 13</div>

                <h3>Airline preparation</h3>

                <p>Aptitude testing, psychometric assessments, group discussions and interviews.</p>

              </div>

            </article>

            <article class="jstep" data-i="13">

              <div class="jstep-mark">

                <img src="<?= asset('img/Step-14-Join-Airline-1.png') ?>" alt="" width="34" height="34" loading="lazy">

              </div>

              <div class="jstep-body">

                <div class="jstep-n">Step 14</div>

                <h3>Join an airline</h3>

                <p>Start as First Officer and begin building hours toward Captain.</p>

              </div>

            </article>



            <!-- eligibility CTA: opens the callback popup via the shared CTA handler -->

            <div class="eligibility-cta">

              <div>

                <h3>Not sure if you qualify?</h3>

                <p>Tell us your marks, subjects and age. A mentor will confirm exactly which

                  route is open to you, and what to fix if something is missing.</p>

              </div>

              <button type="button" class="btn btn-brand btn-lg">Check Your Eligibility Now</button>

            </div>

          </div>



        </div>

      </div>

    </section>



    <!-- ============ CAREER AS A PILOT teaser ============ -->

    <section class="career-teaser" id="career-teaser">

      <div class="ct-media" aria-hidden="true">

        <img src="<?= asset('img/sky-career-teaser-banner.webp') ?>" alt="Career as a pilot in India: explore the career path" width="1920" height="800" loading="lazy" decoding="async">

      </div>

      <div class="ct-scrim" aria-hidden="true"></div>



      <div class="container ct-inner">

        <div class="row g-5 align-items-center">

          <div class="col-lg-5">

            <ul class="ct-pills">

              <li class="ct-pill">Structured, above-average earning potential</li>

              <li class="ct-pill">Pilot demand that's rising alongside fleet expansion</li>

              <li class="ct-pill">Global exposure, routes across different countries and cultures</li>

              <li class="ct-pill">Career stability across airlines and charter operators</li>

              <li class="ct-pill">Defined rosters, mandated rest periods and family travel privileges</li>

              <li class="ct-pill">A profession built on discipline, respected accordingly</li>

            </ul>

          </div>



          <div class="col-lg-6 offset-lg-1">

            <span class="eyebrow ct-eyebrow">Career as a pilot</span>

            <h2 class="ct-title mt-3 mb-3">Becoming a pilot: The sky is your office</h2>

            <p class="ct-lede mb-4">Commercial aviation from the <strong>best pilot training institute in India</strong>

              lets you start earning professionally earlier than most career paths, with structured pay

              scales that reward experience and fleet upgrades over time. As airline fleets expand across

              India, the industry needs a steady supply of trained pilots, which makes this a genuinely

              good time to enter.</p>

            <a href="<?= url('/career-as-a-pilot/') ?>" class="btn btn-brand btn-lg">Explore the Career Path</a>

          </div>

        </div>

      </div>

    </section>



    <!-- ============ GALLERY TEASER ============ -->

    <section class="section-pad bg-tint" id="gallery">

      <div class="container">

        <div class="row g-4 align-items-end mb-4">

          <div class="col-lg-8">

            <h2 class="mb-3" style="font-size:clamp(1.9rem,3.4vw,2.7rem)">Inside the academy</h2>

            <p class="lede mb-0">Ground school sessions, simulator training and mentorship, all happening

              at our Tonk Road campus in Jaipur - with <a href="<?= url('/pilot-training-institute-jaipur/') ?>">accommodation guidance</a>

              for cadets relocating from outside Rajasthan.</p>

          </div>

          <div class="col-lg-4 text-lg-end">

            <a href="<?= url('/gallery/') ?>" class="btn btn-outline-navy">View full gallery</a>

          </div>

        </div>



        <div class="gal-grid">

          <figure class="gal-item gal-wide">

            <img src="<?= asset('img/campus-mentor-session-lounge.webp') ?>" alt="A mentorship conversation in the academy lounge" width="1360" height="1020" loading="lazy" decoding="async">

            <figcaption><span class="gal-cat">Mentorship</span>A mentorship conversation in the lounge</figcaption>

          </figure>

          <figure class="gal-item gal-tall">

            <img src="<?= asset('img/home-gallery-3.webp') ?>" alt="Integrated smart simulator rig at the academy" width="765" height="1020" loading="lazy" decoding="async">

            <figcaption><span class="gal-cat">Campus</span>The team at reception</figcaption>

          </figure>

          <figure class="gal-item gal-tall">

            <img src="<?= asset('img/home-gallery-4.webp') ?>" alt="Sky Mentors Academy reception desk" width="765" height="1020" loading="lazy" decoding="async">

            <figcaption><span class="gal-cat">Campus</span>Reception, Sky Mentors Academy</figcaption>

          </figure>

          <figure class="gal-item gal-wide">

            <img src="<?= asset('img/home-gallery-2.webp') ?>" alt="The team at Sky Mentors Academy reception" width="1360" height="1020" loading="lazy" decoding="async">

            <figcaption><span class="gal-cat">Simulator</span>The smart simulator rig</figcaption>

          </figure>

        </div>

      </div>

    </section>







    <!-- ============ BLOG TEASER ============ -->

    <section class="section-pad bg-tint" id="latest">

      <div class="container">

        <div class="row g-4 align-items-end mb-4">

          <div class="col-lg-8">

            <span class="eyebrow">From the mentors</span>

            <h2 class="mt-3 mb-0" style="font-size:clamp(1.9rem,3.4vw,2.7rem)">Pilot training guides</h2>

          </div>

          <div class="col-lg-4 text-lg-end">

            <a href="<?= url('/blog/') ?>" class="btn btn-outline-navy">Read all articles</a>

          </div>

        </div>

        <?php if (!$homeBlogPosts): ?>

          <p class="lede mb-0">New guides are on the way. Check back shortly.</p>

        <?php else: ?>

          <div class="row g-4">

            <?php foreach ($homeBlogPosts as $p): ?>

              <div class="col-md-6 col-lg-4">

                <article class="post-card">

                  <a href="<?= url('/blog/' . e($p['slug']) . '/') ?>" class="post-thumb" aria-hidden="true" tabindex="-1">

                    <img src="<?= e(asset((string) ($p['hero_image'] ?: 'img/7915.webp'))) ?>"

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



    <!-- ============ DURATION AND SCHEDULE ============ -->

    <section class="section-pad" id="schedule">

      <div class="container">

        <div class="row mb-5">

          <div class="col-lg-8">

            <span class="eyebrow">Timelines</span>

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.9rem,3.4vw,2.7rem)">Pilot training duration and schedule</h2>

            <p class="lede mb-0">The full pathway runs 18-24 months end to end. Here's how long each

              stage typically takes and when batches begin; actual timelines shift with exam attempts,

              weather at your flying school, and your own pace.</p>

          </div>

        </div>



        <div class="row g-4">

          <div class="col-md-6 col-lg-3">

            <article class="sched-card">

              <span class="sched-tag">DGCA Ground Classes</span>

              <div class="sched-dur">6-12 <small>Mo</small></div>

              <ul class="sched-list">

                <li>Offline, recorded backup</li>

                <li>3-6 classroom hrs/day</li>

                <li>Weekend &amp; evening batches</li>

              </ul>

            </article>

          </div>

          <div class="col-md-6 col-lg-3">

            <article class="sched-card">

              <span class="sched-tag">DGCA Written Exams</span>

              <div class="sched-dur">70<small>% Min</small></div>

              <ul class="sched-list">

                <li>Six subjects, separate papers</li>

                <li>No cap on attempts</li>

                <li>Free re-attempt support</li>

              </ul>

            </article>

          </div>

          <div class="col-md-6 col-lg-3">

            <article class="sched-card">

              <span class="sched-tag">CPL Flight Training</span>

              <div class="sched-dur">200 <small>Hrs</small></div>

              <ul class="sched-list">

                <li>India or abroad</li>

                <li>Dual, solo, instrument, night</li>

                <li>Ends with check ride</li>

              </ul>

            </article>

          </div>

          <div class="col-md-6 col-lg-3">

            <article class="sched-card">

              <span class="sched-tag">Type Rating</span>

              <div class="sched-dur">45-60 <small>Days</small></div>

              <ul class="sched-list">

                <li>A320, B737 or ATR 72</li>

                <li>Systems, SOPs, emergencies</li>

                <li>Line-oriented training</li>

              </ul>

            </article>

          </div>

        </div>

      </div>

    </section>



    <!-- ============ REDESIGNED FAQ ============ -->

    <section class="section-pad faq-redesign-section" id="faq">

      <div class="container">

        <!-- Section Header (Centered on Top) -->

        <div class="row mb-5 justify-content-center text-center">

          <div class="col-lg-8">

            <span class="eyebrow">Got Questions?</span>

            <h2 style="font-size:clamp(1.8rem,3vw,2.5rem)" class="mt-2 mb-2">Frequently Asked Questions</h2>

            <p class="text-muted mb-0" style="font-size:.95rem;line-height:1.7">Clear, plain-spoken answers on DGCA ground school, flying hours, cadet selection, medicals, and course fees.</p>

          </div>

        </div>



        <!-- 2-Column FAQ Layout (Left & Right) -->

        <div class="row g-4">

          <!-- Left Column (Questions 01 - 05) -->

          <div class="col-lg-6">

            <div class="accordion faq-accordion" id="faqAccLeft">

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1" aria-expanded="true" aria-controls="f1">

                    <span class="faq-num">01</span>

                    <span>Which is the best pilot training institute in India?</span>

                  </button>

                </h3>

                <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAccLeft">

                  <div class="accordion-body">Sky Mentors Academy is one of the best pilot training institutes in India. We offer DGCA-based syllabus training through mentor-led ground school taught by an active Senior Commander with 21+ years and roughly 9,000 flying hours, with batches capped at 10-15 cadets and over 1000 topic-wise mock tests. Our campus is in Jaipur, and aspiring pilots from across India join us.</div>

                </div>

              </div>

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2" aria-expanded="false" aria-controls="f2">

                    <span class="faq-num">02</span>

                    <span>Do I need any flying experience before joining?</span>

                  </button>

                </h3>

                <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAccLeft">

                  <div class="accordion-body">No prior flying experience is required. The best pilot training institute in India accepts complete beginners and trains them up to CPL or ATPL standard, building both theoretical and practical foundations from scratch.</div>

                </div>

              </div>

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3" aria-expanded="false" aria-controls="f3">

                    <span class="faq-num">03</span>

                    <span>Can I join if I do not have 10+2 Physics or Math?</span>

                  </button>

                </h3>

                <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqAccLeft">

                  <div class="accordion-body">Yes. Physics and Maths can be completed through <a href="https://www.nios.ac.in/" target="_blank" rel="noopener">NIOS</a> or another recognised open school board to meet the DGCA 10+2 requirement at a minimum 50% aggregate, and the academy guides you through registration, subject selection and timelines for that.</div>

                </div>

              </div>

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f4" aria-expanded="false" aria-controls="f4">

                    <span class="faq-num">04</span>

                    <span>Can a 12th pass apply for pilot training?</span>

                  </button>

                </h3>

                <div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqAccLeft">

                  <div class="accordion-body">Yes, as long as you've completed 10+2 with Physics and Mathematics at a minimum 50% aggregate and are at least 17 years old. If your 12th didn't cover PCM, NIOS remains a recognised way to complete it separately.</div>

                </div>

              </div>

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f5" aria-expanded="false" aria-controls="f5">

                    <span class="faq-num">05</span>

                    <span>How much does pilot training cost in India?</span>

                  </button>

                </h3>

                <div id="f5" class="accordion-collapse collapse" data-bs-parent="#faqAccLeft">

                  <div class="accordion-body">The full CPL pathway, ground school plus the mandatory 200 flying hours, typically costs ₹60L to ₹80L in India, before an optional type rating. Actual cost depends on the flying school, number of exam attempts and hours needed, so it's worth getting a written breakdown from admissions. Education loan and EMI options are available through admissions for eligible cadets.</div>

                </div>

              </div>

            </div>

          </div>



          <!-- Right Column (Questions 06 - 10) -->

          <div class="col-lg-6">

            <div class="accordion faq-accordion" id="faqAccRight">

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f6" aria-expanded="false" aria-controls="f6">

                    <span class="faq-num">06</span>

                    <span>Which state is best for pilot training in India?</span>

                  </button>

                </h3>

                <div id="f6" class="accordion-collapse collapse" data-bs-parent="#faqAccRight">

                  <div class="accordion-body">States with fewer monsoon disruptions and lighter air traffic tend to offer more consistent flying days; Rajasthan and Gujarat bases commonly log 300+ flying days a year, which is part of why our Jaipur campus works well for uninterrupted hour-building.</div>

                </div>

              </div>

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f7" aria-expanded="false" aria-controls="f7">

                    <span class="faq-num">07</span>

                    <span>How long does the training usually take?</span>

                  </button>

                </h3>

                <div id="f7" class="accordion-collapse collapse" data-bs-parent="#faqAccRight">

                  <div class="accordion-body">Ground school generally takes 6 to 12 months on its own. Completing the full CPL programme, ground school plus flying, usually takes 18 to 24 months in total, depending on exam attempts, weather and individual progress.</div>

                </div>

              </div>

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f8" aria-expanded="false" aria-controls="f8">

                    <span class="faq-num">08</span>

                    <span>What is a typical day like for a student?</span>

                  </button>

                </h3>

                <div id="f8" class="accordion-collapse collapse" data-bs-parent="#faqAccRight">

                  <div class="accordion-body">A typical day includes 3 to 6 hours of classroom sessions, along with breaks and time set aside for self-study or doubt clearing. As exams get closer, students get extra revision classes and mock tests.</div>

                </div>

              </div>

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f9" aria-expanded="false" aria-controls="f9">

                    <span class="faq-num">09</span>

                    <span>Can I study while in college or working?</span>

                  </button>

                </h3>

                <div id="f9" class="accordion-collapse collapse" data-bs-parent="#faqAccRight">

                  <div class="accordion-body">Yes. Plenty of students balance aviation studies with college or a job by joining weekend or evening batches. Recorded sessions plus a structured study plan make that manageable.</div>

                </div>

              </div>

              <div class="accordion-item">

                <h3 class="accordion-header">

                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f10" aria-expanded="false" aria-controls="f10">

                    <span class="faq-num">10</span>

                    <span>Is online or hybrid training available?</span>

                  </button>

                </h3>

                <div id="f10" class="accordion-collapse collapse" data-bs-parent="#faqAccRight">

                  <div class="accordion-body">Core training happens offline, using smart boards and simulators. On top of that, students get recorded lectures, live online doubt-clearing sessions and access to a question-bank app.</div>

                </div>

              </div>

            </div>

          </div>

        </div>



        <!-- "Still have a question?" Banner at the Bottom -->

        <div class="faq-bottom-banner mt-5">

          <div class="row align-items-center g-4">

            <div class="col-lg-7">

              <span class="eyebrow d-inline-block mb-1">Need Clarification?</span>

              <h3 class="mb-2" style="font-size:1.35rem;font-weight:700;color:var(--navy,#002244)">Still have a question?</h3>

              <p class="mb-3" style="font-size:.92rem;color:#556270;line-height:1.6">Our senior airline mentors walk you through subject selection, batch dates, medical clearance, and a transparent cost roadmap.</p>

              <ul class="faq-trust-list d-flex flex-wrap gap-3 list-unstyled mb-0 pt-2 border-top-0">

                <li class="d-flex align-items-center gap-2 mb-0">

                  <svg width="15" height="15" viewBox="0 0 256 256" fill="#198754" aria-hidden="true">

                    <path d="M229.66,77.66l-128,128a8,8,0,0,1-11.32,0l-56-56a8,8,0,0,1,11.32-11.32L96,188.69,218.34,66.34a8,8,0,0,1,11.32,11.32Z" />

                  </svg>

                  <span>No obligation consultation</span>

                </li>

                <li class="d-flex align-items-center gap-2 mb-0">

                  <svg width="15" height="15" viewBox="0 0 256 256" fill="#198754" aria-hidden="true">

                    <path d="M229.66,77.66l-128,128a8,8,0,0,1-11.32,0l-56-56a8,8,0,0,1,11.32-11.32L96,188.69,218.34,66.34a8,8,0,0,1,11.32,11.32Z" />

                  </svg>

                  <span>Senior Commander line insight</span>

                </li>

                <li class="d-flex align-items-center gap-2 mb-0">

                  <svg width="15" height="15" viewBox="0 0 256 256" fill="#198754" aria-hidden="true">

                    <path d="M229.66,77.66l-128,128a8,8,0,0,1-11.32,0l-56-56a8,8,0,0,1,11.32-11.32L96,188.69,218.34,66.34a8,8,0,0,1,11.32,11.32Z" />

                  </svg>

                  <span>Class 1 &amp; Class 2 medical guidance</span>

                </li>

              </ul>

            </div>

            <div class="col-lg-5 text-lg-end">

              <div class="d-flex flex-wrap gap-2 justify-content-lg-end mb-2">

                <a href="tel:+917023022520" class="btn btn-brand d-inline-flex align-items-center gap-2">

                  <svg width="16" height="16" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">

                    <path d="M222.37,158.46l-47.11-21.11a16,16,0,0,0-15.17,1.4L136.4,154.4a119.81,119.81,0,0,1-50.8-50.8L101.25,80a16,16,0,0,0,1.4-15.17L81.54,17.63A16,16,0,0,0,67,8H32A24,24,0,0,0,8,32,200.22,200.22,0,0,0,208,232a24,24,0,0,0,24-24V173A16,16,0,0,0,222.37,158.46Z" />

                  </svg>

                  <span>+91 70230 22520</span>

                </a>

                <a href="#enroll" class="btn btn-outline-navy">Request Callback</a>

              </div>

              <div class="mt-2">

                <a href="<?= url('/faqs/') ?>" class="fw-semibold text-decoration-none" style="color:var(--navy);font-size:.9rem">View all 20 questions on our FAQs page &rarr;</a>

              </div>

            </div>

          </div>

        </div>

      </div>

    </section>



    <!-- ============ TESTIMONIALS ============ -->

    <!-- TODO: placeholder quotes. Replace with real, attributable student and

     parent testimonials before launch. No Review schema is emitted until the

     content is genuine. Google Reviews card needs the academy's Google

     Business Profile ID and review schema markup before it can go live. -->

    <section class="section-pad" id="testimonials">

      <div class="container">

        <div class="row g-4 align-items-end mb-5">

          <div class="col-lg-6">

            <span class="eyebrow">Voices from the academy</span>

            <h2 class="mt-3 mb-0" style="font-size:clamp(1.9rem,3.4vw,2.7rem)">

              What cadets and parents say

            </h2>

          </div>

          <div class="col-lg-6">

            <p class="lede mb-0">Our cadets' journeys from aspiring aviators to airline-ready

              professionals reflect the training and mentorship behind them. Read their experiences and

              picture your own path.</p>

          </div>

        </div>



        <div class="tst-grid">

          <!-- Real Google Business Profile reviews, excerpted for card length.

           Full text stays on Google; the "Read our Google reviews" card

           links straight there so nothing here is presented out of context. -->

          <article class="tst-card">

            <blockquote class="tst-quote mb-0">

              Strongly recommended. What a perfect place for pilot training in Jaipur. The people

              of Sky Mentors are truly airline-experienced, real pilots who have flown and are

              flying the Airbus and Boeing.

            </blockquote>

            <div class="tst-who">

              <span class="tst-badge">

                <img src="<?= asset('img/testimonial-aabhishek-verma.png') ?>" alt="Aabhishek Verma" width="38" height="38" loading="lazy" decoding="async">

              </span>

              <div>

                <strong>Aabhishek Verma</strong>

              </div>

            </div>

          </article>



          <article class="tst-card">

            <blockquote class="tst-quote mb-0">

              The instructors have good aviation knowledge and explain concepts with practical

              examples, which makes even the difficult topics much easier to understand and

              remember. The simulator sessions are also very helpful.

            </blockquote>

            <div class="tst-who">

              <span class="tst-badge">

                <img src="<?= asset('img/testimonial-aashi-sisodiya.png') ?>" alt="Aashi Sisodiya" width="38" height="38" loading="lazy" decoding="async">

              </span>

              <div>

                <strong>Aashi Sisodiya</strong>

              </div>

            </div>

          </article>



          <article class="tst-card">

            <blockquote class="tst-quote mb-0">

              One thing I appreciate in SMA are the regular tests. They help students identify weak

              areas early and also make them comfortable with the pressure and pattern of

              competitive aviation examinations.

            </blockquote>

            <div class="tst-who">

              <span class="tst-badge">

                <img src="<?= asset('img/testimonial-vishnu-rajan.png') ?>" alt="Vishnu Rajan" width="38" height="38" loading="lazy" decoding="async">

              </span>

              <div>

                <strong>Vishnu Rajan</strong>

              </div>

            </div>

          </article>



          <!-- Real GMB reviews link (verified Google Business Profile listing).

           A full embedded reviews widget with Review schema markup is a

           separate, larger task, not swapped in here yet. -->

          <article class="tst-card tst-card-google">

            <div class="tst-google-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</div>

            <span class="tst-google-label">Google Reviews</span>

            <p class="tst-google-note mb-0">See what cadets and parents say about Sky Mentors Academy on Google.</p>

            <div class="d-flex flex-column gap-2 mt-1">

              <a href="https://www.google.com/search?q=skymentorsacademy&oq=skymentorsacademy&gs_lcrp=EgZjaHJvbWUyBggAEEUYOTIRCAEQLhgKGAsYrwEYxwEYgAQyCwgCEAAYChgLGIAEMgsIAxAAGAoYCxiABDIGCAQQRRg8MgYIBRBFGDwyBggGEEUYPDIGCAcQRRg80gEJMTMzOTBqMGo3qAIAsAIA&sourceid=chrome&source=chrome.ob&ie=UTF-8#lrd=0x396dc96ebc9c68ef:0xd895a03d29d5bb1a,3,,,," target="_blank" rel="noopener" class="btn btn-outline-navy btn-sm">Read our Google reviews</a>

            </div>

          </article>

        </div>

      </div>

    </section>



    <!-- ============ ENROLL: form + brand film ============ -->

    <section class="section-pad cta-band" id="enroll">

      <div class="container">

        <div class="row g-5 align-items-center">

          <div class="col-lg-6">

            <h2 style="font-size:clamp(1.9rem,3.4vw,2.7rem)" class="mb-3">Start your DGCA ground school journey</h2>

            <p class="lede mb-4">

              Leave your details, and our admissions team will call you with batch dates, fee structure

              and a free counselling session. We get back to you within one working day, and your

              information is never shared.

            </p>



            <div class="cta-video">

              <video muted loop playsinline preload="none" aria-label="Sky Mentors Academy brand film" poster="<?= asset('img/Sky-Mentors-Academy-Logo-1-Copy.png') ?>" id="brandFilm">

                <source src="<?= asset('video/Sequence-02_1-1.mp4') ?>" type="video/mp4">

              </video>

            </div>

          </div>



          <div class="col-lg-6">

            <div class="bg-white p-4 p-lg-5" style="border-radius:14px">

              <h3 class="mb-4" style="font-size:1.3rem">Request a callback</h3>



              <form id="enrollForm" data-source="homepage" novalidate>

                <div class="row g-3">

                  <div class="col-md-6">

                    <label class="form-label" for="fName">Full name</label>

                    <input type="text" class="form-control" id="fName" name="name" required autocomplete="name" placeholder="Your full name">

                    <div class="invalid-feedback">Please enter your name.</div>

                  </div>

                  <div class="col-md-6">

                    <label class="form-label" for="fPhone">Phone number</label>

                    <input type="tel" class="form-control" id="fPhone" name="phone" required autocomplete="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number">

                    <div class="invalid-feedback">Enter a valid 10-digit mobile number.</div>

                  </div>

                  <div class="col-12">

                    <label class="form-label" for="fEmail">Email address</label>

                    <input type="email" class="form-control" id="fEmail" name="email" required autocomplete="email" placeholder="you@example.com">

                    <div class="invalid-feedback">Enter a valid email address.</div>

                  </div>

                  <div class="col-12">

                    <label class="form-label" for="fCourse">Programme of interest</label>

                    <select class="form-select" id="fCourse" name="course" required>

                      <option value="">Select a programme</option>

                      <option>DGCA Ground Training</option>

                      <option>Cadet Pilot Program</option>

                      <option>Flight Training Guidance</option>

                      <option>Airline Prep</option>

                      <option>Type Rating</option>

                      <option>Not sure yet, please advise</option>

                    </select>

                    <div class="invalid-feedback">Please choose a programme.</div>

                  </div>

                  <div class="col-12">

                    <label class="form-label" for="fMsg">Message <span class="fw-normal text-muted">(optional)</span></label>

                    <textarea class="form-control" id="fMsg" name="message" rows="3" placeholder="Tell us about your current qualification"></textarea>

                  </div>

                  <div class="col-12">

                    <button type="submit" class="btn btn-brand w-100 btn-lg" id="submitBtn">Request callback</button>

                    <p class="form-text mt-2 mb-0">We reply within one working day. Your details are never shared.</p>

                  </div>

                </div>



                <div class="alert alert-success mt-3 mb-0 d-none" id="formOk" role="status">

                  Thank you. Our admissions team will call you within one working day.

                </div>

                <div class="alert alert-danger mt-3 mb-0 d-none" id="formErr" role="alert">

                  Something went wrong. Please call us at +91 70230 22520.

                </div>

              </form>

            </div>

          </div>

        </div>

      </div>

    </section>



  </main>



  <?php require __DIR__ . '/includes/footer.php'; ?>

</body>



</html>
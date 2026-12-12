<?php

require __DIR__ . '/../includes/config.php';



// Shared by the visible FAQ accordion and the FAQPage JSON-LD below.

$faqs = [

  [

    '1. What is the eligibility for commercial pilot training in India?',

    'For commercial pilot training in India, you need to be at least 17 to begin training and 18 to hold a CPL. Students may also use <strong>NIOS</strong> qualifications where applicable, provided they meet the required academic criteria. You must pass a Class 2 medical before starting flight training and progress to Class 1 medical certification for the CPL. You also need to meet <strong>ICAO-compliant</strong> English Language Proficiency Level 4 requirements.'

  ],

  [

    '2. How much does commercial pilot training cost India?',

    'Commercial pilot training in India typically costs &#8377;60&ndash;80 lakh. This covers ground school, 200 flying hours, simulator sessions and licence fees. Type rating is a separate step after your CPL and costs about &#8377;12&ndash;25 lakh or more. Treat this as a planning range, not a fixed quote; your actual cost depends on the flying school you choose, the number of exam attempts and the hours you need. Ask our admissions team for a written breakdown.'

  ],

  [

    '3. Can I become a pilot in 40 lakhs?',

    '&#8377;40 lakh may not be enough to cover the complete <strong>commercial pilot training cost in India.</strong> The final cost depends on the flying hours, aircraft used, training structure and additional licensing requirements. If the programme includes aircraft such as the <strong>Tecnam P2006T</strong> or Piper Seneca for multi-engine training, these costs should be included when calculating the total budget.'

  ],

  [

    '4. How long does commercial pilot training take in India?',

    'Ground school takes 6&ndash;8 months; the full CPL pathway, including flying, usually takes 18&ndash;24 months, depending on exams, weather and aircraft availability.'

  ],

  [

    '5. Does Sky Mentors Academy provide flying training?',

    'Our ground classes run at our Jaipur campus. The 200 flying hours are completed at partner flying schools, and we guide you in choosing the right DGCA-approved flying school for your training.'

  ],

  [

    '6. How many flying hours are needed for a CPL in India?',

    'For <strong>CPL duration India,</strong> DGCA requires a minimum of 200 flying hours (Day and Night, Single 185 Hours and 15 Hours Multi Engine). The <strong>CPL training duration India</strong> includes 100 hours as Pilot in Command (mandatory) and 40 hours of instrument time.'

  ],

  [

    '7. Which is better, CPL training in India or abroad?',

    'All training programmes offer distinct advantages. Training in India keeps costs and logistics simpler and avoids a separate licence-conversion step. Training abroad can offer faster hour-building and different airspace exposure but may include license conversion if required.'

  ],

  [

    '8. Do Indian flying schools follow a DGCA-approved syllabus?',

    'Yes, all DGCA-approved FTOs follow the <a href="https://www.dgca.gov.in/">official DGCA syllabus</a> covering theory subjects and tests with a minimum of 200 flight hours.'

  ],

  [

    '9. Can I get a Multi-Engine Rating India?',

    'Yes, DGCA-approved schools offer Multi-Engine training on aircraft like the Tecnam P2006T or Piper Seneca, Diamond DA42 and many more, after basic CPL flying is complete.'

  ],

  [

    '10. Is NIOS valid for pilot training eligibility?',

    "Yes. If you didn't take Physics and Maths at school, NIOS (National Institute of Open Schooling) is a DGCA-recognised way to complete them before starting flight training."

  ],

  [

    '11. Are women eligible for commercial pilot training in India?',

    'Yes, <strong>women pilots in India</strong> eligibility requirements are the same. India has the highest number of women airline pilots globally.'

  ],

  [

    '12. Can I become a pilot if I wear spectacles?',

    'Yes. DGCA allows corrected vision (glasses or contact lenses) for a Class 1 medical, as long as your corrected vision meets the required standard. The exact limits are assessed by an authorised Medical Examiner during your medical.'

  ],

  [

    '13. Does Sky Mentors offer any scholarships?',

    'Yes we do, please contact academy for details.'

  ],

];

?>

<!DOCTYPE html>

<html lang="en-IN">



<head>

  <?php require __DIR__ . '/../includes/gtag.php'; ?>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Commercial Pilot Course & Training Cost in India | CPL</title>

  <meta name="description" content="Commercial pilot course in India with DGCA ground classes, flight training guidance, simulator practice and a clear CPL cost breakdown. Enquiry now!">

  <meta name="keywords" content="best commercial pilot training in india, commercial pilot training, CPL training India, commercial pilot licence course, CPL cost India, DGCA CPL">

  <link rel="canonical" href="https://skymentorsacademy.com/commercial-pilot-training-india/">

  <meta name="robots" content="index, follow, max-image-preview:large">

  <meta property="og:type" content="website">

  <meta property="og:locale" content="en_IN">

  <meta property="og:site_name" content="Sky Mentors Academy">

  <meta property="og:title" content="Best Commercial Pilot Training in India | CPL Course">

  <meta property="og:description" content="Mentor-led commercial pilot training in India: DGCA ground school, 200 guided flying hours, simulator sessions, full CPL cost breakdown and airline selection prep.">

  <meta property="og:url" content="https://skymentorsacademy.com/commercial-pilot-training-india/">

  <meta property="og:image" content="https://skymentorsacademy.com/assets/img/sky-og-commercial-pilot-training-india.jpg">

  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" href="<?= asset('img/fevi-270x270.jpg') ?>" sizes="any">

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">



  <!-- Block 1: Course Schema -->

  <script type="application/ld+json">

    {

      "@context": "https://schema.org",

      "@type": "Course",

      "@id": "https://skymentorsacademy.com/commercial-pilot-training-india/#course",

      "name": "Commercial Pilot Licence (CPL) Training",

      "description": "Mentor-led CPL pathway covering ground classes on the DGCA syllabus at our Jaipur campus, 200 flying hours at partner flying schools, simulator sessions and airline selection preparation.",

      "url": "https://skymentorsacademy.com/commercial-pilot-training-india/",

      "inLanguage": "en-IN",

      "provider": {

        "@id": "https://skymentorsacademy.com/#organization"

      },

      "hasCourseInstance": {

        "@type": "CourseInstance",

        "courseMode": "onsite",

        "location": {

          "@type": "Place",

          "name": "Sky Mentors Academy, Jaipur",

          "address": {

            "@type": "PostalAddress",

            "addressLocality": "Jaipur",

            "addressRegion": "Rajasthan",

            "addressCountry": "IN"

          }

        }

      }

    }

  </script>



  <!-- Block 2: BreadcrumbList -->

  <script type="application/ld+json">

    {

      "@context": "https://schema.org",

      "@type": "BreadcrumbList",

      "@id": "https://skymentorsacademy.com/commercial-pilot-training-india/#breadcrumb",

      "itemListElement": [{

          "@type": "ListItem",

          "position": 1,

          "name": "Home",

          "item": "https://skymentorsacademy.com/"

        },

        {

          "@type": "ListItem",

          "position": 2,

          "name": "Commercial Pilot Training in India",

          "item": "https://skymentorsacademy.com/commercial-pilot-training-india/"

        }

      ]

    }

  </script>



  <!-- Block 3: WebPage -->

  <script type="application/ld+json">

    {

      "@context": "https://schema.org",

      "@type": "WebPage",

      "@id": "https://skymentorsacademy.com/commercial-pilot-training-india/#webpage",

      "url": "https://skymentorsacademy.com/commercial-pilot-training-india/",

      "name": "Best Commercial Pilot Training in India | CPL Course | Sky Mentors Academy",

      "description": "Mentor-led commercial pilot training in India: DGCA ground school, 200 guided flying hours, simulator sessions, full CPL cost breakdown and airline selection prep.",

      "inLanguage": "en-IN",

      "isPartOf": {

        "@id": "https://skymentorsacademy.com/#website"

      },

      "about": {

        "@id": "https://skymentorsacademy.com/commercial-pilot-training-india/#course"

      },

      "breadcrumb": {

        "@id": "https://skymentorsacademy.com/commercial-pilot-training-india/#breadcrumb"

      },

      "publisher": {

        "@id": "https://skymentorsacademy.com/#organization"

      },

      "primaryImageOfPage": {

        "@type": "ImageObject",

        "url": "https://skymentorsacademy.com/assets/img/sky-og-commercial-pilot-training-india.jpg"

      }

    }

  </script>



  <!-- Block 4: FAQPage -->

  <script type="application/ld+json">

    {

      "@context": "https://schema.org",

      "@type": "FAQPage",

      "@id": "https://skymentorsacademy.com/commercial-pilot-training-india/#faq",

      "mainEntity": [{

          "@type": "Question",

          "name": "What is the eligibility for commercial pilot training in India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "For commercial pilot training in India, you need to be at least 17 to begin training and 18 to hold a CPL. Students may also use NIOS qualifications where applicable, provided they meet the required academic criteria. You must pass a Class 2 medical before starting flight training and progress to Class 1 medical certification for the CPL. You also need to meet ICAO-compliant English Language Proficiency Level 4 requirements."

          }

        },

        {

          "@type": "Question",

          "name": "How much does commercial pilot training cost India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Full CPL training, including ground school, 200 flying hours, simulator sessions and licence fees, typically runs in the ₹60-80 lakh range. Type rating is a separate cost."

          }

        },

        {

          "@type": "Question",

          "name": "Can I become a pilot in 40 lakhs?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "₹40 lakh may not be enough to cover the complete commercial pilot training cost in India. The final cost depends on the flying hours, aircraft used, training structure and additional licensing requirements. If the programme includes aircraft such as the Tecnam P2006T or Piper Seneca for multi-engine training, these costs should be included when calculating the total budget."

          }

        },

        {

          "@type": "Question",

          "name": "How long does commercial pilot training take in India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Ground school takes 6–8 months; the full CPL pathway, including flying, usually takes 18–24 months, depending on exams, weather and aircraft availability."

          }

        },

        {

          "@type": "Question",

          "name": "Does Sky Mentors Academy provide flying training?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Our ground classes run at our Jaipur campus. The 200 flying hours are completed at partner flying schools, and we guide you in choosing the right DGCA-approved flying school for your training."

          }

        },

        {

          "@type": "Question",

          "name": "How many flying hours are needed for a CPL in India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "For CPL duration India, DGCA requires a minimum of 200 flying hours (Day and Night, Single 185 Hours and 15 Hours Multi Engine). The CPL training duration India includes 100 hours as Pilot in Command (mandatory) and 40 hours of instrument time."

          }

        },

        {

          "@type": "Question",

          "name": "Which is better, CPL training in India or abroad?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "All training programmes offer distinct advantages. Training in India keeps costs and logistics simpler and avoids a separate licence-conversion step. Training abroad can offer faster hour-building and different airspace exposure but may include license conversion if required."

          }

        },

        {

          "@type": "Question",

          "name": "Do Indian flying schools follow a DGCA-approved syllabus?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes, all DGCA-approved FTOs follow the official DGCA syllabus covering theory subjects and tests with a minimum of 200 flight hours."

          }

        },

        {

          "@type": "Question",

          "name": "Can I get a Multi-Engine Rating India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes, DGCA-approved schools offer Multi-Engine training on aircraft like the Tecnam P2006T or Piper Seneca, Diamond DA42 and many more, after basic CPL flying is complete."

          }

        },

        {

          "@type": "Question",

          "name": "Is NIOS valid for pilot training eligibility?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes. If you didn't take Physics and Maths at school, NIOS (National Institute of Open Schooling) is a DGCA-recognised way to complete them before starting flight training."

          }

        },

        {

          "@type": "Question",

          "name": "Are women eligible for commercial pilot training in India?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes, women pilots in India eligibility requirements are the same. India has the highest number of women airline pilots globally."

          }

        },

        {

          "@type": "Question",

          "name": "Can I become a pilot if I wear spectacles?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes. DGCA allows corrected vision (glasses or contact lenses) for a Class 1 medical, as long as your corrected vision meets the required standard. The exact limits are assessed by an authorised Medical Examiner during your medical."

          }

        },

        {

          "@type": "Question",

          "name": "Does Sky Mentors offer any scholarships?",

          "acceptedAnswer": {

            "@type": "Answer",

            "text": "Yes we do, please contact academy for details."

          }

        }

      ]

    }

  </script>

</head>



<body>



  <?php require __DIR__ . '/../includes/header.php'; ?>



  <main id="main">



    <!-- ============ HERO ============ -->

    <section class="page-head page-head-pass">

      <div class="container">

        <nav aria-label="Breadcrumb">

          <ol class="breadcrumb">

            <li class="breadcrumb-item"><a href="<?= url('/') ?>">Home</a></li>

            <li class="breadcrumb-item active" aria-current="page">Commercial Pilot Training in India</li>

          </ol>

        </nav>



        <div class="row align-items-center g-4">

          <div class="col-lg-7">

            <span class="text-uppercase fw-bold" style="letter-spacing:.14em;color:var(--orange-soft);font-size:.78rem">

              Commercial Pilot Training &middot; India

            </span>

            <h1 class="svc-display mt-2">Best Commercial Pilot Training in India</h1>

            <p>Sky Mentors Academy provides mentor-led ground classes on the DGCA syllabus at our Jaipur campus, and guides you through your 200 flying hours at partner flying schools. Mentored by Senior Commander Siddharth Sharma.</p>



            <div class="d-flex flex-wrap gap-2 mt-4">

              <button type="button" class="btn btn-brand btn-lg">Reserve Your Seat</button>

              <a href="#journey" class="btn btn-outline-light btn-lg">See the Full Journey</a>

            </div>

          </div>



          <div class="col-lg-5">

            <div class="pass-scene">

              <div class="pass-flip" id="passFlip">



                <div class="pass-face front">

                  <span class="pass-notch left"></span><span class="pass-notch right"></span>

                  <div class="pass-top">

                    <div>

                      <span class="pass-sub">Boarding Pass &middot; Cadet Programme</span>

                      <div class="pass-title">Sky Mentors Academy</div>

                    </div>

                    <svg class="pass-plane" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">

                      <path d="M232.7,158.5a8,8,0,0,1-9.9,5.5L165,147.9,136.9,212a8,8,0,0,1-14.6-.2L96.6,152.1,37,166.4a8,8,0,0,1-8.7-12.6l31.9-35.9L24.8,79.6a8,8,0,0,1,8.4-13.2L94.3,84.7,146,29.4a8,8,0,0,1,13.6,3.2l16.7,66.8,60.9,15.5A8,8,0,0,1,232.7,158.5Z" />

                    </svg>

                  </div>



                  <div class="pass-invest">

                    <span><span class="lbl">Total investment</span><span class="val">&#8377;60L&ndash;80L</span></span>

                    <button type="button" class="pass-flipbtn" id="passFlipBtn" aria-controls="passFlip">

                      &#8635; Flip for details

                    </button>

                  </div>



                  <div class="pass-grid">

                    <div><span class="k">Batch size</span><span class="v">10&ndash;15 cadets</span></div>

                    <div><span class="k">Ground school</span><span class="v">6&ndash;8 months</span></div>

                    <div><span class="k">Full pathway</span><span class="v">18&ndash;24 months</span></div>

                    <div><span class="k">Flying hours</span><span class="v">200 hrs guided</span></div>

                    <div style="grid-column:1/-1"><span class="k">Chief mentor</span><span class="v">Cdr. Siddharth Sharma</span></div>

                  </div>



                  <div class="pass-qr">

                    <img src="<?= asset('img/sky-mentors-gmb-qr-code.png') ?>" alt="Scan to visit Sky Mentors Academy on Google" width="84" height="84" loading="lazy">

                    <span class="pass-qr-label">Visit Our Center</span>

                  </div>

                </div>



                <div class="pass-face back">

                  <button type="button" class="pass-flipbtn" id="passFlipBackBtn" aria-controls="passFlip">&#8635; Flip back</button>

                  <p class="pass-back-head mt-3">Fare breakdown &mdash; what &#8377;60L&ndash;80L includes</p>



                  <div class="pass-back-head" style="color:#14663a">Covered</div>

                  <ul class="pass-back-list covered">

                    <li>Ground school + 1000+ mock tests</li>

                    <li>10 simulator sessions, basic to jet</li>

                    <li>Guided 200-hr flying at partner FTOs</li>

                    <li>Type rating prep &mdash; A320 / B737 / ATR72</li>

                    <li>Airline selection prep &amp; mock boards</li>

                  </ul>



                  <div class="pass-back-head" style="color:var(--orange-ink)">Typically additional</div>

                  <ul class="pass-back-list extra">

                    <li>Extra flying hours beyond minimum</li>

                    <li>DGCA exam &amp; re-attempt fees</li>

                    <li>Accommodation &amp; living costs</li>

                    <li>Medicals and personal insurance</li>

                  </ul>

                </div>



              </div>

            </div>

          </div>

        </div>



        <div class="svc-stats svc-stats-6">

          <div class="svc-stat"><b>1000+</b><span>Topic-wise Mock Tests</span></div>

          <div class="svc-stat"><b>5</b><span>Partner Flying Schools</span></div>

          <div class="svc-stat"><b>10</b><span>Simulator Sessions</span></div>

          <div class="svc-stat"><b>10-15</b><span>Cadets Per Batch</span></div>

          <div class="svc-stat"><b>3</b><span>Airlines Flown by senior mentor</span></div>

          <div class="svc-stat"><b>99%</b><span>Pass Rate</span></div>

        </div>

      </div>

    </section>



    <!-- ============ ELIGIBILITY ============ -->

    <section class="section-pad" id="eligibility">

      <div class="container">

        <div class="row mb-4">

          <div class="col-12">

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem)">Commercial Pilot Training Eligibility in India</h2>

            <p class="lede lede-collapsible" style="max-width:none">CPL eligibility in India comes down to six checks, like age, education,

              medical fitness, passport, police clearance and English proficiency. If you don&rsquo;t have one of these,

              your journey doesn&rsquo;t end - it just gets reordered.</p>

            <button type="button" class="lede-toggle" data-lede-toggle>Read more</button>

          </div>

        </div>



        <div class="req-grid">

          <article class="req-card">

            <span class="req-badge" aria-hidden="true">

              <svg width="19" height="19" viewBox="0 0 256 256" fill="currentColor">

                <path d="M230.92,212c-15.23-26.33-38.7-45.21-66.09-54.16a72,72,0,1,0-73.66,0C63.78,166.79,40.31,185.67,25.08,212a8,8,0,1,0,13.85,8c18.84-32.56,52.14-52,89.07-52s70.23,19.44,89.07,52a8,8,0,1,0,13.85-8ZM72,96a56,56,0,1,1,56,56A56.06,56.06,0,0,1,72,96Z" />

              </svg>

            </span>

            <span class="req-num">Requirement 01</span>

            <h3>Age</h3>

            <p>You can start ground school at 17, but the CPL itself isn&rsquo;t issued until you turn 18.</p>

          </article>

          <article class="req-card">

            <span class="req-badge" aria-hidden="true">

              <svg width="19" height="19" viewBox="0 0 256 256" fill="currentColor">

                <path d="M213.66,82.34l-56-56A8,8,0,0,0,152,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V88A8,8,0,0,0,213.66,82.34ZM160,51.31,188.69,80H160ZM200,216H56V40h88V88a8,8,0,0,0,8,8h48V216Zm-24-72a8,8,0,0,1-8,8H88a8,8,0,0,1,0-16h80A8,8,0,0,1,176,144Zm0,32a8,8,0,0,1-8,8H88a8,8,0,0,1,0-16h80A8,8,0,0,1,176,176Zm0-64a8,8,0,0,1-8,8H88a8,8,0,0,1,0-16h80A8,8,0,0,1,176,112Z" />

              </svg>

            </span>

            <span class="req-num">Requirement 02</span>

            <h3>Education</h3>

            <p>10+2 with Physics and Maths, 50% aggregate minimum. If PCM wasn&rsquo;t part of your

              schooling, <a href="http://www.nios.ac.in/">NIOS</a> lets you complete it separately.</p>

          </article>

          <article class="req-card">

            <span class="req-badge" aria-hidden="true">

              <svg width="19" height="19" viewBox="0 0 256 256" fill="currentColor">

                <path d="M208,40H48A16,16,0,0,0,32,56V200a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V56A16,16,0,0,0,208,40Zm0,160H48V56H208V200ZM160,120a8,8,0,0,1-8,8H136v16a8,8,0,0,1-16,0V128H104a8,8,0,0,1,0-16h16V96a8,8,0,0,1,16,0v16h16A8,8,0,0,1,160,120Zm16,40a8,8,0,0,1-8,8H88a8,8,0,0,1,0-16h80A8,8,0,0,1,176,160Z" />

              </svg>

            </span>

            <span class="req-num">Requirement 03</span>

            <h3>Medical Fitness</h3>

            <p>A DGCA empanelled doctor must issue your Class 2 medical at the start of training and a valid Class 1 medical before flight training.</p>

          </article>

          <article class="req-card">

            <span class="req-badge" aria-hidden="true">

              <svg width="19" height="19" viewBox="0 0 256 256" fill="currentColor">

                <path d="M216,32H40A16,16,0,0,0,24,48V208a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V48A16,16,0,0,0,216,32Zm0,176H40V48H216V208ZM172,84a24,24,0,1,1-24-24A24,24,0,0,1,172,84Zm12,72a8,8,0,0,1-16,0,20,20,0,0,0-40,0,8,8,0,0,1-16,0,35.94,35.94,0,0,1,17.51-30.94,32,32,0,1,1,37,0A35.94,35.94,0,0,1,184,156Zm-16-92a8,8,0,0,1,0,16H60a8,8,0,0,1,0-16Zm0,32a8,8,0,0,1,0,16H60a8,8,0,0,1,0-16Z" />

              </svg>

            </span>

            <span class="req-num">Requirement 04</span>

            <h3>Valid Passport</h3>

            <p>Needed for identification, and essential if any part of your training or type rating

              happens outside India.</p>

          </article>

          <article class="req-card">

            <span class="req-badge" aria-hidden="true">

              <svg width="19" height="19" viewBox="0 0 256 256" fill="currentColor">

                <path d="M208,40H48A16,16,0,0,0,32,56V114.8c0,89.6,75.8,119.3,91,124.3a15.8,15.8,0,0,0,10,0c15.2-5,91-34.7,91-124.3V56A16,16,0,0,0,208,40Zm-24.7,69.7-56,56a8.1,8.1,0,0,1-11.3,0l-24-24a8,8,0,0,1,11.3-11.3L120,147.1l50.3-50.4a8.1,8.1,0,0,1,11.4,11.4Z" />

              </svg>

            </span>

            <span class="req-num">Requirement 05</span>

            <h3>Police Clearance</h3>

            <p>Every Indian FTO requires a Police Clearance Certificate issued within the last

              6 months before you can begin flight training.</p>

          </article>

          <article class="req-card">

            <span class="req-badge" aria-hidden="true">

              <svg width="19" height="19" viewBox="0 0 256 256" fill="currentColor">

                <path d="M128,176a48.05,48.05,0,0,0,48-48V64a48,48,0,0,0-96,0v64A48.05,48.05,0,0,0,128,176ZM96,64a32,32,0,0,1,64,0v64a32,32,0,0,1-64,0Zm40,143.6V232a8,8,0,0,1-16,0V207.6A80.11,80.11,0,0,1,48,128a8,8,0,0,1,16,0,64,64,0,0,0,128,0,8,8,0,0,1,16,0A80.11,80.11,0,0,1,136,207.6Z" />

              </svg>

            </span>

            <span class="req-num">Requirement 06</span>

            <h3>English Proficiency</h3>

            <p>Flight operations and radio telephony call for <a href="https://www.icao.int/operational-safety/language-proficency">ICAO Level 4 English proficiency</a>,

              which gets assessed as part of your training.</p>

          </article>

        </div>



        <div class="text-center mt-4">

          <button type="button" class="btn btn-brand btn-lg">Check Your Eligibility</button>

        </div>

      </div>

    </section>



    <!-- ============ COST BREAKDOWN ============ -->

    <section class="section-pad bg-tint" id="cost">

      <div class="container">

        <div class="row mb-4">

          <div class="col-12">

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem)">Sky Mentors&rsquo; Commercial Pilot Course Overview (Cost Breakdown)</h2>

            <p class="lede lede-collapsible" style="max-width:none">Commercial Pilot Training India cost typically ranges from <strong>&#8377;60 lakh to &#8377;80 lakh</strong>,

              covering flight training. Pilot training fees in India break down below by component. Multi-engine

              training is usually included; type rating comes as a separate step after your CPL. A cadet programme

              can be another pathway which is important.</p>

            <button type="button" class="lede-toggle" data-lede-toggle>Read more</button>

          </div>

        </div>



        <div class="data-table-wrap">

          <div class="data-table-scroll">

            <table class="data-table">

              <caption class="visually-hidden">Full CPL pathway cost, by component</caption>

              <thead>

                <tr>

                  <th scope="col">Component</th>

                  <th scope="col">What it covers</th>

                  <th scope="col">Cost</th>

                </tr>

              </thead>

              <tbody>

                <tr>

                  <td class="dt-head">Medicals (Class 1/2)</td>

                  <td data-label="What it covers">Your initial medical certification, plus renewals if training runs long enough to need them</td>

                  <td class="dt-cost" data-label="Cost"><b>class 1</b> - 10k-25k<br><b>class 2</b> - 8k-10k</td>

                </tr>

                <tr>

                  <td class="dt-head">Ground school For DGCA subjects</td>

                  <td data-label="What it covers">DGCA theory instruction, study materials and topic-wise mock testing</td>

                  <td class="dt-cost" data-label="Cost">&#8377;2.5L - 4L</td>

                </tr>

                <tr>

                  <td class="dt-head">DGCA exam &amp; licensing fees</td>

                  <td data-label="What it covers">Exam fees for each paper, plus administrative and processing charges</td>

                  <td class="dt-cost" data-label="Cost">&#8377;50k - 1.5L</td>

                </tr>

                <tr>

                  <td class="dt-head">200 Hrs of Flying school</td>

                  <td data-label="What it covers">Ground classes run at Sky Mentors Academy. The 200 flying hours are completed at a partner flying school, and this is the largest part of the cost.</td>

                  <td class="dt-cost" data-label="Cost">&#8377;55L - 70L</td>

                </tr>

                <tr>

                  <td class="dt-head">Equipment &amp; misc</td>

                  <td data-label="What it covers">Your headset, ipad, uniform, charts and logbook</td>

                  <td class="dt-cost" data-label="Cost">&#8377;1L - 3L</td>

                </tr>

                <tr>

                  <td class="dt-head">Type rating (A320 / B737 / ATR 72)</td>

                  <td data-label="What it covers">Comes after your CPL is issued, as a distinct step; it falls outside the range below</td>

                  <td class="dt-cost" data-label="Cost">&#8377;12L - 25L+</td>

                </tr>

              </tbody>

              <tfoot>

                <tr>

                  <td colspan="2">Adds Up To, Before Type Rating</td>

                  <td data-label="Cost">&#8377;60L&ndash;80L</td>

                </tr>

              </tfoot>

            </table>

          </div>

        </div>



        <p class="table-caption"><em>

            Treat these as a planning range, not a fixed quote; your actual cost will depend on the flying

            school you choose, how many exam attempts you need and extra flying hours. Get a written

            breakdown from admissions before you enrol.

          </em></p>

      </div>

    </section>



    <!-- ============ CURRICULUM STAGES ============ -->

    <section class="section-pad" id="curriculum">

      <div class="container">

        <div class="row mb-4">

          <div class="col-12">

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem)">CPL Course Stages, From Ground Class to Cockpit</h2>

            <p class="lede lede-collapsible" style="max-width:none">Sky Mentors, the best Pilot Training Institute in India, structures its CPL course stages into six parts — from DGCA theory ground class to CPL flying training and multi-engine rating, ending with the final checkride. Stage 1 (ground classes) is held at Sky Mentors Academy in Jaipur, and the flying stages take place at partner flying schools. Along the way, you'll build skills for real cockpit situations, not just exams.</p>

            <button type="button" class="lede-toggle" data-lede-toggle>Read more</button>

          </div>

        </div>



        <div class="stair-track stair-track-6" id="stairTrack">

          <button type="button" class="stair" data-stage="1" data-short="Ground Classes">

            <span class="stair-badge" aria-hidden="true"></span>

            <div class="stair-head">

              <span class="stage-tag">Stage 01</span>

              <h3>DGCA Theory Ground Class</h3>

              <div class="stair-meta">

                <span><b>Duration</b>6-8 Month</span>

              </div>

              <ul class="stair-topics">

                <li>Air Navigation</li>

                <li>Air Meteorology</li>

                <li>Air Regulations</li>

                <li>RTR Ground Classes</li>

                <li>Technical General and Technical specific</li>

              </ul>

            </div>

            <div class="stair-foot">Ground Classes</div>

          </button>



          <button type="button" class="stair" data-stage="2" data-short="SPL + FRTOL(R)">

            <span class="stair-badge" aria-hidden="true"></span>

            <div class="stair-head">

              <span class="stage-tag">Stage 02</span>

              <h3>SPL + FRTOL(R)</h3>

              <div class="stair-meta">

                <span><b>Duration</b>1 Month</span>

                <span><b>Flying Hrs</b>0 hrs</span>

              </div>

              <ul class="stair-topics">

                <li>Theory subjects and Radio telephony fundamentals</li>

                <li>Pre-flight briefing practice</li>

                <li>With the chief instructor SPL + FRTOL(R)</li>

              </ul>

            </div>

            <div class="stair-foot">SPL + FRTOL(R)</div>

          </button>



          <button type="button" class="stair" data-stage="3" data-short="Solo Release">

            <span class="stair-badge" aria-hidden="true"></span>

            <div class="stair-head">

              <span class="stage-tag">Stage 03</span>

              <h3>Initial Flying + Solo Release</h3>

              <div class="stair-meta">

                <span><b>Duration</b>1 Month</span>

                <span><b>Flying Hrs</b>0-25</span>

              </div>

              <ul class="stair-topics">

                <li>Aircraft and area familiarization</li>

                <li>Basic flying concepts and circuit flying with instructor</li>

                <li>Solo release checks</li>

              </ul>

            </div>

            <div class="stair-foot">Solo Release</div>

          </button>



          <button type="button" class="stair" data-stage="4" data-short="Solo Flight">

            <span class="stair-badge" aria-hidden="true"></span>

            <div class="stair-head">

              <span class="stage-tag">Stage 04</span>

              <h3>Solo Flight Training</h3>

              <div class="stair-meta">

                <span><b>Duration</b>2-3 Months</span>

                <span><b>Flying Hrs</b>10-20</span>

              </div>

              <ul class="stair-topics">

                <li>Circuit patterns</li>

                <li>Take-off and landing practice</li>

                <li>Sector familiarization and solo flying</li>

              </ul>

            </div>

            <div class="stair-foot">Solo Flight</div>

          </button>



          <button type="button" class="stair" data-stage="5" data-short="Hour Building">

            <span class="stair-badge" aria-hidden="true"></span>

            <div class="stair-head">

              <span class="stage-tag">Stage 05</span>

              <h3>Hour Building + Checks</h3>

              <div class="stair-meta">

                <span><b>Duration</b>6 Mo</span>

                <span><b>Flying Hrs</b>20-185 (Day and Night)</span>

              </div>

              <ul class="stair-topics">

                <li>Cross-country navigation</li>

                <li>Instrument-flying practice</li>

                <li>CFI progress checks</li>

                <li>Hour Building</li>

              </ul>

            </div>

            <div class="stair-foot">Hour Building</div>

          </button>



          <button type="button" class="stair" data-stage="6" data-short="Multi-Engine">

            <span class="stair-badge" aria-hidden="true"></span>

            <div class="stair-head">

              <span class="stage-tag">Stage 06</span>

              <h3>Multi-Engine Rating + Checks</h3>

              <div class="stair-meta">

                <span><b>Duration</b>2 Mo</span>

                <span><b>Flying Hrs</b>185-200</span>

              </div>

              <ul class="stair-topics">

                <li>Asymmetric-flight handling and multi-engine procedures</li>

                <li>Engine-failure drills</li>

                <li>DGCA skill test and multi-engine rating endorsement</li>

              </ul>

            </div>

            <div class="stair-foot">Multi-Engine</div>

          </button>

        </div>



        <p id="stairHint">&uarr; Click a stage to mark your progress &mdash; the final stage reveals what you walk away with</p>

      </div>

    </section>



    <!-- Stage 5 completion modal: appears once the last stage is clicked -->

    <div class="stage-modal" id="stageModal" aria-hidden="true">

      <div class="stage-modal-card">

        <button type="button" class="stage-modal-close" id="stageModalClose" aria-label="Close">&times;</button>

        <span class="stage-modal-icon" aria-hidden="true">

          <svg width="26" height="26" viewBox="0 0 256 256" fill="currentColor">

            <path d="M232.7,158.5a8,8,0,0,1-9.9,5.5L165,147.9,136.9,212a8,8,0,0,1-14.6-.2L96.6,152.1,37,166.4a8,8,0,0,1-8.7-12.6l31.9-35.9L24.8,79.6a8,8,0,0,1,8.4-13.2L94.3,84.7,146,29.4a8,8,0,0,1,13.6,3.2l16.7,66.8,60.9,15.5A8,8,0,0,1,232.7,158.5Z" />

          </svg>

        </span>

        <h3>Wheels Up. You&rsquo;re a Licensed Commercial Pilot.</h3>

        <p>200 hours logged, Multi-Engine endorsed, CPL in hand. Type Rating is the next runway.</p>

        <div class="stage-modal-stats">

          <div><span class="v">200 Hrs</span><span class="l">Logged</span></div>

          <div><span class="v">CPL + ME</span><span class="l">Licence held</span></div>

          <div><span class="v">Type Rating</span><span class="l">Next step</span></div>

        </div>

      </div>

    </div>



    <!-- ============ JOURNEY: 8 LEGS ============ -->

    <section class="section-pad bg-tint" id="journey">

      <div class="container">

        <div class="row mb-4">

          <div class="col-12">

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem)">Your Journey to Becoming a Commercial Pilot in India</h2>

            <p class="lede lede-collapsible" style="max-width:none">This is the official sequence that aspiring pilots in India follow to <strong>become a

                commercial pilot in India</strong>. The journey covers each stage of training, examination and licensing, from the

              initial <strong>SPL</strong> to the final licence requirements.</p>

            <button type="button" class="lede-toggle" data-lede-toggle>Read more</button>

          </div>

        </div>



        <div class="fuselage">

          <div id="cabinLegRow" class="window-row"></div>

        </div>

        <!-- This page's leg text; cpl-page.js falls back to its own copy (used by

         the Jaipur page) when this is absent. -->

        <script>

          window.CPL_LEGS = [{

              t: 'Medicals',

              short: 'Medicals',

              d: 'Get a valid DGCA Class 1 medical from an authorised DGCA doctor confirming you&rsquo;re fit for professional flying.',

              ic: '🩺'

            },

            {

              t: 'DGCA Theory Class',

              short: 'Theory Class',

              d: 'Ground school spanning Air Regulations, Navigation, Meteorology, Technical Subjects and Human Performance.',

              ic: '📘'

            },

            {

              t: 'DGCA Theory Exam',

              short: 'Theory Exam',

              d: 'Sit and pass the <a href="https://pariksha.dgca.gov.in/home" target="_blank" rel="noopener">DGCA written papers</a> before moving into practical training.',

              ic: '📝'

            },

            {

              t: 'RTR (Radio Telephony)',

              short: 'RTR',

              d: 'Finish the <a href="https://www.eservices.dot.gov.in/rtr" target="_blank" rel="noopener">RTR course and exam</a>, a mandatory radio telephony endorsement for aviation.',

              ic: '📡'

            },

            {

              t: 'Choose the Right Flight School',

              short: 'Pick FTO',

              d: 'Pick a DGCA-approved FTO from the <a href="https://skymentorsacademy.com/blog/best-pilot-training-institutes-in-india/">best pilot training institutes in India</a>, based on fleet, instructors and weather.',

              ic: '🏫'

            },

            {

              t: 'SPL Issued',

              short: 'SPL Issued',

              d: 'Comes through once initial training and checks are done, clearing you for supervised dual and solo flying.',

              ic: '🛫'

            },

            {

              t: 'FRTOL(R)',

              short: 'FRTOL(R)',

              d: "The Flight Radio Telephony Operator's Licence (RESTRICTED), issued by WPC once you've cleared the RTR exam.",

              ic: '🎙️'

            },

            {

              t: 'Flight Training to CPL',

              short: 'To CPL',

              d: 'Structured hour-building all the way to the CPL skill test, adding IR and Multi-Engine where required.',

              ic: '✈️'

            }

          ];

        </script>

        <div class="cabin-desc empty" id="cabinDesc">

          <p>Click a window above to see what it involves</p>

        </div>



        <noscript>

          <div class="leg-grid mt-4">

            <article class="leg-card">

              <h3>Medicals</h3>

              <p>Get a valid DGCA Class 1 medical from an authorised DGCA doctor confirming you&rsquo;re fit for professional flying.</p>

            </article>

            <article class="leg-card">

              <h3>DGCA Theory Class</h3>

              <p>Ground school spanning Air Regulations, Navigation, Meteorology, Technical Subjects and Human Performance.</p>

            </article>

            <article class="leg-card">

              <h3>DGCA Theory Exam</h3>

              <p>Sit and pass the <a href="https://pariksha.dgca.gov.in/home">DGCA written papers</a> before moving into practical training.</p>

            </article>

            <article class="leg-card">

              <h3>RTR (Radio Telephony)</h3>

              <p>Finish the <a href="https://www.eservices.dot.gov.in/rtr">RTR course and exam</a>, a mandatory radio telephony endorsement for aviation.</p>

            </article>

            <article class="leg-card">

              <h3>Choose the Right Flight School</h3>

              <p>Pick a DGCA-approved FTO from the <a href="https://skymentorsacademy.com/blog/best-pilot-training-institutes-in-india/">best pilot training institutes in India</a>, based on fleet, instructors and weather.</p>

            </article>

            <article class="leg-card">

              <h3>SPL Issued</h3>

              <p>Comes through once initial training and checks are done, clearing you for supervised dual and solo flying.</p>

            </article>

            <article class="leg-card">

              <h3>FRTOL(R)</h3>

              <p>The Flight Radio Telephony Operator's Licence (RESTRICTED), issued by WPC once you&rsquo;ve cleared the RTR exam.</p>

            </article>

            <article class="leg-card">

              <h3>Flight Training to CPL</h3>

              <p>Structured hour-building all the way to the CPL skill test, adding IR and Multi-Engine where required.</p>

            </article>

          </div>

        </noscript>

      </div>

    </section>



    <!-- ============ ROUTE COMPARISON ============ -->

    <section class="section-pad" id="routes">

      <div class="container">

        <div class="row mb-4">

          <div class="col-12">

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem)">Traditional CPL Vs Cadet Pilot Program</h2>

            <p class="lede lede-collapsible" style="max-width:none">There are two common routes to earning a CPL in India, and each comes with a

              different cost, timeline and approach to finding an airline job. A <a href="<?= url('/cadet-pilot-preparation-india/') ?>"><strong>cadet pilot programme in India</strong></a> may offer

              a more structured pathway, while traditional training gives students greater flexibility in choosing their

              flight school and career path.</p>

            <button type="button" class="lede-toggle" data-lede-toggle>Read more</button>

          </div>

        </div>



        <div class="data-table-wrap">

          <div class="data-table-scroll">

            <table class="data-table">

              <caption class="visually-hidden">Comparison of CPL routes</caption>

              <thead>

                <tr>

                  <th scope="col">Compare</th>

                  <th scope="col">Traditional CPL (India)</th>

                  <th scope="col">Cadet Programme</th>

                </tr>

              </thead>

              <tbody>

                <tr>

                  <td class="dt-head">Cost</td>

                  <td class="dt-cost">&#8377;60L - &#8377;80L</td>

                  <td>&#8377;98L - &#8377;1.5cr <span class="dt-note">(often airline-financed in instalments)</span></td>

                </tr>

                <tr>

                  <td class="dt-head">Duration</td>

                  <td>18-24 months</td>

                  <td>36 months (including type rating) <span class="dt-note">(tightly scheduled)</span></td>

                </tr>

                <tr>

                  <td class="dt-head">Job Path</td>

                  <td>Apply to airlines independently after licensing or other related opportunities</td>

                  <td>Built-in route to the sponsoring airline, subject to selection and bond terms</td>

                </tr>

                <tr>

                  <td class="dt-head">Best For</td>

                  <td>Aspirants who want flexibility in choosing their FTO and pace</td>

                  <td>Aspirants who want cost certainty and a defined route into one airline</td>

                </tr>

              </tbody>

            </table>

          </div>

        </div>

      </div>

    </section>



    <!-- ============ INDIA VS ABROAD ============ -->

    <section class="section-pad bg-tint" id="india-vs-abroad">

      <div class="container">

        <div class="row mb-4">

          <div class="col-12">

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem)">Commercial Pilot Training, India vs Abroad</h2>

            <p class="lede lede-collapsible" style="max-width:none">Both routes can lead to a commercial pilot licence, but the training

              experience, aircraft, timelines and requirements for working in India can differ. <strong>CPL training India

                vs abroad</strong> should therefore be assessed beyond the headline course fee.</p>

            <button type="button" class="lede-toggle" data-lede-toggle>Read more</button>

          </div>

        </div>



        <div class="data-table-wrap">

          <div class="data-table-scroll">

            <table class="data-table">

              <caption class="visually-hidden">India versus international flight training compared</caption>

              <thead>

                <tr>

                  <th scope="col">Factor</th>

                  <th scope="col">India (DGCA-approved FTOs)</th>

                  <th scope="col">International (FAA Part 141 / EASA ATO)</th>

                </tr>

              </thead>

              <tbody>

                <tr>

                  <td class="dt-head">Training Speed</td>

                  <td>Advertised as 18&ndash;24 months, though actual completion often stretches to 24&ndash;30 months because of aircraft backlogs and monsoon disruptions at some bases</td>

                  <td>Advertised timelines tend to hold up better, thanks to higher aircraft-to-student ratios and steadier flying weather at most locations</td>

                </tr>

                <tr>

                  <td class="dt-head">Flying Days</td>

                  <td>Swings sharply by state: Rajasthan and Gujarat bases log 300&ndash;320+ flying days a year, while coastal and monsoon-hit bases see noticeably fewer</td>

                  <td>Many Part 141 academies sit in high-visibility, low-traffic airspace, parts of the US Sun Belt for instance, and commonly report 300+ flying days a year</td>

                </tr>

                <tr>

                  <td class="dt-head">Training Aircraft</td>

                  <td>Cessna 172, Piper Archer, Tecnam P2006T/P-Mentor, Diamond DA42, Pipistrel aircraft</td>

                  <td>Comparable single- and multi-engine trainers, Cessna 172/152, Piper Warrior/Seminole, Diamond DA40/DA42, with fleets that tend to skew newer</td>

                </tr>

                <tr>

                  <td class="dt-head">Avionics</td>

                  <td>A mix of steam-gauge and glass-cockpit aircraft, depending on the FTO and how old its fleet is</td>

                  <td>Glass-cockpit setups (Garmin G1000/G3X) are close to the norm across most modern fleets</td>

                </tr>

                <tr>

                  <td class="dt-head">Simulators</td>

                  <td>Most approved FTOs have simulators, though the sim-to-student ratio often runs lower given the cost involved</td>

                  <td>Full-motion and ATD/FNPT simulators are more commonly built directly into the standard curriculum</td>

                </tr>

                <tr>

                  <td class="dt-head">Ground School Tools</td>

                  <td>Follows the DGCA-prescribed syllabus through classroom and textbook instruction, increasingly backed up by online prep tools</td>

                  <td>Often delivered through structured digital LMS platforms in addition to classroom teaching</td>

                </tr>

                <tr>

                  <td class="dt-head">Student Support</td>

                  <td>Varies a lot by FTO; where mentor-led guidance exists, it&rsquo;s a genuine differentiator, not something you can assume</td>

                  <td>Accommodation, visa and logistics support are frequently packaged directly into the programme</td>

                </tr>

                <tr>

                  <td class="dt-head">Stay + Food</td>

                  <td>Cost of living stays low, roughly &#8377;15,000-25,000 a month</td>

                  <td>Runs noticeably higher, around $1,500-2,500 a month depending on the country.</td>

                </tr>

                <tr>

                  <td class="dt-head">Licensing Path</td>

                  <td>A DGCA CPL is directly valid for Indian carriers; going after international jobs means a separate licence validation step</td>

                  <td>An FAA/EASA licence (foreign cpl) requires conversion into DGCA CPL with exam and a minimum-hour requirement and checks before you can fly for an Indian airline, This can add additional cost and time</td>

                </tr>

              </tbody>

            </table>

          </div>

        </div>

      </div>

    </section>



    <!-- ============ WHY SKY MENTORS ============ -->

    <section class="section-pad section-navy" id="why-us">

      <div class="container">

        <div class="row mb-4">

          <div class="col-12">

            <h2 class="mt-3 mb-3 text-white" style="font-size:clamp(1.7rem,3vw,2.4rem)">Why Choose Sky Mentors for Commercial Pilot Licence Training</h2>

            <p class="text-white-50 lede-collapsible">Sky Mentors is the <a href="https://skymentorsacademy.com/" class="link-light">best pilot training institute in India</a>

              for cadets who want more than theory. What sets the academy apart is its focus on practical

              airline expectations, guided by Senior Commander Siddharth Sharma with more than two decades

              of aviation experience.</p>

            <button type="button" class="lede-toggle" data-lede-toggle style="color:var(--orange-soft)">Read more</button>

          </div>

        </div>



        <div class="mentor-grid">

          <a class="mentor-card mentor-card-dark" href="<?= url('/author/siddharth-sharma/') ?>">

            <div class="mentor-photo-frame">

              <img src="<?= asset('img/mentor-siddharth.png') ?>" alt="Senior Commander Siddharth Sharma" loading="lazy" decoding="async">

            </div>

            <div class="mentor-copy">

              <span class="mentor-role">Chief Mentor</span>

              <h3>Senior Commander Siddharth Sharma</h3>

              <p>21 years in aviation, nearly 9,000 flying hours, and an ATPL cleared on the first

                attempt. Has operated wide-body B777 and narrow-body B737 aircraft across three leading

                Indian airlines.</p>

              <ul class="mentor-stats">

                <li>21 Yrs Command</li>

                <li>~9,000 Hrs</li>

                <li>B777 / B737</li>

              </ul>

            </div>

          </a>



          <a class="mentor-card mentor-card-dark" href="<?= url('/author/chhavi-sharma/') ?>">

            <div class="mentor-photo-frame">

              <img src="<?= asset('img/mentor-chhavi.png') ?>" alt="Major Chhavi Sharma, Founder of Sky Mentors Academy" loading="lazy" decoding="async">

            </div>

            <div class="mentor-copy">

              <span class="mentor-role">Founder &amp; Leadership Mentor</span>

              <h3>Major Chhavi Sharma</h3>

              <p>12 years of distinguished service in the Indian Army, and an alumna of the Officers

                Training Academy, Chennai. Trains the non-technical competencies, composure and command

                presence, that airline assessments test for.</p>

              <ul class="mentor-stats">

                <li>12 Yrs Army</li>

                <li>OTA Chennai</li>

                <li>CRM &amp; Interviews</li>

              </ul>

            </div>

          </a>

        </div>



        <div class="d-flex flex-wrap gap-3 mt-4">

          <button type="button" class="btn btn-brand">Speak to our Mentor</button>

        </div>

      </div>

    </section>



    <!-- ============ WHERE THIS LICENCE TRAVELS ============ -->

    <section class="section-pad bg-tint" id="recognition">

      <div class="container">

        <div class="row mb-4">

          <div class="col-12">

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem)">Where This Licence Is Recognised</h2>

            <p class="lede lede-collapsible" style="max-width:none">A DGCA-issued CPL is valid for commercial flying within India from day one.

              For pilots planning to fly internationally, the licence can be converted under

              ICAO-recognised reciprocal arrangements. The destination country's aviation authority sets

              the specific conversion requirements, so confirm the current process with DGCA and the

              relevant authority before assuming direct equivalence. Common destinations include the FAA

              in the US, EASA in Europe, CASA in Australia and CAA NZ in New Zealand &mdash; each with its

              own conversion process.</p>

            <button type="button" class="lede-toggle" data-lede-toggle>Read more</button>

          </div>

        </div>



        <div class="map-shell">

          <div class="map-head">

            <strong>Sky Mentors Global Reach</strong>

            <span>&#9992; Routes from Jaipur to key aviation regions</span>

          </div>



          <div class="map-stage">

            <!-- Real country outlines drawn with D3 + world-atlas topojson (loaded

             lazily, see the script at the bottom of this page), rather than

             an approximated dot-grid landmass. -->

            <svg viewBox="0 0 1000 460" role="img" aria-label="World map showing Sky Mentors' recognised training regions" id="worldMap"></svg>

          </div>



          <div class="map-legend">

            <button type="button" class="region-card" data-location="India"><span class="cc">IN</span><span class="name">India</span></button>

            <button type="button" class="region-card" data-location="South Africa"><span class="cc">ZA</span><span class="name">South Africa</span></button>

            <button type="button" class="region-card" data-location="Philippines"><span class="cc">PH</span><span class="name">Philippines</span></button>

            <button type="button" class="region-card" data-location="Europe"><span class="cc">EU</span><span class="name">Europe</span></button>

            <button type="button" class="region-card" data-location="USA"><span class="cc">US</span><span class="name">USA</span></button>

            <button type="button" class="region-card" data-location="Australia"><span class="cc">AU</span><span class="name">Australia</span></button>

            <button type="button" class="region-card" data-location="New Zealand"><span class="cc">NZ</span><span class="name">New Zealand</span></button>

          </div>

        </div>



        <p class="table-caption">

          This shows regulatory reach, not exclusive partnerships. Confirm current validation rules

          with each region's civil aviation authority.

        </p>



        <div class="mt-4">

          <a class="btn btn-outline-navy" href="<?= url('/#testimonials') ?>">Read Cadet Reviews &rarr;</a>

        </div>

      </div>

    </section>



    <!-- Region interest modal: posts through the site's real enquiry pipeline,

     so a region click reaches Admin > Enquiries like any other lead. -->

    <div class="region-modal" id="regionModal" aria-hidden="true">

      <div class="region-modal-card">

        <button type="button" class="region-modal-close" id="regionModalClose" aria-label="Close">&times;</button>

        <h3 id="regionModalTitle">Ask about a region</h3>

        <p>Tell us where you are headed, and a mentor will send the specific licence-conversion steps.</p>



        <form id="regionForm" novalidate>

          <input type="hidden" name="course" value="Commercial Pilot Training">

          <input type="hidden" name="source" value="Recognition region card">



          <div class="mb-2">

            <label class="form-label" for="regionLocation" style="font-size:.8rem;font-weight:700">Region</label>

            <select class="form-select" id="regionLocation" name="message" required>

              <option>India</option>

              <option>South Africa</option>

              <option>Philippines</option>

              <option>Europe</option>

              <option>USA</option>

              <option>Australia</option>

              <option>New Zealand</option>

            </select>

          </div>

          <div class="mb-2">

            <label class="form-label" for="regionName" style="font-size:.8rem;font-weight:700">Full name</label>

            <input type="text" class="form-control" id="regionName" name="name" required placeholder="Enter your name">

          </div>

          <div class="mb-2">

            <label class="form-label" for="regionPhone" style="font-size:.8rem;font-weight:700">Phone number</label>

            <input type="tel" class="form-control" id="regionPhone" name="phone" required autocomplete="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="Enter phone number">

          </div>

          <div class="mb-2">

            <label class="form-label" for="regionEmail" style="font-size:.8rem;font-weight:700">Email address</label>

            <input type="email" class="form-control" id="regionEmail" name="email" required placeholder="Enter email address">

          </div>

          <div class="d-none" aria-hidden="true">

            <label for="regionWebsite">Website</label>

            <input type="text" id="regionWebsite" name="website" tabindex="-1" autocomplete="off">

          </div>



          <button type="submit" class="btn btn-brand w-100 mt-2">Request Details &rarr;</button>

          <div class="alert alert-success mt-2 mb-0 d-none py-2" id="regionOk" role="status"></div>

          <div class="alert alert-danger mt-2 mb-0 d-none py-2" id="regionErr" role="alert"></div>

        </form>

      </div>

    </div>



    <!-- ============ FAQ ============ -->

    <section class="section-pad bg-tint" id="faq">

      <div class="container">

        <div class="row mb-4">

          <div class="col-lg-8">

            <h2 class="mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem)">Frequently Asked Questions</h2>

          </div>

        </div>



        <div class="row">

          <div class="col-lg-10">

            <div class="accordion" id="cplFaq">

              <?php

              foreach ($faqs as $i => [$q, $a]):

                $open = $i === 0;

              ?>

                <div class="accordion-item">

                  <h3 class="accordion-header">

                    <button class="accordion-button <?= $open ? '' : 'collapsed' ?>" type="button"

                      data-bs-toggle="collapse" data-bs-target="#cplq<?= $i ?>"

                      aria-expanded="<?= $open ? 'true' : 'false' ?>" aria-controls="cplq<?= $i ?>">

                      <?= $q ?>

                    </button>

                  </h3>

                  <div id="cplq<?= $i ?>" class="accordion-collapse collapse <?= $open ? 'show' : '' ?>" data-bs-parent="#cplFaq">

                    <div class="accordion-body"><?= $a ?></div>

                  </div>

                </div>

              <?php endforeach; ?>

            </div>

          </div>

        </div>

      </div>

    </section>



    <!-- ============ CTA ============ -->

    <section class="section-pad cta-band">

      <div class="container">

        <div class="row align-items-center g-4">

          <div class="col-lg-8">

            <h2 style="font-size:clamp(1.7rem,3vw,2.3rem)" class="mb-2">Ready to start your CPL?</h2>

            <p class="mb-0" style="max-width:60ch">Talk to a mentor about eligibility, batch dates and a

              written cost breakdown before you commit to anything.</p>

          </div>

          <div class="col-lg-4 text-lg-end">

            <button type="button" class="btn btn-brand btn-lg">Reserve Your Seat</button>

          </div>

        </div>

      </div>

    </section>



  </main>



  <?php require __DIR__ . '/../includes/footer.php'; ?>

  <script src="<?= asset('js/cpl-page.js') ?>" defer></script>

  <script type="module">

    /* Real-country-outline world map for the recognition section, drawn with

   D3 + topojson + world-atlas. This pulls ~200KB+ of JS, so it is loaded

   lazily via IntersectionObserver, only once the map is about to scroll

   into view, rather than blocking the initial page load. Markers reuse the

   site's existing [data-location] region-modal wiring from cpl-page.js

   (delegated on .map-shell there), so a marker click opens the same

   enquiry form as the legend buttons underneath the map. */

    (function() {

      var svg = document.getElementById('worldMap');

      if (!svg) return;

      var section = svg.closest('section');

      var loaded = false;



      var observer = new IntersectionObserver(function(entries) {

        entries.forEach(function(entry) {

          if (entry.isIntersecting && !loaded) {

            loaded = true;

            loadWorldMap();

            observer.disconnect();

          }

        });

      }, {

        rootMargin: '400px'

      });

      observer.observe(section);



      async function loadWorldMap() {

        var locations = [{

            name: 'India',

            c: [78.96, 20.59]

          },

          {

            name: 'South Africa',

            c: [24, -29]

          },

          {

            name: 'Philippines',

            c: [122, 12.5]

          },

          {

            name: 'Europe',

            c: [15, 50]

          },

          {

            name: 'USA',

            c: [-98.5, 39.5]

          },

          {

            name: 'Australia',

            c: [134, -25]

          },

          {

            name: 'New Zealand',

            c: [174, -41]

          }

        ];

        try {

          var d3 = await import('https://cdn.jsdelivr.net/npm/d3@7.9.0/+esm');

          var topo = await import('https://cdn.jsdelivr.net/npm/topojson-client@3.1.0/+esm');

          var worldModule = await import('https://cdn.jsdelivr.net/npm/world-atlas@2.0.2/countries-50m.json/+esm');

          var world = worldModule.default;

          var countries = topo.feature(world, world.objects.countries).features;

          var projection = d3.geoNaturalEarth1().fitExtent([

            [20, 20],

            [980, 440]

          ], {

            type: 'FeatureCollection',

            features: countries

          });

          var path = d3.geoPath(projection);

          var g = d3.select(svg);



          g.selectAll('.wm-country').data(countries).join('path').attr('class', 'wm-country').attr('d', path);



          var india = locations[0];



          function curve(a, b, i) {

            var p1 = projection(a),

              p2 = projection(b);

            var mx = (p1[0] + p2[0]) / 2,

              my = (p1[1] + p2[1]) / 2;

            var dx = p2[0] - p1[0],

              dy = p2[1] - p1[1];

            var dist = Math.hypot(dx, dy);

            var nx = -dy / dist,

              ny = dx / dist;

            var bend = i % 2 ? 0.14 : -0.14;

            return 'M' + p1[0] + ',' + p1[1] + ' Q' + (mx + nx * dist * bend) + ',' + (my + ny * dist * bend) + ' ' + p2[0] + ',' + p2[1];

          }



          locations.slice(1).forEach(function(l, i) {

            var d = curve(india.c, l.c, i);

            g.append('path').attr('class', 'wm-route-glow').attr('d', d);

            var r = g.append('path').attr('class', 'wm-route').attr('d', d);

            var n = r.node();

            var p = n.getPointAtLength(n.getTotalLength() * 0.52);

            g.append('text').attr('class', 'wm-plane').attr('x', p.x).attr('y', p.y).text('✈');

          });



          locations.forEach(function(l) {

            var p = projection(l.c);

            var m = g.append('g')

              .attr('class', 'wm-marker')

              .attr('transform', 'translate(' + p[0] + ',' + p[1] + ')')

              .attr('tabindex', 0)

              .attr('role', 'button')

              .attr('aria-label', l.name)

              .attr('data-location', l.name);

            m.append('circle').attr('class', 'wm-halo').attr('r', 13);

            m.append('circle').attr('class', 'wm-dot').attr('r', 6);

            m.append('text').attr('x', 11).attr('y', -11).text(l.name);

          });

        } catch (e) {

          svg.innerHTML = '<text x="490" y="220" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans, sans-serif" font-size="15">World map requires an internet connection to load.</text>';

        }

      }

    })();

  </script>

</body>



</html>
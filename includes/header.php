<?php

/**
 * Site navigation.
 *
 * Include it just after the opening body tag, using a __DIR__-relative
 * require so it resolves at any directory depth. See any page for the exact
 * line. Asset and link paths come from config.php helpers.
 */
if (!defined('BASE')) {
  require_once __DIR__ . '/config.php';
}
?>
<a href="#main" class="visually-hidden-focusable btn btn-navy m-2">Skip to content</a>



<!-- ============ navigation (single line at desktop, 76px) ============ -->
<nav class="navbar navbar-expand-lg site-nav sticky-top py-0" id="siteNav">
  <div class="container">
    <a class="navbar-brand py-2" href="<?= url('/') ?>">
      <img src="<?= asset('img/Sky-Mentors-Academy-Logo.png') ?>" alt="Sky Mentors Academy" width="180" height="46">
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#navMenu" aria-controls="navMenu" aria-label="Open menu">
      <svg width="26" height="26" viewBox="0 0 256 256" fill="#003399" aria-hidden="true">
        <path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z" />
      </svg>
    </button>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="navMenu" aria-labelledby="navMenuLabel">
      <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title mb-0" id="navMenuLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body align-items-lg-center">
        <ul class="navbar-nav mx-lg-auto mb-3 mb-lg-0 align-items-lg-center">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="<?= url('/about-us/') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">About</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= url('/about-us/') ?>">About the Academy</a></li>
              <li><a class="dropdown-item" href="<?= url('/about-us/#mentors') ?>">Our Mentors</a></li>
              <li><a class="dropdown-item" href="<?= url('/sma-edge/') ?>">SMA Edge</a></li>
              <li><a class="dropdown-item" href="<?= url('/#roadmap') ?>">Flight Path Roadmap</a></li>
              <li><a class="dropdown-item" href="<?= url('/career-as-a-pilot/') ?>">Career as a Pilot</a></li>
              <li><a class="dropdown-item" href="<?= url('/gallery/') ?>">Gallery</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="<?= url('/courses-we-offer/') ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">Courses</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= url('/courses-we-offer/#ground') ?>">DGCA Ground Training</a></li>
              <li><a class="dropdown-item" href="<?= url('/courses-we-offer/#cadet') ?>">Cadet Pilot Program</a></li>
              <li><a class="dropdown-item" href="<?= url('/courses-we-offer/#flight') ?>">Flight Training</a></li>
              <li><a class="dropdown-item" href="<?= url('/courses-we-offer/#airline') ?>">Airline Prep</a></li>
              <li><a class="dropdown-item" href="<?= url('/courses-we-offer/#type') ?>">Type Rating</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="<?= url('/commercial-pilot-training-india/') ?>">Commercial Pilot Training in India</a></li>
              <li><a class="dropdown-item" href="<?= url('/cadet-pilot-preparation-india/') ?>">Cadet Pilot Preparation in India</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">Jaipur</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= url('/pilot-training-institute-jaipur/') ?>">Pilot Training Institute in Jaipur</a></li>
              <li><a class="dropdown-item" href="<?= url('/dgca-ground-classes-jaipur/') ?>">DGCA Ground Classes in Jaipur</a></li>
              <li><a class="dropdown-item" href="<?= url('/cadet-pilot-program-jaipur/') ?>">Cadet Pilot Program in Jaipur</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="<?= url('/blog/') ?>">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= url('/faqs/') ?>">FAQs</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= url('/experience-a-live-dgca-ground-school-session/') ?>">Demo</a></li>
          <li class="nav-item">
            <a class="nav-link" href="https://learn.skymentorsacademy.com/courses" target="_blank" rel="noopener">
              Login
              <svg class="ext-icon" width="11" height="11" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                <path d="M200,64V168a8,8,0,0,1-16,0V83.31L69.66,197.66a8,8,0,0,1-11.32-11.32L172.69,72H88a8,8,0,0,1,0-16H192A8,8,0,0,1,200,64Z" />
              </svg>
              <span class="visually-hidden">(opens the learning portal in a new tab)</span>
            </a>
          </li>
        </ul>
        <div class="d-flex flex-column flex-lg-row gap-2 ms-lg-3">
          <a href="<?= asset('doc/SMA-Brochure.pdf') ?>" class="btn btn-outline-navy d-none d-xxl-inline-flex" download>Brochure</a>
          <a href="#enroll" class="btn btn-brand">Enroll Now</a>
        </div>
      </div>
    </div>
  </div>
</nav>
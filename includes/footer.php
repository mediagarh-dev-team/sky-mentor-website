<?php

/**
 * Site footer plus closing scripts. Include just before </body>.
 */
if (!defined('BASE')) {
  require_once __DIR__ . '/config.php';
}

// The callback popup needs the state/city/course lists and the e() escaper.
// db.php is already loaded on database-backed pages; requiring it here keeps
// the footer working on the purely static ones too.
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/locations.php';
?>
<!-- ============ FOOTER ============ -->
<footer class="site-footer pt-5 pb-4">
  <div class="container">
    <div class="row g-4 pb-4">
      <div class="col-lg-4 col-xl-3">
        <a href="<?= url('/') ?>" aria-label="Sky Mentors Academy home">
          <img src="<?= asset('img/Sky-Mentors-Academy-Logo.png') ?>" alt="Sky Mentors Academy" class="footer-logo mb-3" width="200" height="54">
        </a>
        <p style="font-size:.92rem;line-height:1.7;max-width:38ch">
          Sky Mentors Academy is a mentor-led pilot training academy in India, located in Jaipur, Rajasthan. It prepares aspiring pilots in DGCA-aligned theory subjects for CPL, ATPL and Airline Cadet Programmes.
        </p>
        <div class="d-flex gap-2 mt-3">
          <a class="footer-social" href="https://www.facebook.com/people/Sky-Mentors-Academy/61586650992530/" target="_blank" rel="noopener" aria-label="Facebook">
            <svg width="16" height="16" viewBox="0 0 256 256" fill="currentColor">
              <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm8,191.63V152h24a8,8,0,0,0,0-16H136V112a16,16,0,0,1,16-16h16a8,8,0,0,0,0-16H152a32,32,0,0,0-32,32v24H96a8,8,0,0,0,0,16h24v63.63a88,88,0,1,1,16,0Z" />
            </svg>
          </a>
          <a class="footer-social" href="https://www.instagram.com/skymentorsacademy" target="_blank" rel="noopener" aria-label="Instagram">
            <svg width="16" height="16" viewBox="0 0 256 256" fill="currentColor">
              <path d="M128,80a48,48,0,1,0,48,48A48.05,48.05,0,0,0,128,80Zm0,80a32,32,0,1,1,32-32A32,32,0,0,1,128,160ZM176,24H80A56.06,56.06,0,0,0,24,80v96a56.06,56.06,0,0,0,56,56h96a56.06,56.06,0,0,0,56-56V80A56.06,56.06,0,0,0,176,24Zm40,152a40,40,0,0,1-40,40H80a40,40,0,0,1-40-40V80A40,40,0,0,1,80,40h96a40,40,0,0,1,40,40Z" />
            </svg>
          </a>
          <a class="footer-social" href="https://www.youtube.com/channel/UC9--R-vR7wh8a3Lmzqsvl_w" target="_blank" rel="noopener" aria-label="YouTube">
            <svg width="16" height="16" viewBox="0 0 256 256" fill="currentColor">
              <path d="M164.44,121.34l-48-32A8,8,0,0,0,104,96v64a8,8,0,0,0,12.44,6.66l48-32a8,8,0,0,0,0-13.32ZM120,145.05V111l25.58,17ZM222.67,89.31a23.72,23.72,0,0,0-16.6-16.79C185.13,66.67,128,66.67,128,66.67s-57.13,0-78.07,5.85A23.72,23.72,0,0,0,33.33,89.31,247.13,247.13,0,0,0,28,128a247.13,247.13,0,0,0,5.33,38.69,23.72,23.72,0,0,0,16.6,16.79C70.87,189.33,128,189.33,128,189.33s57.13,0,78.07-5.85a23.72,23.72,0,0,0,16.6-16.79A247.13,247.13,0,0,0,228,128,247.13,247.13,0,0,0,222.67,89.31Zm-15.62,72.75a7.83,7.83,0,0,1-5.44,5.6c-16.6,4.6-70.61,4.6-70.61,4.6s-54,0-70.61-4.6a7.83,7.83,0,0,1-5.44-5.6A231.79,231.79,0,0,1,44,128a231.79,231.79,0,0,1,4.95-34.06,7.83,7.83,0,0,1,5.44-5.6C71,83.74,125,83.74,125,83.74s54,0,70.61,4.6a7.83,7.83,0,0,1,5.44,5.6A231.79,231.79,0,0,1,206,128,231.79,231.79,0,0,1,207.05,162.06Z" />
            </svg>
          </a>
          <a class="footer-social" href="https://www.linkedin.com/company/skymentorsacademy" target="_blank" rel="noopener" aria-label="LinkedIn">
            <svg width="16" height="16" viewBox="0 0 256 256" fill="currentColor">
              <path d="M216,24H40A16,16,0,0,0,24,40V216a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V40A16,16,0,0,0,216,24ZM96,176a8,8,0,0,1-16,0V112a8,8,0,0,1,16,0ZM88,96a12,12,0,1,1,12-12A12,12,0,0,1,88,96Zm96,80a8,8,0,0,1-16,0V140a20,20,0,0,0-40,0v36a8,8,0,0,1-16,0V112a8,8,0,0,1,15.79-1.78A36,36,0,0,1,184,140Z" />
            </svg>
          </a>
          <a class="footer-social" href="mailto:admissions@skymentorsacademy.com" aria-label="Email admissions">
            <svg width="16" height="16" viewBox="0 0 256 256" fill="currentColor">
              <path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM203.43,64,128,133.15,52.57,64ZM216,192H40V74.19l82.59,75.71a8,8,0,0,0,10.82,0L216,74.19V192Z" />
            </svg>
          </a>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-2 col-xl-2">
        <h4>Courses</h4>
        <ul class="list-unstyled d-grid gap-2 mb-0">
          <li><a href="<?= url('/courses-we-offer/#ground') ?>">Ground Training</a></li>
          <li><a href="<?= url('/courses-we-offer/#cadet') ?>">Cadet Pilot Prep</a></li>
          <li><a href="<?= url('/courses-we-offer/#flight') ?>">Flight Training</a></li>
          <li><a href="<?= url('/courses-we-offer/#airline') ?>">Airline Prep</a></li>
          <li><a href="<?= url('/courses-we-offer/#type') ?>">Type Rating</a></li>
          <li><a href="<?= url('/commercial-pilot-training-india/') ?>">Commercial Pilot Training</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-2 col-xl-2">
        <h4>Academy</h4>
        <ul class="list-unstyled d-grid gap-2 mb-0">
          <li><a href="<?= url('/about-us/') ?>">About SMA</a></li>
          <li><a href="<?= url('/about-us/#mentors') ?>">Our Mentor</a></li>
          <li><a href="<?= url('/sma-edge/') ?>">SMA Edge</a></li>
          <li><a href="<?= url('/#roadmap') ?>">Flight Path</a></li>
          <li><a href="<?= url('/faqs/') ?>">FAQs</a></li>
          <li><a href="<?= url('/career-as-a-pilot/') ?>">Pilot Career</a></li>
          <li><a href="<?= url('/blog/') ?>">Blog</a></li>
          <li><a href="<?= url('/gallery/') ?>">Gallery</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-2 col-xl-2">
        <h4>Jaipur</h4>
        <ul class="list-unstyled d-grid gap-2 mb-0">
          <li><a href="<?= url('/pilot-training-institute-jaipur/') ?>">Pilot Training Institute</a></li>
          <li><a href="<?= url('/dgca-ground-classes-jaipur/') ?>">DGCA Ground Classes</a></li>
          <li><a href="<?= url('/commercial-pilot-training-jaipur/') ?>">Commercial Pilot Training</a></li>
          <li><a href="<?= url('/cadet-pilot-program-jaipur/') ?>">Cadet Pilot Program</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-4 col-lg-2 col-xl-2">
        <h4>DGCA links</h4>
        <ul class="list-unstyled d-grid gap-2 mb-0">
          <li><a href="https://pariksha.dgca.gov.in/" target="_blank" rel="noopener">DGCA Pariksha</a></li>
          <li><a href="https://dgca.gov.in/" target="_blank" rel="noopener">DGCA Portal</a></li>
          <li><a href="https://dgca.gov.in/digigov-portal/" target="_blank" rel="noopener">Class II Medicals</a></li>
          <li><a href="https://dgca.gov.in/digigov-portal/" target="_blank" rel="noopener">Class I Medicals</a></li>
        </ul>
      </div>

      <div class="col-12 col-md-6 col-lg-4 col-xl-3">
        <h4>Contact</h4>
        <address class="mb-3" style="font-size:.92rem;line-height:1.7;font-style:normal">
          <a href="https://maps.app.goo.gl/AQeFH52kMqACu4Sn6" target="_blank" rel="noopener">
            303, 3rd Floor, Golden Leaf,<br>
            Gate No. 2, Gandhinagar Railway Station,<br>
            Tonk Road, Jaipur
          </a><br><br>
          <a href="mailto:admissions@skymentorsacademy.com">admissions@skymentorsacademy.com</a><br>
          <a href="tel:+917023022520">+91 70230 22520</a>
        </address>
        <a class="footer-directions" href="https://www.google.com/maps/dir/?api=1&amp;destination=Sky+Mentors+Academy,+Jaipur&amp;destination_place_id=ChIJ72acvG7JbTkRGrvVKT2glNg"
          target="_blank" rel="noopener">
          <svg width="15" height="15" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
            <path d="M128,64a40,40,0,1,0,40,40A40,40,0,0,0,128,64Zm0,64a24,24,0,1,1,24-24A24,24,0,0,1,128,128Zm0-112a88.1,88.1,0,0,0-88,88c0,31.4,14.51,64.68,42,96.25a254.19,254.19,0,0,0,41.45,38.3,8,8,0,0,0,9.18,0A254.19,254.19,0,0,0,174,200.25c27.45-31.57,42-64.85,42-96.25A88.1,88.1,0,0,0,128,16Z" />
          </svg>
          Get directions
        </a>
      </div>

      <div class="col-12 col-md-6 col-lg-8 col-xl-9">
        <h4>Find us</h4>
        <div class="footer-map">
          <iframe
            title="Sky Mentors Academy location on Google Maps"
            src="https://www.google.com/maps?q=Sky+Mentors+Academy,+Jaipur&amp;ll=26.8717888,75.7978408&amp;z=17&amp;output=embed"
            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>

    <div class="border-top border-secondary border-opacity-25 pt-3 d-flex flex-wrap justify-content-between gap-2" style="font-size:.85rem">
      <span>&copy; 2026 Sky Mentors Academy. All rights reserved.</span>
      <span>Jaipur, Rajasthan, India</span>
    </div>
  </div>
</footer>

<!-- Floating actions. Stacked so the call link keeps its familiar bottom-right
     spot and the enquiry button sits directly above it. Back-to-top sits
     above both and is only shown once the page has scrolled a bit. -->
<div class="quick-actions">
  <button type="button" class="quick-top" id="quickTop" aria-label="Back to top" hidden>
    <svg width="18" height="18" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
      <path d="M205.66,101.66a8,8,0,0,1-11.32,0L136,43.31V216a8,8,0,0,1-16,0V43.31L61.66,101.66a8,8,0,0,1-11.32-11.32l72-72a8,8,0,0,1,11.32,0l72,72A8,8,0,0,1,205.66,101.66Z" />
    </svg>
  </button>

  <button type="button" class="quick-enquire" id="quickEnquire"
    aria-label="Request a callback from Sky Mentors Academy">
    <svg width="18" height="18" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
      <path d="M216,48H40a16,16,0,0,0-16,16V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V64A16,16,0,0,0,216,48Zm-8,144H48V72l80,53.34L208,72Z" />
    </svg>
    <span>Request a Callback</span>
  </button>



  <a href="https://api.whatsapp.com/send?phone=917023416171&text=Hi"
    class="quick-call quick-whatsapp"
    target="_blank"
    rel="noopener noreferrer"
    style="background-color: #25D366 !important; box-shadow: 0 12px 30px rgba(37, 211, 102, .38);"
    aria-label="WhatsApp Sky Mentors Academy">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.198-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.372-.025-.521-.075-.149-.669-1.611-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
      <path d="M20.52 3.449A11.77 11.77 0 0 0 12.044 0C5.495 0 .16 5.335.157 11.884c0 2.096.547 4.142 1.588 5.946L.057 24l6.303-1.654a11.88 11.88 0 0 0 5.684 1.447h.005c6.548 0 11.884-5.335 11.887-11.884a11.82 11.82 0 0 0-3.416-8.46zM12.05 21.785h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.999-3.648-.235-.374a9.85 9.85 0 0 1-1.511-5.269C2.169 6.414 6.591 1.992 12.05 1.992a9.87 9.87 0 0 1 7.025 2.916 9.87 9.87 0 0 1 2.909 7.033c-.003 5.46-4.424 9.844-9.934 9.844z" />
    </svg>
    <span>WhatsApp</span>
  </a>


  <a href="tel:+917023022520" class="quick-call" aria-label="Call Sky Mentors Academy">
    <svg width="18" height="18" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
      <path d="M222.37,158.46l-47.11-21.11-.13-.06a16,16,0,0,0-15.17,1.4,8.12,8.12,0,0,0-.75.56L134.87,160c-15.42-7.49-31.34-23.29-38.83-38.51l20.78-24.71c.2-.24.39-.49.57-.75a16,16,0,0,0,1.32-15.06l0-.12L97.54,33.64a16,16,0,0,0-16.62-9.52A56.26,56.26,0,0,0,32,80c0,79.4,64.6,144,144,144a56.26,56.26,0,0,0,55.88-48.92A16,16,0,0,0,222.37,158.46Z" />
    </svg>
    <span>Call now</span>
  </a>
</div>


<!-- ============ ENQUIRY MODAL (site-wide) ============ -->
<div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content enquiry-modal">
      <button type="button" class="btn-close enquiry-close" data-bs-dismiss="modal" aria-label="Close"></button>

      <div class="row g-0">
        <div class="col-md-5 enquiry-aside">
          <img src="<?= asset('img/7915.jpg') ?>" alt="" width="1920" height="800" loading="lazy" decoding="async">
          <div class="enquiry-aside-body">
            <h3>Talk to a mentor</h3>
            <p>Eligibility, batch dates, fees and medicals. Straight answers, no obligation to
              enrol.</p>
            <ul class="enquiry-points">
              <li>Reply within one working day</li>
              <li>Guidance on NIOS if you need it</li>
              <li>Your details are never shared</li>
            </ul>
          </div>
        </div>

        <div class="col-md-7">
          <div class="enquiry-form-wrap">
            <h2 class="modal-title" id="enquiryTitle">Request a callback</h2>
            <p class="enquiry-sub">Tell us where you are in your journey and we will call you.</p>

            <form id="enquiryForm" novalidate>
              <div class="row g-3">

                <div class="col-12">
                  <label class="form-label" for="mName">Full name <span class="req">*</span></label>
                  <input type="text" class="form-control" id="mName" name="name" required
                    autocomplete="name" placeholder="Enter Name">
                  <div class="invalid-feedback">Please enter your name.</div>
                </div>

                <div class="col-12">
                  <label class="form-label" for="mEmail">Email address <span class="req">*</span></label>
                  <input type="email" class="form-control" id="mEmail" name="email" required
                    autocomplete="email" placeholder="Enter Email Address">
                  <div class="invalid-feedback">Enter a valid email address.</div>
                </div>

                <div class="col-12">
                  <label class="form-label" for="mPhone">Mobile number <span class="req">*</span></label>
                  <div class="input-group">
                    <select class="form-select dial-code" name="dial_code" aria-label="Country dialling code">
                      <option value="+91" selected>+91</option>
                      <option value="+971">+971</option>
                      <option value="+977">+977</option>
                      <option value="+1">+1</option>
                      <option value="+44">+44</option>
                      <option value="+61">+61</option>
                    </select>
                    <input type="tel" class="form-control" id="mPhone" name="phone" required
                      autocomplete="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10"
                      placeholder="Enter Mobile Number">
                    <div class="invalid-feedback">Enter a valid 10-digit mobile number.</div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <label class="form-label" for="mState">State <span class="req">*</span></label>
                  <select class="form-select" id="mState" name="state" required>
                    <option value="">Select State</option>
                    <?php foreach (array_keys(india_states()) as $stateName): ?>
                      <option value="<?= e($stateName) ?>"><?= e($stateName) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please choose your state.</div>
                </div>

                <div class="col-sm-6">
                  <label class="form-label" for="mCourse">Preferred course <span class="req">*</span></label>
                  <select class="form-select" id="mCourse" name="course" required>
                    <option value="">Select Course</option>
                    <?php foreach (course_options() as $courseName): ?>
                      <option value="<?= e($courseName) ?>"><?= e($courseName) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please choose a course.</div>
                </div>

                <div class="col-sm-6">
                  <label class="form-label" for="mEdu">Education status <span class="req">*</span></label>
                  <select class="form-select" id="mEdu" name="qualification" required>
                    <option value="">Select Status</option>
                    <?php foreach (education_options() as $eduName): ?>
                      <option value="<?= e($eduName) ?>"><?= e($eduName) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please choose your education status.</div>
                </div>

                <div class="col-12">
                  <label class="form-label" for="mMsg">Your query</label>
                  <textarea class="form-control" id="mMsg" name="message" rows="2"
                    placeholder="Enter Query"></textarea>
                </div>

                <!-- captcha -->
                <div class="col-sm-6">
                  <label class="form-label d-block">Security code</label>
                  <div class="captcha-row">
                    <img src="<?= url('/captcha.php') ?>" alt="Security code" id="mCaptchaImg"
                      width="150" height="46">
                    <button type="button" class="captcha-refresh" id="mCaptchaReload"
                      aria-label="Get a new security code" title="New code">&#8635;</button>
                  </div>
                </div>

                <div class="col-sm-6 d-flex align-items-end">
                  <div class="w-100">
                    <label class="form-label" for="mCaptcha">Enter the code <span class="req">*</span></label>
                    <input type="text" class="form-control" id="mCaptcha" name="captcha" required
                      autocomplete="off" spellcheck="false" placeholder="Enter Captcha">
                    <div class="invalid-feedback">Please enter the code shown.</div>
                  </div>
                </div>

                <!-- consent: the server also enforces this when the flag is sent -->
                <input type="hidden" name="consent_required" value="1">
                <div class="col-12">
                  <div class="form-check consent-check">
                    <input class="form-check-input" type="checkbox" value="1" id="mConsent" name="consent" required>
                    <label class="form-check-label" for="mConsent">
                      I agree to give my consent to receive updates through SMS, email and WhatsApp.
                      <span class="req">*</span>
                    </label>
                    <div class="invalid-feedback">Please tick the box so we may contact you.</div>
                  </div>
                </div>

                <!-- honeypot: bots fill this, humans never see it -->
                <div class="d-none" aria-hidden="true">
                  <label for="mWebsite">Website</label>
                  <input type="text" id="mWebsite" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="col-12">
                  <button type="submit" class="btn btn-brand btn-lg w-100" id="mSubmit">Submit</button>
                  <p class="form-text mt-2 mb-0">Or call us directly on
                    <a href="tel:+917023022520">+91 70230 22520</a>.
                  </p>
                </div>
              </div>

              <div class="alert alert-success mt-3 mb-0 d-none" id="mOk" role="status">
                Thank you. Our admissions team will call you within one working day.
              </div>
              <div class="alert alert-danger mt-3 mb-0 d-none" id="mErr" role="alert">
                Something went wrong. Please call us at +91 70230 22520.
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<!-- URL prefix so scripts can build correct paths from a subfolder install -->
<script>
  window.SMA_BASE = <?= json_encode(BASE) ?>;
  // Same source of truth the server validates against, so the two cannot drift.
  window.SMA_STATES = <?= json_encode(india_states(), JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= asset('js/main.js') ?>" defer></script>
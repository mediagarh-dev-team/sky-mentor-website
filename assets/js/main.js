/* Sky Mentors Academy - homepage behaviour
   Motion is IntersectionObserver-driven only. No scroll event listeners. */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* --- hero film: freeze on the poster frame when motion is not wanted --- */
  var hero = document.getElementById('heroVideo');
  if (hero && reduceMotion) {
    hero.removeAttribute('autoplay');
    hero.pause();
  }

  /* --- phone inputs: digits only, hard-capped at 10 -----------------------
     Delegated on the document so it also covers fields inside modals added
     to the page after this script runs (e.g. the CPL page's region-interest
     form), not just the inputs present at load. maxlength alone still lets
     someone paste "+91 98765 43210" past the visual limit; stripping
     non-digits on every keystroke/paste is what actually prevents it. */
  document.addEventListener('input', function (e) {
    var el = e.target;
    if (el && el.tagName === 'INPUT' && el.type === 'tel') {
      var digits = el.value.replace(/\D/g, '').slice(0, 10);
      if (digits !== el.value) el.value = digits;
    }
  });

  /* --- nav shadow on scroll (IntersectionObserver, not a scroll listener) --- */
  var nav = document.getElementById('siteNav');
  if (nav) {
    var sentinel = document.createElement('div');
    sentinel.style.cssText = 'position:absolute;top:0;height:1px;width:1px;';
    document.body.prepend(sentinel);
    new IntersectionObserver(function (entries) {
      nav.classList.toggle('is-stuck', !entries[0].isIntersecting);
    }).observe(sentinel);
  }

  /* --- back to top: shown once the reader has scrolled past one screen --- */
  var topBtn = document.getElementById('quickTop');
  if (topBtn) {
    var topSentinel = document.createElement('div');
    topSentinel.style.cssText = 'position:absolute;top:100vh;height:1px;width:1px;';
    document.body.prepend(topSentinel);
    new IntersectionObserver(function (entries) {
      topBtn.hidden = entries[0].isIntersecting;
    }).observe(topSentinel);

    topBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
  }

  /* --- blog table of contents: highlight the section being read --- */
  var tocLinks = document.querySelectorAll('.toc-list a[href^="#"]');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    var tocTargets = [];
    tocLinks.forEach(function (a) {
      var t = document.getElementById(decodeURIComponent(a.getAttribute('href').slice(1)));
      if (t && tocTargets.indexOf(t) === -1) tocTargets.push(t);
    });
    var setActiveToc = function (id) {
      tocLinks.forEach(function (a) {
        var on = a.getAttribute('href') === '#' + id;
        a.classList.toggle('is-active', on);
        if (on) a.setAttribute('aria-current', 'location'); else a.removeAttribute('aria-current');
        // keep the active entry visible inside the sidebar's own scroll area
        var list = a.closest('.toc-side .toc-list');
        if (on && list) {
          var top = a.offsetTop - list.offsetTop;
          if (top < list.scrollTop || top > list.scrollTop + list.clientHeight - a.offsetHeight) {
            list.scrollTop = top - list.clientHeight / 3;
          }
        }
      });
    };
    // the active section is the last heading that has passed the top third
    // of the screen
    if (tocTargets.length) {
      var tocObs = new IntersectionObserver(function () {
        var current = null;
        tocTargets.forEach(function (t) {
          if (t.getBoundingClientRect().top < window.innerHeight * 0.33) current = t;
        });
        setActiveToc(current ? current.id : tocTargets[0].id);
      }, { rootMargin: '0px 0px -66% 0px', threshold: [0, 1] });
      tocTargets.forEach(function (t) { tocObs.observe(t); });
    }
  }

  /* --- alumni slider: arrows page through, disabling at each end --- */
  var alumTrack = document.getElementById('alumTrack');
  if (alumTrack) {
    var aPrev = document.getElementById('alumPrev');
    var aNext = document.getElementById('alumNext');

    function alumStride() {
      var card = alumTrack.querySelector('.alum-slide');
      if (!card) return 280;
      var w = card.getBoundingClientRect().width + 16;
      // advance one card short of a full page, so context carries over and the
      // track does not jump straight to the end
      var perPage = Math.max(1, Math.floor(alumTrack.clientWidth / w) - 1);
      return w * perPage;
    }
    function alumSync() {
      var max = alumTrack.scrollWidth - alumTrack.clientWidth - 2;
      if (aPrev) aPrev.disabled = alumTrack.scrollLeft <= 2;
      if (aNext) aNext.disabled = alumTrack.scrollLeft >= max;
    }

    if (aPrev) aPrev.addEventListener('click', function () {
      alumTrack.scrollBy({ left: -alumStride(), behavior: reduceMotion ? 'auto' : 'smooth' });
    });
    if (aNext) aNext.addEventListener('click', function () {
      alumTrack.scrollBy({ left: alumStride(), behavior: reduceMotion ? 'auto' : 'smooth' });
    });

    alumTrack.addEventListener('scroll', alumSync, { passive: true });
    window.addEventListener('resize', alumSync, { passive: true });
    alumSync();
  }

  /* --- enquiry modal: every enrol/callback CTA opens it instead of jumping
         to a form further down the page --- */
  var enquiryEl = document.getElementById('enquiryModal');
  if (enquiryEl && window.bootstrap) {
    var enquiry = new window.bootstrap.Modal(enquiryEl);

    // CTAs are matched on their text so new buttons are picked up automatically
    var CTA_RE = /^(enroll now|request a callback|request callback|enquire|book a live session|confirm your seat|talk to a mentor|speak to our mentor|speak to a mentor|check your eligibility now|check your eligibility|reserve your seat|full ground school breakdown ?→?|cadet program details ?→?|200-hour pathway explained ?→?|see mentor-led selection prep ?→?|type rating cost ?&? timeline ?→?)$/i;

    document.querySelectorAll('a.btn, button.btn').forEach(function (el) {
      if (el.closest('#enquiryModal')) return;               // never inside the modal
      if (el.type === 'submit') return;                       // leave real submits alone
      var label = (el.textContent || '').trim();
      if (!CTA_RE.test(label)) return;

      el.addEventListener('click', function (e) {
        e.preventDefault();
        var src = el.getAttribute('href') || '';
        // remember which CTA opened it, so the team knows the context
        enquiryEl.dataset.source = label + (src ? ' (' + src + ')' : '');
        enquiry.show();
      });
    });

    // The floating action button is wired by id rather than by label text,
    // because its label is hidden on small screens.
    var quick = document.getElementById('quickEnquire');
    if (quick) {
      quick.addEventListener('click', function () {
        enquiryEl.dataset.source = 'Floating callback button';
        enquiry.show();
      });
    }

    // move focus to the first field once the dialog is visible
    enquiryEl.addEventListener('shown.bs.modal', function () {
      var first = enquiryEl.querySelector('#mName');
      if (first) first.focus();
    });
  }

  /* --- enquiry form: validation with loading, success and error states --- */
  /* --- enquiry submission ---------------------------------------------------
     Both the modal and the on-page forms post here. The endpoint always
     replies with JSON {ok, message}, so the caller only has to pick a branch.
     window.SMA_BASE is printed by the footer so this works from a subfolder. */
  function postEnquiry(formEl, source) {
    var data = new FormData(formEl);
    data.set('source', source);

    var base = window.SMA_BASE || '';
    return fetch(base + '/enquiry-submit.php', {
      method: 'POST',
      body: data,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (r) { return r.json().catch(function () { return null; }); })
      .then(function (json) {
        if (json && typeof json.ok === 'boolean') return json;
        return { ok: false, message: 'Something went wrong. Please call us on +91 70230 22520.' };
      })
      .catch(function () {
        // network failure or the visitor went offline mid-submit
        return { ok: false, message: 'Network error. Please check your connection or call +91 70230 22520.' };
      });
  }

  // Exposed so page-specific scripts (e.g. the CPL page's region modal) can
  // post through the same enquiry pipeline without duplicating this logic.
  window.postEnquiry = postEnquiry;

  /* --- callback popup: dependent city list, captcha, consent --------------
     window.SMA_STATES is printed by the footer from the same PHP array the
     server validates against, so the two can never drift apart. */
  (function () {
    var stateSel = document.getElementById('mState');
    var citySel  = document.getElementById('mCity');
    if (!stateSel || !citySel) return;

    var data = window.SMA_STATES || {};

    stateSel.addEventListener('change', function () {
      var cities = data[stateSel.value] || [];

      citySel.innerHTML = '<option value="">Select City</option>';
      cities.forEach(function (name) {
        var opt = document.createElement('option');
        opt.value = name;
        opt.textContent = name;
        citySel.appendChild(opt);
      });

      // A city cannot be picked before a state, so keep it disabled until then.
      citySel.disabled = cities.length === 0;
      citySel.classList.remove('is-invalid');
    });
  })();

  /* Reload the captcha image. The cache-buster forces a fresh request, and
     the server issues a new code each time it is hit. */
  (function () {
    var img = document.getElementById('mCaptchaImg');
    var btn = document.getElementById('mCaptchaReload');
    if (!img || !btn) return;

    function reload() {
      var base = (window.SMA_BASE || '') + '/captcha.php';
      img.src = base + '?r=' + Date.now();
    }

    btn.addEventListener('click', reload);
    // a used code is burned server-side, so refresh after every submit attempt
    window.SMA_reloadCaptcha = reload;
  })();

  var mForm = document.getElementById('enquiryForm');
  if (mForm) {
    var mOk = document.getElementById('mOk');
    var mErr = document.getElementById('mErr');
    var mBtn = document.getElementById('mSubmit');

    mForm.addEventListener('submit', function (e) {
      e.preventDefault();
      mOk.classList.add('d-none');
      mErr.classList.add('d-none');

      // honeypot: a filled hidden field means a bot, so drop it silently
      var trap = document.getElementById('mWebsite');
      if (trap && trap.value) { mOk.classList.remove('d-none'); mForm.reset(); return; }

      var valid = true;
      Array.prototype.forEach.call(mForm.elements, function (field) {
        if (!field.willValidate || field.type === 'hidden') return;
        var good = field.checkValidity();
        field.classList.toggle('is-invalid', !good);
        if (!good && valid) { field.focus(); valid = false; }
      });
      if (!valid) return;

      mBtn.disabled = true;
      var original = mBtn.textContent;
      mBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Sending';

      // Which CTA opened the modal is recorded on the dialog when it is shown,
      // so the team can see whether a lead came from the hero, the floating
      // button or a course page.
      var modalEl = document.getElementById('enquiryModal');
      var src = (modalEl && modalEl.dataset.source) || 'enquiry-modal';

      postEnquiry(mForm, src)
        .then(function (res) {
          // the previous code is spent either way, so always fetch a new one
          if (window.SMA_reloadCaptcha) window.SMA_reloadCaptcha();

          if (res.ok) {
            // Leaving the page cancels the spinner/captcha refresh on its
            // own, so nothing else needs resetting here.
            window.location.href = (window.SMA_BASE || '') + '/thanks/';
            return;
          }

          mBtn.disabled = false;
          mBtn.textContent = original;
          mErr.textContent = res.message;
          mErr.classList.remove('d-none');
          mErr.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        });
    });

    mForm.addEventListener('input', function (e) {
      if (e.target.classList.contains('is-invalid') && e.target.checkValidity()) {
        e.target.classList.remove('is-invalid');
      }
    });
  }

  /* --- career teaser: pills stagger in when the section arrives --- */
  var ctSection = document.querySelector('.career-teaser');
  if (ctSection) {
    if (reduceMotion) {
      ctSection.classList.add('is-in');
    } else {
      new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (e) {
          if (e.isIntersecting) { e.target.classList.add('is-in'); obs.unobserve(e.target); }
        });
      }, { threshold: 0.25 }).observe(ctSection);
    }
  }

  /* --- sticky timeline: highlights the stage currently in view --- */
  var tlItems = document.querySelectorAll('.tl-item');
  if (tlItems.length) {
    var tlFill = document.querySelector('.tl-progress-fill');
    var tlObs = new IntersectionObserver(function (entries) {
      var best = null;
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        if (!best || e.intersectionRatio > best.intersectionRatio) best = e;
      });
      if (!best) return;
      var idx = +best.target.dataset.i;
      tlItems.forEach(function (it, k) {
        it.classList.toggle('is-active', k === idx);
        it.classList.toggle('is-done', k < idx);
      });
      if (tlFill) {
        tlFill.style.height = (tlItems.length > 1 ? (idx / (tlItems.length - 1)) * 100 : 0) + '%';
      }
    }, { rootMargin: '-45% 0px -45% 0px', threshold: [0, 0.3, 0.7, 1] });
    tlItems.forEach(function (it) { tlObs.observe(it); });
  }

  /* --- horizontal accordion: click a panel to expand it --- */
  var accPanels = document.querySelectorAll('.hacc-panel');
  if (accPanels.length) {
    accPanels.forEach(function (panel) {
      panel.addEventListener('click', function () {
        if (panel.classList.contains('is-open')) return;
        accPanels.forEach(function (p) {
          p.classList.remove('is-open');
          p.setAttribute('aria-expanded', 'false');
        });
        panel.classList.add('is-open');
        panel.setAttribute('aria-expanded', 'true');
      });
      panel.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); panel.click(); }
      });
    });
  }

  /* --- gallery: category filter + lightbox --- */
  var galGrid = document.getElementById('galGrid');
  if (galGrid) {
    var galItems = galGrid.querySelectorAll('.gal-item');
    var galBtns = document.querySelectorAll('.gal-filter');

    galBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var cat = btn.dataset.cat;
        galBtns.forEach(function (b) { b.classList.toggle('is-on', b === btn); });
        galItems.forEach(function (it) {
          it.classList.toggle('is-hidden', cat !== 'All' && it.dataset.cat !== cat);
        });
      });
    });

    // lightbox is built here rather than in markup so it never ships empty
    var box = document.createElement('div');
    box.className = 'gal-lightbox';
    box.innerHTML = '<button class="gal-close" type="button" aria-label="Close">' +
      '<svg width="18" height="18" viewBox="0 0 256 256" fill="currentColor">' +
      '<path d="M205.66,194.34a8,8,0,0,1-11.32,11.32L128,139.31,61.66,205.66a8,8,0,0,1-11.32-11.32L116.69,128,50.34,61.66A8,8,0,0,1,61.66,50.34L128,116.69l66.34-66.35a8,8,0,0,1,11.32,11.32L139.31,128Z"/>' +
      '</svg></button><figure style="margin:0"><figcaption></figcaption></figure>';
    document.body.appendChild(box);

    // the <img> is created on first open, so no empty image sits in the DOM
    var boxFig = box.querySelector('figure');
    var boxCap = box.querySelector('figcaption');
    var boxImg = null;

    function closeBox() {
      box.classList.remove('is-open');
      document.body.style.overflow = '';
      if (boxVid) { boxVid.pause(); }
    }

    // video tiles open the clip itself, so the same lightbox serves both media types
    var boxVid = null;

    function showImage(img) {
      if (boxVid) boxVid.classList.add('is-hidden');
      if (!boxImg) {
        boxImg = document.createElement('img');
        boxFig.prepend(boxImg);
      }
      boxImg.classList.remove('is-hidden');
      boxImg.src = img.src;
      boxImg.alt = img.alt;
      boxCap.textContent = img.alt;
    }

    function showVideo(it) {
      if (boxImg) boxImg.classList.add('is-hidden');
      if (!boxVid) {
        boxVid = document.createElement('video');
        boxVid.setAttribute('controls', '');
        boxVid.setAttribute('playsinline', '');
        boxVid.setAttribute('preload', 'metadata');
        boxFig.prepend(boxVid);
      }
      boxVid.classList.remove('is-hidden');
      boxVid.src = it.dataset.video;
      if (it.dataset.poster) boxVid.poster = it.dataset.poster;
      boxCap.textContent = it.dataset.caption || '';
      boxVid.play().catch(function () { /* autoplay refusal is fine, controls are there */ });
    }

    galItems.forEach(function (it) {
      it.addEventListener('click', function () {
        if (it.dataset.video) {
          showVideo(it);
        } else {
          showImage(it.querySelector('img'));
        }
        box.classList.add('is-open');
        document.body.style.overflow = 'hidden';
      });
    });

    box.addEventListener('click', function (e) {
      if (e.target === box || e.target.closest('.gal-close')) closeBox();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && box.classList.contains('is-open')) closeBox();
    });
  }

  /* --- roadmap journey: the sticky visual tracks whichever step is in view.
         Communicates progress through a 14-step process, so the motion is
         doing real work rather than decoration. --- */
  var jSteps = document.querySelectorAll('.jstep');
  var jFrames = document.querySelectorAll('.jframe');
  if (jSteps.length && jFrames.length) {
    var fill = document.querySelector('.jprogress-fill');
    var plane = document.querySelector('.jplane');
    var current = -1;

    function setStep(i) {
      if (i === current) return;
      current = i;
      jSteps.forEach(function (s, k) { s.classList.toggle('is-active', k === i); });
      jFrames.forEach(function (f, k) { f.classList.toggle('is-active', k === i); });
      var pct = jSteps.length > 1 ? (i / (jSteps.length - 1)) * 100 : 0;
      if (fill) fill.style.width = pct + '%';
      // the aircraft rides the bar, offset so it never overruns the track
      if (plane) plane.style.transform = 'translateX(calc(' + pct + '% * 0.88))';
    }

    setStep(0);

    var jObs = new IntersectionObserver(function (entries) {
      // pick the entry nearest the tracking line rather than the last to fire
      var best = null;
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        if (!best || e.intersectionRatio > best.intersectionRatio) best = e;
      });
      if (best) setStep(+best.target.dataset.i);
    }, { rootMargin: '-45% 0px -45% 0px', threshold: [0, 0.25, 0.5, 1] });

    jSteps.forEach(function (s) { jObs.observe(s); });
  }

  /* --- roadmap rail: arrow controls + disabled-state feedback --- */
  var rail = document.getElementById('rail');
  var prev = document.getElementById('railPrev');
  var next = document.getElementById('railNext');

  if (rail && prev && next) {
    var stepEl = rail.querySelector('.step');
    var stride = stepEl ? stepEl.getBoundingClientRect().width + 16 : 260;

    function syncRailButtons() {
      var max = rail.scrollWidth - rail.clientWidth - 2;
      prev.disabled = rail.scrollLeft <= 2;
      next.disabled = rail.scrollLeft >= max;
    }

    prev.addEventListener('click', function () {
      rail.scrollBy({ left: -stride * 2, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
    next.addEventListener('click', function () {
      rail.scrollBy({ left: stride * 2, behavior: reduceMotion ? 'auto' : 'smooth' });
    });

    // scroll position on the rail itself is a local element event, not a window scroll handler
    rail.addEventListener('scroll', syncRailButtons, { passive: true });
    window.addEventListener('resize', function () {
      var s = rail.querySelector('.step');
      stride = s ? s.getBoundingClientRect().width + 16 : 260;
      syncRailButtons();
    }, { passive: true });

    syncRailButtons();
  }

  /* --- brand film: play only while visible, so it never burns cycles offscreen --- */
  var film = document.getElementById('brandFilm');
  if (film && !reduceMotion) {
    new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          if (film.preload === 'none') { film.preload = 'auto'; film.load(); }
          var p = film.play();
          if (p && p.catch) { p.catch(function () { /* autoplay blocked, poster stays */ }); }
        } else {
          film.pause();
        }
      });
    }, { threshold: 0.35 }).observe(film);
  }

  /* --- enrolment form: inline validation + loading/success/error states --- */
  var form = document.getElementById('enrollForm');
  if (form) {
    var okBox = document.getElementById('formOk');
    var errBox = document.getElementById('formErr');
    var btn = document.getElementById('submitBtn');

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      okBox.classList.add('d-none');
      errBox.classList.add('d-none');

      var valid = true;
      Array.prototype.forEach.call(form.elements, function (field) {
        if (!field.willValidate) return;
        var good = field.checkValidity();
        field.classList.toggle('is-invalid', !good);
        if (!good && valid) { field.focus(); valid = false; }
      });
      if (!valid) return;

      // loading state
      btn.disabled = true;
      var original = btn.textContent;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Sending';

      postEnquiry(form, form.dataset.source || 'website')
        .then(function (res) {
          if (res.ok) {
            window.location.href = (window.SMA_BASE || '') + '/thanks/';
            return;
          }

          btn.disabled = false;
          btn.textContent = original;
          errBox.textContent = res.message;
          errBox.classList.remove('d-none');
          errBox.focus && errBox.focus();
        });
    });

    // clear the error state as soon as the user corrects a field
    form.addEventListener('input', function (e) {
      if (e.target.classList.contains('is-invalid') && e.target.checkValidity()) {
        e.target.classList.remove('is-invalid');
      }
    });
  }

  /* --- close the mobile offcanvas after tapping an in-page link --- */
  var offcanvasEl = document.getElementById('navMenu');
  if (offcanvasEl && window.bootstrap) {
    offcanvasEl.querySelectorAll('a[href^="#"]').forEach(function (link) {
      link.addEventListener('click', function () {
        var inst = window.bootstrap.Offcanvas.getInstance(offcanvasEl);
        if (inst) inst.hide();
      });
    });
  }
})();

/* ---------------------------------------------------------------------------
   Interactive pieces for /commercial-pilot-training-india/ only.

   Kept out of main.js because none of this is used anywhere else on the
   site; loading it only on this page avoids adding dead code to every
   other page's payload.
   --------------------------------------------------------------------------- */
(function () {
  'use strict';

  /* --- section-intro "Read more" toggles -----------------------------------
     Client request: every section's intro paragraph shows one line by
     default (mobile and desktop alike), with a Read more/less toggle to
     reveal the rest. The paragraph immediately precedes its toggle button
     in the markup, so previousElementSibling is enough to find it. */
  document.querySelectorAll('[data-lede-toggle]').forEach(function (btn) {
    var para = btn.previousElementSibling;
    if (!para) return;
    btn.addEventListener('click', function () {
      var expanded = para.classList.toggle('is-expanded');
      btn.textContent = expanded ? 'Read less' : 'Read more';
    });
  });

  /* --- boarding pass flip ------------------------------------------------- */
  var flip = document.getElementById('passFlip');
  if (flip) {
    var toggle = function () { flip.classList.toggle('is-flipped'); };
    var frontBtn = document.getElementById('passFlipBtn');
    var backBtn = document.getElementById('passFlipBackBtn');
    if (frontBtn) frontBtn.addEventListener('click', toggle);
    if (backBtn) backBtn.addEventListener('click', toggle);
  }

  /* --- stage staircase ----------------------------------------------------
     Clicking a stage marks every stage up to and including it as done, and
     the one just clicked as current. Each footer swaps to reflect its own
     state (plain label / "In Progress" / "Cleared"), and reaching the last
     stage opens a completion modal instead of an inline panel. */
  var stairTrack = document.getElementById('stairTrack');
  if (stairTrack) {
    var stairs = [].slice.call(stairTrack.querySelectorAll('.stair'));
    var stairHint = document.getElementById('stairHint');
    var stageModal = document.getElementById('stageModal');

    function openStageModal() {
      if (!stageModal) return;
      stageModal.classList.add('open');
      stageModal.setAttribute('aria-hidden', 'false');
    }
    function closeStageModal() {
      if (!stageModal) return;
      stageModal.classList.remove('open');
      stageModal.setAttribute('aria-hidden', 'true');
    }
    var stageModalClose = document.getElementById('stageModalClose');
    if (stageModalClose) stageModalClose.addEventListener('click', closeStageModal);
    if (stageModal) {
      stageModal.addEventListener('click', function (e) {
        if (e.target === stageModal) closeStageModal();
      });
    }
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && stageModal && stageModal.classList.contains('open')) closeStageModal();
    });

    function setStage(n) {
      stairs.forEach(function (s) {
        var stage = parseInt(s.dataset.stage, 10);
        var isDone = stage < n;
        var isCurrent = stage === n;
        s.classList.toggle('is-done', isDone);
        s.classList.toggle('is-current', isCurrent);

        var foot = s.querySelector('.stair-foot');
        var badge = s.querySelector('.stair-badge');
        var short = s.dataset.short || '';
        if (foot) {
          if (isDone) {
            foot.textContent = '✓ ' + short + ' Cleared';
          } else if (isCurrent) {
            foot.textContent = short + ' In Progress';
          } else {
            foot.textContent = short;
          }
        }
        if (badge) {
          badge.innerHTML = isDone
            ? '<svg width="14" height="14" viewBox="0 0 256 256" fill="#fff"><path d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"/></svg>'
            : (isCurrent ? 'CURRENT' : '');
        }
      });
      if (stairHint) stairHint.style.display = n === stairs.length ? 'none' : 'block';
      if (n === stairs.length) openStageModal();
    }

    stairs.forEach(function (s) {
      s.addEventListener('click', function () {
        setStage(parseInt(s.dataset.stage, 10));
      });
    });
  }

  /* --- journey: all eight legs in one row ----------------------------------
     One consistent button style for every leg. Selecting one opens its
     detail in the panel below the row. */
  var legRow = document.getElementById('cabinLegRow');
  if (legRow) {
    // A page can supply its own leg text via window.CPL_LEGS.
    var legs = window.CPL_LEGS || [
      { t: 'Medicals', short: 'Medicals', d: 'Get a valid DGCA Class 1 medical from an authorised AME confirming you&rsquo;re fit for professional flying.', ic: '🩺' },
      { t: 'DGCA Theory Class', short: 'Theory Class', d: 'Ground school spanning Air Regulations, Navigation, Meteorology, Technical Subjects and Human Performance.', ic: '📘' },
      { t: 'DGCA Theory Exam', short: 'Theory Exam', d: 'Sit and pass the <a href="https://pariksha.dgca.gov.in/home" target="_blank" rel="noopener">DGCA written papers</a> before moving into practical training.', ic: '📝' },
      { t: 'RTR (Radio Telephony)', short: 'RTR', d: 'Finish the <a href="https://www.eservices.dot.gov.in/rtr" target="_blank" rel="noopener">RTR course and exam</a>, a mandatory radio telephony endorsement for aviation.', ic: '📡' },
      { t: 'Choose the Right Flight School', short: 'Pick FTO', d: 'Pick a DGCA-approved FTO by weighing its fleet, instructor experience and placement track record.', ic: '🏫' },
      { t: 'SPL Issued', short: 'SPL Issued', d: 'Comes through once initial training and checks are done, clearing you for supervised solo flying.', ic: '🛫' },
      { t: 'FRTOL', short: 'FRTOL', d: "The Flight Radio Telephony Operator's Licence, issued by WPC once you've cleared the RTR exam.", ic: '🎙️' },
      { t: 'Flight Training to CPL', short: 'To CPL', d: 'Structured hour-building all the way to the CPL skill test, adding IR and Multi-Engine where required.', ic: '✈️' }
    ];

    var cabinDesc = document.getElementById('cabinDesc');

    function esc(s) {
      return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    /* legs[i].d may contain a single trusted <a> link (hard-coded above, never
       user input), so it is inserted as-is rather than through esc(). */
    function selectLeg(i, el) {
      document.querySelectorAll('.window-btn').forEach(function (b) {
        b.classList.remove('active');
      });
      el.classList.add('active');

      cabinDesc.innerHTML = '<div class="lg">Leg ' + String(i + 1).padStart(2, '0') + ' of 8</div>'
        + '<h3>' + esc(legs[i].t) + '</h3><p>' + legs[i].d + '</p>';
      cabinDesc.classList.remove('empty');
    }

    legs.forEach(function (leg, i) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'window-btn';
      btn.innerHTML = '<span class="no">LEG ' + String(i + 1).padStart(2, '0') + '</span>'
        + '<span class="ic">' + leg.ic + '</span><span class="lbl">' + esc(leg.short) + '</span>';
      btn.addEventListener('click', function () { selectLeg(i, btn); });
      legRow.appendChild(btn);
    });

    if (legRow.firstElementChild) {
      selectLeg(0, legRow.firstElementChild);
    }
  }

  /* --- region interest modal ------------------------------------------------
     Opened from the recognition section's region cards. Submits through the
     same postEnquiry() helper and enquiry-submit.php endpoint every other
     form on the site uses, so a region click becomes a real, visible lead in
     Admin > Enquiries rather than a dead-end demo form. */
  var regionModal = document.getElementById('regionModal');
  if (regionModal && typeof window.postEnquiry === 'function') {
    var regionTitle = document.getElementById('regionModalTitle');
    var regionLocation = document.getElementById('regionLocation');
    var regionForm = document.getElementById('regionForm');
    var regionOk = document.getElementById('regionOk');
    var regionErr = document.getElementById('regionErr');

    function openRegionModal(loc) {
      if (regionLocation) regionLocation.value = loc;
      if (regionTitle) regionTitle.textContent = 'Ask about ' + loc;
      regionOk.classList.add('d-none');
      regionErr.classList.add('d-none');
      regionModal.classList.add('open');
      regionModal.setAttribute('aria-hidden', 'false');
      var first = document.getElementById('regionName');
      if (first) first.focus();
    }

    function closeRegionModal() {
      regionModal.classList.remove('open');
      regionModal.setAttribute('aria-hidden', 'true');
    }

    /* Delegated on the document rather than bound per-element: the world
       map's markers are added asynchronously by D3 well after this script
       runs, so a one-time querySelectorAll would miss them entirely. */
    document.addEventListener('click', function (e) {
      var target = e.target.closest ? e.target.closest('[data-location]') : null;
      if (target) openRegionModal(target.dataset.location);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Enter' && e.key !== ' ') return;
      var el = e.target.closest ? e.target.closest('[data-location]') : null;
      if (el) { e.preventDefault(); openRegionModal(el.dataset.location); }
    });

    var closeBtn = document.getElementById('regionModalClose');
    if (closeBtn) closeBtn.addEventListener('click', closeRegionModal);
    regionModal.addEventListener('click', function (e) {
      if (e.target === regionModal) closeRegionModal();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && regionModal.classList.contains('open')) closeRegionModal();
    });

    if (regionForm) {
      regionForm.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!regionForm.checkValidity()) {
          regionForm.reportValidity();
          return;
        }
        var trap = document.getElementById('regionWebsite');
        if (trap && trap.value) { closeRegionModal(); return; }

        var btn = regionForm.querySelector('button[type="submit"]');
        var original = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Sending...';

        window.postEnquiry(regionForm, 'Recognition region card').then(function (res) {
          if (res.ok) {
            window.location.href = (window.SMA_BASE || '') + '/thanks/';
            return;
          }

          btn.disabled = false;
          btn.textContent = original;
          regionErr.textContent = res.message;
          regionErr.classList.remove('d-none');
          regionOk.classList.add('d-none');
        });
      });
    }
  }
})();

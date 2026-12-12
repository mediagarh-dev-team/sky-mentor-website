/* ---------------------------------------------------------------------------
   Rich text editor for the post body.

   Built on contenteditable with no external library, so nothing is loaded from
   a CDN that could vanish or change under the site.

   The important part is the paste handler. Word and Google Docs put a wall of
   presentational markup on the clipboard: mso-* styles, <span style="font-family:Calibri">,
   <o:p> tags, class="MsoNormal", fixed pixel font sizes and colours. Pasting
   that raw would override the site stylesheet and make articles look broken and
   inconsistent. So we keep the STRUCTURE (headings, bold, italic, lists, links,
   tables) and throw away the STYLING, letting style.css render it.
   --------------------------------------------------------------------------- */
(function () {
  'use strict';

  var editor = document.getElementById('bodyEditor');
  var target = document.getElementById('body');          // hidden textarea that actually submits
  if (!editor || !target) return;

  // -------------------------------------------------------------------------
  // What we allow to survive a paste.
  // -------------------------------------------------------------------------
  var ALLOWED = {
    P: [], BR: [], STRONG: [], EM: [], U: [], S: [],
    H2: [], H3: [], H4: [],
    UL: [], OL: [], LI: [],
    BLOCKQUOTE: [],
    A: ['href', 'title', 'target', 'rel'],
    IMG: ['src', 'alt', 'width', 'height', 'loading', 'decoding'],
    TABLE: [], THEAD: [], TBODY: [], TR: [], TH: ['colspan', 'rowspan'], TD: ['colspan', 'rowspan'],
    FIGURE: [], FIGCAPTION: [], HR: [], CODE: [], PRE: []
  };

  // Tags that carry no meaning once styling is stripped: unwrap, keep the text.
  var UNWRAP = { SPAN: 1, DIV: 1, FONT: 1, B: 1, I: 1, SECTION: 1, ARTICLE: 1, MAIN: 1, HEADER: 1, FOOTER: 1 };

  // Word/Docs wrappers that should disappear entirely, contents and all.
  var DROP = { STYLE: 1, SCRIPT: 1, META: 1, LINK: 1, TITLE: 1, COLGROUP: 1, COL: 1, 'O:P': 1, XML: 1 };

  /** Map a heading level to what the site actually uses inside an article. */
  function normaliseTag(name) {
    // H1 belongs to the page title, never the body
    if (name === 'H1') return 'H2';
    if (name === 'H5' || name === 'H6') return 'H4';
    // Word emits <b>/<i>; the semantic equivalents are strong/em
    if (name === 'B') return 'STRONG';
    if (name === 'I') return 'EM';
    return name;
  }

  /**
   * Recursively rebuild a node tree keeping only allowed tags and attributes.
   * Everything else is unwrapped or dropped.
   */
  function clean(node, out) {
    node.childNodes.forEach(function (child) {
      if (child.nodeType === 3) {                       // text
        out.appendChild(document.createTextNode(child.nodeValue));
        return;
      }
      if (child.nodeType !== 1) return;                 // comments etc.

      var tag = child.nodeName.toUpperCase();

      if (DROP[tag]) return;

      // Word marks list items as paragraphs with a MsoListParagraph class.
      // Without this they would paste as flat paragraphs with stray bullets.
      var cls = (child.getAttribute && child.getAttribute('class')) || '';
      if (/MsoListParagraph/i.test(cls) && tag === 'P') {
        var li = document.createElement('li');
        clean(child, li);
        // strip the literal bullet character Word leaves in the text
        li.textContent = li.textContent.replace(/^[·•\-\s]+/, '');
        var last = out.lastElementChild;
        if (last && last.nodeName === 'UL') {
          last.appendChild(li);
        } else {
          var ul = document.createElement('ul');
          ul.appendChild(li);
          out.appendChild(ul);
        }
        return;
      }

      tag = normaliseTag(tag);

      if (UNWRAP[tag] || !ALLOWED[tag]) {
        // keep the children, discard the wrapper
        clean(child, out);
        return;
      }

      var el = document.createElement(tag.toLowerCase());

      // copy across only the attributes on the allow-list
      ALLOWED[tag].forEach(function (attr) {
        var val = child.getAttribute && child.getAttribute(attr);
        if (!val) return;

        if (attr === 'href' || attr === 'src') {
          // block javascript: and data: URLs from riding in on a paste
          var safe = /^(https?:|mailto:|tel:|\/|#)/i.test(val.trim());
          if (!safe) return;
        }
        el.setAttribute(attr, val);
      });

      // external links open in a new tab and must not leak the referrer token
      if (tag === 'A' && el.getAttribute('href') && /^https?:/i.test(el.getAttribute('href'))) {
        var here = window.location.hostname;
        try {
          if (new URL(el.getAttribute('href')).hostname !== here) {
            el.setAttribute('target', '_blank');
            el.setAttribute('rel', 'noopener');
          }
        } catch (err) { /* malformed URL, leave as-is */ }
      }

      clean(child, el);

      // drop empties that Word leaves behind, but keep void tags
      if (!el.textContent.trim() && !/^(BR|HR|IMG|TD|TH)$/.test(tag)) return;

      out.appendChild(el);
    });
  }

  /** Turn pasted HTML into clean site-ready markup. */
  function sanitiseHtml(html) {
    // Word wraps content in conditional comments; strip before parsing.
    html = html.replace(/<!--[\s\S]*?-->/g, '');

    var doc = new DOMParser().parseFromString(html, 'text/html');
    var frag = document.createElement('div');
    clean(doc.body, frag);

    // collapse the non-breaking spaces Docs sprinkles through text
    frag.innerHTML = frag.innerHTML.replace(/&nbsp;/g, ' ').replace(/\s{2,}/g, ' ');
    return frag.innerHTML.trim();
  }

  /** Plain text paste: split blank-line-separated blocks into paragraphs. */
  function textToHtml(text) {
    return text.split(/\n{2,}/).map(function (block) {
      var safe = block.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
      return '<p>' + safe.replace(/\n/g, '<br>') + '</p>';
    }).join('');
  }

  // -------------------------------------------------------------------------
  // Paste
  // -------------------------------------------------------------------------
  editor.addEventListener('paste', function (e) {
    e.preventDefault();

    var cb = e.clipboardData || window.clipboardData;
    if (!cb) return;

    var html = cb.getData('text/html');
    var out  = html ? sanitiseHtml(html) : textToHtml(cb.getData('text/plain'));

    document.execCommand('insertHTML', false, out);
    sync();

    if (html) {
      showNotice('Pasted and cleaned. Word/Docs formatting was removed so the article matches the site design.');
    }
  });

  /**
   * formatBlock value to apply. Pressing H2/H3/H4 on text that already is that
   * heading turns it back into normal paragraph text, so a heading can always
   * be undone from the same button.
   */
  function blockValue(val) {
    if (!val || !/^<h[2-4]>$/i.test(val)) return val;
    var current = '';
    try { current = document.queryCommandValue('formatBlock').toLowerCase(); } catch (err) {}
    return current === val.replace(/[<>]/g, '').toLowerCase() ? '<p>' : val;
  }

  // -------------------------------------------------------------------------
  // Toolbar
  // -------------------------------------------------------------------------
  document.querySelectorAll('[data-cmd]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      editor.focus();

      var cmd = btn.dataset.cmd;
      var val = btn.dataset.value || null;

      if (cmd === 'createLink') {
        val = window.prompt('Link URL (include https://)');
        if (!val) return;
        if (!/^(https?:|mailto:|tel:|\/|#)/i.test(val)) {
          alert('That link looks unsafe and was not added.');
          return;
        }
      }

      if (cmd === 'insertImage') {
        if (typeof window.openImageModal === 'function') {
          window.openImageModal();
        } else {
          alert('The image dialog could not load. Please reload the page and try again.');
        }
        return;
      }

      if (cmd === 'formatBlock') val = blockValue(val);
      document.execCommand(cmd, false, val);
      sync();
    });
  });

  // -------------------------------------------------------------------------
  // Insert image modal: upload a new file, or pick one from the media
  // library, then set alt text before the <img> is inserted.
  // -------------------------------------------------------------------------
  var savedRange = null;   // where in the editor to insert once the modal closes

  function saveSelection() {
    var sel = window.getSelection();
    if (sel && sel.rangeCount > 0 && editor.contains(sel.anchorNode)) {
      savedRange = sel.getRangeAt(0).cloneRange();
    }
  }

  function restoreSelection() {
    editor.focus();
    var sel = window.getSelection();
    sel.removeAllRanges();
    if (savedRange) {
      sel.addRange(savedRange);
    } else {
      // nothing was selected inside the editor: fall back to its end
      var r = document.createRange();
      r.selectNodeContents(editor);
      r.collapse(false);
      sel.addRange(r);
    }
  }

  var imageModalEl = document.getElementById('imageModal');
  if (imageModalEl && window.bootstrap && window.SMA_ADMIN) {
    var imageModal   = new bootstrap.Modal(imageModalEl);
    var uploadInput  = document.getElementById('imgUploadInput');
    var uploadError  = document.getElementById('imgUploadError');
    var previewWrap  = document.getElementById('imgPickedPreviewWrap');
    var previewImg   = document.getElementById('imgPickedPreview');
    var altInput     = document.getElementById('imgAltInput');
    var insertBtn    = document.getElementById('imgInsertBtn');
    var librarySearch = document.getElementById('imgLibrarySearch');
    var libraryGrid  = document.getElementById('imgLibraryGrid');

    var pickedUrl = null;   // full site URL to use as the <img src>, set once chosen

    function resetModal() {
      pickedUrl = null;
      uploadInput.value = '';
      altInput.value = '';
      previewWrap.classList.add('d-none');
      uploadError.classList.add('d-none');
      insertBtn.disabled = true;
      libraryGrid.querySelectorAll('.image-pick-item').forEach(function (el) {
        el.classList.remove('is-selected');
      });
    }

    // url is the server-built <img src> (via the site's asset() helper), so
    // it already carries the right BASE prefix on a subfolder install.
    function choosePath(path, url) {
      pickedUrl = url;
      previewImg.src = url;
      previewWrap.classList.remove('d-none');
      insertBtn.disabled = false;
      // suggest an alt text from the filename if the field is still empty
      if (!altInput.value) {
        var stem = path.split('/').pop().replace(/\.[a-z0-9]+$/i, '');
        altInput.value = stem.replace(/[-_]+/g, ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); });
      }
    }

    function openImageModal() {
      saveSelection();
      resetModal();
      imageModal.show();
    }
    // expose to the toolbar handler above
    window.openImageModal = openImageModal;

    // --- upload a new file --------------------------------------------------
    uploadInput.addEventListener('change', function () {
      var file = uploadInput.files && uploadInput.files[0];
      if (!file) return;

      uploadError.classList.add('d-none');
      insertBtn.disabled = true;

      var fd = new FormData();
      fd.append('image', file);
      fd.append('csrf', window.SMA_ADMIN.csrf);

      fetch(window.SMA_ADMIN.uploadImageUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (!data.ok) {
            uploadError.textContent = data.error || 'Upload failed.';
            uploadError.classList.remove('d-none');
            return;
          }
          choosePath(data.path, data.url);
          addToLibraryGrid(data.path, data.url);
        })
        .catch(function () {
          uploadError.textContent = 'Upload failed. Check your connection and try again.';
          uploadError.classList.remove('d-none');
        });
    });

    // So a just-uploaded image is pickable again later in the same session,
    // without waiting for a page reload to appear in the library tab.
    function addToLibraryGrid(path, url) {
      if (libraryGrid.querySelector('[data-path="' + CSS.escape(path) + '"]')) return;
      var emptyNotice = libraryGrid.querySelector('p');
      if (emptyNotice) emptyNotice.remove();

      var item = document.createElement('div');
      item.className = 'media-item image-pick-item';
      item.dataset.path = path;
      item.setAttribute('role', 'button');
      item.setAttribute('tabindex', '0');
      item.innerHTML = '<img src="' + url + '" alt="" loading="lazy">';
      libraryGrid.prepend(item);
    }

    // --- pick an existing image ---------------------------------------------
    libraryGrid.addEventListener('click', function (e) {
      var item = e.target.closest('.image-pick-item');
      if (!item) return;
      libraryGrid.querySelectorAll('.image-pick-item').forEach(function (el) {
        el.classList.remove('is-selected');
      });
      item.classList.add('is-selected');
      var img = item.querySelector('img');
      choosePath(item.dataset.path, img ? img.src : '');
    });
    libraryGrid.addEventListener('keydown', function (e) {
      if (e.key !== 'Enter' && e.key !== ' ') return;
      var item = e.target.closest('.image-pick-item');
      if (!item) return;
      e.preventDefault();
      item.click();
    });

    if (librarySearch) {
      librarySearch.addEventListener('input', function () {
        var q = librarySearch.value.trim().toLowerCase();
        libraryGrid.querySelectorAll('.image-pick-item').forEach(function (el) {
          el.style.display = el.dataset.path.toLowerCase().indexOf(q) === -1 ? 'none' : '';
        });
      });
    }

    // --- insert into the article ---------------------------------------------
    insertBtn.addEventListener('click', function () {
      if (!pickedUrl) return;

      restoreSelection();

      var img = document.createElement('img');
      img.src = pickedUrl;
      img.alt = altInput.value.trim();
      img.loading = 'lazy';
      img.decoding = 'async';

      var sel = window.getSelection();
      var range = sel.getRangeAt(0);
      range.deleteContents();
      range.insertNode(img);

      // move the caret just after the inserted image
      range.setStartAfter(img);
      range.setEndAfter(img);
      sel.removeAllRanges();
      sel.addRange(range);

      sync();
      imageModal.hide();
    });
  }

  // -------------------------------------------------------------------------
  // Inline "+" add-image handle.
  //
  // Reaching the fixed toolbar means scrolling back to the top of a long
  // article, so instead a small "+" follows the caret: it shows next to
  // whichever line the cursor is on and opens the same insert-image dialog
  // right there, at that exact position.
  // -------------------------------------------------------------------------
  var addHandle = document.createElement('button');
  addHandle.type = 'button';
  addHandle.className = 'editor-add-handle';
  addHandle.setAttribute('aria-label', 'Add image here');
  addHandle.title = 'Add image here';
  addHandle.textContent = '+';
  addHandle.hidden = true;
  document.body.appendChild(addHandle);

  var handleRange = null;   // caret position the handle currently points at

  function hideAddHandle() {
    addHandle.hidden = true;
    handleRange = null;
  }

  /** Find the block-level element (p, li, h2...) the caret is currently in. */
  function currentBlock(node) {
    while (node && node !== editor) {
      if (node.nodeType === 1 && /^(P|LI|H2|H3|H4|BLOCKQUOTE|DIV)$/.test(node.nodeName)) {
        return node;
      }
      node = node.parentNode;
    }
    return null;
  }

  function positionAddHandle(range, block) {
    var rect = (block || range).getBoundingClientRect();
    if (!rect || (!rect.width && !rect.height)) {
      hideAddHandle();
      return;
    }
    var editorRect = editor.getBoundingClientRect();
    addHandle.hidden = false;
    var handleSize = addHandle.offsetWidth || 26;
    var top = window.scrollY + rect.top + (rect.height / 2) - handleSize / 2;

    // Normally the handle sits just left of the text, in the editor's own
    // padding. Too narrow for that (small screens) and it would clip off
    // the viewport, so it sits just inside the top-left of the line instead.
    var spaceLeft = editorRect.left - handleSize - 6;
    var left;
    if (spaceLeft >= 4) {
      left = window.scrollX + spaceLeft;
    } else {
      left = window.scrollX + editorRect.left + 4;
      top  = window.scrollY + rect.top + 2;
    }
    addHandle.style.left = left + 'px';
    addHandle.style.top  = top + 'px';
  }

  // Show the handle whenever the caret (a collapsed selection) sits inside
  // the editor. A real text selection uses the floating format toolbar
  // instead, so the two never fight for the same space.
  document.addEventListener('selectionchange', function () {
    var sel = window.getSelection();
    if (!sel || sel.rangeCount === 0 || !sel.isCollapsed) {
      return;   // an active selection is handled by the floating toolbar
    }
    var range = sel.getRangeAt(0);
    if (!editor.contains(range.startContainer)) {
      hideAddHandle();
      return;
    }
    handleRange = range.cloneRange();
    positionAddHandle(range, currentBlock(range.startContainer));
  });

  addHandle.addEventListener('mousedown', function (e) {
    e.preventDefault();   // keep the editor caret from moving/blurring
  });

  addHandle.addEventListener('click', function () {
    if (handleRange) {
      var sel = window.getSelection();
      sel.removeAllRanges();
      sel.addRange(handleRange);
    }
    if (typeof window.openImageModal === 'function') {
      window.openImageModal();
    }
  });

  // Hide it once focus leaves the editor entirely (e.g. clicking a form
  // field elsewhere), but not while the image modal itself is open.
  editor.addEventListener('blur', function () {
    window.setTimeout(function () {
      if (imageModalEl && imageModalEl.classList.contains('show')) return;
      hideAddHandle();
    }, 150);
  });
  window.addEventListener('scroll', function () {
    if (handleRange) positionAddHandle(handleRange, currentBlock(handleRange.startContainer));
  }, true);

  // Strip formatting from the current selection.
  var clearBtn = document.getElementById('btnClearFormat');
  if (clearBtn) {
    clearBtn.addEventListener('click', function (e) {
      e.preventDefault();
      editor.focus();
      document.execCommand('removeFormat', false, null);
      sync();
    });
  }

  // -------------------------------------------------------------------------
  // Keep the hidden textarea in step, since that is what the form submits.
  // -------------------------------------------------------------------------
  function sync() {
    target.value = editor.innerHTML.trim();
    updateStats();
  }

  editor.addEventListener('input', sync);
  editor.addEventListener('blur', sync);
  // catch the case where the user hits Save without blurring the editor
  var form = editor.closest('form');
  if (form) form.addEventListener('submit', sync);

  // -------------------------------------------------------------------------
  // Word count and reading time
  // -------------------------------------------------------------------------
  function updateStats() {
    var box = document.getElementById('editorStats');
    if (!box) return;
    var words = editor.innerText.trim().split(/\s+/).filter(Boolean).length;
    box.textContent = words + ' words · about ' + Math.max(1, Math.ceil(words / 200)) + ' min read';
  }

  function showNotice(msg) {
    var box = document.getElementById('editorNotice');
    if (!box) return;
    box.textContent = msg;
    box.classList.remove('d-none');
    window.setTimeout(function () { box.classList.add('d-none'); }, 6000);
  }

  // -------------------------------------------------------------------------
  // WordPress-style floating toolbar: select some text and a small toolbar
  // pops up right above it, so formatting never means a trip back to the
  // fixed toolbar at the top of the editor.
  // -------------------------------------------------------------------------
  var floatBar = document.createElement('div');
  floatBar.className = 'editor-float-toolbar';
  floatBar.setAttribute('role', 'toolbar');
  floatBar.hidden = true;
  floatBar.innerHTML = [
    '<button type="button" data-cmd="formatBlock" data-value="<h2>" title="Main heading">H2</button>',
    '<button type="button" data-cmd="formatBlock" data-value="<h3>" title="Sub heading">H3</button>',
    '<button type="button" data-cmd="formatBlock" data-value="<p>" title="Normal text (remove heading)">&para;</button>',
    '<span class="editor-float-sep" aria-hidden="true"></span>',
    '<button type="button" data-cmd="bold" title="Bold"><strong>B</strong></button>',
    '<button type="button" data-cmd="italic" title="Italic"><em>I</em></button>',
    '<button type="button" data-cmd="createLink" title="Link">&#128279;</button>',
    '<span class="editor-float-sep" aria-hidden="true"></span>',
    '<button type="button" data-cmd="insertUnorderedList" title="Bullet list">&bull;</button>',
    '<button type="button" data-cmd="formatBlock" data-value="<blockquote>" title="Quote">&#8220;</button>',
    '<button type="button" data-cmd="removeFormat" title="Clear formatting">Tx</button>'
  ].join('');
  document.body.appendChild(floatBar);

  function hideFloatBar() {
    floatBar.hidden = true;
  }

  function positionFloatBar(range) {
    var rect = range.getBoundingClientRect();
    if (!rect || (!rect.width && !rect.height)) {
      hideFloatBar();
      return;
    }
    floatBar.hidden = false;

    // measure once visible, then centre above the selection and clamp to
    // the viewport so it never runs off the left/right edge
    var barRect = floatBar.getBoundingClientRect();
    var top  = window.scrollY + rect.top - barRect.height - 8;
    var left = window.scrollX + rect.left + (rect.width / 2) - (barRect.width / 2);
    left = Math.max(8, Math.min(left, window.scrollX + document.documentElement.clientWidth - barRect.width - 8));
    if (top < window.scrollY + 4) {
      top = window.scrollY + rect.bottom + 8;   // selection near the top: show below instead
    }
    floatBar.style.top = top + 'px';
    floatBar.style.left = left + 'px';
  }

  function updateFloatBarState() {
    // reflect the current selection's formatting on the toolbar buttons
    floatBar.querySelectorAll('[data-cmd]').forEach(function (btn) {
      var cmd = btn.dataset.cmd;
      var active = false;
      try {
        if (cmd === 'formatBlock') {
          active = document.queryCommandValue('formatBlock').toLowerCase() === btn.dataset.value.replace(/[<>]/g, '');
        } else if (cmd !== 'createLink' && cmd !== 'removeFormat') {
          active = document.queryCommandState(cmd);
        }
      } catch (err) { /* some browsers throw for unsupported queries */ }
      btn.classList.toggle('is-active', active);
    });
  }

  document.addEventListener('selectionchange', function () {
    var sel = window.getSelection();
    if (!sel || sel.rangeCount === 0 || sel.isCollapsed) {
      hideFloatBar();
      return;
    }
    var range = sel.getRangeAt(0);
    // only for a real text selection inside this editor, not inside the
    // floating toolbar itself and not a whole-image selection
    if (!editor.contains(range.commonAncestorContainer) || floatBar.contains(range.commonAncestorContainer)) {
      hideFloatBar();
      return;
    }
    if (sel.toString().trim() === '') {
      hideFloatBar();
      return;
    }
    positionFloatBar(range);
    updateFloatBarState();
  });

  // Selecting by touch fires selectionchange before the finger lifts and the
  // rect can still be mid-drag, so also re-check right after release.
  editor.addEventListener('mouseup', function () {
    window.setTimeout(function () {
      var sel = window.getSelection();
      if (sel && sel.rangeCount > 0 && !sel.isCollapsed && sel.toString().trim() !== '') {
        positionFloatBar(sel.getRangeAt(0));
        updateFloatBarState();
      }
    }, 0);
  });

  floatBar.addEventListener('mousedown', function (e) {
    // keep the editor selection alive when a toolbar button is pressed
    e.preventDefault();
  });

  floatBar.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-cmd]');
    if (!btn) return;

    var cmd = btn.dataset.cmd;
    var val = btn.dataset.value || null;

    if (cmd === 'createLink') {
      val = window.prompt('Link URL (include https://)');
      if (!val) return;
      if (!/^(https?:|mailto:|tel:|\/|#)/i.test(val)) {
        alert('That link looks unsafe and was not added.');
        return;
      }
    }

    editor.focus();
    if (cmd === 'formatBlock') val = blockValue(val);
    document.execCommand(cmd, false, val);
    sync();
    updateFloatBarState();
  });

  // Dismiss on scroll/resize/outside click so it never floats over stale text.
  window.addEventListener('scroll', hideFloatBar, true);
  window.addEventListener('resize', hideFloatBar);
  document.addEventListener('mousedown', function (e) {
    if (!floatBar.contains(e.target) && e.target !== editor && !editor.contains(e.target)) {
      hideFloatBar();
    }
  });

  // -------------------------------------------------------------------------
  // Source view, for when a hand-written block needs editing directly
  // -------------------------------------------------------------------------
  var srcBtn = document.getElementById('btnSource');
  if (srcBtn) {
    srcBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var showingSource = !target.classList.contains('d-none');
      if (showingSource) {
        editor.innerHTML = target.value;      // source -> visual
        target.classList.add('d-none');
        editor.classList.remove('d-none');
        srcBtn.textContent = 'HTML source';
      } else {
        sync();                                // visual -> source
        editor.classList.add('d-none');
        target.classList.remove('d-none');
        srcBtn.textContent = 'Visual editor';
      }
    });
  }

  updateStats();
})();

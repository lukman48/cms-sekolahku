/* Cendekia — CMS Sekolahku theme script (vanilla, no deps) */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ---- Reveal on scroll ---- */
  var rvs = $$('.rv');
  if ('IntersectionObserver' in window && rvs.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    rvs.forEach(function (el) { io.observe(el); });
  } else {
    rvs.forEach(function (el) { el.classList.add('in'); });
  }

  /* ---- Active nav ---- */
  var page = document.body.getAttribute('data-page') || '';
  $$('.nav a[data-p]').forEach(function (a) {
    if (a.getAttribute('data-p') === page) a.classList.add('active');
  });
  $$('.ov-grid a[data-p]').forEach(function (a) {
    if (a.getAttribute('data-p') === page) a.classList.add('active');
  });

  /* ---- Overlay menu ---- */
  var ov = $('#menuOverlay'), mb = $('#menuBtn'), bg = $('#burger'), mc = $('#menuClose');
  function openOv() { if (!ov) return; ov.classList.add('open'); ov.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
  function closeOv() { if (!ov) return; ov.classList.remove('open'); ov.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; }
  if (mb) mb.addEventListener('click', openOv);
  if (bg) bg.addEventListener('click', openOv);
  if (mc) mc.addEventListener('click', closeOv);
  if (ov) ov.addEventListener('click', function (e) { if (e.target === ov) closeOv(); });

  /* ---- Back to top ---- */
  var tt = $('#totop');
  if (tt) tt.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* ---- Lightbox (gallery) ---- */
  var lb = $('#lightbox'), lbFig = $('#lbFig'), lbCap = $('#lbCap');
  function closeLb() { if (lb) { lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; } }
  $$('.g-item').forEach(function (item) {
    item.addEventListener('click', function () {
      if (!lb || !lbFig) return;
      var art = item.querySelector('.g-art');
      var cap = item.querySelector('.g-cap span');
      lbFig.innerHTML = art ? art.innerHTML : '';
      if (lbCap) lbCap.textContent = cap ? cap.textContent.trim() : '';
      lb.classList.add('open');
      lb.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    });
  });
  $$('.lb-x', lb).forEach(function (x) { x.addEventListener('click', closeLb); });
  if (lb) lb.addEventListener('click', function (e) { if (e.target === lb) closeLb(); });

  /* ---- Tabs (achievements filter) ---- */
  $$('.tab[data-f]').forEach(function (tab) {
    tab.addEventListener('click', function () {
      $$('.tab[data-f]').forEach(function (t) { t.classList.remove('on'); });
      tab.classList.add('on');
      var f = tab.getAttribute('data-f');
      $$('.pr-row[data-cat]').forEach(function (row) {
        row.style.display = (f === 'semua' || row.getAttribute('data-cat') === f) ? '' : 'none';
      });
    });
  });

  /* ---- FAQ accordion ---- */
  $$('.faq-q').forEach(function (q) {
    q.addEventListener('click', function () {
      var item = q.closest('.faq-item');
      var open = item.classList.contains('open');
      item.classList.toggle('open');
      q.setAttribute('aria-expanded', open ? 'false' : 'true');
    });
  });

  /* ---- Downloads live search ---- */
  var dlSearch = $('#dlSearch'), dlCount = $('#dlCount');
  if (dlSearch) {
    var rows = $$('.dl-row');
    var total = rows.length;
    dlSearch.addEventListener('input', function () {
      var q = dlSearch.value.trim().toLowerCase();
      var shown = 0;
      rows.forEach(function (row) {
        var hit = q === '' || row.textContent.toLowerCase().indexOf(q) !== -1;
        row.style.display = hit ? '' : 'none';
        if (hit) shown++;
      });
      if (dlCount) dlCount.textContent = shown + ' dari ' + total + ' berkas ditemukan';
    });
  }

  /* ---- Funfact counters ---- */
  var nums = $$('.ff .num[data-count]');
  function animateNum(el) {
    var target = parseFloat(el.getAttribute('data-count')) || 0;
    var suffix = el.getAttribute('data-suffix') || '';
    var dur = 1400, start = null;
    function fmt(n) {
      n = Math.round(n);
      return n >= 1000 ? n.toLocaleString('id-ID') : String(n);
    }
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = fmt(target * eased) + suffix;
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  if (nums.length) {
    if ('IntersectionObserver' in window) {
      var io2 = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { animateNum(en.target); io2.unobserve(en.target); }
        });
      }, { threshold: 0.4 });
      nums.forEach(function (el) { io2.observe(el); });
    } else {
      nums.forEach(animateNum);
    }
  }

  /* ---- Esc closes overlay & lightbox ---- */
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeOv(); closeLb(); }
  });
})();
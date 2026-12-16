/* Pagina's: kaarten openklappen (Mike en Vince) en de adviesraadlijst. */
(function () {
  document.querySelectorAll('[data-tcard]').forEach(function (card) {
    var btn = card.querySelector('.lt-tcard__plus');
    var more = card.querySelector('.lt-tcard__more');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var open = card.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      more.setAttribute('aria-hidden', open ? 'false' : 'true');
      more.querySelectorAll('a').forEach(function (a) { a.tabIndex = open ? 0 : -1; });
    });
  });

  document.querySelectorAll('[data-advisory]').forEach(function (root) {
    var items = Array.prototype.slice.call(root.querySelectorAll('[data-member]'));
    var portraits = Array.prototype.slice.call(root.querySelectorAll('[data-portrait]'));
    function activate(i) {
      items.forEach(function (it, n) { it.classList.toggle('is-active', n === i); });
      portraits.forEach(function (p, n) { p.classList.toggle('is-active', n === i); });
    }
    items.forEach(function (item, i) {
      item.addEventListener('mouseenter', function () { activate(i); });
      item.addEventListener('focusin', function () { activate(i); });
      var toggle = item.querySelector('.lt-advisory__toggle');
      toggle.addEventListener('click', function () {
        var open = item.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        activate(i);
      });
    });
  });

  /* Scope-tabs: één tab tegelijk open (accordeon op mobiel, tabs op desktop). */
  document.querySelectorAll('[data-scope]').forEach(function (root) {
    var items = Array.prototype.slice.call(root.querySelectorAll('.lt-scope__item'));
    items.forEach(function (item) {
      var tab = item.querySelector('.lt-scope__tab');
      tab.addEventListener('click', function () {
        var wasOpen = item.classList.contains('is-open');
        var mobile = window.matchMedia('(max-width: 900px)').matches;
        items.forEach(function (o) {
          if (o !== item) { o.classList.remove('is-open'); o.querySelector('.lt-scope__tab').setAttribute('aria-expanded', 'false'); }
        });
        var open = mobile ? !wasOpen : true; // op desktop blijft altijd één paneel zichtbaar
        item.classList.toggle('is-open', open);
        tab.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });
  });

  /* Projectslider: kaart opent het project, terug-link sluit, pijlen bladeren door de foto's. */
  document.querySelectorAll('[data-show]').forEach(function (root) {
    var projects = Array.prototype.slice.call(root.querySelectorAll('[data-project]'));
    function open(i) {
      root.classList.add('is-open');
      projects.forEach(function (p, n) { p.classList.toggle('is-active', n === i); p.setAttribute('aria-hidden', n === i ? 'false' : 'true'); });
      var r = root.getBoundingClientRect();
      if (r.top < 0 || r.top > 80) root.scrollIntoView({ behavior: 'smooth', block: 'start' });
      var back = projects[i].querySelector('[data-back]'); if (back) setTimeout(function () { back.focus({ preventScroll: true }); }, 400);
    }
    function close() {
      var openIdx = projects.findIndex(function (p) { return p.classList.contains('is-active'); });
      root.classList.remove('is-open');
      projects.forEach(function (p) { p.classList.remove('is-active'); p.setAttribute('aria-hidden', 'true'); });
      var card = root.querySelector('[data-open="' + openIdx + '"]'); if (card) card.focus({ preventScroll: true });
    }
    root.querySelectorAll('[data-open]').forEach(function (b) { b.addEventListener('click', function () { open(+b.getAttribute('data-open')); }); });
    root.addEventListener('keydown', function (e) { if (e.key === 'Escape' && root.classList.contains('is-open')) close(); });
    projects.forEach(function (p) {
      var g = p.querySelector('[data-gallery]'), count = p.querySelector('[data-count]');
      var prev = p.querySelector('[data-prev]'), next = p.querySelector('[data-next]');
      p.querySelector('[data-back]').addEventListener('click', close);
      var slides = g.children.length;
      function step() { var f = g.children[1]; return f ? f.offsetLeft - g.children[0].offsetLeft : g.clientWidth; }
      function update() {
        var i = Math.min(slides - 1, Math.round(g.scrollLeft / step()));
        if (count) count.textContent = ('0' + (i + 1)).slice(-2) + ' / ' + ('0' + slides).slice(-2);
        if (prev) prev.disabled = i === 0;
        if (next) next.disabled = i === slides - 1;
      }
      g.addEventListener('scroll', update, { passive: true });
      if (prev) prev.addEventListener('click', function () { g.scrollBy({ left: -step(), behavior: 'smooth' }); });
      if (next) next.addEventListener('click', function () { g.scrollBy({ left: step(), behavior: 'smooth' }); });
      update();
    });
  });
})();

/* Hoogte van de vaste kop in Van RFQ tot overdracht, zodat de kaarten eronder blijven stapelen. */
(function () {
  var sec = document.querySelector('.lt-rfq'); if (!sec) return;
  var head = sec.querySelector('.lt-rfq__head'); if (!head) return;
  function set() { sec.style.setProperty('--rfq-head', head.offsetHeight + 'px'); }
  set(); window.addEventListener('resize', set); window.addEventListener('load', set);
  if ('ResizeObserver' in window) new ResizeObserver(set).observe(head);
})();

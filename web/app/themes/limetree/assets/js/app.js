
/* Stapelende secties: elke [data-stack] blijft staan zodra zijn onderkant
   de onderkant van het scherm raakt, en de volgende schuift eroverheen.
   Lange secties scrollen dus eerst helemaal uit, korte blijven bovenaan. */
(function () {
  var items = Array.prototype.slice.call(document.querySelectorAll('[data-stack]'));
  if (!items.length) return;

  function measure() {
    var vh = window.innerHeight;
    items.forEach(function (el, i) {
      el.style.zIndex = i + 1;
      el.style.setProperty('--stick', Math.min(0, vh - el.offsetHeight) + 'px');
    });
  }

  measure();
  window.addEventListener('resize', measure);
  window.addEventListener('load', measure);
  if ('ResizeObserver' in window) {
    var ro = new ResizeObserver(measure);
    items.forEach(function (el) { ro.observe(el); });
  }
})();



/* Schuine hoekjes zijn transparant: het hoekje toont de kleur van de sectie erboven.
   Elke sectie (kind van main) krijgt de achtergrondkleur van de sectie ervoor als wrapper-kleur. */
(function () {
  var main = document.getElementById('top');
  if (!main) return;
  function solid(el) {
    var c = getComputedStyle(el).backgroundColor;
    return c && c !== 'rgba(0, 0, 0, 0)' && c !== 'transparent' ? c : '';
  }
  function bottomColor(block) {
    var secs = block.querySelectorAll('section, .lt-ready__bg');
    for (var i = secs.length - 1; i >= 0; i--) { var c = solid(secs[i]); if (c) return c; }
    return solid(block);
  }
  function apply() {
    var kids = Array.prototype.slice.call(main.children);
    kids.forEach(function (block, i) {
      if (i === 0 || block.style.background || block.hasAttribute('data-corner-set')) return;
      if (!block.querySelector('.lt-cut-section')) return;
      var c = bottomColor(kids[i - 1]);
      if (c) { block.style.backgroundColor = c; block.setAttribute('data-corner-set', ''); }
    });
  }
  apply();
  window.addEventListener('load', apply);
})();

/* Laadanimatie van de hero + algemene reveal bij in beeld komen. */
(function () {
  var html = document.documentElement;
  var hero = document.querySelector('.lt-intro__img');
  function go() { requestAnimationFrame(function () { html.classList.add('is-loaded'); }); }
  if (hero && hero.decode) hero.decode().then(go, go); else go();
  setTimeout(go, 1200); // vangnet

  var els = Array.prototype.slice.call(document.querySelectorAll('[data-reveal], [data-inview]'));
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('is-inview'); io.unobserve(e.target); }
    });
  }, { threshold: .2 });
  els.forEach(function (el) { io.observe(el); });
})();



/* Header: krimpt na 80px, verdwijnt bij omlaag scrollen, komt terug bij omhoog.
   Logo wisselt naar donker boven lichte secties (data-header="light"). */
(function () {
  var header = document.querySelector('[data-lt-header]');
  if (!header) return;
  var intro = document.querySelector('[data-lt-intro]');
  var sections = Array.prototype.slice.call(document.querySelectorAll('[data-header]'));
  var lastY = window.scrollY, ticking = false;

  function update() {
    var y = window.scrollY;
    header.classList.toggle('is-scrolled', y > 80 || header.classList.contains('is-menu'));

    // Tijdens de hero animatie blijft de header staan
    var inIntro = intro && y < intro.offsetHeight - window.innerHeight * 1.5;
    var down = y > lastY + 4, up = y < lastY - 4;
    // Menu en contactknop blijven altijd staan
    header.classList.remove('is-hidden');
    if (down || up) lastY = y;

    // Welke sectie ligt onder het logo?
    var probe = 56, light = false;
    // van achter naar voren: bij stapelende secties ligt de laatste bovenop
    for (var i = sections.length - 1; i >= 0; i--) {
      var r = sections[i].getBoundingClientRect();
      if (r.top <= probe && r.bottom > probe) { light = sections[i].getAttribute('data-header') === 'light'; break; }
    }
    header.classList.toggle('on-light', light);
    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) { requestAnimationFrame(update); ticking = true; }
  }, { passive: true });
  // de hero zet zijn data-header zelf, dus ook per frame even checken
  setInterval(update, 250);
  update();
})();



/* ==========================================================================
   Hero intro: header foto krimpt naar het midden, collage schuift erbij.
   Geen libraries. Werkt op scroll positie, met een zachte lerp zodat het
   ook met een muiswiel boterzacht voelt.

   Tijdlijn (p = 0 tot 1 over de hoogte van .lt-intro):
   0.00 tot 0.20  hero tekst en kaarten faden weg
   0.04 tot 0.46  foto krimpt via clip-path naar de middelste collage plek
   0.40 tot 0.80  collage foto's schuiven van links en rechts naar binnen
   0.62 tot 0.86  lijntekening tekent zich in
   0.68 tot 0.88  "Ready for..." komt omhoog
   0.86 tot 1.00  lichte parallax: lagen schuiven met verschillende snelheid
   ========================================================================== */
(function () {
  var root = document.querySelector('[data-lt-intro]');
  if (!root) return;

  var sticky = root.querySelector('.lt-intro__sticky');
  var media = root.querySelector('[data-media]');
  var img = media.querySelector('img');
  var img2 = media.querySelector('.lt-intro__collage-photo');
  var slot = root.querySelector('[data-slot]');
  var content = root.querySelector('[data-hero-content]');
  var cards = root.querySelector('[data-hero-cards]');
  var clients = root.querySelector('[data-hero-clients]');
  var items = Array.prototype.slice.call(root.querySelectorAll('[data-item]'));
  var line = root.querySelector('[data-line]');
  var title = root.querySelector('[data-collage-title]');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var vw = 0, vh = 0, box = null;
  var target = 0, current = 0, last = -1;

  function clamp(v, a, b) { return Math.min(b, Math.max(a, v)); }
  function seg(p, a, b) { return clamp((p - a) / (b - a), 0, 1); }
  function inOut(t) { return t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; }
  function out(t) { return 1 - Math.pow(1 - t, 3); }

  function measure() {
    vw = sticky.clientWidth;
    vh = sticky.clientHeight;
    var s = slot.getBoundingClientRect();
    var st = sticky.getBoundingClientRect();
    box = { x: s.left - st.left, y: s.top - st.top, w: s.width, h: s.height };
    last = -1;
  }

  function progress() {
    var r = root.getBoundingClientRect();
    var dist = root.offsetHeight - vh;
    return dist > 0 ? clamp(-r.top / dist, 0, 1) : 0;
  }

  function render(p) {
    var shrink = inOut(seg(p, .04, .46));
    var exit = seg(p, .86, 1);

    // 1. Foto naar het midden (clip-path inset, dus de foto zelf blijft staan)
    var lift = exit * 40;
    var t = box.y * shrink - lift;
    var l = box.x * shrink;
    var r = (vw - box.x - box.w) * shrink;
    var b = (vh - box.y - box.h) * shrink + lift;
    media.style.setProperty('--t', t.toFixed(2) + 'px');
    media.style.setProperty('--r', r.toFixed(2) + 'px');
    media.style.setProperty('--b', b.toFixed(2) + 'px');
    media.style.setProperty('--l', l.toFixed(2) + 'px');
    media.style.setProperty('--rad', (6 * shrink).toFixed(2) + 'px');
    // foto beweegt subtiel mee (parallax 0.3x gevoel)
    img.style.setProperty('--img-scale', (1 + .06 * shrink).toFixed(4));
    img.style.setProperty('--img-y', (-lift * .5).toFixed(2) + 'px');
    if (img2) {
      // kantoorfoto komt erin in het laatste stuk van het krimpen
      img2.style.setProperty('--collage-photo', Math.max(0, Math.min(1, (shrink - .7) / .3)).toFixed(3));
      img2.style.setProperty('--cx', box.x.toFixed(2) + 'px');
      img2.style.setProperty('--cy', (box.y - lift).toFixed(2) + 'px');
      img2.style.setProperty('--cw', box.w.toFixed(2) + 'px');
      img2.style.setProperty('--ch', box.h.toFixed(2) + 'px');
    }

    // 2. Hero tekst en kaarten weg
    var c = seg(p, 0, .2);
    content.style.opacity = (1 - c * 1.15).toFixed(3);
    content.style.transform = 'translate3d(0,' + (-c * 80).toFixed(1) + 'px,0)';
    if (cards) {
      cards.style.opacity = (1 - c).toFixed(3);
      cards.style.transform = 'translate3d(0,' + (c * 140).toFixed(1) + 'px,0)';
    }
    if (clients) {
      clients.style.opacity = (1 - c * 1.2).toFixed(3);
      clients.style.transform = 'translate3d(0,' + (c * 80).toFixed(1) + 'px,0)';
    }

    // 3. Collage foto's schuiven erbij
    items.forEach(function (el) {
      var d = parseFloat(el.getAttribute('data-delay') || 0);
      var depth = parseFloat(el.getAttribute('data-depth') || 1);
      var dir = el.getAttribute('data-from') === 'left' ? -1 : 1;
      var k = out(seg(p, .40 + d, .68 + d));
      var x = (1 - k) * dir * vw * .55;
      var y = (1 - k) * 70 - exit * depth * vh * .22;
      var rot = (1 - k) * dir * 3;
      el.style.opacity = k.toFixed(3);
      el.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0) rotate(' + rot.toFixed(2) + 'deg)';
    });

    // 4. Lijntekening tekent zich in
    if (line) line.style.setProperty('--draw', ((1 - out(seg(p, .62, .86))) * 100).toFixed(2) + '%');

    // 5. Titel
    if (title) {
      var tk = out(seg(p, .68, .88));
      title.style.opacity = tk.toFixed(3);
      title.style.transform = 'translate3d(0,' + ((1 - tk) * 40 - exit * 30).toFixed(1) + 'px,0)';
    }

    // Header: licht of donker logo
    root.setAttribute('data-header', shrink > .55 ? 'light' : 'dark');
  }

  function tick() {
    target = progress();
    current = reduce ? target : current + (target - current) * .14;
    if (Math.abs(target - current) < .0004) current = target;
    if (current !== last) { render(current); last = current; }
    requestAnimationFrame(tick);
  }

  measure();
  current = target = progress();
  render(current);
  requestAnimationFrame(tick);

  window.addEventListener('resize', measure);
  window.addEventListener('load', measure);
})();



/* Navigation: bovenaan de pagina staan alle links uitgeklapt.
   Zodra je scrollt klapt de pil in tot "menu" met de hamburger. Klik op menu
   en de pil groeit weer naar links uit. Sluit met Escape, klik buiten de nav of een link.
   Op mobiel (tot 860px) blijft hij altijd ingeklapt, de links passen daar niet. */
(function () {
  var nav = document.querySelector('[data-lt-nav]');
  if (!nav) return;
  var swap = nav.querySelector('[data-nav-swap]');
  var toggle = nav.querySelector('[data-nav-toggle]');
  var links = nav.querySelector('[data-nav-links]');
  var TOP = 80;
  var wide = window.matchMedia('(min-width: 861px)');

  function atTop() { return wide.matches && window.scrollY <= TOP; }

  function setWidth() {
    var open = nav.classList.contains('is-open');
    swap.style.setProperty('--swap-w', (open ? links.scrollWidth : toggle.offsetWidth) + 'px');
  }
  function open(state, focus) {
    nav.classList.toggle('is-open', state);
    // Mobiel: de witte balk blijft staan en het menu komt eronder vandaan
    var hdr = nav.closest('[data-lt-header]');
    if (hdr) {
      hdr.classList.toggle('is-menu', state && !wide.matches);
      if (!wide.matches) { hdr.classList.toggle('is-scrolled', state || window.scrollY > 80); }
    }
    document.documentElement.classList.toggle('lt-menu-open', state && !wide.matches);
    toggle.setAttribute('aria-expanded', state ? 'true' : 'false');
    setWidth();
    if (state && focus) {
      var first = links.querySelector('a');
      if (first) setTimeout(function () { first.focus({ preventScroll: true }); }, 250);
    }
  }

  // Uitgeklapt bovenaan, ingeklapt na scrollen
  var top = null;
  function sync() {
    var t = atTop();
    if (t === top) return;
    top = t;
    nav.classList.toggle('is-top', t);
    open(t, false);
  }

  toggle.addEventListener('click', function () { open(!nav.classList.contains('is-open'), true); });
  links.addEventListener('click', function (e) { if (e.target.closest('a') && !atTop()) open(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && nav.classList.contains('is-open') && !atTop()) { open(false); toggle.focus(); }
  });
  document.addEventListener('click', function (e) {
    if (nav.classList.contains('is-open') && !atTop() && !nav.contains(e.target)) open(false);
  });

  // Eerste stand zonder animatie
  swap.style.transition = 'none';
  sync(); setWidth();
  requestAnimationFrame(function () { requestAnimationFrame(function () { swap.style.transition = ''; }); });

  var ticking = false;
  window.addEventListener('scroll', function () {
    if (!ticking) { requestAnimationFrame(function () { sync(); ticking = false; }); ticking = true; }
  }, { passive: true });
  window.addEventListener('resize', function () { top = null; sync(); setWidth(); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(setWidth);
})();



/* Ready for: de kop staat er al, de witte grid achtergrond fadet in bij scroll.
   --ready loopt van 0 naar 1 terwijl de sectie omhoog schuift.
   De kop kleurt mee van grijs naar forest; daarna de puntjes, dan regel voor regel de lijst. */
(function () {
  var root = document.querySelector('[data-lt-ready]');
  if (!root) return;
  var grey = [94, 107, 99], white = [34, 40, 25];
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var current = 0, last = -1;

  function clamp(v) { return Math.min(1, Math.max(0, v)); }
  function target() {
    var vh = window.innerHeight;
    var top = root.getBoundingClientRect().top;
    // start als de sectie op 85% van het scherm staat, vol groen op 30%
    return clamp((vh * .85 - top) / (vh * .55));
  }

  function render(p) {
    var e = p * p * (3 - 2 * p); // smoothstep
    root.style.setProperty('--ready', e.toFixed(3));
    var c = grey.map(function (g, i) { return Math.round(g + (white[i] - g) * e); });
    root.style.setProperty('--ready-color', 'rgb(' + c.join(',') + ')');
    if (e > .92) root.classList.add('is-ready');
    else if (e < .4) root.classList.remove('is-ready');

  }

  function tick() {
    var t = target();
    current = reduce ? t : current + (t - current) * .12;
    if (Math.abs(t - current) < .001) current = t;
    if (current !== last) { render(current); last = current; }
    requestAnimationFrame(tick);
  }
  current = target(); render(current);
  requestAnimationFrame(tick);
})();



/* Expertise: foto links sticky, tekst rechts scrollt.
   Zodra een tekstblok het midden van het scherm passeert, crossfadet de foto. */
(function () {
  var root = document.querySelector('[data-lt-expertise]');
  if (!root) return;
  var blocks = Array.prototype.slice.call(root.querySelectorAll('[data-exp]'));
  var images = Array.prototype.slice.call(root.querySelectorAll('[data-exp-img]'));

  function activate(key) {
    blocks.forEach(function (b) { b.classList.toggle('is-active', b.getAttribute('data-exp') === key); });
    images.forEach(function (img) { img.classList.toggle('is-active', img.getAttribute('data-exp-img') === key); });
  }

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) activate(e.target.getAttribute('data-exp'));
    });
  }, { rootMargin: '-45% 0px -45% 0px' });

  blocks.forEach(function (b) { io.observe(b); });
  activate(blocks[0].getAttribute('data-exp'));
})();



/* FAQ accordion: één vraag tegelijk open. Hoogte animeert in CSS
   (grid-template-rows 0fr naar 1fr), hier alleen de toggles en aria. */
(function () {
  var list = document.querySelector('[data-lt-faq]');
  if (!list) return;
  var items = Array.prototype.slice.call(list.querySelectorAll('.lt-faq__item'));

  function set(item, open) {
    item.classList.toggle('is-open', open);
    item.querySelector('.lt-faq__q').setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  items.forEach(function (item) {
    item.querySelector('.lt-faq__q').addEventListener('click', function () {
      var open = !item.classList.contains('is-open');
      items.forEach(function (other) { if (other !== item) set(other, false); });
      set(item, open);
    });
  });
})();



/* E-mailadres kopiëren (FAQ en footer). Zonder https is navigator.clipboard
   er niet, dan kopiëren we via een tijdelijk tekstveld. */
(function () {
  function fallback(txt) {
    var field = document.createElement('textarea');
    field.value = txt;
    field.setAttribute('readonly', '');
    field.style.cssText = 'position:fixed;top:0;left:0;opacity:0';
    document.body.appendChild(field);
    field.select();
    var ok = document.execCommand('copy');
    field.remove();
    return ok ? Promise.resolve() : Promise.reject();
  }

  document.querySelectorAll('[data-copy]').forEach(function (copy) {
    var label = copy.querySelector('[role="status"]') || copy.parentNode.querySelector('[role="status"]');
    var timer;

    function show(text) {
      if (label) label.textContent = text;
      clearTimeout(timer);
      timer = setTimeout(function () { copy.classList.remove('is-copied'); if (label) label.textContent = ''; }, 2400);
    }

    copy.addEventListener('click', function () {
      var txt = copy.getAttribute('data-copy');
      var write = navigator.clipboard ? navigator.clipboard.writeText(txt).catch(function () { return fallback(txt); }) : fallback(txt);
      write.then(function () {
        copy.classList.add('is-copied');
        show(copy.getAttribute('data-copied-text') || 'Copied');
      }, function () { show(txt); }); // kopiëren mislukt: toon het adres
    });
  });
})();



/* ==========================================================================
   Skid Build · 3D render (three.js r147, procedureel model)
   Echte 3D skid met PBR materialen (RVS, gelakt staal), studio belichting
   via RoomEnvironment en zachte schaduwen. De camera is een orthografische
   isometrische camera die exact op de SVG projectie valt, zodat plot plan,
   wireframe, glow, flow en tags uit de SVG perfect blijven passen.
   js/skid.js stuurt de exploded view: onderdelen zweven vanuit verschillende
   kanten binnen en komen samen tot één skid.
   Wereld: x = lengte (6 m), y = breedte (2.4 m), z = hoogte. three: X=x, Y=z, Z=y.
   ========================================================================== */
(function () {
  var root = document.querySelector('[data-lt-skid]');
  var host = root && root.querySelector('.lt-skid__right');
  if (!host || !window.THREE) return;

  var canvas = document.createElement('canvas');
  canvas.className = 'lt-skid__canvas';
  canvas.setAttribute('aria-hidden', 'true');
  var renderer;
  try {
    renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true, preserveDrawingBuffer: true });
  } catch (e) { return; }
  host.insertBefore(canvas, host.firstChild);

  renderer.outputEncoding = THREE.sRGBEncoding;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 0.95;
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.setClearColor(0x000000, 0);

  var scene = new THREE.Scene();
  var pmrem = new THREE.PMREMGenerator(renderer);
  // Studio omgeving: donkere ruimte met softboxen, geeft metaal echte contrasten
  function studio() {
    var env = new THREE.Scene();
    var room = new THREE.Mesh(new THREE.BoxGeometry(30, 16, 30), new THREE.MeshBasicMaterial({ color: 0x2c332f, side: THREE.BackSide }));
    room.position.y = 6; env.add(room);
    var floor = new THREE.Mesh(new THREE.PlaneGeometry(30, 30), new THREE.MeshBasicMaterial({ color: 0x2c322f }));
    floor.rotation.x = -Math.PI / 2; floor.position.y = -1.9; env.add(floor);
    // De camera kijkt van boven: verticale wanden spiegelen de vloer. Lichte stroken
    // op de vloer geven de vaten hun glanzende banen.
    [[-0.5, 2.2, 1.4], [0.05, 1.0, 0.7], [0.55, 1.7, 1.1]].forEach(function (a) {
      var m = new THREE.Mesh(new THREE.PlaneGeometry(a[2], 26), new THREE.MeshBasicMaterial({ color: new THREE.Color(0xffffff).multiplyScalar(a[1]), side: THREE.DoubleSide }));
      m.rotation.x = -Math.PI / 2; m.rotation.z = Math.PI / 4 + a[0];
      m.position.set(0, -1.85, 0); env.add(m);
    });
    function box(w, h, x, y, z, ry, rx, k, tint) {
      var c = new THREE.Color(tint || 0xffffff).multiplyScalar(k);
      var m = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshBasicMaterial({ color: c, side: THREE.DoubleSide }));
      m.position.set(x, y, z); m.rotation.set(rx || 0, ry || 0, 0); env.add(m);
    }
    box(14, 5, 0, 13.5, 0, 0, Math.PI / 2, 4.5);            // grote softbox boven
    box(3, 9, -13, 5, -3, Math.PI / 2, 0, 6);               // strip links
    box(9, 3, 4, 4, 13, 0, 0, 3.2);                         // front, richting camera
    var f1 = new THREE.Group(); env.add(f1);                // hoge softboxen rond de kijkrichting,
    [[-0.55, 3.4], [0.75, 2.2]].forEach(function (a) {      // geven de vaten een lichte flank
      var c = new THREE.Color(0xffffff).multiplyScalar(a[1]);
      var m = new THREE.Mesh(new THREE.PlaneGeometry(4, 12), new THREE.MeshBasicMaterial({ color: c, side: THREE.DoubleSide }));
      var ang = Math.PI / 4 + a[0];
      m.position.set(Math.sin(ang) * 13, 4, Math.cos(ang) * 13); m.lookAt(0, 4, 0); f1.add(m);
    });
    box(2, 8, 12, 5, 6, -Math.PI / 2, 0, 2.2, 0xffe2c4);    // warme rim rechts
    box(6, 2, -4, 2, -13, 0, 0, 1.4, 0xd6f2e2);             // groene bounce achter
    return env;
  }
  scene.environment = pmrem.fromScene(studio(), 0.02).texture;

  // ---- camera: isometrisch, 1 m = 73.485 px, valt exact op de SVG (viewBox 840 x 700)
  var PX = 60 * Math.sqrt(1.5);
  var cw = 840 / PX, ch = 700 / PX;
  var camera = new THREE.OrthographicCamera(-cw / 2, cw / 2, ch / 2, -ch / 2, 0.1, 200);
  var target = new THREE.Vector3(1.3212, 0, -0.9212);
  camera.position.copy(target).add(new THREE.Vector3(1, 1, 1).normalize().multiplyScalar(60));
  camera.lookAt(target);

  // ---- licht
  scene.add(new THREE.HemisphereLight(0xf4f6fc, 0x1d2620, 0.18));
  var sun = new THREE.DirectionalLight(0xfffaf2, 1.5);
  sun.position.set(0.5, 14, 2.6);
  sun.target.position.set(3, 0, 1.2);
  sun.castShadow = true;
  sun.shadow.mapSize.set(2048, 2048);
  sun.shadow.camera.left = -7; sun.shadow.camera.right = 7;
  sun.shadow.camera.top = 7; sun.shadow.camera.bottom = -7;
  sun.shadow.camera.near = 1; sun.shadow.camera.far = 40;
  sun.shadow.radius = 6; sun.shadow.bias = -0.0005;
  scene.add(sun, sun.target);

  var ground = new THREE.Mesh(new THREE.PlaneGeometry(40, 40), new THREE.ShadowMaterial({ opacity: 0.38 }));
  ground.rotation.x = -Math.PI / 2; ground.receiveShadow = true;
  scene.add(ground);

  // ---- materialen
  var M = {
    steel: new THREE.MeshStandardMaterial({ color: 0xdfe4e7, metalness: 1, roughness: 0.24 }),
    brushed: new THREE.MeshStandardMaterial({ color: 0xb9c0c3, metalness: 1, roughness: 0.42 }),
    dark: new THREE.MeshStandardMaterial({ color: 0x2b3830, metalness: 0.35, roughness: 0.6 }),
    frame: new THREE.MeshStandardMaterial({ color: 0x2f4639, metalness: 0.35, roughness: 0.45 }),
    cabinet: new THREE.MeshStandardMaterial({ color: 0xd9dedb, metalness: 0.1, roughness: 0.35 }),
    motor: new THREE.MeshStandardMaterial({ color: 0x45604f, metalness: 0.4, roughness: 0.42 }),
    red: new THREE.MeshStandardMaterial({ color: 0xb8433a, metalness: 0.2, roughness: 0.45 }),
    yellow: new THREE.MeshStandardMaterial({ color: 0xd9b84a, metalness: 0.3, roughness: 0.4 }),
    screen: new THREE.MeshStandardMaterial({ color: 0x0f1612, emissive: 0x6fd49a, emissiveIntensity: 0.55, roughness: 0.3 }),
    white: new THREE.MeshStandardMaterial({ color: 0xf6f7f6, roughness: 0.35 }),
    copper: new THREE.MeshStandardMaterial({ color: 0xc8794f, metalness: 1, roughness: 0.32 })
  };
  M.pipe = new THREE.MeshStandardMaterial({ color: 0xd8a07a, metalness: 1, roughness: 0.26, emissive: 0x9fffd0, emissiveIntensity: 0 });

  // grating textuur voor de vloer
  (function () {
    var c = document.createElement('canvas'); c.width = c.height = 64;
    var g = c.getContext('2d');
    g.fillStyle = '#3d5446'; g.fillRect(0, 0, 64, 64);
    g.strokeStyle = '#1b2620'; g.lineWidth = 3;
    for (var i = 0; i <= 64; i += 16) { g.beginPath(); g.moveTo(i, 0); g.lineTo(i, 64); g.stroke(); }
    g.lineWidth = 2;
    for (var j = 0; j <= 64; j += 32) { g.beginPath(); g.moveTo(0, j); g.lineTo(64, j); g.stroke(); }
    var t = new THREE.CanvasTexture(c);
    t.wrapS = t.wrapT = THREE.RepeatWrapping; t.repeat.set(36, 14); t.encoding = THREE.sRGBEncoding;
    t.anisotropy = 8;
    M.deck = new THREE.MeshStandardMaterial({ map: t, metalness: 0.45, roughness: 0.55 });
  })();

  // ---- helpers (wereld x,y,z → three)
  function V(x, y, z) { return new THREE.Vector3(x, z, y); }
  function mesh(geo, mat, parent) {
    var m = new THREE.Mesh(geo, mat); m.castShadow = true; m.receiveShadow = true;
    if (parent) parent.add(m); return m;
  }
  function box(x0, x1, y0, y1, z0, z1, mat, parent) {
    var m = mesh(new THREE.BoxGeometry(x1 - x0, z1 - z0, y1 - y0), mat, parent);
    m.position.copy(V((x0 + x1) / 2, (y0 + y1) / 2, (z0 + z1) / 2)); return m;
  }
  function cylBetween(a, b, r, mat, parent, seg) {
    var dir = new THREE.Vector3().subVectors(b, a), len = dir.length();
    var m = mesh(new THREE.CylinderGeometry(r, r, len, seg || 32), mat, parent);
    m.position.copy(a).add(b).multiplyScalar(0.5);
    m.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), dir.normalize());
    return m;
  }
  function disc(center, normal, r, t, mat, parent) {
    var a = center.clone().addScaledVector(normal, -t / 2), b = center.clone().addScaledVector(normal, t / 2);
    return cylBetween(a, b, r, mat, parent, 40);
  }
  function boltRing(center, normal, R, n, parent) {
    var q = new THREE.Quaternion().setFromUnitVectors(new THREE.Vector3(0, 1, 0), normal);
    for (var i = 0; i < n; i++) {
      var a = i / n * Math.PI * 2;
      var p = new THREE.Vector3(Math.cos(a) * R, 0, Math.sin(a) * R).applyQuaternion(q).add(center);
      disc(p.addScaledVector(normal, 0.02), normal, 0.018, 0.03, M.brushed, parent);
    }
  }
  function group() { var g = new THREE.Group(); scene.add(g); return g; }

  var L = 6, D = 2.4, BH = 0.25, pz = 0.6;
  var VA = [2.35, 1.2, 0.75, BH, BH + 2.5], VB = [3.85, 1.35, 0.55, BH, BH + 1.8];
  var PANEL = [0.2, 0.9, 1.0, 1.9, BH, BH + 1.6], PUMP = [4.7, 5.5, 0.95, 1.75, BH, BH + 0.75];
  var FRONT = new THREE.Vector3(1, 0, 1).normalize(); // richting kijker

  // ================= 1. BASE FRAME =================
  var gBase = group();
  (function () {
    function ibeamX(y) { // langsligger (I-profiel)
      box(0, L, y - 0.08, y + 0.08, BH - 0.03, BH, M.frame, gBase);
      box(0, L, y - 0.08, y + 0.08, 0, 0.03, M.frame, gBase);
      box(0, L, y - 0.02, y + 0.02, 0.03, BH - 0.03, M.frame, gBase);
    }
    function ibeamY(x) { // dwarsligger
      box(x - 0.07, x + 0.07, 0.08, D - 0.08, BH - 0.03, BH, M.frame, gBase);
      box(x - 0.07, x + 0.07, 0.08, D - 0.08, 0, 0.03, M.frame, gBase);
      box(x - 0.02, x + 0.02, 0.08, D - 0.08, 0.03, BH - 0.03, M.frame, gBase);
    }
    ibeamX(0.08); ibeamX(D - 0.08);
    [0.07, 1.5, 3, 4.5, L - 0.07].forEach(ibeamY);
    box(0.02, L - 0.02, 0.02, D - 0.02, BH - 0.005, BH + 0.012, M.deck, gBase);
    // hijsogen
    [[0.25, D], [L - 0.25, D], [0.25, 0], [L - 0.25, 0]].forEach(function (p) {
      var t = mesh(new THREE.TorusGeometry(0.07, 0.018, 12, 24), M.yellow, gBase);
      t.position.copy(V(p[0], p[1], BH + 0.07));
    });
    // voetplaten
    [[0.1, 0.1], [L - 0.1, 0.1], [0.1, D - 0.1], [L - 0.1, D - 0.1]].forEach(function (p) {
      box(p[0] - 0.14, p[0] + 0.14, p[1] - 0.14, p[1] + 0.14, -0.02, 0.0, M.dark, gBase);
    });
  })();

  // ================= 2. ELEKTRAKAST =================
  var gPanel = group();
  (function () {
    var x0 = PANEL[0], x1 = PANEL[1], y0 = PANEL[2], y1 = PANEL[3], z0 = PANEL[4], z1 = PANEL[5];
    box(x0 + 0.03, x1 - 0.03, y0 + 0.03, y1 - 0.03, z0, z0 + 0.1, M.dark, gPanel);           // plint
    box(x0, x1, y0, y1, z0 + 0.1, z1, M.cabinet, gPanel);                                   // kast
    box(x0 - 0.04, x1 + 0.04, y0 - 0.04, y1 + 0.04, z1, z1 + 0.05, M.cabinet, gPanel);       // dak
    box(x0 + 0.06, x1 - 0.06, y1, y1 + 0.012, z0 + 0.18, z1 - 0.06, M.cabinet, gPanel);       // deur
    box(x0 + 0.16, x0 + 0.46, y1 + 0.012, y1 + 0.02, z1 - 0.48, z1 - 0.28, M.screen, gPanel); // display
    [0.56, 0.62, 0.68].forEach(function (x, i) {
      var l = mesh(new THREE.SphereGeometry(0.022, 16, 12), new THREE.MeshStandardMaterial({ color: 0x111111, emissive: [0x57d68d, 0xe7c14a, 0xd9dfdb][i], emissiveIntensity: 1.2 }), gPanel);
      l.position.copy(V(x0 + x, y1 + 0.02, z1 - 0.38));
    });
    box(x1 - 0.17, x1 - 0.13, y1 + 0.012, y1 + 0.05, z1 - 0.95, z1 - 0.6, M.dark, gPanel);   // greep
    for (var k = 0; k < 6; k++) box(x0 + 0.2, x0 + 0.5, y1 + 0.012, y1 + 0.022, z0 + 0.28 + k * 0.05, z0 + 0.3 + k * 0.05, M.brushed, gPanel);
    // kabelgoot met koperen kabels naar vat A
    box(x1, VA[0] - VA[2] + 0.02, 1.42, 1.58, z1 - 0.2, z1 - 0.14, M.brushed, gPanel);
    cylBetween(V(x1, 1.47, z1 - 0.12), V(VA[0] - VA[2] + 0.02, 1.47, z1 - 0.12), 0.015, M.copper, gPanel, 12);
    cylBetween(V(x1, 1.53, z1 - 0.12), V(VA[0] - VA[2] + 0.02, 1.53, z1 - 0.12), 0.015, M.copper, gPanel, 12);
  })();

  // ================= 3 + 4. VATEN =================
  function vessel(v, plate) {
    var g = group(), cx = v[0], cy = v[1], r = v[2], z0 = v[3], z1 = v[4], sk = 0.18;
    var skirt = mesh(new THREE.CylinderGeometry(r * 0.97, r * 0.97, sk, 48), M.dark, g); skirt.position.copy(V(cx, cy, z0 + sk / 2));
    var body = mesh(new THREE.CylinderGeometry(r, r, z1 - z0 - sk, 64), M.steel, g); body.position.copy(V(cx, cy, (z0 + sk + z1) / 2));
    var dome = mesh(new THREE.SphereGeometry(r, 64, 24, 0, Math.PI * 2, 0, Math.PI / 2), M.steel, g);
    dome.scale.y = 0.42; dome.position.copy(V(cx, cy, z1));
    // lasnaden
    var n = z1 - z0 > 2 ? 3 : 2;
    for (var k = 1; k <= n; k++) {
      var w = mesh(new THREE.TorusGeometry(r + 0.003, 0.008, 8, 64), M.brushed, g);
      w.rotation.x = Math.PI / 2; w.position.copy(V(cx, cy, z0 + sk + (z1 - z0 - sk) * k / (n + 1)));
    }
    var rim = mesh(new THREE.TorusGeometry(r + 0.004, 0.014, 8, 64), M.brushed, g);
    rim.rotation.x = Math.PI / 2; rim.position.copy(V(cx, cy, z1));
    // mondstuk bovenop
    var top = V(cx, cy, z1 + r * 0.42);
    cylBetween(top.clone().add(new THREE.Vector3(0, -0.05, 0)), top.clone().add(new THREE.Vector3(0, 0.12, 0)), 0.07, M.steel, g);
    disc(top.clone().add(new THREE.Vector3(0, 0.12, 0)), new THREE.Vector3(0, 1, 0), 0.12, 0.03, M.brushed, g);
    // mangat richting kijker
    var mz = z0 + sk + (z1 - z0 - sk) * 0.32;
    var mc = V(cx, cy, mz).addScaledVector(FRONT, r + 0.05);
    cylBetween(V(cx, cy, mz).addScaledVector(FRONT, r - 0.05), mc, r * 0.26, M.steel, g, 40);
    disc(mc, FRONT, r * 0.34, 0.04, M.brushed, g);
    boltRing(mc, FRONT, r * 0.29, 12, g);
    if (plate) {
      var p = mesh(new THREE.BoxGeometry(0.34, 0.2, 0.01), M.brushed, g);
      var side = new THREE.Vector3(-1, 0, 1).normalize();
      p.position.copy(V(cx, cy, z0 + sk + (z1 - z0 - sk) * 0.62)).addScaledVector(FRONT.clone().add(side.multiplyScalar(-0.6)).normalize(), r + 0.006);
      p.lookAt(p.position.clone().add(FRONT.clone().add(new THREE.Vector3(1, 0, -1).normalize().multiplyScalar(0.6)).normalize()));
    }
    return g;
  }
  var gVA = vessel(VA, true), gVB = vessel(VB, false);

  // ================= 5. POMP =================
  var gPump = group();
  (function () {
    var x0 = PUMP[0], x1 = PUMP[1], y0 = PUMP[2], y1 = PUMP[3], z0 = PUMP[4];
    var cy = (y0 + y1) / 2, mr = 0.27, mz = z0 + 0.08 + mr + 0.03;
    box(x0 - 0.05, x1 + 0.05, y0 + 0.05, y1 - 0.05, z0, z0 + 0.08, M.frame, gPump);
    var X = new THREE.Vector3(1, 0, 0);
    cylBetween(V(x0 + 0.02, cy, mz), V(x0 + 0.48, cy, mz), mr, M.motor, gPump, 48);
    for (var k = 0; k < 9; k++) {
      var f = mesh(new THREE.TorusGeometry(mr, 0.012, 6, 48), M.motor, gPump);
      f.rotation.y = Math.PI / 2; f.position.copy(V(x0 + 0.06 + k * 0.045, cy, mz));
    }
    disc(V(x0 + 0.01, cy, mz), X, mr * 0.92, 0.04, M.dark, gPump);                 // ventilatorkap
    box(x0 + 0.15, x0 + 0.33, cy - 0.1, cy + 0.1, mz + mr - 0.02, mz + mr + 0.1, M.motor, gPump); // klemmenkast
    box(x0 + 0.06, x0 + 0.42, cy - 0.18, cy + 0.18, z0 + 0.08, mz - mr + 0.05, M.motor, gPump);  // voet
    cylBetween(V(x0 + 0.48, cy, mz), V(x0 + 0.6, cy, mz), 0.11, M.brushed, gPump, 32);           // koppeling
    cylBetween(V(x0 + 0.6, cy, mz), V(x1 - 0.06, cy, mz), 0.3, M.steel, gPump, 48);              // pomphuis
    disc(V(x1 - 0.06, cy, mz), X, 0.32, 0.03, M.brushed, gPump);
    boltRing(V(x1 - 0.04, cy, mz), X, 0.27, 10, gPump);
    cylBetween(V(x1 - 0.2, cy, mz + 0.2), V(x1 - 0.2, cy, mz + 0.42), 0.07, M.steel, gPump);     // persstomp
    disc(V(x1 - 0.2, cy, mz + 0.42), new THREE.Vector3(0, 1, 0), 0.11, 0.03, M.brushed, gPump);
  })();

  // ================= 6. LEIDINGWERK =================
  var gPipes = group();
  var pipeR = 0.055;
  var pipes = [
    [[VA[0], VA[1], VA[4] + 0.42], [VA[0], VA[1], VA[4] + 0.62], [VA[0] + 0.9, VA[1], VA[4] + 0.62], [VB[0], VB[1], VA[4] + 0.62], [VB[0], VB[1], VB[4] + 0.3]],
    [[VB[0] + VB[2], VB[1], pz], [PUMP[0], VB[1], pz]],
    [[PUMP[1], 1.35, pz], [L + 0.35, 1.35, pz]]
  ];
  pipes.forEach(function (pl) {
    for (var i = 0; i < pl.length - 1; i++) {
      var a = V.apply(null, pl[i]), b = V.apply(null, pl[i + 1]);
      cylBetween(a, b, pipeR, M.pipe, gPipes, 24);
    }
    for (var j = 1; j < pl.length - 1; j++) {
      var s = mesh(new THREE.SphereGeometry(pipeR, 24, 16), M.pipe, gPipes); s.position.copy(V.apply(null, pl[j]));
    }
    // flenzen aan de uiteinden
    [0, pl.length - 1].forEach(function (e) {
      var a = V.apply(null, pl[e]), b = V.apply(null, pl[e === 0 ? 1 : e - 1]);
      var nrm = new THREE.Vector3().subVectors(b, a).normalize();
      disc(a.clone().addScaledVector(nrm, 0.03), nrm, 0.095, 0.03, M.brushed, gPipes);
    });
  });
  // afsluiter met rood handwiel op leiding 2
  (function () {
    var vx = (pipes[1][0][0] + pipes[1][1][0]) / 2, c = V(vx, VB[1], pz);
    box(vx - 0.09, vx + 0.09, VB[1] - 0.08, VB[1] + 0.08, pz - 0.08, pz + 0.08, M.steel, gPipes);
    cylBetween(c, c.clone().add(new THREE.Vector3(0, 0.28, 0)), 0.014, M.brushed, gPipes, 12);
    var w = mesh(new THREE.TorusGeometry(0.11, 0.016, 10, 32), M.red, gPipes);
    w.rotation.x = Math.PI / 2; w.position.copy(c).add(new THREE.Vector3(0, 0.28, 0));
  })();
  // manometer op leiding 1
  (function () {
    var g = pipes[0], x = (g[2][0] + g[3][0]) / 2, y = (g[2][1] + g[3][1]) / 2, c = V(x, y, VA[4] + 0.62);
    cylBetween(c, c.clone().add(new THREE.Vector3(0, 0.16, 0)), 0.012, M.brushed, gPipes, 10);
    var face = c.clone().add(new THREE.Vector3(0, 0.24, 0));
    disc(face, FRONT, 0.08, 0.04, M.brushed, gPipes);
    disc(face.clone().addScaledVector(FRONT, 0.021), FRONT, 0.068, 0.004, M.white, gPipes);
  })();
  // terugslagklep op leiding 3
  cylBetween(V((PUMP[1] + L + 0.35) / 2 - 0.1, 1.35, pz), V((PUMP[1] + L + 0.35) / 2 + 0.1, 1.35, pz), 0.09, M.steel, gPipes, 32);

  // ================= FLENS (aansluiting op site) =================
  var gFlange = group();
  (function () {
    var c = V(L + 0.35, 1.35, pz), X = new THREE.Vector3(1, 0, 0);
    disc(c, X, 0.32, 0.06, M.steel, gFlange);
    disc(c.clone().add(new THREE.Vector3(0.035, 0, 0)), X, 0.13, 0.01, M.dark, gFlange);
    boltRing(c.clone().add(new THREE.Vector3(0.01, 0, 0)), X, 0.24, 8, gFlange);
    gFlange.userData.center = c;
  })();
  // flens schaalt om zijn eigen middelpunt
  var flangePivot = new THREE.Group(); scene.add(flangePivot);
  flangePivot.position.copy(gFlange.userData.center);
  gFlange.position.sub(gFlange.userData.center); scene.remove(gFlange); flangePivot.add(gFlange);

  // ================= Exploded view =================
  // Elk onderdeel komt vanuit een eigen richting binnen (meters) met een lichte draai.
  var parts = [
    { g: gBase, off: V(0, 0, -1.6), rot: 0 },
    { g: gPanel, off: V(-3.2, 0.4, 0.8), rot: -0.35 },
    { g: gVA, off: V(-0.4, -0.6, 4.2), rot: 0.5 },
    { g: gVB, off: V(0.6, 1.4, 3.4), rot: -0.5 },
    { g: gPump, off: V(3.4, 0.6, 0.6), rot: 0.4 },
    { g: gPipes, off: V(0.8, -0.8, 2.6), rot: 0 }
  ];
  parts.forEach(function (p) {
    // draaien om het eigen midden
    var b = new THREE.Box3().setFromObject(p.g), c = b.getCenter(new THREE.Vector3());
    var pivot = new THREE.Group(); scene.add(pivot); pivot.position.copy(c);
    p.g.position.sub(c); scene.remove(p.g); pivot.add(p.g);
    p.pivot = pivot; p.home = c.clone();
  });

  var dirty = true;
  function render() { dirty = true; }
  function setPart(i, e) {
    var p = parts[i], k = 1 - e;
    p.pivot.visible = e > 0.002;
    p.pivot.position.copy(p.home).addScaledVector(p.off, k);
    p.pivot.rotation.y = p.rot * k;
    render();
  }
  function setFlange(o, s) { flangePivot.visible = o > 0.01; flangePivot.scale.setScalar(s); render(); }
  function setGlow(v) { M.pipe.emissiveIntensity = v * 0.55; render(); }

  // begin: alles weg
  parts.forEach(function (p, i) { setPart(i, 0); });
  setFlange(0, 0.8);

  function size() {
    var r = canvas.getBoundingClientRect();
    var pr = Math.min(3, Math.max(1, (r.width / 840) * (window.devicePixelRatio || 1)));
    renderer.setPixelRatio(pr);
    renderer.setSize(840, 700, false);
    render();
  }
  window.addEventListener('resize', size);
  size();

  (function loop() {
    if (dirty) { dirty = false; renderer.render(scene, camera); }
    requestAnimationFrame(loop);
  })();

  root.classList.add('has-3d');
  window.LTSkid3D = { ok: true, count: parts.length, setPart: setPart, setFlange: setFlange, setGlow: setGlow, resize: size };
})();



/* ==========================================================================
   How it works · Interactive Skid Build (Figma 316:192, notes 316:1624)
   Eén master timeline (0 tot 4 = stap 1 tot 5), scrub 0.6, snap per stap.
   Stap 1  plot plan tekent zich in, parameters komen omhoog (bij binnenkomst)
   Stap 2  plot naar 30%, wireframe tekent zich, NL team tags
   Stap 3  onderdelen vullen zich en klikken erin (back.out), in bouwvolgorde
   Stap 4  leidingen lichten op in stroomvolgorde, flow pijltjes, chips tikken aan
   Stap 5  flens gloeit en klikt vast (elastic), site lijn tekent, Ready tag
   Achtergrond: Limetree blad groeit zacht in, drijft heel licht mee met de scroll
   en kleurt geleidelijk op van 10% naar 100% vanaf Procurement & build.
   Markt toggle: Compliance & safety staat bij Oil & Gas in stap 4 (verificatie)
   en bij New technologies in stap 1 (design input, chips open tot de FAT).
   ========================================================================== */
(function () {
  var root = document.querySelector('[data-lt-skid]');
  if (!root) return;

  var $ = function (s) { return root.querySelector(s); };
  var $$ = function (s) { return [].slice.call(root.querySelectorAll(s)); };

  var board = $('[data-skid-board]');
  var steps = $$('[data-skid-step]');
  var count = $('[data-skid-count]');
  var comp = $('[data-skid-comp]');
  var svgTitle = $('[data-skid-svgtitle]');
  var titles = [
    'Skid being built: plot plan with dimensions',
    'Skid being built: wireframe with vessels, pump and piping',
    'Skid being built: components integrated in one frame',
    'Skid during the factory test: piping tested for flow and pressure',
    'Skid ready for operation, connected on site'
  ];
  var market = 'og', progress = 0, active = -1, st = null;

  // Compliance blok en actieve stap volgen de voortgang (0 tot 4)
  function state(p) {
    progress = p;
    var a = Math.round(p);
    if (a !== active) {
      active = a;
      steps.forEach(function (s, i) {
        s.classList.toggle('is-active', i === a);
        s.classList.toggle('is-past', i < a);
      });
      if (count) count.textContent = '0' + (a + 1);
      if (svgTitle) svgTitle.textContent = titles[a];
    }
    var shown = market === 'nt' ? true : p >= 2.55;
    comp.classList.toggle('is-shown', shown);
    comp.classList.toggle('is-verified', p >= 2.7);
  }

  // Markt toggle
  $$('[data-market-btn]').forEach(function (b) {
    b.addEventListener('click', function () {
      market = b.getAttribute('data-market-btn');
      root.setAttribute('data-market', market);
      $$('[data-market-btn]').forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
      state(progress);
    });
  });

  if (!window.gsap) { state(0); return; }
  if (window.ScrollTrigger) gsap.registerPlugin(ScrollTrigger);

  function draw(els) { gsap.set(els, { strokeDasharray: 1, strokeDashoffset: 1 }); }

  function build() {
    var plot = $('[data-skid-plot]');
    var bb = $$('.lt-skid__bb, .lt-skid__dim');
    var wire = $('[data-skid-wire]');
    var wirePaths = $$('[data-skid-wire] path, [data-skid-wire] ellipse');
    var parts = $$('[data-skid-part]');
    var glow = $$('[data-skid-glow]');
    var flow = $('[data-skid-flow]');
    var flange = $('[data-skid-flange]');
    var flangeGlow = $('[data-skid-flange-glow]');
    var siteClip = $('[data-skid-siteclip]');
    var params = $$('[data-skid-params] span');
    var leafIn = $('[data-skid-leaf-in]');
    var leaf = $('[data-skid-leaf]');
    var leafPath = $('[data-skid-leaf-path]');
    var stem = '1970 957'; // steeltje van het blad, in board coördinaten
    var tag = function (k) { return $$('[data-skid-tag="' + k + '"]'); };
    // 3D render (js/skid3d.js): proxies die de timeline tweent
    var R3 = window.LTSkid3D;
    var p3 = R3 ? parts.map(function () { return { e: 0 }; }) : [];
    var f3 = { o: 0, s: .8 }, g3 = { v: 0 };
    function up3() {
      if (!R3) return;
      p3.forEach(function (p, i) { R3.setPart(i, p.e); });
      R3.setFlange(f3.o, f3.s); R3.setGlow(g3.v);
    }

    // Beginstand
    draw(wirePaths);
    gsap.set(parts, { autoAlpha: 0, y: -24 });
    gsap.set(flange, { autoAlpha: 0, scale: .8, transformOrigin: '50% 50%' });
    gsap.set(flow, { autoAlpha: 0 });
    gsap.set(glow, { opacity: 0 });

    // Stap 1 speelt af zodra de sectie in beeld komt (niet gescrubd)
    draw(bb);
    gsap.set(leafIn, { svgOrigin: stem, scale: .92, rotation: -4, opacity: 0 });
    var intro = gsap.timeline({ paused: true })
      .to(leafIn, { scale: 1, rotation: 0, opacity: 1, duration: 2.4, ease: 'sine.out' }, 0)
      .to(bb, { strokeDashoffset: 0, duration: 1.1, stagger: .04, ease: 'power2.inOut' })
      .from('.lt-skid__fp, .lt-skid__foot, .lt-skid__dimtxt', { opacity: 0, duration: .6 }, .3)
      .from(params, { opacity: 0, y: 12, duration: .5, stagger: .08, ease: 'power3.out' }, .5);

    var tl = gsap.timeline({ defaults: { ease: 'power2.inOut' }, paused: true });

    // Blad blijft op de achtergrond: één doorlopende, rustige beweging over de hele scroll.
    // Kleur bouwt geleidelijk op van 10% naar 100% (vol vanaf Procurement & build).
    gsap.set(leaf, { svgOrigin: stem, x: 0, y: 0, rotation: -1.5 });
    tl.to(leaf, { x: 6, y: -40, rotation: 1.5, duration: 4, ease: 'none' }, 0)
      .to(leafPath, { attr: { 'fill-opacity': 1 }, duration: 2, ease: 'sine.inOut' }, 0);

    // 1 → 2 Engineering
    tl.to(plot, { opacity: .3, duration: .5 }, 0)
      .fromTo(params, { opacity: 1, y: 0 }, { opacity: 0, y: -10, duration: .3, stagger: .03, immediateRender: false }, 0)
      .to(wirePaths, { strokeDashoffset: 0, duration: .7, stagger: .012 }, .15)
      .fromTo(tag('2'), { autoAlpha: 0, x: -16 }, { autoAlpha: 1, x: 0, duration: .4, stagger: .1, ease: 'power3.out' }, .45)
      .fromTo(tag('2c'), { autoAlpha: 0 }, { autoAlpha: 1, duration: .4 }, .55);

    // 2 → 3 Procurement & build
    tl.to(tag('2').concat(tag('2c')), { autoAlpha: 0, x: -10, duration: .25 }, 1)
      .to(plot, { opacity: 0, duration: .4 }, 1)
      .to(parts, { autoAlpha: 1, y: 0, duration: .45, stagger: .09, ease: 'back.out(1.6)' }, 1.05)
      .to(flange, { autoAlpha: 1, duration: .3 }, 1.6)
      // Exploded view: elk onderdeel schuift vanuit een eigen kant binnen
      .to(p3, { e: 1, duration: .5, stagger: .07, ease: 'power3.out', onUpdate: up3 }, 1.02)
      .to(f3, { o: 1, duration: .3, onUpdate: up3 }, 1.6)
      .to(wire, { opacity: 0, duration: .35 }, 1.5)
      .fromTo(tag('3'), { autoAlpha: 0, x: -16 }, { autoAlpha: 1, x: 0, duration: .4, stagger: .1, ease: 'power3.out' }, 1.45);

    // 3 → 4 Factory testing
    tl.to(tag('3'), { autoAlpha: 0, x: -10, duration: .25 }, 2)
      .to(glow, { opacity: 1, duration: .3, stagger: .15, ease: 'power1.out' }, 2.15)
      .to(g3, { v: 1, duration: .45, onUpdate: up3 }, 2.15)
      .to(flow, { autoAlpha: 1, duration: .3 }, 2.4)
      .fromTo(tag('4'), { autoAlpha: 0, x: -16 }, { autoAlpha: 1, x: 0, duration: .4, ease: 'power3.out' }, 2.45);

    // 4 → 5 Handover & support
    tl.to(tag('4'), { autoAlpha: 0, x: -10, duration: .25 }, 3)
      .to(flow, { autoAlpha: .35, duration: .3 }, 3)
      .to(flange, { scale: 1, duration: .7, ease: 'elastic.out(1, .5)' }, 3.15)
      .to(f3, { s: 1, duration: .7, ease: 'elastic.out(1, .5)', onUpdate: up3 }, 3.15)
      .to(g3, { v: .4, duration: .3, onUpdate: up3 }, 3)
      .to(flangeGlow, { opacity: 1, duration: .3 }, 3.15)
      .to(siteClip, { attr: { width: 160 }, duration: .5, ease: 'power2.out' }, 3.35)
      .fromTo(tag('5'), { autoAlpha: 0, y: 10 }, { autoAlpha: 1, y: 0, duration: .4, ease: 'power3.out' }, 3.5);

    tl.to({}, { duration: .01 }, 3.99); // timeline loopt van 0 tot 4
    up3();
    return { tl: tl, intro: intro };
  }

  var mm = gsap.matchMedia();

  mm.add('(min-width: 861px)', function () {
    function fit() {
      // 100px ruimte voor de witte header: de tabs bovenin komen er niet meer onder te vallen
      var s = Math.min(window.innerWidth / 1512, (window.innerHeight - 100) / 900);
      board.style.setProperty('--skid-scale', s.toFixed(4));
    }
    fit();
    window.addEventListener('resize', fit);

    var b = build();
    function rerender() { var cur = b.tl.progress(); b.tl.progress(0).progress(cur); }
    b.intro.eventCallback('onComplete', rerender);
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    ScrollTrigger.create({
      trigger: root, start: 'top 60%', once: true,
      onEnter: function () {
        // Kom je direct midden in de sectie binnen (bv. via een link), sla de intro over
        // en laat de master timeline de stand bepalen, anders komen de parameters terug.
        requestAnimationFrame(function () {
          var deep = st && st.progress > .05;
          if (reduce || deep) { b.intro.progress(1); rerender(); } else b.intro.play();
        });
      }
    });

    st = ScrollTrigger.create({
      trigger: root,
      start: 'top top',
      end: 'bottom bottom',
      animation: b.tl,
      scrub: reduce ? true : .6,
      snap: { snapTo: .25, inertia: false, duration: { min: .25, max: .7 }, delay: .08, ease: 'power2.inOut' },
      onUpdate: function (self) { state(self.progress * 4); }
    });
    state(0);

    return function () { window.removeEventListener('resize', fit); st = null; };
  });

  mm.add('(max-width: 860px)', function () {
    // Mobiel: eindstand laten zien, chips en toggle werken gewoon
    var b = build();
    b.intro.progress(1);
    b.tl.progress(1);
    state(3);
  });

  // Klik op een stap scrolt naar die stap
  $$('[data-skid-goto]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var i = +btn.getAttribute('data-skid-goto');
      if (!st) { state(i); return; }
      window.scrollTo({ top: st.start + (st.end - st.start) * i / 4, behavior: 'smooth' });
    });
  });

  window.addEventListener('load', function () { if (window.ScrollTrigger) ScrollTrigger.refresh(); });
})();



/* Ready for every stage, mobiel: zet de juiste foto boven elk blok (kloon van de desktop foto) */
(function () {
  document.querySelectorAll('[data-lt-expertise] [data-exp]').forEach(function (block) {
    var src = document.querySelector('[data-exp-img="' + block.getAttribute('data-exp') + '"]');
    if (!src) return;
    var img = src.cloneNode();
    img.removeAttribute('data-exp-img');
    img.className = 'lt-exp__mimg';
    block.insertBefore(img, block.firstChild);
  });
})();


/* Menu links: scrol soepel naar de sectie. De secties zijn sticky (stapelen),
   dus de positie wordt gemeten met een onzichtbare marker vóór elke sectie,
   die zelf niet sticky is en dus altijd op de "echte" plek staat. */
(function () {
  function marker(target) {
    var host = target.closest('.lt-stack') || target;
    var m = host.previousElementSibling;
    if (!m || !m.hasAttribute('data-anchor-marker')) {
      m = document.createElement('span');
      m.setAttribute('data-anchor-marker', '');
      m.setAttribute('aria-hidden', 'true');
      m.style.cssText = 'display:block;height:0;';
      host.parentNode.insertBefore(m, host);
    }
    return m;
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href^="#"]');
    if (!a) return;
    var id = a.getAttribute('href').slice(1);
    if (!id) { e.preventDefault(); return; }
    var target = document.getElementById(id);
    if (!target) return;
    e.preventDefault();
    var top = id === 'top' ? 0 : marker(target).getBoundingClientRect().top + window.scrollY;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: top, behavior: reduce ? 'auto' : 'smooth' });
    history.replaceState(null, '', '#' + id);
  });
})();


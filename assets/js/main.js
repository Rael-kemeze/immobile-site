/* IMMOBILE — main.js (ES6+, vanilla + GSAP) */
(() => {
  'use strict';
  // Raccourcis : $ = un élément, $$ = tous les éléments (en tableau)
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  // Vrai si le visiteur a demandé moins d'animations (accessibilité)
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  // Limite la fréquence d'appel d'une fonction (utile pour l'événement scroll)
  const debounce = (fn, ms = 100) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };

  /** Navbar : fond au scroll, menu mobile, lien actif, scroll fluide */
  function initNavbar() {
    // Éléments de la barre de navigation
    const nav = $('#navbar'), burger = $('#burger'), menu = $('#mobileMenu');
    const onScroll = debounce(() => nav.classList.toggle('scrolled', scrollY > 10), 10);
    addEventListener('scroll', onScroll, { passive: true }); onScroll();
    burger.addEventListener('click', () => {
      const open = burger.classList.toggle('open');
      menu.classList.toggle('open', open); burger.setAttribute('aria-expanded', open);
    });
    // Défilement fluide vers les ancres, et fermeture du menu mobile
    $$('a[href^="#"]').forEach(a => a.addEventListener('click', e => {
      const t = $(a.getAttribute('href')); if (!t) return;
      e.preventDefault(); t.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth' });
      burger.classList.remove('open'); menu.classList.remove('open');
    }));
    // Met en surbrillance le lien du menu correspondant à la section visible
    const links = $$('[data-nav]'), ids = [...new Set(links.map(l => l.hash))];
    const io = new IntersectionObserver(es => es.forEach(e => {
      if (e.isIntersecting) links.forEach(l => l.classList.toggle('active', l.hash === '#' + e.target.id));
    }), { rootMargin: '-45% 0px -50% 0px' });
    ids.forEach(id => { const s = $(id); s && io.observe(s); });
  }

  /** Animations : hero (GSAP), cartes (IntersectionObserver), étapes (ScrollTrigger) */
  function initScrollAnimations() {
    if (reduced) { $$('.reveal').forEach(e => e.classList.add('in')); return; }
    gsap.registerPlugin(ScrollTrigger);
    // Entrée en fondu du bloc d'accueil (GSAP)
    gsap.from('[data-hero]', { opacity: 0, y: 30, duration: .9, stagger: .2, ease: 'power3.out' });
    // Fait apparaître chaque carte quand elle entre dans l'écran (avec léger décalage)
    const io = new IntersectionObserver(es => es.forEach(e => {
      if (e.isIntersecting) { e.target.style.transitionDelay = (($$('.reveal').indexOf(e.target) % 3) * 80) + 'ms'; e.target.classList.add('in'); io.unobserve(e.target); }
    }), { threshold: .15 });
    $$('.reveal').forEach(e => io.observe(e));
    // Ligne de liaison + étapes animées au défilement (ScrollTrigger)
    const tl = gsap.timeline({ scrollTrigger: { trigger: '#steps', start: 'top 75%' } });
    tl.to('.steps-line i', { width: '100%', duration: 1.2, ease: 'none' })
      .from('.step', { opacity: 0, y: 30, stagger: .3, duration: .6 }, 0);
  }

  /** Bande de villes infinie */
  function initMarquee() {
    const track = $('#marquee'); if (!track) return;
    // On duplique les villes pour que la boucle paraisse sans fin
    track.innerHTML += track.innerHTML + track.innerHTML + track.innerHTML;
    if (reduced) return;
    // Déplacement continu vers la gauche, recommencé en boucle
    const half = track.scrollWidth / 2; let x = 0;
    (function tick() { x = (x - .6) % (half / 2); track.style.transform = `translateX(${x}px)`; requestAnimationFrame(tick); })();
  }

  /** Carousel Swiper */
  function initSwiper() {
    // Carrousel : boucle, lecture auto, pagination, 1/2/3 diapositives selon l'écran
    new Swiper('#showcase', {
      loop: true, spaceBetween: 16, autoplay: { delay: 3500, disableOnInteraction: false },
      pagination: { el: '.swiper-pagination', clickable: true },
      slidesPerView: 1, breakpoints: { 700: { slidesPerView: 2 }, 1100: { slidesPerView: 3 } }
    });
  }

  /** Effet tilt du téléphone */
  function initTiltEffect() {
    const p = $('#phone'); if (!p || reduced || !matchMedia('(hover:hover)').matches) return;
    // Le téléphone s'incline selon la position de la souris
    addEventListener('mousemove', e => {
      const x = (e.clientX / innerWidth - .5) * 14, y = (e.clientY / innerHeight - .5) * -14;
      p.style.transform = `perspective(900px) rotateY(${x}deg) rotateX(${y}deg)`;
    }, { passive: true });
  }

  /** FAQ accordéon (transition de hauteur) */
  function initFAQ() {
    $$('.faq').forEach(item => {
      const btn = $('button', item), body = $('.faq-body', item);
      btn.addEventListener('click', () => {
        const open = btn.getAttribute('aria-expanded') === 'true';
        // On referme les autres questions, puis on ouvre celle-ci (hauteur animée)
        $$('.faq').forEach(o => { $('button', o).setAttribute('aria-expanded', 'false'); $('.faq-body', o).style.height = 0; });
        if (!open) { btn.setAttribute('aria-expanded', 'true'); body.style.height = body.scrollHeight + 'px'; }
      });
    });
  }

  /** Étoiles des avis */
  function initStars() {
    $$('.stars').forEach(s => { const n = +s.dataset.rating; s.textContent = '★'.repeat(n) + '☆'.repeat(5 - n); });
  }

  /** Tarifs : mode lancement gratuit + modal de paiement */
  function initPricing() {
    // Formate un prix : 15000 => « 15 000 F »
    const fmt = n => n.toLocaleString('fr-FR').replace(/\u202f|\u00a0/g, ' ') + ' F';
    // Mode lancement gratuit : barre les prix payants
    $('#freeMode').addEventListener('change', e => $$('.price').forEach(p => {
      const v = +p.dataset.price; if (!v) return;
      p.classList.toggle('struck', e.target.checked);
      p.nextElementSibling; p.title = e.target.checked ? 'Gratuit pendant le lancement' : '';
    }));
    // Fenêtre de paiement : remplie selon le plan choisi, fermée par × , clic extérieur ou Échap
    const modal = $('#payModal');
    $$('.choose').forEach(b => b.addEventListener('click', () => {
      const free = $('#freeMode').checked || +b.dataset.price === 0;
      $('#payPlan').textContent = b.dataset.plan;
      $('#payAmount').textContent = free ? '0 F (lancement gratuit)' : fmt(+b.dataset.price);
      $('#payWa').href = `https://wa.me/237670123456?text=${encodeURIComponent('Bonjour, je choisis le plan ' + b.dataset.plan)}`;
      modal.hidden = false; $('.modal-close', modal).focus();
    }));
    modal.addEventListener('click', e => { if (e.target === modal || e.target.dataset.close !== undefined) modal.hidden = true; });
    addEventListener('keydown', e => { if (e.key === 'Escape') modal.hidden = true; });
  }

  /** Téléchargement APK + suivi */
  function initDownloadTracking() {
    $$('[data-href]').forEach(b => b.addEventListener('click', () => {
      // Suivi du téléchargement (Google Tag Manager si présent)
      window.dataLayer?.push({ event: 'apk_download', source: b.id });
      // Lien temporaire pour lancer le téléchargement de l'APK
      const a = Object.assign(document.createElement('a'), { href: b.dataset.href, download: 'IMMOBILE.apk' });
      document.body.appendChild(a); a.click(); a.remove();
    }));
  }

  /** Démo web : ouvre l'application dans un cadre de téléphone (écran >= 768px), sinon dans un nouvel onglet */
  function initDemo() {
    const modal = $('#demoModal'); if (!modal) return;
    const frame = $('#demoFrame', modal);
    const open = src => {
      if (!frame.getAttribute('src')) frame.src = frame.dataset.src;   // chargement au premier clic seulement
      modal.hidden = false; document.body.style.overflow = 'hidden'; $('.demo-close', modal).focus();
      window.dataLayer?.push({ event: 'demo_open', source: src });
    };
    const close = () => { modal.hidden = true; document.body.style.overflow = ''; };
    frame.addEventListener('load', () => frame.classList.add('ready'));
    $$('[data-demo]').forEach(el => el.addEventListener('click', e => {
      if (matchMedia('(max-width: 767px)').matches) return;            // mobile : le lien s'ouvre en plein écran
      e.preventDefault(); open(el.id || 'menu');
    }));
    modal.addEventListener('click', e => { if (e.target === modal || e.target.dataset.close !== undefined) close(); });
    addEventListener('keydown', e => { if (e.key === 'Escape' && !modal.hidden) close(); });
  }

  /** Confettis sur le CTA final */
  function initConfetti() {
    $('#finalCta')?.addEventListener('click', () => !reduced && confetti({ particleCount: 140, spread: 80, origin: { y: .7 }, colors: ['#F59E0B', '#ffffff', '#0F6B3F'] }));
  }

  /** Envoi AJAX des formulaires */
  function bindForm(form, msgEl, url) {
    if (!form) return;
    form.addEventListener('submit', async e => {
      e.preventDefault();
      if (!form.checkValidity()) { msgEl.textContent = 'Vérifiez les champs du formulaire.'; return; }
      // Envoi au serveur PHP et affichage de la réponse
      msgEl.textContent = 'Envoi…';
      try {
        const r = await fetch(url, { method: 'POST', body: new FormData(form) });
        const d = await r.json(); msgEl.textContent = d.message; if (d.ok) form.reset();
      } catch { msgEl.textContent = 'Erreur réseau. Réessayez.'; }
    });
  }
  // Branche le formulaire de contact et la newsletter
  const initContactForm = () => { bindForm($('#contactForm'), $('#contactMsg'), 'api/contact.php'); bindForm($('#newsletterForm'), $('#newsletterMsg'), 'api/newsletter.php'); };

  // Démarrage : tous les modules s'initialisent quand la page est prête
  document.addEventListener('DOMContentLoaded', () => {
    initNavbar(); initScrollAnimations(); initMarquee(); initSwiper(); initTiltEffect();
    initFAQ(); initStars(); initPricing(); initDownloadTracking(); initDemo(); initConfetti(); initContactForm();
    lucide.createIcons();
  });
})();

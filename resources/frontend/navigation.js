(function() {
  // ── SCROLL: shrink nav + util bar ──
  const nav = document.getElementById('mainNav');
  const utilBar = document.getElementById('utilBar');

  function syncNavToScroll() {
    if (window.scrollY > 60) {
      if (nav) nav.classList.add('scrolled');
      if (utilBar) utilBar.classList.add('hidden');
      document.body.classList.add('util-hidden');
    } else {
      if (nav) nav.classList.remove('scrolled');
      if (utilBar) utilBar.classList.remove('hidden');
      document.body.classList.remove('util-hidden');
    }
  }

  window.addEventListener('scroll', syncNavToScroll, { passive: true });
  syncNavToScroll();

  // ── DESKTOP MEGA MENUS ──
  var openMega    = null;
  var closeTimer  = null;
  var backdrop    = document.getElementById('navBackdrop');

  var pairs = [];
  document.querySelectorAll('.nav-item').forEach(function(item) {
    var btn = item.querySelector('button.nav-trigger');
    if (!btn) return;
    var target = document.getElementById(btn.getAttribute('aria-controls'));
    if (!target) return;
    pairs.push({ item: item, btn: btn, panel: target });
  });

  function cancelClose() {
    clearTimeout(closeTimer);
    closeTimer = null;
  }

  function scheduleClose() {
    cancelClose();
    closeTimer = setTimeout(function() {
      closeMega();
    }, 400);
  }

  function closeMega() {
    cancelClose();
    if (!openMega) return;
    openMega.classList.remove('open');
    if (backdrop) backdrop.classList.remove('open');
    pairs.forEach(function(p) { p.item.classList.remove('open'); });
    openMega = null;
  }

  function openPanel(pair) {
    cancelClose();
    if (openMega === pair.panel) return;
    if (openMega) {
      openMega.classList.remove('open');
      pairs.forEach(function(p) { p.item.classList.remove('open'); });
    }
    pair.panel.classList.add('open');
    pair.item.classList.add('open');
    if (backdrop) backdrop.classList.add('open');
    openMega = pair.panel;
  }

  pairs.forEach(function(pair) {
    pair.item.addEventListener('mouseenter', function() { openPanel(pair); });
    pair.item.addEventListener('mouseleave', scheduleClose);
    pair.panel.addEventListener('mouseenter', cancelClose);
    pair.panel.addEventListener('mouseleave', scheduleClose);
    pair.btn.addEventListener('click', function() {
      openMega === pair.panel ? closeMega() : openPanel(pair);
    });
  });

  if (backdrop) backdrop.addEventListener('click', closeMega);

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { 
      closeMega(); 
      if (typeof closeDrawer === 'function') closeDrawer(); 
    }
  });

  // ── MOBILE DRAWER ──
  const hamburger = document.getElementById('mobHamburger');
  const drawer    = document.getElementById('mobDrawer');
  const closeBtn  = document.getElementById('mobDrawerClose');

  function openDrawer() {
    if (!drawer) return;
    drawer.classList.add('open');
    hamburger.classList.add('open');
    hamburger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove('open');
    hamburger.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  if (hamburger) {
    hamburger.addEventListener('click', function() {
      drawer.classList.contains('open') ? closeDrawer() : openDrawer();
    });
  }
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);

  if (drawer) {
    drawer.addEventListener('click', function(e) {
      if (e.target === drawer) closeDrawer();
    });

    drawer.querySelectorAll('.mob-section-trigger').forEach(function(trigger) {
      if (trigger.tagName === 'BUTTON') {
        trigger.addEventListener('click', function() {
          const section = this.closest('.mob-section');
          const isOpen  = section.classList.contains('open');
          drawer.querySelectorAll('.mob-section.open').forEach(function(s) {
            s.classList.remove('open');
            s.querySelector('.mob-section-trigger').setAttribute('aria-expanded', 'false');
          });
          if (!isOpen) {
            section.classList.add('open');
            this.setAttribute('aria-expanded', 'true');
          }
        });
      }
    });
  }
})();

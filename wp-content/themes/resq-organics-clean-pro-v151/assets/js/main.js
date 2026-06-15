(function () {
  var body = document.body;
  var header = document.querySelector('[data-site-header]');
  var toggles = document.querySelectorAll('[data-menu-toggle]');
  var mobileShell = document.querySelector('[data-mobile-nav-shell]');
  var closeButtons = document.querySelectorAll('[data-mobile-nav-close]');
  var panelButtons = document.querySelectorAll('[data-mobile-panel-open]');
  var panelBackButtons = document.querySelectorAll('[data-mobile-panel-back]');
  var bottomNav = document.querySelector('[data-bottom-app-nav]');
  var bottomHideTimer = null;
  var megaTimers = new WeakMap();

  function syncMegaTop() {
    if (!header) return;
    var rect = header.getBoundingClientRect();
    var bottom = Math.round(rect.bottom);
    document.documentElement.style.setProperty('--resq-header-bottom', bottom + 'px');
    document.documentElement.style.setProperty('--resq-mega-top', Math.max(76, bottom + 4) + 'px');
  }

  syncMegaTop();
  window.addEventListener('resize', syncMegaTop);
  window.addEventListener('scroll', syncMegaTop, { passive: true });

  function setToggleState(expanded) {
    toggles.forEach(function (toggle) {
      toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    });
  }

  function closeMobilePanels() {
    document.querySelectorAll('[data-mobile-panel].is-active').forEach(function (panel) {
      panel.classList.remove('is-active');
    });
  }

  function openMobileNav() {
    if (!mobileShell) return;
    mobileShell.classList.add('is-open');
    mobileShell.setAttribute('aria-hidden', 'false');
    setToggleState(true);
    body.classList.add('nav-open');
    showBottomNav(true);
    syncMegaTop();
  }

  function closeMobileNav() {
    if (!mobileShell) return;
    mobileShell.classList.remove('is-open');
    mobileShell.setAttribute('aria-hidden', 'true');
    setToggleState(false);
    body.classList.remove('nav-open');
    closeMobilePanels();
  }

  function openMobilePanel(panelId) {
    var panel = panelId ? document.getElementById(panelId) : null;
    if (!panel) return;
    openMobileNav();
    closeMobilePanels();
    panel.classList.add('is-active');
  }

  toggles.forEach(function (toggle) {
    toggle.addEventListener('click', function () {
      if (mobileShell && mobileShell.classList.contains('is-open')) {
        closeMobileNav();
      } else {
        openMobileNav();
      }
    });
  });

  closeButtons.forEach(function (button) {
    button.addEventListener('click', closeMobileNav);
  });

  function bindPanelButtons(root) {
    (root || document).querySelectorAll('[data-mobile-panel-open]').forEach(function (button) {
      if (button.dataset.resqPanelBound === 'yes') return;
      button.dataset.resqPanelBound = 'yes';
      button.addEventListener('click', function () {
        openMobilePanel(button.getAttribute('data-mobile-panel-open'));
      });
    });
  }

  bindPanelButtons(document);

  panelBackButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var panel = button.closest('[data-mobile-panel]');
      if (panel) panel.classList.remove('is-active');
    });
  });

  function closeDesktopMegas() {
    document.querySelectorAll('.menu-item-has-mega.is-open, .menu-item-has-mega.is-hover').forEach(function (item) {
      item.classList.remove('is-open');
      item.classList.remove('is-hover');
      var button = item.querySelector('.mega-toggle');
      if (button) button.setAttribute('aria-expanded', 'false');
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeMobileNav();
      closeDesktopMegas();
    }
  });

  document.querySelectorAll('.mega-toggle').forEach(function (button) {
    button.addEventListener('click', function (event) {
      event.preventDefault();
      var item = button.closest('.menu-item-has-mega');
      if (!item) return;
      var isOpen = item.classList.toggle('is-open');
      item.classList.remove('is-hover');
      button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      syncMegaTop();
    });
  });

  document.querySelectorAll('.menu-item-has-mega').forEach(function (item) {
    var menu = item.querySelector('.mega-menu');
    function cancelClose() {
      var timer = megaTimers.get(item);
      if (timer) window.clearTimeout(timer);
      megaTimers.delete(item);
    }
    function openMega() {
      if (!window.matchMedia('(min-width: 1121px)').matches) return;
      cancelClose();
      item.classList.add('is-hover');
    }
    function scheduleClose() {
      if (!window.matchMedia('(min-width: 1121px)').matches) return;
      cancelClose();
      megaTimers.set(item, window.setTimeout(function () {
        item.classList.remove('is-hover');
        item.classList.remove('is-open');
        var button = item.querySelector('.mega-toggle');
        if (button) button.setAttribute('aria-expanded', 'false');
      }, 260));
    }
    item.addEventListener('mouseenter', openMega);
    item.addEventListener('mouseleave', scheduleClose);
    if (menu) {
      menu.addEventListener('mouseenter', openMega);
      menu.addEventListener('mouseleave', scheduleClose);
    }
  });

  document.addEventListener('click', function (event) {
    if (!event.target.closest('.menu-item-has-mega') && window.matchMedia('(min-width: 1121px)').matches) {
      closeDesktopMegas();
    }
  });

  function showBottomNav(lockOpen) {
    if (!bottomNav || !window.matchMedia('(max-width: 1120px)').matches) return;
    bottomNav.classList.add('is-visible');
    bottomNav.classList.remove('is-resting');
    if (bottomHideTimer) window.clearTimeout(bottomHideTimer);
    if (lockOpen) return;
    bottomHideTimer = window.setTimeout(function () {
      if (!body.classList.contains('nav-open')) {
        bottomNav.classList.remove('is-visible');
        bottomNav.classList.add('is-resting');
      }
    }, 2400);
  }

  if (bottomNav) {
    window.setTimeout(function () { showBottomNav(false); }, 400);
    ['scroll', 'touchstart', 'mousemove'].forEach(function (eventName) {
      window.addEventListener(eventName, function () { showBottomNav(false); }, { passive: true });
    });
  }

  document.body.addEventListener('wc_fragments_refreshed', function () {
    bindPanelButtons(document);
  });
  document.body.addEventListener('added_to_cart', function () {
    bindPanelButtons(document);
    showBottomNav(false);
  });

  var gate = document.querySelector('[data-resq-age-gate]');
  if (gate) {
    var accepted = window.localStorage.getItem('resq_age_confirmed') === 'yes';
    if (!accepted) {
      gate.hidden = false;
      var accept = gate.querySelector('[data-resq-age-accept]');
      if (accept) {
        accept.addEventListener('click', function () {
          window.localStorage.setItem('resq_age_confirmed', 'yes');
          gate.hidden = true;
        });
      }
    }
  }
})();

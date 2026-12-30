/* MIKHMON application shell: mobile navigation drawer. */
(function () {
  'use strict';

  var body = document.body;
  var sidenav = document.getElementById('sidenav');
  var scrim = document.getElementById('navScrim');
  var openBtn = document.getElementById('openNav');
  var closeBtn = document.getElementById('navClose');
  if (!sidenav || !openBtn) {
    return;
  }

  var desktop = window.matchMedia('(min-width: 900px)');

  function setOpen(open) {
    body.classList.toggle('nav-open', open);
    openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (scrim) {
      scrim.hidden = !open;
    }
    if (open) {
      var firstLink = sidenav.querySelector('a, button, select');
      if (firstLink && !desktop.matches) {
        window.setTimeout(function () { firstLink.focus({ preventScroll: true }); }, 120);
      }
    } else if (document.activeElement && sidenav.contains(document.activeElement) && !desktop.matches) {
      openBtn.focus({ preventScroll: true });
    }
  }

  openBtn.addEventListener('click', function (event) {
    event.preventDefault();
    setOpen(true);
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', function () {
      setOpen(false);
    });
  }
  if (scrim) {
    scrim.addEventListener('click', function () {
      setOpen(false);
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && body.classList.contains('nav-open')) {
      setOpen(false);
    }
  });

  // On phones the drawer covers content, so close it after choosing a page.
  sidenav.addEventListener('click', function (event) {
    var link = event.target.closest ? event.target.closest('a[href]') : null;
    if (link && !desktop.matches) {
      var href = link.getAttribute('href') || '';
      if (href.indexOf('javascript:') !== 0) {
        setOpen(false);
      }
    }
  });

  function syncToViewport() {
    if (desktop.matches) {
      setOpen(false);
      if (scrim) { scrim.hidden = true; }
    }
  }
  if (desktop.addEventListener) {
    desktop.addEventListener('change', syncToViewport);
  } else if (desktop.addListener) {
    desktop.addListener(syncToViewport);
  }
  syncToViewport();
})();

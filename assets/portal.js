(function () {
  // Header search drawer toggle
  var searchToggle = document.getElementById('bjdc-search-toggle');
  var searchDrawer = document.getElementById('bjdc-search-drawer');
  if (searchToggle && searchDrawer) {
    searchToggle.addEventListener('click', function () {
      var isHidden = searchDrawer.hasAttribute('hidden');
      if (isHidden) {
        searchDrawer.removeAttribute('hidden');
        searchToggle.setAttribute('aria-expanded', 'true');
        var input = searchDrawer.querySelector('input[type="search"]');
        if (input) input.focus();
      } else {
        searchDrawer.setAttribute('hidden', '');
        searchToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // Horizontal content rails: progress bar, prev/next buttons, desktop drag
  var rails = Array.prototype.slice.call(document.querySelectorAll('.bj-rail'));
  if (!rails.length) return;

  function updateRailUI(rail) {
    var maxScroll = Math.max(0, rail.scrollWidth - rail.clientWidth);
    var ratio = rail.scrollWidth > 0 ? rail.clientWidth / rail.scrollWidth : 1;
    var pct = maxScroll > 0 ? rail.scrollLeft / maxScroll : 0;

    var thumb = document.querySelector('[data-thumb-for="' + rail.id + '"]');
    if (thumb) {
      var w = Math.max(20, Math.min(100, ratio * 100));
      thumb.style.width = w + '%';
      var translate = (100 - w) * pct * (100 / w);
      thumb.style.transform = 'translateX(' + translate + '%)';
    }

    var ctrl = document.querySelector('[data-rail-controls="' + rail.id + '"]');
    if (ctrl) {
      var prev = ctrl.querySelector('[data-dir="-1"]');
      var next = ctrl.querySelector('[data-dir="1"]');
      if (prev) prev.disabled = rail.scrollLeft <= 2;
      if (next) next.disabled = maxScroll <= 2 || rail.scrollLeft >= maxScroll - 2;
    }
  }

  function updateAllRails() {
    window.requestAnimationFrame(function () {
      rails.forEach(updateRailUI);
    });
  }

  rails.forEach(function (rail) {
    rail.addEventListener('scroll', function () {
      updateRailUI(rail);
    }, { passive: true });

    var ctrl = document.querySelector('[data-rail-controls="' + rail.id + '"]');
    if (ctrl) {
      Array.prototype.forEach.call(ctrl.querySelectorAll('[data-dir]'), function (btn) {
        btn.addEventListener('click', function () {
          var dir = Number(btn.getAttribute('data-dir')) || 1;
          var step = Math.max(280, Math.round(rail.clientWidth * 0.72));
          rail.scrollBy({ left: dir * step, behavior: 'smooth' });
        });
      });
    }

    var isDown = false;
    var startX = 0;
    var scrollStart = 0;
    var moved = false;

    rail.addEventListener('mousedown', function (e) {
      isDown = true;
      moved = false;
      startX = e.pageX - rail.offsetLeft;
      scrollStart = rail.scrollLeft;
    });

    window.addEventListener('mouseup', function () {
      isDown = false;
    });

    rail.addEventListener('mousemove', function (e) {
      if (!isDown) return;
      var x = e.pageX - rail.offsetLeft;
      var walk = x - startX;
      if (Math.abs(walk) > 6) moved = true;
      if (moved) {
        e.preventDefault();
        rail.scrollLeft = scrollStart - walk;
      }
    });

    rail.addEventListener('click', function (e) {
      if (moved) {
        e.preventDefault();
        e.stopPropagation();
        moved = false;
      }
    }, true);
  });

  window.addEventListener('resize', updateAllRails);
  updateAllRails();

  // Featured homepage carousel
  var heroTrack = document.getElementById('bj-hero-track');
  if (heroTrack && heroTrack.children.length > 1) {
    var slides = Array.prototype.slice.call(heroTrack.children);
    var markers = Array.prototype.slice.call(document.querySelectorAll('#bj-hero-markers [data-slide]'));
    var statusEl = document.getElementById('bj-hero-status');
    var currentSlide = 0;

    function syncMarkers(idx, announce) {
      currentSlide = idx;
      markers.forEach(function (m, i) {
        m.setAttribute('aria-current', i === idx ? 'true' : 'false');
      });
      if (announce && statusEl) {
        statusEl.textContent = 'Showing highlight ' + (idx + 1) + ' of ' + slides.length;
      }
    }

    function goToSlide(idx) {
      var targetIdx = (idx + slides.length) % slides.length;
      var target = slides[targetIdx];
      if (!target) return;
      heroTrack.scrollTo({ left: target.offsetLeft, behavior: 'smooth' });
      syncMarkers(targetIdx, true);
    }

    Array.prototype.forEach.call(document.querySelectorAll('[data-carousel-dir]'), function (btn) {
      btn.addEventListener('click', function () {
        var dir = Number(btn.getAttribute('data-carousel-dir')) || 1;
        goToSlide(currentSlide + dir);
      });
    });

    markers.forEach(function (m) {
      m.addEventListener('click', function () {
        goToSlide(Number(m.getAttribute('data-slide')) || 0);
      });
    });

    var scrollTimer;
    heroTrack.addEventListener('scroll', function () {
      window.clearTimeout(scrollTimer);
      scrollTimer = window.setTimeout(function () {
        var trackLeft = heroTrack.scrollLeft;
        var closest = 0;
        var minDist = Infinity;
        slides.forEach(function (slide, i) {
          var dist = Math.abs(slide.offsetLeft - trackLeft);
          if (dist < minDist) {
            minDist = dist;
            closest = i;
          }
        });
        if (closest !== currentSlide) {
          syncMarkers(closest, true);
        }
      }, 90);
    }, { passive: true });
  }

  // Business Hubs client-side filtering
  var hubGrid = document.getElementById('bj-hub-grid');
  if (hubGrid) {
    var hubCards = Array.prototype.slice.call(hubGrid.querySelectorAll('.bj-hub-card'));
    var hubTabs = Array.prototype.slice.call(document.querySelectorAll('#bj-hub-tabs .bj-hub-tab'));
    var catBtns = Array.prototype.slice.call(document.querySelectorAll('#bj-hub-cats .bj-hub-cat'));
    var hubSearch = document.getElementById('bj-hub-search-input');
    var hubCount = document.getElementById('bj-hub-count');
    var hubSubtitle = document.getElementById('bj-hub-subtitle');
    var hubEmpty = document.getElementById('bj-hub-empty');
    var defaultSubtitle = hubSubtitle ? hubSubtitle.textContent : '';

    var activeHub = 'all';
    var activeCat = 'all';
    var searchTerm = '';

    function filterHubs() {
      var visible = 0;
      hubCards.forEach(function (card) {
        var hubs = (card.getAttribute('data-hub') || '').split(' ');
        var cats = (card.getAttribute('data-cat') || '').split(' ');
        var text = card.getAttribute('data-search') || '';

        var matchHub = activeHub === 'all' || hubs.indexOf(activeHub) !== -1;
        var matchCat = activeCat === 'all' || cats.indexOf(activeCat) !== -1;
        var matchSearch = !searchTerm || text.indexOf(searchTerm) !== -1;

        var show = matchHub && matchCat && matchSearch;
        card.hidden = !show;
        if (show) visible++;
      });

      if (hubCount) {
        hubCount.textContent = visible + (visible === 1 ? ' place' : ' places');
      }
      if (hubEmpty) {
        hubEmpty.hidden = visible > 0;
      }
    }

    hubTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activeHub = tab.getAttribute('data-hub') || 'all';
        hubTabs.forEach(function (t) {
          var isSelected = t === tab;
          t.classList.toggle('is-active', isSelected);
          t.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        });
        if (hubSubtitle) {
          var note = tab.getAttribute('data-note');
          hubSubtitle.textContent = (activeHub === 'all' || !note) ? defaultSubtitle : note;
        }
        filterHubs();
      });
    });

    catBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activeCat = btn.getAttribute('data-cat') || 'all';
        catBtns.forEach(function (b) {
          var isPressed = b === btn;
          b.classList.toggle('is-active', isPressed);
          b.setAttribute('aria-pressed', isPressed ? 'true' : 'false');
        });
        filterHubs();
      });
    });

    if (hubSearch) {
      hubSearch.addEventListener('input', function (e) {
        searchTerm = (e.target.value || '').trim().toLowerCase();
        filterHubs();
      });
    }
  }
})();



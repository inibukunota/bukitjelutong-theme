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
})();

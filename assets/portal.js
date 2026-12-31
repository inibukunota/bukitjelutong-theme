(function () {
  // Header search drawer toggle
  var searchToggle = document.getElementById('bjdc-search-toggle');
  var searchDrawer = document.getElementById('bjdc-search-drawer');
  if (!searchToggle || !searchDrawer) {
    return;
  }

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
})();

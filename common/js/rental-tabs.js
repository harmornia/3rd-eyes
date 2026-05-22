(function () {
  'use strict';

  function initTabs(tablist) {
    var tabs   = Array.prototype.slice.call(tablist.querySelectorAll('[role="tab"]'));
    var panels = tabs.map(function (tab) {
      return document.getElementById(tab.getAttribute('aria-controls'));
    });

    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () {
        tabs.forEach(function (t, j) {
          var active = i === j;
          t.classList.toggle('is-active', active);
          t.setAttribute('aria-selected', active ? 'true' : 'false');
          if (panels[j]) {
            panels[j].classList.toggle('is-active', active);
          }
        });
      });
    });
  }

  document.querySelectorAll('[role="tablist"]').forEach(function (tablist) {
    initTabs(tablist);
  });

}());

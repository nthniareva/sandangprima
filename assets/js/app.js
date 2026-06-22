(function () {
  var actorMenus = document.querySelectorAll('.actor-menu');

  if (actorMenus.length) {
    actorMenus.forEach(function (menu) {
      var button = menu.querySelector('.actor-menu-toggle');
      if (!button) {
        return;
      }
      button.addEventListener('click', function (event) {
        event.stopPropagation();
        var isOpen = menu.classList.contains('open');
        actorMenus.forEach(function (m) {
          m.classList.remove('open');
          var b = m.querySelector('.actor-menu-toggle');
          if (b) {
            b.setAttribute('aria-expanded', 'false');
          }
        });
        if (!isOpen) {
          menu.classList.add('open');
          button.setAttribute('aria-expanded', 'true');
        }
      });
    });

    document.addEventListener('click', function () {
      actorMenus.forEach(function (menu) {
        menu.classList.remove('open');
        var button = menu.querySelector('.actor-menu-toggle');
        if (button) {
          button.setAttribute('aria-expanded', 'false');
        }
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key !== 'Escape') {
        return;
      }
      actorMenus.forEach(function (menu) {
        menu.classList.remove('open');
        var button = menu.querySelector('.actor-menu-toggle');
        if (button) {
          button.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  var appWrapper = document.getElementById('app-wrapper');
  var sidebar = document.getElementById('sidebar');
  var toggle = document.getElementById('menu-toggle');
  var collapseKey = 'sp_sidebar_collapsed';

  if (!sidebar || !toggle || !appWrapper) {
    return;
  }

  function isMobile() {
    return window.innerWidth <= 992;
  }

  function setCollapsedState(collapsed) {
    if (collapsed) {
      appWrapper.classList.add('sidebar-collapsed');
    } else {
      appWrapper.classList.remove('sidebar-collapsed');
    }
  }

  function loadCollapsedState() {
    try {
      return localStorage.getItem(collapseKey) === '1';
    } catch (e) {
      return false;
    }
  }

  function saveCollapsedState(collapsed) {
    try {
      localStorage.setItem(collapseKey, collapsed ? '1' : '0');
    } catch (e) {
      // ignore storage issues
    }
  }

  setCollapsedState(loadCollapsedState());

  toggle.addEventListener('click', function () {
    if (isMobile()) {
      sidebar.classList.toggle('open');
      return;
    }
    var collapsed = !appWrapper.classList.contains('sidebar-collapsed');
    setCollapsedState(collapsed);
    saveCollapsedState(collapsed);
  });

  function closeSidebarOnDesktop() {
    if (window.innerWidth > 992) {
      sidebar.classList.remove('open');
      return;
    }
    appWrapper.classList.remove('sidebar-collapsed');
  }

  window.addEventListener('resize', closeSidebarOnDesktop);

  document.addEventListener('click', function (event) {
    if (window.innerWidth > 992) {
      return;
    }
    var clickedInsideSidebar = sidebar.contains(event.target);
    var clickedToggle = toggle.contains(event.target);
    if (!clickedInsideSidebar && !clickedToggle) {
      sidebar.classList.remove('open');
    }
  });
})();

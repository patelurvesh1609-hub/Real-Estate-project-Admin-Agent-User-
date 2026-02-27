(function () {
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebarToggle');

  const profileMenu = document.getElementById('profileMenu');
  const dropdown = document.getElementById('dropdown');

  // --- Sidebar toggle (desktop collapse + mobile slide) ---
  function isMobile() {
    return window.matchMedia('(max-width: 720px)').matches;
  }

  function applySidebarState(state) {
    // state: 'collapsed' | 'expanded' (desktop) OR 'open' | 'closed' (mobile)
    if (!sidebar) return;

    if (isMobile()) {
      // mobile: body class controls off-canvas
      document.body.classList.toggle('sidebar-closed', state === 'closed');
      localStorage.setItem('re_admin_sidebar_mobile', state);
    } else {
      // desktop: sidebar width collapse
      sidebar.classList.toggle('is-collapsed', state === 'collapsed');
      localStorage.setItem('re_admin_sidebar_desktop', state);
    }
  }

  function loadSidebarState() {
    if (!sidebar) return;

    if (isMobile()) {
      const saved = localStorage.getItem('re_admin_sidebar_mobile') || 'open';
      applySidebarState(saved);
    } else {
      const saved = localStorage.getItem('re_admin_sidebar_desktop') || 'expanded';
      applySidebarState(saved);
      // ensure mobile class removed on desktop
      document.body.classList.remove('sidebar-closed');
    }
  }

  toggleBtn?.addEventListener('click', () => {
    if (!sidebar) return;

    if (isMobile()) {
      const closed = document.body.classList.contains('sidebar-closed');
      applySidebarState(closed ? 'open' : 'closed');
    } else {
      const collapsed = sidebar.classList.contains('is-collapsed');
      applySidebarState(collapsed ? 'expanded' : 'collapsed');
    }
  });

  window.addEventListener('resize', () => {
    // When crossing breakpoints, reload appropriate state
    loadSidebarState();
  });

  loadSidebarState();

  // --- Profile dropdown ---
  function closeDropdown() {
    dropdown?.classList.remove('is-open');
  }
  function openDropdown() {
    dropdown?.classList.add('is-open');
  }
  function toggleDropdown() {
    if (!dropdown) return;
    dropdown.classList.contains('is-open') ? closeDropdown() : openDropdown();
  }

  profileMenu?.querySelector('.profile-btn')?.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleDropdown();
  });

  // Click outside closes dropdown
  document.addEventListener('click', () => closeDropdown());

  // Prevent dropdown clicks from closing immediately
  dropdown?.addEventListener('click', (e) => e.stopPropagation());

  // ESC closes dropdown
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDropdown();
  });
})();
/**
 * Gudangku UI — Snappy Warehouse Micro-Interactions
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Sidebar Drawer + Backdrop + Focus Management
  const sidebar = document.getElementById('gkSidebar');
  const backdrop = document.getElementById('gkSidebarBackdrop');
  const openBtn = document.getElementById('gkSidebarToggle');

  const getFocusableInSidebar = () => {
    if (!sidebar) return [];
    return Array.from(sidebar.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'));
  };

  const toggleSidebar = (open) => {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('show', open);
    backdrop.classList.toggle('show', open);
    if (openBtn) openBtn.setAttribute('aria-expanded', String(open));

    if (open) {
      const focusables = getFocusableInSidebar();
      if (focusables.length) focusables[0].focus();
    } else if (openBtn && window.innerWidth < 992) {
      openBtn.focus();
    }
  };

  if (openBtn) {
    openBtn.addEventListener('click', () => {
      const isOpen = sidebar && sidebar.classList.contains('show');
      toggleSidebar(!isOpen);
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', () => toggleSidebar(false));
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show')) {
      toggleSidebar(false);
    }
    // Focus trap inside mobile drawer when open
    if (e.key === 'Tab' && sidebar && sidebar.classList.contains('show') && window.innerWidth < 992) {
      const focusables = getFocusableInSidebar();
      if (focusables.length) {
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    }
    // Quick Search shortcut (Ctrl+K / Cmd+K)
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      const searchModalEl = document.getElementById('gkSearchModal');
      if (searchModalEl && window.bootstrap) {
        e.preventDefault();
        bootstrap.Modal.getOrCreateInstance(searchModalEl).show();
      }
    }
  });

  // Focus search input when Quick Search modal opens
  const searchModal = document.getElementById('gkSearchModal');
  if (searchModal) {
    searchModal.addEventListener('shown.bs.modal', () => {
      const input = document.getElementById('gkQuickSearchInput');
      if (input) input.focus();
    });
  }

  // Quick Search client-side filter
  const quickInput = document.getElementById('gkQuickSearchInput');
  const quickList = document.getElementById('gkQuickSearchList');
  if (quickInput && quickList) {
    quickInput.addEventListener('input', () => {
      const q = quickInput.value.trim().toLowerCase();
      quickList.querySelectorAll('[data-search-item]').forEach((item) => {
        const text = item.textContent.toLowerCase();
        item.classList.toggle('d-none', q.length > 0 && !text.includes(q));
      });
    });
  }

  // 2. Sticky Topbar Scroll Shadow
  const topbar = document.getElementById('gkTopbar');
  if (topbar) {
    const onScroll = () => {
      topbar.classList.toggle('is-scrolled', window.scrollY > 8);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 3. Top Progress Bar on Navigation
  const progressBar = document.getElementById('gkNavProgress');
  document.querySelectorAll('.gk-sidebar a.nav-link').forEach((link) => {
    link.addEventListener('click', () => {
      if (progressBar) {
        progressBar.classList.add('is-active');
        progressBar.style.width = '72%';
      }
    });
  });

  // 4. Anti Double-Submit Loading State for Forms
  document.querySelectorAll('form[data-gk-submit]').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type="submit"]');
      if (!btn || btn.disabled) return;
      const loadingText = btn.getAttribute('data-loading-text') || 'Memproses...';
      btn.disabled = true;
      btn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>${loadingText}</span>`;
    });
  });
});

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
  const quickInput = document.getElementById('gkQuickSearchInput');
  const quickList = document.getElementById('gkQuickSearchList');
  const quickEmpty = document.getElementById('gkQuickSearchEmpty');

  const filterQuickSearch = () => {
    if (!quickInput || !quickList) return;
    const q = quickInput.value.trim().toLowerCase();
    let visibleCount = 0;
    quickList.querySelectorAll('[data-search-item]').forEach((item) => {
      const text = item.textContent.toLowerCase();
      const hidden = q.length > 0 && !text.includes(q);
      item.classList.toggle('d-none', hidden);
      if (!hidden) visibleCount += 1;
    });
    if (quickEmpty) {
      quickEmpty.classList.toggle('d-none', visibleCount > 0);
    }
  };

  if (searchModal) {
    searchModal.addEventListener('shown.bs.modal', () => {
      if (quickInput) {
        quickInput.value = '';
        filterQuickSearch();
        quickInput.focus();
      }
    });
  }

  // Quick Search client-side filter
  if (quickInput && quickList) {
    quickInput.addEventListener('input', filterQuickSearch);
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

  // 3. Smooth In-Shell PJAX Page Transitions & Sidebar Active Pill Glide
  const progressBar = document.getElementById('gkNavProgress');
  const sidebarNav = document.querySelector('.gk-sidebar nav');
  const mainContent = document.getElementById('main-content');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let activeNavController = null;
  let activeGlideAnim = null;

  const glideSidebarActive = (prevTop, newActive) => {
    if (prefersReducedMotion || !sidebarNav || !newActive || prevTop === null || prevTop === newActive.offsetTop) {
      return;
    }
    const existingGlide = sidebarNav.querySelector('.gk-nav-glide');
    if (existingGlide) existingGlide.remove();
    if (activeGlideAnim) {
      activeGlideAnim.cancel();
      activeGlideAnim = null;
    }

    const deltaY = prevTop - newActive.offsetTop;
    const glide = document.createElement('div');
    glide.className = 'gk-nav-glide';
    glide.style.top = `${newActive.offsetTop}px`;
    glide.style.height = `${newActive.offsetHeight}px`;
    newActive.classList.add('is-gliding-target');
    sidebarNav.appendChild(glide);

    activeGlideAnim = glide.animate(
      [
        { transform: `translateY(${deltaY}px)` },
        { transform: 'translateY(0)' },
      ],
      { duration: 240, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
    );
    activeGlideAnim.onfinish = () => {
      newActive.classList.remove('is-gliding-target');
      glide.remove();
      activeGlideAnim = null;
    };
  };

  const syncSidebarFromDoc = (doc, targetHref) => {
    if (!sidebarNav) return;
    const oldActive = sidebarNav.querySelector('a.nav-link.active');
    const prevTop = oldActive ? oldActive.offsetTop : null;

    const fetchedActive = doc.querySelector('.gk-sidebar a.nav-link.active');
    const targetPath = new URL(targetHref, window.location.origin).pathname;

    sidebarNav.querySelectorAll('a.nav-link').forEach((link) => {
      link.classList.remove('active', 'is-navigating', 'is-gliding-target');
      if (fetchedActive && link.getAttribute('href') === fetchedActive.getAttribute('href')) {
        link.classList.add('active');
      }
    });

    let newActive = sidebarNav.querySelector('a.nav-link.active');
    if (!newActive) {
      sidebarNav.querySelectorAll('a.nav-link').forEach((link) => {
        if (new URL(link.href, window.location.origin).pathname === targetPath) {
          link.classList.add('active');
          newActive = link;
        }
      });
    }

    if (newActive && prevTop !== null && prevTop !== newActive.offsetTop) {
      glideSidebarActive(prevTop, newActive);
    }
  };

  const loadScriptOnce = (src) => new Promise((resolve, reject) => {
    if (document.querySelector(`script[src="${src}"]`)) {
      resolve();
      return;
    }
    const s = document.createElement('script');
    s.src = src;
    s.onload = resolve;
    s.onerror = reject;
    document.body.appendChild(s);
  });

  // 4. Anti Double-Submit Loading State for Forms
  const setButtonLoading = (btn, loadingText) => {
    if (!btn || btn.disabled) return;
    btn.disabled = true;
    const spinner = document.createElement('span');
    spinner.className = 'spinner-border spinner-border-sm';
    spinner.setAttribute('role', 'status');
    spinner.setAttribute('aria-hidden', 'true');
    const label = document.createElement('span');
    label.textContent = loadingText || 'Memproses...';
    btn.replaceChildren(spinner, label);
  };

  document.querySelectorAll('form[data-gk-submit]').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type="submit"]');
      const loadingText = btn ? btn.getAttribute('data-loading-text') : '';
      setButtonLoading(btn, loadingText || 'Menyimpan...');
    });
  });

  // 5. Shared Confirmation Modal for Destructive Actions
  const confirmModalEl = document.getElementById('gkConfirmModal');
  if (confirmModalEl && window.bootstrap) {
    const confirmModal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
    const titleEl = document.getElementById('gkConfirmTitle');
    const msgEl = document.getElementById('gkConfirmMessage');
    const acceptBtn = document.getElementById('gkConfirmAcceptBtn');
    let pendingForm = null;

    document.querySelectorAll('form[data-gk-confirm]').forEach((form) => {
      form.addEventListener('submit', (e) => {
        if (form.dataset.confirmed === 'true') {
          return;
        }
        e.preventDefault();
        pendingForm = form;
        if (titleEl) {
          titleEl.textContent = form.getAttribute('data-gk-confirm-title') || 'Konfirmasi Hapus';
        }
        if (msgEl) {
          msgEl.textContent = form.getAttribute('data-gk-confirm-message') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        }
        if (acceptBtn) {
          acceptBtn.disabled = false;
          acceptBtn.textContent = form.getAttribute('data-gk-confirm-btn') || 'Ya, Hapus';
        }
        confirmModal.show();
      });
    });

    if (acceptBtn) {
      acceptBtn.addEventListener('click', () => {
        if (!pendingForm) return;
        const formToSubmit = pendingForm;
        pendingForm = null;
        formToSubmit.dataset.confirmed = 'true';
        setButtonLoading(acceptBtn, 'Menghapus...');
        formToSubmit.submit();
      });
    }

    confirmModalEl.addEventListener('hidden.bs.modal', () => {
      pendingForm = null;
    });
  }
});

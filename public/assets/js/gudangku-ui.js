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

  // Quick Search client-side filter + empty state + Enter to open first match
  const quickInput = document.getElementById('gkQuickSearchInput');
  const quickList = document.getElementById('gkQuickSearchList');
  if (quickInput && quickList) {
    let emptyNotice = quickList.querySelector('[data-search-empty]');
    if (!emptyNotice) {
      emptyNotice = document.createElement('div');
      emptyNotice.setAttribute('data-search-empty', '');
      emptyNotice.className = 'text-center text-secondary small py-3 d-none';
      emptyNotice.textContent = 'Modul tidak ditemukan.';
      quickList.appendChild(emptyNotice);
    }

    const filterQuickSearch = () => {
      const q = quickInput.value.trim().toLowerCase();
      let visibleCount = 0;
      quickList.querySelectorAll('[data-search-item]').forEach((item) => {
        const text = item.textContent.toLowerCase();
        const hidden = q.length > 0 && !text.includes(q);
        item.classList.toggle('d-none', hidden);
        if (!hidden) visibleCount += 1;
      });
      emptyNotice.classList.toggle('d-none', visibleCount > 0);
    };

    quickInput.addEventListener('input', filterQuickSearch);
    quickInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        const firstMatch = quickList.querySelector('[data-search-item]:not(.d-none)');
        if (firstMatch) {
          e.preventDefault();
          firstMatch.click();
        }
      }
    });

    if (searchModal) {
      searchModal.addEventListener('hidden.bs.modal', () => {
        quickInput.value = '';
        filterQuickSearch();
      });
    }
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

  const reinitDynamicWidgets = async (doc) => {
    bindPageInteractions(mainContent);

    if (mainContent && mainContent.querySelector('#gkTransactionsChart, #gkStockRadialChart')) {
      try {
        if (typeof Chart === 'undefined') {
          await loadScriptOnce('https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js');
        }
        if (typeof window.gkInitDashboardCharts !== 'function') {
          const chartScript = Array.from(doc.querySelectorAll('script[src]'))
            .map((s) => s.getAttribute('src'))
            .find((src) => src && src.includes('dashboard-charts.js'));
          if (chartScript) {
            await loadScriptOnce(chartScript);
          }
        }
        if (typeof window.gkInitDashboardCharts === 'function') {
          window.gkInitDashboardCharts();
        }
      } catch {
        // Ignore chart init errors if offline
      }
    }
  };

  const finishProgress = () => {
    if (!progressBar) return;
    progressBar.style.width = '100%';
    window.setTimeout(() => {
      progressBar.classList.remove('is-active');
      progressBar.style.width = '0%';
    }, 160);
  };

  const pjaxNavigate = async (url, { pushState = true } = {}) => {
    if (!mainContent) {
      window.location.href = url;
      return;
    }

    if (activeNavController) {
      activeNavController.abort();
    }
    activeNavController = new AbortController();

    if (sidebar && sidebar.classList.contains('show')) {
      toggleSidebar(false);
    }
    if (searchModal && window.bootstrap) {
      const modalInstance = bootstrap.Modal.getInstance(searchModal);
      if (modalInstance) modalInstance.hide();
    }

    if (progressBar) {
      progressBar.classList.add('is-active');
      progressBar.style.width = '65%';
    }

    if (!prefersReducedMotion) {
      mainContent.classList.add('gk-page-leaving');
    }

    try {
      const [res] = await Promise.all([
        fetch(url, { credentials: 'same-origin', signal: activeNavController.signal }),
        prefersReducedMotion ? Promise.resolve() : new Promise((r) => window.setTimeout(r, 100)),
      ]);

      const contentType = res.headers.get('content-type') || '';
      if (!res.ok || !contentType.includes('text/html')) {
        window.location.href = res.url || url;
        return;
      }

      const html = await res.text();
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const nextMain = doc.getElementById('main-content');
      const nextShell = doc.querySelector('.gk-shell');

      if (!nextMain || !nextShell) {
        window.location.href = res.url || url;
        return;
      }

      document.title = doc.title || document.title;

      const nextTitle = doc.querySelector('.gk-page-title');
      const curTitle = document.querySelector('.gk-page-title');
      if (nextTitle && curTitle) curTitle.textContent = nextTitle.textContent;

      const nextSub = doc.querySelector('.gk-page-subtitle');
      const curSub = document.querySelector('.gk-page-subtitle');
      if (nextSub && curSub) curSub.textContent = nextSub.textContent;

      syncSidebarFromDoc(doc, res.url || url);

      mainContent.innerHTML = nextMain.innerHTML;
      mainContent.classList.remove('gk-page-leaving');

      if (pushState && (res.url || url) !== window.location.href) {
        history.pushState({ gkPjax: true }, '', res.url || url);
      }

      window.scrollTo({ top: 0, behavior: 'instant' });

      if (!prefersReducedMotion && typeof mainContent.animate === 'function') {
        mainContent.animate(
          [
            { opacity: 0, transform: 'translateY(8px)' },
            { opacity: 1, transform: 'translateY(0)' },
          ],
          { duration: 200, easing: 'cubic-bezier(0.22, 1, 0.36, 1)', fill: 'both' }
        );
      }

      await reinitDynamicWidgets(doc);
      finishProgress();
    } catch (err) {
      if (err && err.name === 'AbortError') return;
      window.location.href = url;
    }
  };

  if (mainContent) {
    history.replaceState({ gkPjax: true }, '', window.location.href);

    window.addEventListener('popstate', () => {
      pjaxNavigate(window.location.href, { pushState: false });
    });

    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href]');
      if (!link) return;
      if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
      if (link.hasAttribute('download') || (link.target && link.target !== '_self')) return;
      if (link.hasAttribute('data-bs-toggle') || link.hasAttribute('data-no-pjax')) return;

      const rawHref = link.getAttribute('href') || '';
      if (
        !rawHref ||
        rawHref.startsWith('#') ||
        rawHref.startsWith('mailto:') ||
        rawHref.startsWith('tel:') ||
        rawHref.startsWith('javascript:') ||
        rawHref.includes('/logout')
      ) {
        return;
      }

      let targetUrl;
      try {
        targetUrl = new URL(link.href, window.location.href);
      } catch {
        return;
      }

      if (targetUrl.origin !== window.location.origin) return;
      if (targetUrl.href === window.location.href) return;

      e.preventDefault();
      pjaxNavigate(targetUrl.href, { pushState: true });
    });

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!form || form.tagName !== 'FORM') return;
      if ((form.getAttribute('method') || 'get').toLowerCase() !== 'get') return;
      if (!mainContent.contains(form) || form.hasAttribute('data-no-pjax')) return;

      e.preventDefault();
      const action = form.getAttribute('action') || window.location.pathname;
      const targetUrl = new URL(action, window.location.href);
      const params = new URLSearchParams(new FormData(form));
      targetUrl.search = params.toString();
      pjaxNavigate(targetUrl.href, { pushState: true });
    });
  }

  // 4. Bind Page-Scoped Interactions (Forms & Delete Modal)
  const deleteModalEl = document.getElementById('gkDeleteModal');
  const deleteForm = document.getElementById('gkDeleteForm');
  const deleteNameEl = document.getElementById('gkDeleteItemName');
  const deleteHintEl = document.getElementById('gkDeleteItemHint');

  const bindPageInteractions = (root = document) => {
    root.querySelectorAll('form[data-gk-submit]').forEach((form) => {
      if (form.dataset.gkBound === '1') return;
      form.dataset.gkBound = '1';
      form.addEventListener('submit', () => {
        const btn = form.querySelector('button[type="submit"]');
        if (!btn || btn.disabled) return;
        const loadingText = btn.getAttribute('data-loading-text') || 'Memproses...';
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>${loadingText}</span>`;
      });
    });

    if (deleteModalEl && deleteForm) {
      root.querySelectorAll('[data-gk-delete]').forEach((trigger) => {
        if (trigger.dataset.gkBound === '1') return;
        trigger.dataset.gkBound = '1';
        trigger.addEventListener('click', () => {
          const url = trigger.getAttribute('data-delete-url') || '';
          const name = trigger.getAttribute('data-delete-name') || 'item ini';
          const hint = trigger.getAttribute('data-delete-hint') || '';
          deleteForm.setAttribute('action', url);
          if (deleteNameEl) deleteNameEl.textContent = name;
          if (deleteHintEl) {
            deleteHintEl.textContent = hint;
            deleteHintEl.classList.toggle('d-none', hint.length === 0);
          }
          if (window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(deleteModalEl).show();
          }
        });
      });
    }
  };

  bindPageInteractions(document);
});

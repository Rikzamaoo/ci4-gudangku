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

  // 3. Smooth In-Shell PJAX Page Transitions (sidebar stays static)
  const progressBar = document.getElementById('gkNavProgress');
  const sidebarNav = document.querySelector('.gk-sidebar nav');
  const mainContent = document.getElementById('main-content');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const EASE_ENTER = 'cubic-bezier(0.22, 1, 0.36, 1)';
  let activeNavController = null;
  let activePageAnim = null;
  let activeGlideAnim = null;
  let activeStaggerAnims = [];
  let progressTimer = null;

  const setProgress = (ratio, visible = true) => {
    if (!progressBar) return;
    if (progressTimer) {
      window.clearTimeout(progressTimer);
      progressTimer = null;
    }
    progressBar.classList.toggle('is-active', visible);
    progressBar.style.transform = `scaleX(${ratio})`;
  };

  const resetPageAnim = () => {
    if (activePageAnim) {
      activePageAnim.cancel();
      activePageAnim = null;
    }
    if (activeStaggerAnims.length > 0) {
      activeStaggerAnims.forEach((anim) => anim.cancel());
      activeStaggerAnims = [];
    }
  };

  const runContentEntrance = () => {
    if (!mainContent || typeof mainContent.animate !== 'function') return;

    // Never drop to opacity: 0 — prevents blank flash / blink on swap
    const enterKeyframes = prefersReducedMotion
      ? [{ opacity: 0.96 }, { opacity: 1 }]
      : [
          { opacity: 0.92, transform: 'translateY(8px)' },
          { opacity: 1, transform: 'translateY(0)' },
        ];
    const enterAnim = mainContent.animate(enterKeyframes, {
      duration: prefersReducedMotion ? 100 : 240,
      easing: EASE_ENTER,
    });
    activePageAnim = enterAnim;
    enterAnim.onfinish = () => {
      if (activePageAnim === enterAnim) activePageAnim = null;
    };
    enterAnim.oncancel = () => {
      if (activePageAnim === enterAnim) activePageAnim = null;
    };

    // Subtle transform-only stagger on cards (no opacity: 0 flash, no double pop)
    if (!prefersReducedMotion) {
      const blocks = Array.from(
        mainContent.querySelectorAll('.gk-kpi-hero, .gk-card')
      ).slice(0, 6);

      activeStaggerAnims = blocks.map((el, idx) => {
        const anim = el.animate(
          [
            { transform: 'translateY(6px)' },
            { transform: 'translateY(0)' },
          ],
          {
            duration: 240,
            delay: Math.min(idx * 25, 125),
            easing: EASE_ENTER,
          }
        );
        anim.onfinish = () => {
          activeStaggerAnims = activeStaggerAnims.filter((a) => a !== anim);
        };
        return anim;
      });
    }
  };

  const animateTopbarText = (el, newText) => {
    if (!el || el.textContent === newText) return;
    el.textContent = newText;
    if (typeof el.animate !== 'function') return;
    el.animate(
      prefersReducedMotion
        ? [{ opacity: 0.7 }, { opacity: 1 }]
        : [
            { opacity: 0.4, transform: 'translateY(3px)' },
            { opacity: 1, transform: 'translateY(0)' },
          ],
      { duration: prefersReducedMotion ? 120 : 200, easing: EASE_ENTER }
    );
  };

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
      { duration: 260, easing: EASE_ENTER }
    );

    const cleanup = () => {
      newActive.classList.remove('is-gliding-target');
      glide.remove();
      if (activeGlideAnim) activeGlideAnim = null;
    };
    activeGlideAnim.onfinish = cleanup;
    activeGlideAnim.oncancel = cleanup;
  };

  const syncSidebarFromDoc = (doc, targetHref) => {
    if (!sidebarNav) return;
    const oldActive = sidebarNav.querySelector('a.nav-link.active');
    const prevTop = oldActive ? oldActive.offsetTop : null;

    const fetchedActive = doc.querySelector('.gk-sidebar a.nav-link.active');
    const targetPath = new URL(targetHref, window.location.origin).pathname;

    sidebarNav.querySelectorAll('a.nav-link').forEach((link) => {
      link.classList.remove('active', 'is-gliding-target');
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

  const finishProgress = () => {
    if (!progressBar) return;
    setProgress(1, true);
    progressTimer = window.setTimeout(() => {
      progressBar.classList.remove('is-active');
      progressTimer = window.setTimeout(() => {
        progressBar.style.transform = 'scaleX(0)';
        progressTimer = null;
      }, 180);
    }, 140);
  };

  const initStockInForm = () => {
    const tbody = document.getElementById('gkStockInRows');
    const addBtn = document.getElementById('gkAddStockInRow');
    const totalQtyEl = document.getElementById('gkTotalQty');
    const grandTotalEl = document.getElementById('gkGrandTotal');
    if (!tbody || !addBtn || addBtn.dataset.gkBound === '1') return;
    addBtn.dataset.gkBound = '1';

    const templateRow = tbody.querySelector('.gk-item-row')?.cloneNode(true);
    const formatRupiah = (num) => 'Rp ' + Math.round(num).toLocaleString('id-ID');

    const recalc = () => {
      let sumQty = 0;
      let sumTotal = 0;
      const rows = tbody.querySelectorAll('.gk-item-row');
      rows.forEach((row) => {
        const select = row.querySelector('.gk-product-select');
        const unitEl = row.querySelector('.gk-unit-badge');
        const qtyInput = row.querySelector('.gk-qty-input');
        const priceInput = row.querySelector('.gk-price-input');
        const subEl = row.querySelector('.gk-row-subtotal');

        const opt = select?.selectedOptions?.[0];
        if (unitEl) unitEl.textContent = opt && opt.value ? (opt.dataset.unit || '-') : '-';

        const qty = Math.max(0, parseInt(qtyInput?.value || '0', 10) || 0);
        const price = Math.max(0, parseFloat(priceInput?.value || '0') || 0);
        const sub = qty * price;
        sumQty += qty;
        sumTotal += sub;
        if (subEl) subEl.textContent = formatRupiah(sub);

        const rmBtn = row.querySelector('.gk-remove-row');
        if (rmBtn) rmBtn.disabled = rows.length <= 1;
      });
      if (totalQtyEl) totalQtyEl.textContent = sumQty.toLocaleString('id-ID');
      if (grandTotalEl) grandTotalEl.textContent = formatRupiah(sumTotal);
    };

    const bindRow = (row) => {
      const select = row.querySelector('.gk-product-select');
      const priceInput = row.querySelector('.gk-price-input');
      const qtyInput = row.querySelector('.gk-qty-input');
      const rmBtn = row.querySelector('.gk-remove-row');

      select?.addEventListener('change', () => {
        const opt = select.selectedOptions?.[0];
        if (opt && opt.value && priceInput && (priceInput.value === '' || parseFloat(priceInput.value) === 0)) {
          priceInput.value = opt.dataset.price || '0';
        }
        recalc();
      });
      qtyInput?.addEventListener('input', recalc);
      priceInput?.addEventListener('input', recalc);
      rmBtn?.addEventListener('click', () => {
        if (tbody.querySelectorAll('.gk-item-row').length > 1) {
          row.remove();
          recalc();
        }
      });
    };

    tbody.querySelectorAll('.gk-item-row').forEach(bindRow);
    recalc();

    addBtn.addEventListener('click', () => {
      if (!templateRow) return;
      const clone = templateRow.cloneNode(true);
      clone.querySelector('.gk-product-select').value = '';
      clone.querySelector('.gk-qty-input').value = '1';
      clone.querySelector('.gk-price-input').value = '0';
      clone.querySelector('.gk-unit-badge').textContent = '-';
      clone.querySelector('.gk-row-subtotal').textContent = 'Rp 0';
      tbody.appendChild(clone);
      bindRow(clone);
      recalc();
      clone.querySelector('.gk-product-select')?.focus();
    });
  };

  const initStockOutForm = () => {
    const tbody = document.getElementById('gkStockOutRows');
    const addBtn = document.getElementById('gkAddStockOutRow');
    const totalQtyEl = document.getElementById('gkOutTotalQty');
    if (!tbody || !addBtn || addBtn.dataset.gkBound === '1') return;
    addBtn.dataset.gkBound = '1';

    const templateRow = tbody.querySelector('.gk-out-row')?.cloneNode(true);

    const recalc = () => {
      const rows = tbody.querySelectorAll('.gk-out-row');
      const requestedByProduct = {};
      let totalQty = 0;

      rows.forEach((row) => {
        const pid = row.querySelector('.gk-out-product')?.value || '';
        const qty = Math.max(0, parseInt(row.querySelector('.gk-out-qty')?.value || '0', 10) || 0);
        totalQty += qty;
        if (pid) requestedByProduct[pid] = (requestedByProduct[pid] || 0) + qty;
      });

      rows.forEach((row) => {
        const select = row.querySelector('.gk-out-product');
        const stockEl = row.querySelector('.gk-available-stock');
        const unitEl = row.querySelector('.gk-out-unit');
        const qtyInput = row.querySelector('.gk-out-qty');
        const checkEl = row.querySelector('.gk-stock-check');
        const rmBtn = row.querySelector('.gk-remove-out-row');

        const opt = select?.selectedOptions?.[0];
        const pid = select?.value || '';
        const qty = Math.max(0, parseInt(qtyInput?.value || '0', 10) || 0);

        if (opt && pid) {
          const avail = parseInt(opt.dataset.stock || '0', 10) || 0;
          const totalNeeded = requestedByProduct[pid] || qty;
          if (stockEl) stockEl.textContent = avail.toLocaleString('id-ID');
          if (unitEl) unitEl.textContent = opt.dataset.unit || '';

          if (avail <= 0) {
            checkEl.className = 'gk-pill gk-pill-danger gk-stock-check';
            checkEl.textContent = 'Stok Habis';
          } else if (qty <= 0) {
            checkEl.className = 'gk-pill gk-pill-warning gk-stock-check';
            checkEl.textContent = 'Qty > 0';
          } else if (totalNeeded > avail) {
            checkEl.className = 'gk-pill gk-pill-danger gk-stock-check';
            checkEl.textContent = `Melebihi stok (${avail})`;
          } else {
            checkEl.className = 'gk-pill gk-pill-success gk-stock-check';
            checkEl.textContent = 'Stok Cukup';
          }
        } else {
          if (stockEl) stockEl.textContent = '-';
          if (unitEl) unitEl.textContent = '';
          if (checkEl) {
            checkEl.className = 'gk-pill gk-pill-neutral gk-stock-check';
            checkEl.textContent = 'Pilih barang';
          }
        }
        if (rmBtn) rmBtn.disabled = rows.length <= 1;
      });
      if (totalQtyEl) totalQtyEl.textContent = totalQty.toLocaleString('id-ID');
    };

    const bindRow = (row) => {
      row.querySelector('.gk-out-product')?.addEventListener('change', recalc);
      row.querySelector('.gk-out-qty')?.addEventListener('input', recalc);
      row.querySelector('.gk-remove-out-row')?.addEventListener('click', () => {
        if (tbody.querySelectorAll('.gk-out-row').length > 1) {
          row.remove();
          recalc();
        }
      });
    };

    tbody.querySelectorAll('.gk-out-row').forEach(bindRow);
    recalc();

    addBtn.addEventListener('click', () => {
      if (!templateRow) return;
      const clone = templateRow.cloneNode(true);
      clone.querySelector('.gk-out-product').value = '';
      clone.querySelector('.gk-out-qty').value = '1';
      tbody.appendChild(clone);
      bindRow(clone);
      recalc();
      clone.querySelector('.gk-out-product')?.focus();
    });
  };

  const initAdjustmentsForm = () => {
    const sel = document.getElementById('adjProduct');
    const sysInput = document.getElementById('adjSystemStock');
    const actInput = document.getElementById('adjActualStock');
    if (!sel || !sysInput || sel.dataset.gkBound === '1') return;
    sel.dataset.gkBound = '1';

    const syncStock = () => {
      const opt = sel.selectedOptions?.[0];
      if (opt && opt.value) {
        sysInput.value = `${opt.dataset.stock || '0'} ${opt.dataset.unit || ''}`.trim();
        if (actInput && actInput.value === '0') {
          actInput.value = opt.dataset.stock || '0';
        }
      } else {
        sysInput.value = '-';
      }
    };

    sel.addEventListener('change', syncStock);
    syncStock();
  };

  const initPageForms = () => {
    initStockInForm();
    initStockOutForm();
    initAdjustmentsForm();
  };

  initPageForms();

  const reinitDynamicWidgets = async (doc) => {
    if (!mainContent) return;
    initPageForms();
    if (mainContent.querySelector('#gkTransactionsChart, #gkStockRadialChart')) {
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
          ['gkTransactionsChart', 'gkStockRadialChart'].forEach((id) => {
            const canvas = document.getElementById(id);
            const existing = canvas && typeof Chart.getChart === 'function' ? Chart.getChart(canvas) : null;
            if (existing) existing.destroy();
          });
          window.gkInitDashboardCharts();
        }
      } catch {
        // Ignore chart init errors if offline
      }
    }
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

    setProgress(0.62, true);

    try {
      // Keep the current page 100% visible while fetching — eliminates exit blink
      const res = await fetch(url, {
        credentials: 'same-origin',
        signal: activeNavController.signal,
      });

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

      // Cancel any previous in-flight page animation cleanly
      resetPageAnim();

      document.title = doc.title || document.title;

      const nextTitle = doc.querySelector('.gk-page-title');
      const curTitle = document.querySelector('.gk-page-title');
      if (nextTitle && curTitle) animateTopbarText(curTitle, nextTitle.textContent);

      const nextSub = doc.querySelector('.gk-page-subtitle');
      const curSub = document.querySelector('.gk-page-subtitle');
      if (nextSub && curSub) animateTopbarText(curSub, nextSub.textContent);

      const finalUrl = res.url || url;
      syncSidebarFromDoc(doc, finalUrl);

      // Swap content and start entrance motion synchronously in the same task (zero blink before first paint)
      mainContent.innerHTML = nextMain.innerHTML;

      if (pushState && finalUrl !== window.location.href) {
        history.pushState({ gkPjax: true }, '', finalUrl);
      }

      window.scrollTo({ top: 0, behavior: 'instant' });

      runContentEntrance();

      await reinitDynamicWidgets(doc);
      finishProgress();
    } catch (err) {
      if (err && err.name === 'AbortError') return;
      resetPageAnim();
      window.location.href = url;
    }
  };

  window.addEventListener('pageshow', () => {
    setProgress(0, false);
    resetPageAnim();
  });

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

  // 4. Anti Double-Submit Loading State for Forms (delegated for PJAX)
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

  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form || form.tagName !== 'FORM' || !form.matches('form[data-gk-submit]')) return;
    const btn = form.querySelector('button[type="submit"]');
    const loadingText = btn ? btn.getAttribute('data-loading-text') : '';
    setButtonLoading(btn, loadingText || 'Menyimpan...');
  });

  // 5. Shared Confirmation Modal for Destructive Actions (delegated for PJAX)
  const confirmModalEl = document.getElementById('gkConfirmModal');
  if (confirmModalEl && window.bootstrap) {
    const confirmModal = bootstrap.Modal.getOrCreateInstance(confirmModalEl);
    const titleEl = document.getElementById('gkConfirmTitle');
    const msgEl = document.getElementById('gkConfirmMessage');
    const acceptBtn = document.getElementById('gkConfirmAcceptBtn');
    let pendingForm = null;

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!form || form.tagName !== 'FORM' || !form.matches('form[data-gk-confirm]')) return;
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

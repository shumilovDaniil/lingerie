(() => {
  'use strict';

  const setupDrawer = () => {
    const drawer = document.querySelector('[data-drawer]');
    if (!drawer) return;

    const openers = document.querySelectorAll('[data-drawer-open]');
    const closers = drawer.querySelectorAll('[data-drawer-close]');
    let lastFocused = null;

    const open = (trigger) => {
      lastFocused = trigger || document.activeElement;
      drawer.hidden = false;
      document.body.classList.add('is-locked');
      openers.forEach((btn) => btn.setAttribute('aria-expanded', 'true'));
      const firstFocusable = drawer.querySelector('a, button, input, select, textarea, [tabindex]:not([tabindex="-1"])');
      if (firstFocusable) firstFocusable.focus();
    };

    const close = () => {
      if (drawer.hidden) return;
      drawer.hidden = true;
      document.body.classList.remove('is-locked');
      openers.forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
      if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
    };

    openers.forEach((btn) => {
      btn.addEventListener('click', () => open(btn));
    });

    closers.forEach((btn) => {
      btn.addEventListener('click', close);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !drawer.hidden) close();
    });
  };

  const setupSearch = () => {
    const overlay = document.querySelector('[data-search-overlay]');
    if (!overlay) return;

    const toggles = document.querySelectorAll('[data-search-toggle]');
    const closers = overlay.querySelectorAll('[data-search-close]');
    const input = overlay.querySelector('[data-search-input]');
    const status = overlay.querySelector('[data-search-status]');
    const results = overlay.querySelector('[data-search-results]');
    const more = overlay.querySelector('[data-search-more]');
    const chips = overlay.querySelectorAll('[data-search-chip]');
    const endpoint = overlay.dataset.endpoint || '';

    let lastFocused = null;
    let debounceTimer = null;
    let controller = null;

    const open = (trigger) => {
      lastFocused = trigger || document.activeElement;
      overlay.classList.add('is-open');
      overlay.setAttribute('aria-hidden', 'false');
      document.body.classList.add('is-locked');
      toggles.forEach((el) => el.setAttribute('aria-expanded', 'true'));
      window.setTimeout(() => {
        if (input) input.focus();
      }, 60);
    };

    const close = () => {
      if (!overlay.classList.contains('is-open')) return;
      overlay.classList.remove('is-open');
      overlay.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('is-locked');
      toggles.forEach((el) => el.setAttribute('aria-expanded', 'false'));
      if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
    };

    const renderItems = (data) => {
      results.textContent = '';
      more.textContent = '';
      more.hidden = true;

      const items = Array.isArray(data.items) ? data.items : [];
      if (!items.length) {
        status.textContent = 'No products found. Try another keyword.';
        return;
      }

      status.textContent = `Found ${data.total} ${data.total === 1 ? 'product' : 'products'}`;

      items.forEach((item) => {
        const card = document.createElement('a');
        card.className = 'search-overlay__card';
        card.href = item.url || '#';

        const thumb = document.createElement('div');
        thumb.className = 'search-overlay__thumb';
        if (item.image) {
          const img = document.createElement('img');
          img.src = item.image;
          img.alt = item.title || '';
          img.loading = 'lazy';
          thumb.appendChild(img);
        }
        card.appendChild(thumb);

        const title = document.createElement('span');
        title.className = 'search-overlay__title';
        title.textContent = item.title || '';
        card.appendChild(title);

        if (item.price) {
          const price = document.createElement('span');
          price.className = 'search-overlay__price';
          if (item.is_on_sale && item.regular_price) {
            const oldEl = document.createElement('del');
            oldEl.textContent = item.regular_price;
            price.appendChild(oldEl);
            const curEl = document.createElement('ins');
            curEl.textContent = item.price;
            price.appendChild(curEl);
          } else {
            price.textContent = item.price;
          }
          card.appendChild(price);
        }

        results.appendChild(card);
      });

      if (data.total > items.length && data.all_url) {
        const btn = document.createElement('a');
        btn.className = 'btn btn--outline';
        btn.href = data.all_url;
        btn.textContent = `View all ${data.total} results`;
        more.appendChild(btn);
        more.hidden = false;
      }
    };

    const performSearch = async (query) => {
      const q = query.trim();
      if (controller) controller.abort();

      if (q.length < 2) {
        status.textContent = '';
        results.textContent = '';
        more.textContent = '';
        more.hidden = true;
        return;
      }

      if (!endpoint) return;
      controller = new AbortController();
      status.textContent = 'Searching...';

      try {
        const url = `${endpoint}?q=${encodeURIComponent(q)}&limit=6`;
        const res = await fetch(url, { signal: controller.signal });
        const data = await res.json().catch(() => ({ items: [], total: 0 }));
        if (!res.ok) {
          status.textContent = 'Search error. Please try again.';
          return;
        }
        renderItems(data);
      } catch (err) {
        if (err && err.name === 'AbortError') return;
        status.textContent = 'Network error. Please try again.';
      }
    };

    toggles.forEach((btn) => {
      btn.addEventListener('click', () => {
        if (overlay.classList.contains('is-open')) close();
        else open(btn);
      });
    });

    closers.forEach((btn) => btn.addEventListener('click', close));

    if (input) {
      input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => performSearch(input.value), 240);
      });
    }

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        if (!input) return;
        input.value = chip.dataset.searchChip || '';
        input.focus();
        performSearch(input.value);
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && overlay.classList.contains('is-open')) close();
    });
  };

  const setupFooterAccordion = () => {
    const groups = document.querySelectorAll('[data-footer-accordion]');
    if (!groups.length) return;
    const mq = window.matchMedia('(min-width: 768px)');

    const sync = () => {
      groups.forEach((details) => {
        if (mq.matches) {
          details.setAttribute('open', '');
        } else {
          details.removeAttribute('open');
        }
      });
    };

    sync();
    if (typeof mq.addEventListener === 'function') {
      mq.addEventListener('change', sync);
    } else {
      mq.addListener(sync);
    }
  };

  const setupNewsletter = () => {
    const forms = document.querySelectorAll('[data-newsletter-form]');
    forms.forEach((form) => {
      if (form.dataset.bound === '1') return;
      form.dataset.bound = '1';

      const input = form.querySelector('input[type="email"]');
      const submitBtn = form.querySelector('button[type="submit"]');
      const status = form.querySelector('[data-newsletter-status]');
      const endpoint = form.dataset.endpoint;
      const nonce = form.dataset.nonce;

      const setStatus = (msg, type) => {
        if (!status) return;
        status.textContent = msg;
        status.className = 'newsletter-form__status';
        if (type) status.classList.add(`newsletter-form__status--${type}`);
      };

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = (input?.value || '').trim();
        if (!email || !email.includes('@')) {
          setStatus('Please enter a valid email address.', 'error');
          input?.focus();
          return;
        }
        if (!endpoint) {
          setStatus('Subscription service is not configured yet.', 'error');
          return;
        }

        if (submitBtn) submitBtn.disabled = true;
        setStatus('Subscribing...', '');

        try {
          const res = await fetch(endpoint, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-WP-Nonce': nonce || '',
            },
            body: JSON.stringify({ email }),
          });
          const data = await res.json().catch(() => ({}));
          if (!res.ok) {
            setStatus(data.message || 'Could not subscribe. Please try again.', 'error');
          } else {
            setStatus(data.message || 'Thank you for subscribing!', 'success');
            form.reset();
          }
        } catch {
          setStatus('Network error. Please try again later.', 'error');
        } finally {
          if (submitBtn) submitBtn.disabled = false;
        }
      });
    });
  };

  const setupCarousels = () => {
    document.querySelectorAll('[data-carousel]').forEach((root) => {
      const track = root.querySelector('[data-carousel-track]');
      const prev = root.querySelector('[data-carousel-prev]');
      const next = root.querySelector('[data-carousel-next]');
      if (!track) return;

      const step = () => Math.max(280, Math.round(track.clientWidth * 0.55));
      prev?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
      next?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
    });
  };

  const setupCartDrawer = () => {
    const drawer = document.querySelector('[data-cart-drawer]');
    if (!drawer) return;

    const openers = document.querySelectorAll('[data-cart-open]');
    const closers = drawer.querySelectorAll('[data-cart-close]');
    const itemsEl = drawer.querySelector('[data-cart-items]');
    const emptyEl = drawer.querySelector('[data-cart-empty]');
    const footEl = drawer.querySelector('[data-cart-foot]');
    const subtotalEl = drawer.querySelector('[data-cart-subtotal]');
    const countEl = drawer.querySelector('[data-cart-drawer-count]');
    const statusEl = drawer.querySelector('[data-cart-status]');
    const nonce = drawer.dataset.cartNonce || '';
    const urls = {
      get: drawer.dataset.cartGet || '',
      add: drawer.dataset.cartAdd || '',
      update: drawer.dataset.cartUpdate || '',
      remove: drawer.dataset.cartRemove || '',
    };

    let lastFocused = null;

    const syncHeaderCount = (count) => {
      const n = Math.max(0, Number(count) || 0);
      if (countEl) countEl.textContent = String(n);
      document.querySelectorAll('[data-cart-count]').forEach((el) => {
        el.dataset.count = String(n);
        el.textContent = String(n);
      });
    };

    const render = (data) => {
      const items = Array.isArray(data.items) ? data.items : [];
      syncHeaderCount(data.count || 0);
      if (subtotalEl) subtotalEl.textContent = data.subtotal || '0,00 €';
      if (statusEl) statusEl.textContent = '';

      itemsEl.textContent = '';
      if (!items.length) {
        emptyEl.hidden = false;
        footEl.hidden = true;
        return;
      }

      emptyEl.hidden = true;
      footEl.hidden = false;

      items.forEach((item) => {
        const row = document.createElement('div');
        row.className = 'cart-drawer__item';

        const thumb = document.createElement('a');
        thumb.className = 'cart-drawer__thumb';
        thumb.href = item.url || '#';
        if (item.image) {
          const img = document.createElement('img');
          img.src = item.image;
          img.alt = item.title || '';
          img.loading = 'lazy';
          thumb.appendChild(img);
        }
        row.appendChild(thumb);

        const info = document.createElement('div');
        info.className = 'cart-drawer__info';

        const title = document.createElement('a');
        title.className = 'cart-drawer__item-title';
        title.href = item.url || '#';
        title.textContent = item.title || '';
        info.appendChild(title);

        if (item.meta) {
          const meta = document.createElement('span');
          meta.className = 'cart-drawer__meta';
          meta.textContent = item.meta;
          info.appendChild(meta);
        }

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'cart-drawer__remove';
        removeBtn.textContent = 'Remove';
        removeBtn.addEventListener('click', () => postAction(urls.remove, { key: item.key }));
        info.appendChild(removeBtn);

        const bottom = document.createElement('div');
        bottom.className = 'cart-drawer__row';

        const qtyWrap = document.createElement('div');
        qtyWrap.className = 'cart-drawer__qty';

        const minus = document.createElement('button');
        minus.type = 'button';
        minus.className = 'cart-drawer__qty-btn';
        minus.setAttribute('aria-label', 'Decrease quantity');
        minus.textContent = '−';
        minus.addEventListener('click', () => postAction(urls.update, { key: item.key, quantity: Math.max(0, item.qty - 1) }));

        const val = document.createElement('span');
        val.className = 'cart-drawer__qty-val';
        val.textContent = String(item.qty);

        const plus = document.createElement('button');
        plus.type = 'button';
        plus.className = 'cart-drawer__qty-btn';
        plus.setAttribute('aria-label', 'Increase quantity');
        plus.textContent = '+';
        plus.addEventListener('click', () => postAction(urls.update, { key: item.key, quantity: item.qty + 1 }));

        qtyWrap.appendChild(minus);
        qtyWrap.appendChild(val);
        qtyWrap.appendChild(plus);
        bottom.appendChild(qtyWrap);

        const price = document.createElement('span');
        price.className = 'cart-drawer__price';
        price.textContent = item.line_total || item.price || '';
        bottom.appendChild(price);

        info.appendChild(bottom);
        row.appendChild(info);
        itemsEl.appendChild(row);
      });
    };

    const postAction = async (url, body) => {
      if (!url) return null;
      try {
        const res = await fetch(url, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': nonce,
          },
          body: JSON.stringify(body),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok || data.ok === false) {
          if (statusEl) statusEl.textContent = data.message || 'Could not update cart.';
          return null;
        }
        render(data);
        return data;
      } catch {
        if (statusEl) statusEl.textContent = 'Network error. Please try again.';
        return null;
      }
    };

    const loadCart = async () => {
      if (!urls.get) return;
      try {
        const res = await fetch(urls.get, { credentials: 'same-origin' });
        const data = await res.json().catch(() => ({}));
        if (res.ok) render(data);
      } catch {}
    };

    const open = (trigger) => {
      lastFocused = trigger || document.activeElement;
      drawer.classList.add('is-open');
      drawer.setAttribute('aria-hidden', 'false');
      document.body.classList.add('is-locked');
      openers.forEach((el) => el.setAttribute('aria-expanded', 'true'));
      const focusable = drawer.querySelector('button, a');
      if (focusable) focusable.focus();
    };

    const close = () => {
      if (!drawer.classList.contains('is-open')) return;
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('is-locked');
      openers.forEach((el) => el.setAttribute('aria-expanded', 'false'));
      if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
    };

    openers.forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        open(btn);
        loadCart();
      });
    });

    closers.forEach((btn) => btn.addEventListener('click', close));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) close();
    });

    // Sync header cart badge on every page load so navigation never shows stale 0
    loadCart();

    window.almernaCartDrawer = {
      open,
      close,
      addItem: async (payload) => {
        const res = await postAction(urls.add, payload);
        open();
        return res;
      },
    };
  };

  const setupAuthViews = () => {
    const shell = document.querySelector('[data-auth-shell]');
    if (!shell) return;

    const views = shell.querySelectorAll('[data-auth-view]');
    const show = (name) => {
      views.forEach((v) => v.classList.toggle('is-active', v.dataset.authView === name));
    };

    shell.querySelectorAll('[data-auth-switch]').forEach((btn) => {
      btn.addEventListener('click', () => show(btn.dataset.authSwitch || 'login'));
    });

    const recoverForm = shell.querySelector('[data-recover-form]');
    const recoverStatus = shell.querySelector('[data-recover-status]');
    const sentMsg = shell.querySelector('[data-recover-sent-msg]');
    const resendBtn = shell.querySelector('[data-recover-resend]');
    let lastEmail = '';
    let timerId = null;

    const startCooldown = () => {
      if (!resendBtn) return;
      let sec = 60;
      resendBtn.disabled = true;
      clearInterval(timerId);
      timerId = window.setInterval(() => {
        sec -= 1;
        if (sec <= 0) {
          clearInterval(timerId);
          resendBtn.disabled = false;
          resendBtn.textContent = 'Resend email';
        } else {
          resendBtn.textContent = `Resend in ${sec}s`;
        }
      }, 1000);
    };

    const submitRecover = async (email) => {
      const endpoint = recoverForm?.dataset.endpoint;
      if (!endpoint) return;
      try {
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email }),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          if (recoverStatus) recoverStatus.textContent = data.message || 'Please enter a valid email.';
          return;
        }
        if (sentMsg && data.message) sentMsg.textContent = data.message;
        show('recover-sent');
        startCooldown();
      } catch {
        if (recoverStatus) recoverStatus.textContent = 'Network error. Please try again.';
      }
    };

    recoverForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = recoverForm.querySelector('input[type="email"]');
      const email = (input?.value || '').trim();
      if (!email || !email.includes('@')) {
        if (recoverStatus) recoverStatus.textContent = 'Please enter a valid email address.';
        return;
      }
      lastEmail = email;
      if (recoverStatus) recoverStatus.textContent = 'Sending...';
      submitRecover(email);
    });

    resendBtn?.addEventListener('click', () => {
      if (lastEmail) submitRecover(lastEmail);
    });
  };

  const init = () => {
    setupDrawer();
    setupSearch();
    setupFooterAccordion();
    setupNewsletter();
    setupCarousels();
    setupCartDrawer();
    setupAuthViews();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

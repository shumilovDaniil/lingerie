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
    const panel = document.querySelector('[data-search-panel]');
    if (!panel) return;
    const toggles = document.querySelectorAll('[data-search-toggle]');

    const toggle = (btn) => {
      const willOpen = panel.hidden;
      panel.hidden = !willOpen;
      toggles.forEach((el) => el.setAttribute('aria-expanded', String(willOpen)));
      if (willOpen) {
        const input = panel.querySelector('input[type="search"], input[type="text"]');
        if (input) input.focus();
      } else if (btn) {
        btn.focus();
      }
    };

    toggles.forEach((btn) => {
      btn.addEventListener('click', () => toggle(btn));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !panel.hidden) {
        panel.hidden = true;
        toggles.forEach((el) => el.setAttribute('aria-expanded', 'false'));
      }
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

  const init = () => {
    setupDrawer();
    setupSearch();
    setupFooterAccordion();
    setupNewsletter();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

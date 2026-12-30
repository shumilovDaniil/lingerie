(() => {
  'use strict';

  const cfg = window.almernaConfig || {};

  const updateWishlistBadge = (count) => {
    document.querySelectorAll('[data-wishlist-count]').forEach((el) => {
      const n = Math.max(0, Number(count) || 0);
      el.dataset.count = String(n);
      el.textContent = String(n);
    });
  };

  const setupWishlist = () => {
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('[data-wishlist-toggle]');
      if (!btn) return;
      e.preventDefault();

      const productId = Number(btn.dataset.productId || 0);
      if (!productId || !cfg.wishlistUrl) return;

      btn.disabled = true;
      try {
        const res = await fetch(cfg.wishlistUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': cfg.nonce || '',
          },
          body: JSON.stringify({ product_id: productId }),
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
          const pressed = Boolean(data.added);
          document.querySelectorAll(`[data-wishlist-toggle][data-product-id="${productId}"]`).forEach((el) => {
            el.setAttribute('aria-pressed', String(pressed));
            el.setAttribute('aria-label', pressed ? 'Remove from wishlist' : 'Add to wishlist');
          });
          updateWishlistBadge(data.count);
        }
      } finally {
        btn.disabled = false;
      }
    });

    if (cfg.wishlistCount !== undefined) {
      updateWishlistBadge(cfg.wishlistCount);
    }
  };

  const setupViewToggle = () => {
    const grid = document.querySelector('[data-product-grid]');
    const buttons = document.querySelectorAll('[data-view-set]');
    if (!grid || !buttons.length) return;

    const apply = (view) => {
      const safe = view === '1' ? '1' : '2';
      grid.dataset.view = safe;
      buttons.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.viewSet === safe)));
      try {
        localStorage.setItem('almerna_catalog_view', safe);
      } catch {}
    };

    try {
      const saved = localStorage.getItem('almerna_catalog_view');
      if (saved === '1' || saved === '2') apply(saved);
    } catch {}

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => apply(btn.dataset.viewSet));
    });
  };

  const setupFilterDropdowns = () => {
    const dropdowns = document.querySelectorAll('.filter-dd');
    if (!dropdowns.length) return;

    document.addEventListener('click', (e) => {
      dropdowns.forEach((dd) => {
        if (dd.open && !dd.contains(e.target)) {
          dd.removeAttribute('open');
        }
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key !== 'Escape') return;
      dropdowns.forEach((dd) => {
        if (dd.open) dd.removeAttribute('open');
      });
    });
  };

  const setupLoadMore = () => {
    const btn = document.querySelector('[data-load-more]');
    const grid = document.querySelector('[data-product-grid]');
    if (!btn || !grid || !cfg.productsUrl) return;

    const fallback = document.querySelector('[data-pagination-fallback]');
    if (fallback) fallback.hidden = true;

    btn.addEventListener('click', async () => {
      const nextPage = Number(btn.dataset.nextPage || 0);
      const maxPage = Number(btn.dataset.maxPage || 0);
      if (!nextPage || nextPage > maxPage) {
        btn.hidden = true;
        return;
      }

      const params = new URLSearchParams(window.location.search);
      params.set('page', String(nextPage));
      params.set('per_page', btn.dataset.perPage || '9');
      if (btn.dataset.category) params.set('category', btn.dataset.category);

      btn.disabled = true;
      btn.setAttribute('aria-busy', 'true');
      const originalText = btn.textContent;
      btn.textContent = 'Loading...';

      try {
        const res = await fetch(`${cfg.productsUrl}?${params.toString()}`);
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.html) {
          grid.insertAdjacentHTML('beforeend', data.html);
          if (data.hasMore) {
            btn.dataset.nextPage = String(nextPage + 1);
            btn.textContent = originalText;
            btn.disabled = false;
          } else {
            btn.remove();
          }
        } else {
          btn.textContent = originalText;
          btn.disabled = false;
        }
      } catch {
        btn.textContent = originalText;
        btn.disabled = false;
      } finally {
        btn.removeAttribute('aria-busy');
      }
    });
  };

  const setupProductGalleryAndPickers = () => {
    const thumbBtns = document.querySelectorAll('[data-gallery-jump]');
    const dotBtns = document.querySelectorAll('[data-gallery-dot]');
    const shots = document.querySelectorAll('[data-gallery-shot]');
    if (thumbBtns.length && shots.length) {
      const setActive = (id) => {
        thumbBtns.forEach((b) => b.classList.toggle('is-active', b.dataset.galleryJump === id));
        dotBtns.forEach((d) => d.classList.toggle('is-active', d.dataset.galleryJump === id));
      };

      thumbBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
          const target = document.getElementById(btn.dataset.galleryJump || '');
          if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'start' });
          }
          setActive(btn.dataset.galleryJump || '');
        });
      });

      if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
          const visible = entries.find((e) => e.isIntersecting);
          if (!visible) return;
          setActive(visible.target.id);
        }, { rootMargin: '-25% 0px -45% 0px', threshold: 0.4 });
        shots.forEach((s) => io.observe(s));
      }
    }

    const colorValue = document.querySelector('[data-selected-color]');
    document.querySelectorAll('[data-color-option]').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('[data-color-option]').forEach((b) => {
          b.classList.remove('is-active');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');
        if (colorValue) colorValue.textContent = btn.dataset.colorOption || '';
      });
    });

    document.querySelectorAll('[data-size-option]').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('[data-size-option]').forEach((b) => {
          b.classList.remove('is-active');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');
      });
    });
  };

  const init = () => {
    setupWishlist();
    setupViewToggle();
    setupFilterDropdowns();
    setupLoadMore();
    setupProductGalleryAndPickers();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

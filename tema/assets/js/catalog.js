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

    const root = document.querySelector('[data-product-root]');
    const isVariable = root?.dataset.productType === 'variable';
    let variations = [];
    if (isVariable && root.dataset.variations) {
      try {
        variations = JSON.parse(root.dataset.variations) || [];
      } catch {
        variations = [];
      }
    }

    const colorValue = document.querySelector('[data-selected-color]');
    const skuEl = document.querySelector('[data-product-sku]');
    const priceEl = document.querySelector('[data-product-price]');
    const cartForm = root?.querySelector('form.cart');
    const addBtn = cartForm?.querySelector('.single_add_to_cart_button');

    const getSelectedSlug = (selector, attr) => {
      const active = document.querySelector(`${selector}.is-active`);
      return active ? (active.getAttribute(attr) || '') : '';
    };

    const syncVariation = () => {
      if (!isVariable || !variations.length) return null;
      const colorSlug = getSelectedSlug('[data-color-option]', 'data-color-slug');
      const sizeSlug = getSelectedSlug('[data-size-option]', 'data-size-slug');

      // Sync WooCommerce hidden <select> elements if present
      if (cartForm) {
        const cSel = cartForm.querySelector('select[name="attribute_pa_color"]');
        const sSel = cartForm.querySelector('select[name="attribute_pa_size"]');
        if (cSel && colorSlug) { cSel.value = colorSlug; cSel.dispatchEvent(new Event('change', { bubbles: true })); }
        if (sSel && sizeSlug) { sSel.value = sizeSlug; sSel.dispatchEvent(new Event('change', { bubbles: true })); }
      }

      const match = variations.find((v) => {
        const vc = (v.attributes?.attribute_pa_color || '');
        const vs = (v.attributes?.attribute_pa_size || '');
        return (!colorSlug || !vc || vc === colorSlug) && (!sizeSlug || !vs || vs === sizeSlug);
      });

      if (!match) {
        if (addBtn) {
          addBtn.disabled = true;
          addBtn.textContent = 'Unavailable';
        }
        return null;
      }

      const varInput = cartForm?.querySelector('input[name="variation_id"]');
      if (varInput) varInput.value = String(match.variation_id);
      if (skuEl && match.sku) skuEl.textContent = match.sku;
      if (priceEl && match.display_price) {
        priceEl.textContent = '';
        if (match.is_on_sale && match.regular_price) {
          const del = document.createElement('del');
          del.textContent = match.regular_price;
          priceEl.appendChild(del);
          const ins = document.createElement('ins');
          ins.textContent = match.display_price;
          priceEl.appendChild(ins);
        } else {
          priceEl.textContent = match.display_price;
        }
      }
      if (addBtn) {
        addBtn.disabled = !match.in_stock;
        addBtn.classList.remove('disabled', 'wc-variation-selection-needed');
        addBtn.textContent = match.in_stock ? `Add to bag · ${match.display_price}` : 'Out of stock';
      }
      return match;
    };

    document.querySelectorAll('[data-color-option]').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('[data-color-option]').forEach((b) => {
          b.classList.remove('is-active');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');
        if (colorValue) colorValue.textContent = btn.dataset.colorOption || '';
        syncVariation();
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
        syncVariation();
      });
    });

    if (isVariable) syncVariation();

    // Progressive enhancement: intercept Add to Cart -> REST + slide open Cart Drawer
    if (cartForm && root) {
      cartForm.addEventListener('submit', async (e) => {
        if (!window.almernaCartDrawer) return;
        e.preventDefault();

        const productId = Number(root.dataset.productId || 0);
        if (!productId) return;

        let variationId = 0;
        let variation = {};
        if (isVariable) {
          const match = syncVariation();
          if (!match || !match.in_stock) return;
          variationId = Number(match.variation_id);
          variation = {
            attribute_pa_color: getSelectedSlug('[data-color-option]', 'data-color-slug'),
            attribute_pa_size: getSelectedSlug('[data-size-option]', 'data-size-slug'),
          };
        }

        if (addBtn) addBtn.disabled = true;
        try {
          await window.almernaCartDrawer.addItem({
            product_id: productId,
            quantity: 1,
            variation_id: variationId,
            variation,
          });
        } finally {
          if (addBtn) addBtn.disabled = false;
        }
      });
    }
  };

  const setupPdpSlider = () => {
    const root = document.querySelector('[data-pdp-slider]');
    if (!root) return;

    const track = root.querySelector('.pdp-slider__track');
    const slides = Array.from(root.querySelectorAll('[data-pdp-slide]'));
    const prev = root.querySelector('[data-pdp-prev]');
    const next = root.querySelector('[data-pdp-next]');
    if (!track || !slides.length) return;

    let active = Math.max(0, slides.findIndex((s) => s.classList.contains('is-active')));

    const setActive = (idx) => {
      active = (idx + slides.length) % slides.length;
      slides.forEach((s, i) => {
        s.classList.toggle('is-active', i === active);
        s.setAttribute('aria-current', i === active ? 'true' : 'false');
      });

      // Reorder visually on desktop so the active slide smoothly centers!
      const isDesktop = window.matchMedia('(min-width: 768px)').matches;
      if (isDesktop && slides.length === 3) {
        const left = (active + 2) % 3;
        const right = (active + 1) % 3;
        slides[left].style.order = '1';
        slides[active].style.order = '2';
        slides[right].style.order = '3';
      } else {
        slides.forEach((s) => { s.style.order = ''; });
        slides[active].scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
      }
    };

    slides.forEach((slide, i) => {
      slide.addEventListener('click', () => setActive(i));
    });
    prev?.addEventListener('click', () => setActive(active - 1));
    next?.addEventListener('click', () => setActive(active + 1));
    setActive(active);
  };

  const init = () => {
    setupWishlist();
    setupViewToggle();
    setupFilterDropdowns();
    setupLoadMore();
    setupProductGalleryAndPickers();
    setupPdpSlider();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

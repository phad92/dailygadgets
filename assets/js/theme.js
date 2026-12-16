/**
 * DailyGadget Theme JavaScript v2.0
 * Dependency-free vanilla JS (with jQuery wc_cart_fragments compatibility)
 * for drawers, Quick View modal, Wishlist, Predictive Search,
 * Homepage Tabs, and AJAX Mini-Cart updates.
 */

(function () {
  'use strict';

  const dgData = window.dgThemeData || {};
  const WISHLIST_KEY = 'dailygadget_wishlist_items';

  document.addEventListener('DOMContentLoaded', function () {
    initAnnouncementDismiss();
    initMobileNav();
    initStickyHeader();
    initDrawersAndModal();
    initWishlist();
    initPredictiveSearch();
    initHomepageTabs();
    initMiniCartQuantity();
    initQuickView();
    initWhatsAppOrder();
    initSingleProductQuantityStepper();
  });

  /* -------------------------------------------------------------------------
   * 0. Dismissible Announcement Bar
   * ------------------------------------------------------------------------- */
  function initAnnouncementDismiss() {
    const bar = document.querySelector('.dg-announcement-bar');
    if (!bar) return;

    try {
      if (sessionStorage.getItem('dg_announcement_dismissed') === '1') {
        bar.style.display = 'none';
        return;
      }
    } catch (e) {}

    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.dg-announcement-dismiss, [data-dismiss-announcement], #dg-announcement-close');
      if (!btn) return;
      e.preventDefault();
      bar.style.display = 'none';
      try {
        sessionStorage.setItem('dg_announcement_dismissed', '1');
      } catch (err) {}
    });
  }

  /* -------------------------------------------------------------------------
   * Helpers: AJAX & WooCommerce Fragments
   * ------------------------------------------------------------------------- */
  function postAjax(action, params) {
    if (!dgData.ajaxUrl) {
      return Promise.reject(new Error('ajaxUrl is not configured'));
    }

    const body = new URLSearchParams();
    body.append('action', action);
    if (dgData.nonce) {
      body.append('nonce', dgData.nonce);
    }

    Object.keys(params || {}).forEach(function (key) {
      const val = params[key];
      if (Array.isArray(val)) {
        val.forEach(function (item) {
          body.append(key + '[]', item);
        });
      } else if (val !== undefined && val !== null && typeof val === 'object') {
        Object.keys(val).forEach(function (subKey) {
          body.append(key + '[' + subKey + ']', val[subKey]);
        });
      } else if (val !== undefined && val !== null) {
        body.append(key, String(val));
      }
    });

    return fetch(dgData.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
      },
      body: body.toString(),
    }).then(function (res) {
      return res.json();
    });
  }

  function applyCartFragments(fragments) {
    if (!fragments || typeof fragments !== 'object') return;

    Object.keys(fragments).forEach(function (selector) {
      const html = fragments[selector];
      const targets = document.querySelectorAll(selector);
      targets.forEach(function (el) {
        const template = document.createElement('template');
        template.innerHTML = html.trim();
        const nextEl = template.content.firstElementChild;
        if (nextEl && el.parentNode) {
          el.parentNode.replaceChild(nextEl, el);
        } else {
          el.innerHTML = html;
        }
      });
    });

    if (typeof window.jQuery !== 'undefined') {
      window.jQuery(document.body).trigger('wc_fragments_refreshed');
    }
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  /* -------------------------------------------------------------------------
   * 1. Mobile Menu Navigation Drawer
   * ------------------------------------------------------------------------- */
  function initMobileNav() {
    const toggleBtns = document.querySelectorAll('.dg-mobile-toggle, .dg-mobile-menu-trigger');
    const mobileDrawer = document.querySelector('.dg-mobile-menu-drawer');
    const drawerOverlay = document.querySelector('.dg-mobile-overlay');
    const closeBtn = document.querySelector('.dg-mobile-menu-close');

    if (!mobileDrawer) return;

    function openDrawer(e) {
      if (e) {
        e.preventDefault();
        e.stopPropagation();
      }
      mobileDrawer.classList.add('active');
      if (drawerOverlay) drawerOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeDrawer(e) {
      if (e) {
        e.preventDefault();
        e.stopPropagation();
      }
      mobileDrawer.classList.remove('active');
      if (drawerOverlay) drawerOverlay.classList.remove('active');
      document.body.style.overflow = '';
    }

    toggleBtns.forEach(function (btn) {
      btn.addEventListener('click', openDrawer);
    });

    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mobileDrawer.classList.contains('active')) {
        closeDrawer(e);
      }
    });
  }

  /* -------------------------------------------------------------------------
   * 2. Sticky Header Elevation
   * ------------------------------------------------------------------------- */
  function initStickyHeader() {
    const header = document.querySelector('.dg-site-header');
    if (!header) return;

    window.addEventListener(
      'scroll',
      function () {
        if (window.scrollY > 20) {
          header.classList.add('is-scrolled');
        } else {
          header.classList.remove('is-scrolled');
        }
      },
      { passive: true }
    );
  }

  /* -------------------------------------------------------------------------
   * 3. Slide-Over Drawers (#dg-minicart-drawer, #dg-wishlist-drawer) & Backdrop
   * ------------------------------------------------------------------------- */
  function openOverlayElement(el) {
    const backdrop = document.getElementById('dg-drawer-backdrop');
    closeAllOverlays();
    if (!el) return;
    el.classList.add('active', 'is-open');
    el.setAttribute('aria-hidden', 'false');
    if (backdrop) {
      backdrop.classList.add('active', 'is-open');
      backdrop.setAttribute('aria-hidden', 'false');
    }
    document.body.style.overflow = 'hidden';
  }

  function closeAllOverlays() {
    const backdrop = document.getElementById('dg-drawer-backdrop');
    const panels = document.querySelectorAll('#dg-minicart-drawer, #dg-wishlist-drawer, #dg-quickview-modal, .dg-cart-drawer');
    panels.forEach(function (panel) {
      panel.classList.remove('active', 'is-open');
      panel.setAttribute('aria-hidden', 'true');
    });
    if (backdrop) {
      backdrop.classList.remove('active', 'is-open');
      backdrop.setAttribute('aria-hidden', 'true');
    }
    document.body.style.overflow = '';
  }

  function initDrawersAndModal() {
    const backdrop = document.getElementById('dg-drawer-backdrop');

    // Delegated triggers for Mini-Cart, Wishlist, and Close buttons
    document.addEventListener('click', function (e) {
      const miniCartTrigger = e.target.closest('.dg-open-minicart, .dg-cart-toggle-btn');
      if (miniCartTrigger) {
        e.preventDefault();
        const drawer = document.getElementById('dg-minicart-drawer') || document.querySelector('.dg-cart-drawer');
        openOverlayElement(drawer);
        return;
      }

      const wishlistTrigger = e.target.closest('.dg-open-wishlist, .dg-wishlist-toggle-btn');
      if (wishlistTrigger) {
        e.preventDefault();
        const drawer = document.getElementById('dg-wishlist-drawer');
        openOverlayElement(drawer);
        loadWishlistDrawer();
        return;
      }

      const closeBtn = e.target.closest('.dg-drawer-close, .dg-modal-close');
      if (closeBtn) {
        e.preventDefault();
        closeAllOverlays();
      }
    });

    if (backdrop) {
      backdrop.addEventListener('click', closeAllOverlays);
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeAllOverlays();
      }
    });

    // WooCommerce jQuery added_to_cart event -> auto-open Mini-Cart drawer
    if (typeof window.jQuery !== 'undefined') {
      window.jQuery(document.body).on('added_to_cart', function () {
        const drawer = document.getElementById('dg-minicart-drawer') || document.querySelector('.dg-cart-drawer');
        openOverlayElement(drawer);
      });
    }
  }

  /* -------------------------------------------------------------------------
   * 4. Wishlist (localStorage + Badge Sync + Drawer Hydration)
   * ------------------------------------------------------------------------- */
  function getWishlist() {
    try {
      const stored = localStorage.getItem(WISHLIST_KEY);
      const parsed = stored ? JSON.parse(stored) : [];
      return Array.isArray(parsed) ? parsed.map(String) : [];
    } catch (e) {
      return [];
    }
  }

  function saveWishlist(items) {
    const unique = Array.from(new Set(items.map(String)));
    try {
      localStorage.setItem(WISHLIST_KEY, JSON.stringify(unique));
    } catch (e) {}
    syncWishlistUI(unique);
  }

  function syncWishlistUI(items) {
    const list = items || getWishlist();
    document.querySelectorAll('.dg-wishlist-count').forEach(function (badge) {
      badge.textContent = String(list.length);
    });

    document.querySelectorAll('.dg-wishlist-toggle, .dg-btn-favorite-toggle, .dg-card-favorite-btn').forEach(function (btn) {
      const id = btn.getAttribute('data-product-id');
      if (!id) return;
      const active = list.indexOf(String(id)) > -1;
      btn.classList.toggle('is-favorited', active);
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
  }

  function loadWishlistDrawer() {
    const container = document.getElementById('dg-wishlist-drawer-body');
    if (!container) return;

    const ids = getWishlist();
    if (!ids.length) {
      renderEmptyWishlist(container);
      return;
    }

    container.innerHTML = '<div class="dg-drawer-loading">Loading wishlist...</div>';

    postAjax('dg_get_wishlist_products', { product_ids: ids })
      .then(function (res) {
        if (res && res.success && res.data && res.data.html) {
          container.innerHTML = res.data.html;
          syncWishlistUI();
        } else {
          renderEmptyWishlist(container);
        }
      })
      .catch(function () {
        renderEmptyWishlist(container);
      });
  }

  function renderEmptyWishlist(container) {
    container.innerHTML =
      '<div class="dg-wishlist-empty">' +
      '<p>Your wishlist is empty. Tap the heart icon on any product to save it for later.</p>' +
      '</div>';
  }

  function initWishlist() {
    syncWishlistUI();

    document.addEventListener('click', function (e) {
      const toggleBtn = e.target.closest('.dg-wishlist-toggle, .dg-btn-favorite-toggle, .dg-card-favorite-btn');
      if (toggleBtn) {
        e.preventDefault();
        e.stopPropagation();

        const prodId = toggleBtn.getAttribute('data-product-id');
        if (!prodId) return;

        const list = getWishlist();
        const idx = list.indexOf(String(prodId));
        if (idx > -1) {
          list.splice(idx, 1);
        } else {
          list.push(String(prodId));
        }
        saveWishlist(list);

        const wishlistDrawer = document.getElementById('dg-wishlist-drawer');
        if (wishlistDrawer && wishlistDrawer.classList.contains('active')) {
          loadWishlistDrawer();
        }
        return;
      }

      const addCartBtn = e.target.closest('.dg-wishlist-add-cart');
      if (addCartBtn) {
        e.preventDefault();
        const prodId = addCartBtn.getAttribute('data-product-id');
        if (!prodId) return;

        addCartBtn.disabled = true;
        postAjax('dg_ajax_add_to_cart', { product_id: prodId, quantity: 1 })
          .then(function (res) {
            addCartBtn.disabled = false;
            if (res && res.success && res.data) {
              applyCartFragments(res.data.fragments);
              const miniCart = document.getElementById('dg-minicart-drawer') || document.querySelector('.dg-cart-drawer');
              openOverlayElement(miniCart);
            }
          })
          .catch(function () {
            addCartBtn.disabled = false;
          });
      }
    });
  }

  /* -------------------------------------------------------------------------
   * 5. Debounced Predictive Search (.dg-search-form / .dg-search-input / .dg-search-results)
   * ------------------------------------------------------------------------- */
  function initPredictiveSearch() {
    const forms = document.querySelectorAll('.dg-search-form');
    if (!forms.length) return;

    forms.forEach(function (form) {
      const input = form.querySelector('.dg-search-input');
      let resultsBox = form.querySelector('.dg-search-results') || (form.parentElement && form.parentElement.querySelector('.dg-search-results'));

      if (!input) return;
      if (!resultsBox) {
        resultsBox = document.createElement('div');
        resultsBox.className = 'dg-search-results';
        form.appendChild(resultsBox);
      }

      let timer = null;

      input.addEventListener('input', function () {
        const query = input.value.trim();
        clearTimeout(timer);

        if (query.length < 2) {
          resultsBox.innerHTML = '';
          resultsBox.classList.remove('is-visible');
          return;
        }

        timer = setTimeout(function () {
          resultsBox.innerHTML = '<div class="dg-search-status">Searching...</div>';
          resultsBox.classList.add('is-visible');

          postAjax('dg_predictive_search', { query: query })
            .then(function (res) {
              if (!res || !res.success || !res.data) {
                resultsBox.innerHTML = '<div class="dg-search-status">No products found.</div>';
                return;
              }

              const products = res.data.products || [];
              if (!products.length) {
                resultsBox.innerHTML = '<div class="dg-search-status">No matching products found.</div>';
                return;
              }

              let html = '<ul class="dg-search-results-list">';
              products.forEach(function (item) {
                html +=
                  '<li class="dg-search-result-item">' +
                  '<a href="' + escapeHtml(item.url) + '" class="dg-search-result-link">' +
                  '<img src="' + escapeHtml(item.thumbnail) + '" alt="' + escapeHtml(item.title) + '" class="dg-search-result-thumb" />' +
                  '<div class="dg-search-result-info">' +
                  '<span class="dg-search-result-title">' + escapeHtml(item.title) + '</span>' +
                  '<span class="dg-search-result-price">' + item.price_html + '</span>' +
                  '</div>' +
                  '</a>' +
                  '</li>';
              });
              html += '</ul>';

              if (res.data.searchUrl) {
                html +=
                  '<a href="' + escapeHtml(res.data.searchUrl) + '" class="dg-search-view-all">View all results &rarr;</a>';
              }

              resultsBox.innerHTML = html;
            })
            .catch(function () {
              resultsBox.innerHTML = '';
              resultsBox.classList.remove('is-visible');
            });
        }, 280);
      });

      document.addEventListener('click', function (e) {
        if (!form.contains(e.target) && !resultsBox.contains(e.target)) {
          resultsBox.classList.remove('is-visible');
        }
      });

      input.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          resultsBox.classList.remove('is-visible');
        }
      });
    });
  }

  /* -------------------------------------------------------------------------
   * 6. Homepage Tabbed Products (.dg-tabs-nav / .dg-tab-btn)
   * ------------------------------------------------------------------------- */
  function initHomepageTabs() {
    document.addEventListener('click', function (e) {
      const tabBtn = e.target.closest('.dg-tabs-nav .dg-tab-btn');
      if (!tabBtn) return;

      e.preventDefault();
      const tabKey = tabBtn.getAttribute('data-tab');
      if (!tabKey) return;

      const nav = tabBtn.closest('.dg-tabs-nav');
      const section = tabBtn.closest('section') || document;
      const grid =
        section.querySelector('#dg-tabbed-products-grid') ||
        section.querySelector('.dg-products-grid') ||
        section.querySelector('ul.products');

      if (!grid) return;

      if (nav) {
        nav.querySelectorAll('.dg-tab-btn').forEach(function (btn) {
          btn.classList.remove('is-active', 'active');
          btn.setAttribute('aria-selected', 'false');
        });
      }
      tabBtn.classList.add('is-active', 'active');
      tabBtn.setAttribute('aria-selected', 'true');

      grid.classList.add('is-loading');

      postAjax('dg_filter_products_tab', { tab: tabKey, limit: 8 })
        .then(function (res) {
          grid.classList.remove('is-loading');
          if (res && res.success && res.data && typeof res.data.html === 'string') {
            grid.innerHTML = res.data.html;
            syncWishlistUI();
          }
        })
        .catch(function () {
          grid.classList.remove('is-loading');
        });
    });
  }

  /* -------------------------------------------------------------------------
   * 7. AJAX Mini-Cart Quantity (+/-) Updates
   * ------------------------------------------------------------------------- */
  function initMiniCartQuantity() {
    document.addEventListener('click', function (e) {
      const qtyBtn = e.target.closest('.dg-qty-btn');
      if (!qtyBtn) return;

      e.preventDefault();
      const cartKey = qtyBtn.getAttribute('data-cart-item-key');
      const nextQty = parseInt(qtyBtn.getAttribute('data-qty'), 10);

      if (!cartKey || isNaN(nextQty)) return;

      const row = qtyBtn.closest('.dg-mini-cart-row');
      if (row) row.classList.add('is-updating');

      postAjax('dg_update_cart_item', {
        cart_item_key: cartKey,
        quantity: nextQty,
      })
        .then(function (res) {
          if (res && res.success && res.data) {
            applyCartFragments(res.data.fragments);
          } else if (row) {
            row.classList.remove('is-updating');
          }
        })
        .catch(function () {
          if (row) row.classList.remove('is-updating');
        });
    });
  }

  /* -------------------------------------------------------------------------
   * 8. Quick View Modal (.dg-quickview-btn[data-product-id])
   * ------------------------------------------------------------------------- */
  function initQuickView() {
    document.addEventListener('click', function (e) {
      const qvBtn = e.target.closest('.dg-quickview-btn');
      if (!qvBtn) return;

      e.preventDefault();
      e.stopPropagation();

      const productId = qvBtn.getAttribute('data-product-id');
      const modal = document.getElementById('dg-quickview-modal');
      const body = document.getElementById('dg-quickview-body');
      if (!productId || !modal || !body) return;

      body.innerHTML = '<div class="dg-quickview-loading">Loading product details...</div>';
      openOverlayElement(modal);

      postAjax('dg_quick_view', { product_id: productId })
        .then(function (res) {
          if (!res || !res.success || !res.data) {
            body.innerHTML = '<p class="dg-quickview-error">Unable to load product details.</p>';
            return;
          }
          renderQuickViewContent(body, res.data);
        })
        .catch(function () {
          body.innerHTML = '<p class="dg-quickview-error">Unable to load product details.</p>';
        });
    });
  }

  function renderQuickViewContent(container, product) {
    const gallery = product.gallery || [];
    const mainImg = gallery[0] || { url: '', alt: product.title };

    let thumbsHtml = '';
    if (gallery.length > 1) {
      thumbsHtml = '<div class="dg-qv-thumbs">';
      gallery.forEach(function (img, index) {
        thumbsHtml +=
          '<button type="button" class="dg-qv-thumb' +
          (index === 0 ? ' is-active' : '') +
          '" data-img-url="' +
          escapeHtml(img.url) +
          '">' +
          '<img src="' +
          escapeHtml(img.url) +
          '" alt="' +
          escapeHtml(img.alt) +
          '" />' +
          '</button>';
      });
      thumbsHtml += '</div>';
    }

    let attributesHtml = '';
    if (product.attributes && product.attributes.length) {
      attributesHtml += '<div class="dg-qv-variations">';
      product.attributes.forEach(function (attr) {
        attributesHtml += '<div class="dg-qv-attr-group" data-attr-name="attribute_' + escapeHtml(attr.name) + '">';
        attributesHtml += '<label class="dg-qv-attr-label">' + escapeHtml(attr.label) + '</label>';
        attributesHtml += '<div class="dg-qv-attr-options">';
        (attr.options || []).forEach(function (opt, idx) {
          const isFirst = idx === 0;
          if (opt.color) {
            attributesHtml +=
              '<button type="button" class="dg-qv-swatch dg-qv-swatch-color' +
              (isFirst ? ' is-selected' : '') +
              '" data-value="' +
              escapeHtml(opt.slug) +
              '" style="background-color:' +
              escapeHtml(opt.color) +
              ';" title="' +
              escapeHtml(opt.name) +
              '"></button>';
          } else {
            attributesHtml +=
              '<button type="button" class="dg-qv-swatch dg-qv-swatch-text' +
              (isFirst ? ' is-selected' : '') +
              '" data-value="' +
              escapeHtml(opt.slug) +
              '">' +
              escapeHtml(opt.name) +
              '</button>';
          }
        });
        attributesHtml += '</div></div>';
      });
      attributesHtml += '</div>';
    }

    const stockClass = product.in_stock ? 'dg-stock-in' : 'dg-stock-out';
    const waHtml = product.whatsapp_url
      ? '<a href="' +
        escapeHtml(product.whatsapp_url) +
        '" target="_blank" rel="noopener noreferrer" class="dg-btn dg-btn-whatsapp dg-qv-wa-btn">Order via WhatsApp</a>'
      : '';

    container.innerHTML =
      '<div class="dg-qv-grid">' +
      '<div class="dg-qv-gallery">' +
      '<div class="dg-qv-main-img-wrap"><img src="' +
      escapeHtml(mainImg.url) +
      '" alt="' +
      escapeHtml(mainImg.alt) +
      '" class="dg-qv-main-img" /></div>' +
      thumbsHtml +
      '</div>' +
      '<div class="dg-qv-summary">' +
      '<span class="dg-stock-badge ' +
      stockClass +
      '">' +
      escapeHtml(product.stock_label) +
      '</span>' +
      '<h2 class="dg-qv-title"><a href="' +
      escapeHtml(product.url) +
      '">' +
      escapeHtml(product.title) +
      '</a></h2>' +
      (product.rating_html ? '<div class="dg-qv-rating">' + product.rating_html + '</div>' : '') +
      '<div class="dg-qv-price">' +
      product.price_html +
      '</div>' +
      (product.short_description ? '<div class="dg-qv-desc">' + product.short_description + '</div>' : '') +
      attributesHtml +
      '<div class="dg-qv-purchase-row">' +
      '<input type="number" class="dg-qv-qty" value="1" min="1" max="99" aria-label="Quantity" />' +
      '<button type="button" class="dg-btn dg-btn-primary dg-qv-add-to-cart" data-product-id="' +
      escapeHtml(product.id) +
      '"' +
      (product.in_stock ? '' : ' disabled') +
      '>Add to Cart</button>' +
      '<button type="button" class="dg-wishlist-toggle dg-btn-favorite-toggle" data-product-id="' +
      escapeHtml(product.id) +
      '" aria-label="Save to Wishlist">&hearts;</button>' +
      '</div>' +
      '<div class="dg-qv-secondary-actions">' +
      waHtml +
      '<a href="' +
      escapeHtml(product.url) +
      '" class="dg-qv-full-link">View Full Details &rarr;</a>' +
      '</div>' +
      '<div class="dg-qv-feedback" aria-live="polite"></div>' +
      '</div>' +
      '</div>';

    syncWishlistUI();

    // Gallery thumbnail switching
    container.querySelectorAll('.dg-qv-thumb').forEach(function (thumb) {
      thumb.addEventListener('click', function () {
        const mainImgEl = container.querySelector('.dg-qv-main-img');
        if (mainImgEl) mainImgEl.src = thumb.getAttribute('data-img-url');
        container.querySelectorAll('.dg-qv-thumb').forEach(function (t) {
          t.classList.remove('is-active');
        });
        thumb.classList.add('is-active');
      });
    });

    // Variation swatch selection
    container.querySelectorAll('.dg-qv-swatch').forEach(function (swatch) {
      swatch.addEventListener('click', function () {
        const group = swatch.closest('.dg-qv-attr-group');
        if (!group) return;
        group.querySelectorAll('.dg-qv-swatch').forEach(function (s) {
          s.classList.remove('is-selected');
        });
        swatch.classList.add('is-selected');
      });
    });

    // Quick View AJAX Add to Cart
    const addBtn = container.querySelector('.dg-qv-add-to-cart');
    if (addBtn) {
      addBtn.addEventListener('click', function () {
        const qtyInput = container.querySelector('.dg-qv-qty');
        const qty = qtyInput ? Math.max(1, parseInt(qtyInput.value, 10) || 1) : 1;
        const feedback = container.querySelector('.dg-qv-feedback');

        const selectedAttrs = {};
        container.querySelectorAll('.dg-qv-attr-group').forEach(function (group) {
          const attrName = group.getAttribute('data-attr-name');
          const selected = group.querySelector('.dg-qv-swatch.is-selected');
          if (attrName && selected) {
            selectedAttrs[attrName] = selected.getAttribute('data-value');
          }
        });

        let variationId = 0;
        if (product.variations && product.variations.length) {
          const match = product.variations.find(function (v) {
            return Object.keys(selectedAttrs).every(function (k) {
              return !v.attributes[k] || v.attributes[k] === selectedAttrs[k];
            });
          });
          if (match) {
            variationId = match.variation_id;
          }
        }

        addBtn.disabled = true;
        postAjax('dg_ajax_add_to_cart', {
          product_id: product.id,
          quantity: qty,
          variation_id: variationId,
          variation: selectedAttrs,
        })
          .then(function (res) {
            addBtn.disabled = false;
            if (res && res.success && res.data) {
              applyCartFragments(res.data.fragments);
              const miniCart = document.getElementById('dg-minicart-drawer') || document.querySelector('.dg-cart-drawer');
              openOverlayElement(miniCart);
            } else if (feedback) {
              feedback.textContent = (res && res.data && res.data.message) || 'Could not add to cart.';
            }
          })
          .catch(function () {
            addBtn.disabled = false;
            if (feedback) {
              feedback.textContent = 'Could not add to cart.';
            }
          });
      });
    }
  }

  /* -------------------------------------------------------------------------
   * 9. Dynamic WhatsApp Direct Order (Single Product Quantity Sync)
   * ------------------------------------------------------------------------- */
  function initWhatsAppOrder() {
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.dg-whatsapp-order-btn');
      if (!btn) return;

      const phone = btn.getAttribute('data-phone') || '';
      if (!phone) return;

      const title = btn.getAttribute('data-product-title') || document.title;
      const price = btn.getAttribute('data-product-price') || '';
      const url = btn.getAttribute('data-product-url') || window.location.href;

      let qty = 1;
      const qtyInput = document.querySelector('input.qty');
      if (qtyInput) {
        qty = qtyInput.value || 1;
      }

      const msgLines = [
        'Hello!',
        'I would like to order the following item for delivery:',
        '*Product:* ' + title,
        price ? '*Price:* ' + price : '',
        '*Quantity:* ' + qty,
        '*Product Link:* ' + url,
        '',
        'Please confirm availability, delivery timeline, and delivery fee.',
      ].filter(Boolean);

      const fullMsg = encodeURIComponent(msgLines.join('\n'));
      const cleanPhone = phone.replace(/[^0-9]/g, '');
      const targetUrl = 'https://api.whatsapp.com/send?phone=' + cleanPhone + '&text=' + fullMsg;

      e.preventDefault();
      window.open(targetUrl, '_blank', 'noopener,noreferrer');
    });
  }

  /* -------------------------------------------------------------------------
   * 10. Single Product Quantity Stepper (+ / -)
   * ------------------------------------------------------------------------- */
  function initSingleProductQuantityStepper() {
    const qtyInputs = document.querySelectorAll('.dg-single-product-summary form.cart .quantity input.qty');
    if (!qtyInputs.length) return;

    qtyInputs.forEach(function (input) {
      const parent = input.parentElement;
      if (!parent || parent.querySelector('.dg-qty-step-btn')) return;

      parent.classList.add('dg-single-qty-wrap');

      const minusBtn = document.createElement('button');
      minusBtn.type = 'button';
      minusBtn.className = 'dg-qty-step-btn dg-qty-step-minus';
      minusBtn.setAttribute('aria-label', 'Decrease quantity');
      minusBtn.textContent = '\u2212';

      const plusBtn = document.createElement('button');
      plusBtn.type = 'button';
      plusBtn.className = 'dg-qty-step-btn dg-qty-step-plus';
      plusBtn.setAttribute('aria-label', 'Increase quantity');
      plusBtn.textContent = '+';

      parent.insertBefore(minusBtn, input);
      parent.appendChild(plusBtn);

      function updateQty(delta) {
        const step = parseFloat(input.getAttribute('step')) || 1;
        const min = input.getAttribute('min') !== '' && input.getAttribute('min') !== null ? parseFloat(input.getAttribute('min')) : 1;
        const max = input.getAttribute('max') !== '' && input.getAttribute('max') !== null ? parseFloat(input.getAttribute('max')) : Infinity;
        const current = parseFloat(input.value) || min;
        const next = Math.min(max, Math.max(min, current + delta * step));
        input.value = String(next);
        input.dispatchEvent(new Event('change', { bubbles: true }));
      }

      minusBtn.addEventListener('click', function () {
        updateQty(-1);
      });

      plusBtn.addEventListener('click', function () {
        updateQty(1);
      });
    });
  }
})();

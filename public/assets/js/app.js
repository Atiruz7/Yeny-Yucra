document.addEventListener('DOMContentLoaded', () => {
  // Selector de aspecto (Blanco / Negro).
  const themeButtons = document.querySelectorAll('[data-theme-toggle]');
  const syncThemeUI = () => {
    const isDark = document.documentElement.classList.contains('dark');
    themeButtons.forEach((btn) => {
      btn.setAttribute('aria-pressed', String(isDark));
      btn.setAttribute('title', isDark ? 'Cambiar a aspecto blanco' : 'Cambiar a aspecto negro');
      btn.querySelectorAll('[data-theme-light]').forEach((el) => el.classList.toggle('hidden', !isDark));
      btn.querySelectorAll('[data-theme-dark]').forEach((el) => el.classList.toggle('hidden', isDark));
    });
  };
  syncThemeUI();
  themeButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      try {
        localStorage.setItem('yeny_theme', isDark ? 'dark' : 'light');
      } catch (e) {}
      syncThemeUI();
    });
  });

  // Menú móvil.
  const toggle = document.querySelector('[data-menu-toggle]');
  const panel = document.querySelector('[data-menu-panel]');
  if (toggle && panel) {
    const openIcon = toggle.querySelector('[data-menu-open]');
    const closeIcon = toggle.querySelector('[data-menu-close]');
    toggle.addEventListener('click', () => {
      const isOpen = !panel.classList.contains('hidden');
      panel.classList.toggle('hidden', isOpen);
      openIcon?.classList.toggle('hidden', !isOpen);
      closeIcon?.classList.toggle('hidden', isOpen);
      toggle.setAttribute('aria-expanded', String(!isOpen));
    });
  }

  // Galería de producto.
  const mainImage = document.getElementById('product-main-image');
  const thumbs = document.querySelectorAll('[data-gallery-thumb]');
  if (mainImage && thumbs.length) {
    thumbs.forEach((thumb) => {
      thumb.addEventListener('click', () => {
        const src = thumb.getAttribute('data-src');
        if (!src) return;
        mainImage.setAttribute('src', src);
        thumbs.forEach((t) => {
          t.classList.remove('border-crimson');
          t.classList.add('border-transparent');
        });
        thumb.classList.remove('border-transparent');
        thumb.classList.add('border-crimson');
      });
    });
  }

  // Búsqueda en tienda (submit automático con pausa corta al escribir o limpiar).
  const searchForm = document.querySelector('[data-shop-search-form]');
  const searchInput = document.querySelector('[data-shop-search-input]');
  if (searchForm && searchInput) {
    let searchTimer = null;
    searchInput.addEventListener('input', () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        searchForm.submit();
      }, 450);
    });
  }

  // Carrito de compras (localStorage + Drawer lateral + WhatsApp).
  const CART_KEY = 'yeny_cart';
  const drawer = document.getElementById('cart-drawer');
  const countBadges = document.querySelectorAll('[data-cart-count]');
  const itemsWrap = drawer?.querySelector('[data-cart-items]');
  const emptyState = drawer?.querySelector('[data-cart-empty]');
  const footerWrap = drawer?.querySelector('[data-cart-footer]');
  const totalEl = drawer?.querySelector('[data-cart-total]');
  const successOverlay = drawer?.querySelector('[data-cart-success]');
  const nameInput = document.getElementById('cart-customer-name');

  const formatMoney = (value) => {
    const num = Number(value);
    if (!Number.isFinite(num) || num <= 0) return '';
    return 'S/ ' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  };

  const escapeHtml = (str) =>
    String(str)
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#39;');

  const loadCart = () => {
    try {
      const raw = localStorage.getItem(CART_KEY);
      const parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  };

  const saveCart = (items) => {
    try {
      localStorage.setItem(CART_KEY, JSON.stringify(items));
    } catch (e) {}
  };

  const renderCart = () => {
    const cart = loadCart();
    const totalCount = cart.reduce((acc, item) => acc + Math.max(1, Number(item.qty) || 1), 0);

    countBadges.forEach((badge) => {
      badge.textContent = String(totalCount);
      badge.classList.toggle('hidden', totalCount === 0);
    });

    if (!drawer || !itemsWrap || !emptyState || !footerWrap || !totalEl) return;

    if (cart.length === 0) {
      emptyState.classList.remove('hidden');
      itemsWrap.classList.add('hidden');
      itemsWrap.innerHTML = '';
      footerWrap.classList.add('hidden');
      totalEl.textContent = 'S/ 0.00';
      return;
    }

    emptyState.classList.add('hidden');
    itemsWrap.classList.remove('hidden');
    footerWrap.classList.remove('hidden');

    let totalAmount = 0;
    let hasUnpriced = false;

    itemsWrap.innerHTML = cart
      .map((item) => {
        const qty = Math.max(1, Number(item.qty) || 1);
        const price = item.price !== null && Number(item.price) > 0 ? Number(item.price) : null;
        if (price !== null) {
          totalAmount += price * qty;
        } else {
          hasUnpriced = true;
        }
        const lineTotal = price !== null ? formatMoney(price * qty) : 'Consultar';
        const unitLabel = price !== null && qty > 1 ? `${formatMoney(price)} c/u` : '';
        const imgHtml = item.image
          ? `<img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.title)}" class="h-full w-full object-cover">`
          : `<div class="flex h-full w-full items-center justify-center bg-crimson/5 text-crimson/50 dark:bg-crimson/20 dark:text-white/60"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><path d="M6 8h12l-1 13H7L6 8z"/><path d="M9 8a3 3 0 0 1 6 0"/></svg></div>`;

        return `
          <div class="flex gap-3.5 rounded-2xl border border-crimson/20 bg-white p-3.5 text-black shadow-sm dark:border-white/15 dark:bg-white/[0.04] dark:text-white" data-cart-row="${Number(item.id)}">
            <a href="${escapeHtml(item.url || '/tienda')}" class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-black/5">${imgHtml}</a>
            <div class="flex min-w-0 flex-1 flex-col">
              <div class="flex items-start justify-between gap-2">
                <a href="${escapeHtml(item.url || '/tienda')}" class="line-clamp-2 text-sm font-bold leading-snug hover:text-crimson">${escapeHtml(item.title)}</a>
                <button type="button" data-cart-remove="${Number(item.id)}" aria-label="Quitar ${escapeHtml(item.title)}" class="shrink-0 rounded-full p-1 text-black/40 transition hover:bg-crimson/10 hover:text-crimson dark:text-white/45 dark:hover:bg-crimson/45 dark:hover:text-white">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path d="M4 7h16"/><path d="M9 7V5h6v2"/><path d="M6 7l1 13h10l1-13"/><path d="M10 11v5M14 11v5"/></svg>
                </button>
              </div>
              <div class="mt-auto flex items-center justify-between gap-2 pt-2.5">
                <div class="inline-flex items-center rounded-full border border-crimson/25 px-1.5 py-0.5 dark:border-white/20">
                  <button type="button" data-cart-dec="${Number(item.id)}" ${qty <= 1 ? 'disabled' : ''} aria-label="Disminuir" class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold text-crimson transition hover:bg-crimson/10 disabled:cursor-not-allowed disabled:opacity-35 dark:text-white dark:hover:bg-white/10">−</button>
                  <span class="min-w-[1.5rem] text-center text-xs font-bold">${qty}</span>
                  <button type="button" data-cart-inc="${Number(item.id)}" aria-label="Aumentar" class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold text-crimson transition hover:bg-crimson/10 dark:text-white dark:hover:bg-white/10">+</button>
                </div>
                <div class="text-right">
                  <p class="text-sm font-bold text-crimson">${lineTotal}</p>
                  ${unitLabel ? `<p class="text-[11px] text-black/50 dark:text-white/50">${unitLabel}</p>` : ''}
                </div>
              </div>
            </div>
          </div>
        `;
      })
      .join('');

    if (totalAmount > 0) {
      totalEl.textContent = formatMoney(totalAmount) + (hasUnpriced ? ' +' : '');
    } else {
      totalEl.textContent = 'Por confirmar';
    }
  };

  const addToCart = (product, qty = 1) => {
    if (!product || !product.id) return;
    const cart = loadCart();
    const id = Number(product.id);
    const amount = Math.max(1, Number(qty) || 1);
    const existing = cart.find((item) => Number(item.id) === id);
    if (existing) {
      existing.qty = Math.max(1, Number(existing.qty) || 1) + amount;
    } else {
      cart.push({
        id,
        title: String(product.title || ''),
        price: product.price !== null && product.price !== undefined ? Number(product.price) : null,
        image: String(product.image || ''),
        url: String(product.url || '/tienda'),
        qty: amount,
      });
    }
    saveCart(cart);
    renderCart();
  };

  const openDrawer = () => {
    if (!drawer) return;
    successOverlay?.classList.add('hidden');
    drawer.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  };

  const closeDrawer = () => {
    if (!drawer) return;
    drawer.classList.add('hidden');
    successOverlay?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  };

  renderCart();

  document.querySelectorAll('[data-cart-open]').forEach((btn) => {
    btn.addEventListener('click', openDrawer);
  });
  drawer?.querySelectorAll('[data-cart-close]').forEach((btn) => {
    btn.addEventListener('click', closeDrawer);
  });
  drawer?.querySelector('[data-cart-backdrop]')?.addEventListener('click', closeDrawer);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && drawer && !drawer.classList.contains('hidden')) {
      closeDrawer();
    }
  });

  // Eventos dentro del listado de items del carrito.
  itemsWrap?.addEventListener('click', (e) => {
    const target = e.target.closest('button');
    if (!target) return;
    const cart = loadCart();

    if (target.hasAttribute('data-cart-remove')) {
      const id = Number(target.getAttribute('data-cart-remove'));
      saveCart(cart.filter((item) => Number(item.id) !== id));
      renderCart();
      return;
    }
    if (target.hasAttribute('data-cart-inc')) {
      const id = Number(target.getAttribute('data-cart-inc'));
      const item = cart.find((row) => Number(row.id) === id);
      if (item) item.qty = (Number(item.qty) || 1) + 1;
      saveCart(cart);
      renderCart();
      return;
    }
    if (target.hasAttribute('data-cart-dec')) {
      const id = Number(target.getAttribute('data-cart-dec'));
      const item = cart.find((row) => Number(row.id) === id);
      if (item && Number(item.qty) > 1) item.qty = Number(item.qty) - 1;
      saveCart(cart);
      renderCart();
    }
  });

  // Botón rápido "+" en tarjetas de productos.
  document.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (btn.disabled) return;
      try {
        const product = JSON.parse(btn.getAttribute('data-product') || '{}');
        addToCart(product, 1);
      } catch (e) {
        return;
      }

      const addIcon = btn.querySelector('[data-add-icon]');
      const addedIcon = btn.querySelector('[data-added-icon]');
      addIcon?.classList.add('hidden');
      addedIcon?.classList.remove('hidden');
      btn.classList.add('!bg-emerald-600');
      setTimeout(() => {
        addIcon?.classList.remove('hidden');
        addedIcon?.classList.add('hidden');
        btn.classList.remove('!bg-emerald-600');
      }, 1200);
    });
  });

  // Selector de cantidad y botón "Agregar al carrito" en detalle de producto.
  const detailWrap = document.querySelector('[data-detail-cart]');
  const qtyValueEl = detailWrap?.querySelector('[data-qty-value]');
  const qtyDecBtn = detailWrap?.querySelector('[data-qty-dec]');
  const qtyIncBtn = detailWrap?.querySelector('[data-qty-inc]');
  const detailAddBtn = document.querySelector('[data-detail-add]');
  const detailAddMobileBtn = document.querySelector('[data-detail-add-mobile]');
  let detailQty = 1;

  const syncDetailQty = () => {
    if (qtyValueEl) qtyValueEl.textContent = String(detailQty);
    if (qtyDecBtn) qtyDecBtn.disabled = detailQty <= 1;
  };

  qtyDecBtn?.addEventListener('click', () => {
    if (detailQty > 1) {
      detailQty -= 1;
      syncDetailQty();
    }
  });
  qtyIncBtn?.addEventListener('click', () => {
    detailQty += 1;
    syncDetailQty();
  });

  const handleDetailAdd = (btn, labelSelector) => {
    if (!btn) return;
    try {
      const product = JSON.parse(btn.getAttribute('data-product') || '{}');
      addToCart(product, detailQty);
    } catch (e) {
      return;
    }

    detailQty = 1;
    syncDetailQty();

    const labelEl = labelSelector ? btn.querySelector(labelSelector) : null;
    const prevText = labelEl ? labelEl.textContent : '';
    if (labelEl) labelEl.textContent = '✓ ¡Agregado!';
    btn.classList.add('!bg-emerald-600');
    setTimeout(() => {
      if (labelEl) labelEl.textContent = prevText;
      btn.classList.remove('!bg-emerald-600');
    }, 1500);
  };

  detailAddBtn?.addEventListener('click', () => handleDetailAdd(detailAddBtn, '[data-detail-add-label]'));
  detailAddMobileBtn?.addEventListener('click', () => handleDetailAdd(detailAddMobileBtn, 'span'));

  // Enviar pedido por WhatsApp (y descarga opcional de QR).
  const qrNotice = drawer?.querySelector('[data-cart-qr-notice]');

  const triggerQrDownload = () => {
    const qrUrl = drawer?.getAttribute('data-qr-url') || '';
    if (!qrUrl) {
      qrNotice?.classList.remove('hidden');
      return false;
    }
    qrNotice?.classList.add('hidden');
    const a = document.createElement('a');
    a.href = qrUrl;
    a.download = 'QR-Pago.png';
    document.body.appendChild(a);
    a.click();
    a.remove();
    return true;
  };

  const sendOrder = (withQr = false) => {
    const cart = loadCart();
    if (!cart.length || !drawer) return;

    const waDigits = drawer.getAttribute('data-whatsapp') || '';
    const appName = drawer.getAttribute('data-app-name') || 'Yeny Yucra';
    const customerName = (nameInput?.value || '').trim();

    let total = 0;
    let hasUnpriced = false;
    const lines = cart.map((item) => {
      const qty = Math.max(1, Number(item.qty) || 1);
      const price = item.price !== null && Number(item.price) > 0 ? Number(item.price) : null;
      if (price !== null) {
        total += price * qty;
        return `• ${qty} x ${item.title} — ${formatMoney(price * qty)}`;
      }
      hasUnpriced = true;
      return `• ${qty} x ${item.title} — Consultar`;
    });

    let msg = `¡Hola ${appName}! Quiero hacer este pedido:\n\n${lines.join('\n')}`;
    if (total > 0) {
      msg += `\n\n*Total: ${formatMoney(total)}${hasUnpriced ? ' (+ por confirmar)' : ''}*`;
    }
    if (customerName !== '') {
      msg += `\nNombre: ${customerName}`;
    }

    if (withQr) {
      triggerQrDownload();
    }

    window.open(`https://wa.me/${waDigits}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
    successOverlay?.classList.remove('hidden');
  };

  drawer?.querySelector('[data-cart-checkout]')?.addEventListener('click', () => sendOrder(false));
  drawer?.querySelector('[data-cart-checkout-qr]')?.addEventListener('click', () => sendOrder(true));
  drawer?.querySelector('[data-cart-download-qr]')?.addEventListener('click', triggerQrDownload);
  drawer?.querySelector('[data-cart-clear]')?.addEventListener('click', () => {
    saveCart([]);
    renderCart();
  });
  drawer?.querySelector('[data-cart-continue]')?.addEventListener('click', closeDrawer);
  drawer?.querySelector('[data-cart-sent-clear]')?.addEventListener('click', () => {
    saveCart([]);
    renderCart();
    closeDrawer();
  });

  // Confirmación de eliminación (formularios y botones).
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    const message = el.getAttribute('data-confirm') || '¿Confirmas esta acción?';
    if (el.tagName === 'FORM') {
      el.addEventListener('submit', (event) => {
        if (!window.confirm(message)) event.preventDefault();
      });
    } else {
      el.addEventListener('click', (event) => {
        if (!window.confirm(message)) event.preventDefault();
      });
    }
  });

  // Vista previa de imágenes subidas.
  document.querySelectorAll('[data-preview-input]').forEach((input) => {
    input.addEventListener('change', () => {
      const target = document.querySelector(input.getAttribute('data-preview-input'));
      if (!target || !input.files || !input.files[0]) return;
      target.src = URL.createObjectURL(input.files[0]);
      target.classList.remove('hidden');
    });
  });
});

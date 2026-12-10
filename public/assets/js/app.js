document.addEventListener('DOMContentLoaded', () => {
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
          t.classList.remove('border-brand-600');
          t.classList.add('border-transparent');
        });
        thumb.classList.remove('border-transparent');
        thumb.classList.add('border-brand-600');
      });
    });
  }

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

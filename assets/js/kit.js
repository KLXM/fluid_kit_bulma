/* Kit „Bulma“: menu button and large view of gallery images */
(() => {
  const burger = document.querySelector('.navbar-burger');
  const menu = burger && document.getElementById(burger.getAttribute('aria-controls'));
  if (menu) {
    const toggle = (open) => {
      burger.classList.toggle('is-active', open);
      menu.classList.toggle('is-active', open);
      burger.setAttribute('aria-expanded', String(open));
    };
    burger.addEventListener('click', () => toggle(!menu.classList.contains('is-active')));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && menu.classList.contains('is-active')) { toggle(false); burger.focus(); }
    });
  }
  const closeDropdowns = (except) => document.querySelectorAll('.bk-dropdown[open]').forEach((d) => { if (d !== except) d.open = false; });
  document.addEventListener('click', (e) => closeDropdowns(e.target.closest('.bk-dropdown')));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDropdowns(null); });

  document.addEventListener('click', (e) => {
    const link = e.target.closest('[data-bk-gallery] a.bk-zoom');
    if (!link || e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault();
    const links = [...link.closest('[data-bk-gallery]').querySelectorAll('a.bk-zoom')];
    let i = links.indexOf(link);
    const dialog = document.createElement('dialog');
    dialog.className = 'bk-lightbox';
    dialog.innerHTML = '<form method="dialog"><button class="delete is-large" aria-label="×"></button></form><figure><img alt=""><figcaption></figcaption></figure>';
    const img = dialog.querySelector('img');
    const show = (n) => {
      i = (n + links.length) % links.length;
      const a = links[i];
      img.srcset = a.dataset.srcset || '';
      img.sizes = '95vw';
      img.src = a.href;
      img.alt = a.querySelector('img').alt;
      dialog.querySelector('figcaption').textContent = a.dataset.caption || '';
    };
    dialog.addEventListener('keydown', (k) => { if (k.key === 'ArrowRight') show(i + 1); if (k.key === 'ArrowLeft') show(i - 1); });
    dialog.addEventListener('click', (c) => { if (c.target === dialog) dialog.close(); });
    dialog.addEventListener('close', () => { dialog.remove(); link.focus(); });
    document.body.append(dialog);
    show(i);
    dialog.showModal();
  });
})();

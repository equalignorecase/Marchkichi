const toast = document.querySelector('[data-toast]');
let toastTimer;

function showToast(message, ok) {
  const node = document.querySelector(`[data-toast-template="${ok ? 'ok' : 'error'}"]`).content.cloneNode(true);
  node.querySelector('span').textContent = message;
  toast.replaceChildren(node);
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.replaceChildren(), 4000);
}

function updateCart(count) {
  const badge = document.querySelector('[data-cart-count]');
  badge.textContent = count;
  badge.hidden = count === 0;
  document.querySelector('[data-cart-link]').setAttribute('aria-label', `ตะกร้า ${count} รายการ`);
}

function showAdded(button) {
  const idle = button.querySelector('[data-idle]');
  const added = button.querySelector('[data-added]');
  const toggle = (on) => {
    button.classList.toggle('is-added', on);
    idle.classList.toggle('contents', !on);
    idle.hidden = on;
    added.hidden = !on;
  };
  toggle(true);
  clearTimeout(button.addedTimer);
  button.addedTimer = setTimeout(() => toggle(false), 1600);
}

document.addEventListener('submit', async (event) => {
  const form = event.target.closest('[data-add-to-cart]');
  if (!form) return;
  event.preventDefault();

  const button = form.querySelector('button');
  if (button.getAttribute('aria-busy') === 'true') return;
  button.setAttribute('aria-busy', 'true');
  try {
    const response = await fetch(form.action, {
      method: 'POST',
      headers: { Accept: 'application/json' },
      body: new FormData(form),
    });
    const data = await response.json();
    updateCart(data.count);
    showToast(data.message, response.ok);
    if (response.ok) showAdded(button);
  } catch {
    showToast('เพิ่มเมนูไม่สำเร็จ กรุณาลองอีกครั้ง', false);
  } finally {
    button.removeAttribute('aria-busy');
  }
});

document.querySelector('[data-sort-form]')?.addEventListener('change', (event) => event.currentTarget.submit());

function focusSearch() {
  if (location.hash === '#menu-search') document.getElementById('menu-search')?.focus();
}
focusSearch();
window.addEventListener('hashchange', focusSearch);

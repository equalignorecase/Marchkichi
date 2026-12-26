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

const header = document.querySelector('[data-header]');
if (header) {
  const markScrolled = () => header.toggleAttribute('data-scrolled', window.scrollY > 0);
  markScrolled();
  window.addEventListener('scroll', markScrolled, { passive: true });
}

const passwordToggle = document.querySelector('[data-password-toggle]');
if (passwordToggle) {
  const input = document.getElementById(passwordToggle.getAttribute('aria-controls'));
  const show = (on) => {
    input.type = on ? 'text' : 'password';
    passwordToggle.setAttribute('aria-pressed', String(on));
    passwordToggle.querySelector('[data-show]').hidden = on;
    passwordToggle.querySelector('[data-hide]').hidden = !on;
  };
  passwordToggle.hidden = false;
  passwordToggle.addEventListener('click', () => show(input.type === 'password'));
  // Submit as a password field so the browser does not save the text as ordinary form history.
  input.form.addEventListener('submit', () => show(false));
}

const menu = document.querySelector('[data-menu]');
if (menu) {
  document.addEventListener('click', (event) => {
    if (!menu.contains(event.target)) menu.open = false;
  });
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || !menu.open) return;
    menu.open = false;
    menu.querySelector('summary').focus();
  });
}

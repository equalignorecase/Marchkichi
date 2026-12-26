const toast = document.querySelector('[data-toast]');
let toastTimer;

function showToast(message, ok) {
  const node = document.querySelector(`[data-toast-template="${ok ? 'ok' : 'error'}"]`).content.cloneNode(true);
  node.querySelector('span').textContent = message;
  toast.replaceChildren(node);
  hideToastLater();
}

function hideToastLater() {
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.replaceChildren(), 4000);
}
// A message that came with the page must not stay on top of the content.
if (toast.childElementCount) hideToastLater();

function updateCart(count) {
  const badge = document.querySelector('[data-cart-count]');
  badge.textContent = count;
  badge.hidden = count === 0;
  document.querySelector('[data-cart-link]').setAttribute('aria-label', `ตะกร้า ${count} รายการ`);
}

// Free delivery panel on the home page.
function updateFreeDelivery({ subtotal, progress, message }) {
  const panel = document.querySelector('[data-free-delivery]');
  if (!panel) return;
  panel.querySelector('[data-subtotal]').textContent = subtotal;
  panel.querySelector('[data-bar]').style.transform = `scaleX(${progress})`;
  panel.querySelector('[data-message]').textContent = message;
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
  if (form.closest('[data-cart]')) {
    addSide(form);
    return;
  }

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
    if (response.ok) {
      showAdded(button);
      updateFreeDelivery(data.freeDelivery);
    }
  } catch {
    showToast('เพิ่มเมนูไม่สำเร็จ กรุณาลองอีกครั้ง', false);
  } finally {
    button.removeAttribute('aria-busy');
  }
});

// Makes one part of the page match its new version. Elements that stay keep keyboard focus and unfinished clicks.
// Elements with another data-key show another dish, so they are replaced.
function syncNode(current, next) {
  if (current.nodeName !== next.nodeName || current.dataset?.key !== next.dataset?.key || current.childNodes.length !== next.childNodes.length) {
    current.replaceWith(next);
    return;
  }
  if (current.nodeType !== Node.ELEMENT_NODE) {
    current.nodeValue = next.nodeValue;
    return;
  }
  for (const name of current.getAttributeNames()) if (!next.hasAttribute(name)) current.removeAttribute(name);
  for (const { name, value } of next.attributes) if (current.getAttribute(name) !== value) current.setAttribute(name, value);
  const nextChildren = [...next.childNodes];
  [...current.childNodes].forEach((child, index) => syncNode(child, nextChildren[index]));
}

// Cart page: the server answers each change with the whole cart page, and the visible cart is updated from it.
// Changes run one after another, so quick clicks on + are all counted.
let cartQueue = Promise.resolve();
let sideAddedAt = -Infinity;

async function changeCart(form, body) {
  let page;
  try {
    const response = await fetch(form.action, { method: 'POST', body });
    page = new DOMParser().parseFromString(await response.text(), 'text/html');
    if (!response.ok || !page.querySelector('[data-cart]')) throw new Error(`Cart update failed: ${response.status}`);
  } catch {
    showToast('แก้ไขตะกร้าไม่สำเร็จ กรุณาลองอีกครั้ง', false);
    return;
  }
  const message = page.querySelector('[data-toast]');
  if (message.childElementCount) {
    toast.replaceChildren(...message.children);
    hideToastLater();
  }

  const focused = document.activeElement;
  const focusWasInCart = focused.closest('[data-cart]') !== null;
  const nextCart = page.querySelector('[data-cart]');
  updateCart(Number(nextCart.dataset.count));
  document.querySelector('[data-cart-status]').textContent = nextCart.dataset.summary;
  syncNode(document.querySelector('[data-cart]'), nextCart);

  // Removing an item also removes the focused button, so continue from the heading.
  if (!focusWasInCart || focused.isConnected) return;
  const heading = document.querySelector('[data-cart] h1');
  heading.tabIndex = -1;
  heading.focus({ preventScroll: true });
}

// "ทานคู่กัน" on the cart page: the added dish moves into the cart and another one takes its place,
// so the second click of a double click is ignored instead of adding that other dish.
function addSide(form) {
  const button = form.querySelector('button');
  if (button.getAttribute('aria-busy') === 'true' || performance.now() - sideAddedAt < 500) return;
  button.setAttribute('aria-busy', 'true');
  const body = new FormData(form);
  cartQueue = cartQueue.then(() => changeCart(form, body)).then(() => {
    button.removeAttribute('aria-busy');
    sideAddedAt = performance.now();
  });
}

document.addEventListener('submit', (event) => {
  const form = event.target.closest('[data-cart-form]');
  if (!form) return;
  event.preventDefault();
  if (event.submitter.getAttribute('aria-disabled') === 'true') return;
  const body = new FormData(form);
  body.set('change', event.submitter.value);
  cartQueue = cartQueue.then(() => changeCart(form, body));
});

document.querySelector('[data-sort-form]')?.addEventListener('change', (event) => event.currentTarget.submit());

function focusSearch() {
  if (location.hash === '#menu-search') document.getElementById('menu-search')?.focus();
}
focusSearch();
window.addEventListener('hashchange', focusSearch);

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
  const input = document.getElementById(toggle.getAttribute('aria-controls'));
  const show = (on) => {
    input.type = on ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(on));
    toggle.querySelector('[data-show]').hidden = on;
    toggle.querySelector('[data-hide]').hidden = !on;
  };
  toggle.hidden = false;
  toggle.addEventListener('click', () => show(input.type === 'password'));
  // Submit as a password field so the browser does not save the text as ordinary form history.
  input.form.addEventListener('submit', () => show(false));
});

document.querySelectorAll('[data-menu]').forEach((menu) => {
  document.addEventListener('click', (event) => {
    if (!menu.contains(event.target)) menu.open = false;
  });
  // Close when keyboard focus moves on, so the open panel does not cover the focused element.
  menu.addEventListener('focusout', (event) => {
    if (event.relatedTarget && !menu.contains(event.relatedTarget)) menu.open = false;
  });
  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || !menu.open) return;
    menu.open = false;
    menu.querySelector('summary').focus();
  });
});

// On small screens the categories scroll sideways, so bring the selected one into view.
const categoryList = document.querySelector('[data-category-list]');
const selectedCategory = categoryList?.querySelector('[aria-current]');
if (selectedCategory) {
  const list = categoryList.getBoundingClientRect();
  const item = selectedCategory.getBoundingClientRect();
  categoryList.scrollLeft += item.left - list.left - (list.width - item.width) / 2;
}

// Login and registration: show progress and stop a second submit.
const pendingForm = document.querySelector('[data-pending-form]');
if (pendingForm) {
  const button = pendingForm.querySelector('[type="submit"]');
  const status = pendingForm.querySelector('[data-pending-status]');
  const label = button.textContent;
  const setPending = (on) => {
    button.setAttribute('aria-busy', String(on));
    button.textContent = on ? `${pendingForm.dataset.pendingForm}…` : label;
    status.textContent = on ? pendingForm.dataset.pendingForm : '';
  };
  pendingForm.addEventListener('submit', (event) => {
    if (button.getAttribute('aria-busy') === 'true') event.preventDefault();
    else setPending(true);
  });
  // The browser can restore this page from memory when the customer goes back.
  window.addEventListener('pageshow', (event) => {
    if (event.persisted) setPending(false);
  });
}

// Hero on the home page: a new photo slides in every five seconds. The movement can be stopped,
// and it starts stopped for people who ask their system for less motion.
function startSlides(area) {
  const slides = [...area.querySelectorAll('.hero-slide')];
  const controls = area.querySelector('[data-slide-controls]');
  const toggle = controls.querySelector('[data-slide-toggle]');
  const dots = [...controls.querySelectorAll('[data-slide-to]')];
  let current = 0;
  let playing = !matchMedia('(prefers-reduced-motion: reduce)').matches;
  let inView = true;
  let timer;

  const loaded = (slide) => slide.complete && slide.naturalWidth > 0;

  function show(index) {
    if (index === current) return;
    slides.forEach((slide) => slide.classList.remove('is-leaving'));
    slides[index].getBoundingClientRect(); // Puts a photo that was still leaving back on the right first.
    slides[current].classList.replace('is-active', 'is-leaving');
    slides[index].classList.add('is-active');
    dots[current].removeAttribute('aria-current');
    dots[index].setAttribute('aria-current', 'true');
    current = index;
  }

  function schedule() {
    clearTimeout(timer);
    if (!playing || !inView || document.hidden) return;
    timer = setTimeout(() => {
      // Photos that have not loaded are passed over until they have.
      const next = slides.map((_, step) => (current + step + 1) % slides.length).find((index) => loaded(slides[index]));
      if (next !== undefined) show(next);
      schedule();
    }, 5000);
  }

  function setPlaying(on) {
    playing = on;
    toggle.setAttribute('aria-label', on ? 'หยุดเลื่อนภาพ' : 'เลื่อนภาพต่อ');
    for (const [name, visible] of [['pause', on], ['play', !on]]) {
      const part = toggle.querySelector(`[data-${name}]`);
      part.hidden = !visible;
      part.classList.toggle('contents', visible);
    }
    schedule();
  }

  toggle.addEventListener('click', () => setPlaying(!playing));
  dots.forEach((dot, index) => dot.addEventListener('click', () => {
    show(index);
    schedule();
  }));
  document.addEventListener('visibilitychange', schedule);
  new IntersectionObserver(([entry]) => {
    inView = entry.isIntersecting;
    schedule();
  }).observe(area);

  controls.hidden = false;
  setPlaying(playing);
}
const slideArea = document.querySelector('[data-slides]');
if (slideArea) startSlides(slideArea);

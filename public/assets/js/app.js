const toast = document.querySelector('[data-toast]');
let toastTimer;
let toastRemoveTimer;
let toastPaused = false;

function dismissToast() {
  clearTimeout(toastTimer);
  clearTimeout(toastRemoveTimer);
  const item = toast?.querySelector('[data-toast-item]');
  if (!item) {
    toast?.replaceChildren();
    return;
  }
  item.classList.add('is-leaving');
  toastRemoveTimer = setTimeout(() => toast.replaceChildren(), 180);
}

function hideToastLater(delay = 4500) {
  clearTimeout(toastTimer);
  clearTimeout(toastRemoveTimer);
  if (toastPaused || !toast?.childElementCount) return;
  toastTimer = setTimeout(dismissToast, delay);
}

function showToast(message, type = 'ok', action = null) {
  if (!toast) return;
  const kind = typeof type === 'boolean' ? (type ? 'ok' : 'error') : (['ok', 'error', 'info'].includes(type) ? type : 'info');
  const template = document.querySelector(`[data-toast-template="${kind}"]`);
  if (!template) return;
  const node = template.content.cloneNode(true);
  node.querySelector('[data-toast-message]').textContent = message;
  const link = node.querySelector('[data-toast-action]');
  if (action && action.url && action.label) {
    link.href = action.url;
    link.textContent = action.label;
    link.hidden = false;
  }
  toastPaused = false;
  toast.replaceChildren(node);
  hideToastLater();
}

if (toast) {
  toast.addEventListener('click', (event) => {
    if (event.target.closest('[data-toast-close]')) dismissToast();
  });
  toast.addEventListener('pointerenter', () => {
    toastPaused = true;
    clearTimeout(toastTimer);
  });
  toast.addEventListener('pointerleave', () => {
    toastPaused = false;
    hideToastLater(2500);
  });
  toast.addEventListener('focusin', () => {
    toastPaused = true;
    clearTimeout(toastTimer);
  });
  toast.addEventListener('focusout', (event) => {
    if (!toast.contains(event.relatedTarget)) {
      toastPaused = false;
      hideToastLater(2500);
    }
  });
  // A message that came with the page must not stay on top of the content.
  if (toast.childElementCount) hideToastLater();
}

function updateCart(count) {
  const badge = document.querySelector('[data-cart-count]');
  badge.textContent = count;
  badge.hidden = count === 0;
  document.querySelector('[data-cart-link]').setAttribute('aria-label', `ตะกร้า ${count} รายการ`);
}

// Free delivery panel on the home page.
function updateFreeDelivery({ subtotal, progress, message, next }) {
  const panel = document.querySelector('[data-free-delivery]');
  if (!panel) return;
  panel.querySelector('[data-subtotal]').textContent = subtotal;
  panel.querySelector('[data-bar]').style.transform = `scaleX(${progress})`;
  panel.querySelector('[data-message]').textContent = message;
  const link = panel.querySelector('[data-next]');
  link.href = next.url;
  link.textContent = next.label;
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

  const button = form.querySelector('[type="submit"]');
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
    showToast(data.message, response.ok ? 'ok' : 'error', response.ok ? data.action : null);
    if (response.ok) {
      showAdded(button);
      updateFreeDelivery(data.freeDelivery);
      form.dispatchEvent(new Event('added'));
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
  // An opened <details> stays open.
  for (const name of current.getAttributeNames()) if (!next.hasAttribute(name) && name !== 'open') current.removeAttribute(name);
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

// Dish page: + and - buttons, toppings checkboxes, and live total price on the submit button.
const dishForm = document.querySelector('[data-dish-form]');
if (dishForm) {
  const input = dishForm.elements.quantity;
  const total = dishForm.querySelector('[data-dish-total]');
  const steps = [...dishForm.querySelectorAll('[data-quantity-step]')];
  const toppingBoxes = [...dishForm.querySelectorAll('[data-topping-price]')];
  const presetBoxes = [...dishForm.querySelectorAll('input[name="special_presets[]"]')];
  const quantity = () => Math.min(input.max, Math.max(1, Math.trunc(input.valueAsNumber) || 1));
  const toppingsExtra = () => toppingBoxes.reduce((sum, box) => sum + (box.checked ? Number(box.dataset.toppingPrice) : 0), 0);
  const update = () => {
    const unit = Number(dishForm.dataset.price) + toppingsExtra();
    const price = unit * quantity();
    total.textContent = ` · ฿${price.toLocaleString('en-US', { minimumFractionDigits: price % 1 ? 2 : 0, maximumFractionDigits: 2 })}`;
    for (const step of steps) step.setAttribute('aria-disabled', String(quantity() === Number(step.dataset.quantityStep < 0 ? 1 : input.max)));
  };
  const set = (value) => {
    input.value = value;
    input.value = quantity();
    update();
  };
  for (const step of steps) {
    step.hidden = false;
    step.addEventListener('click', () => set(quantity() + Number(step.dataset.quantityStep)));
  }
  for (const box of toppingBoxes) box.addEventListener('change', update);
  total.hidden = false;
  input.addEventListener('input', update);
  input.addEventListener('change', () => set(quantity()));
  dishForm.addEventListener('added', () => {
    toppingBoxes.forEach((box) => { box.checked = false; });
    presetBoxes.forEach((box) => { box.checked = false; });
    if (dishForm.elements.note) dishForm.elements.note.value = '';
    set(1);
  });
  update();
}

// Payment and tracking pages: loads the page again when its state is due to change and updates the visible part.
function startLive() {
  const live = document.querySelector('[data-live]');
  if (!live?.dataset.refresh) return;
  const dueAt = Date.now() + Number(live.dataset.refresh) * 1000;
  const tick = async () => {
    const left = Math.ceil((dueAt - Date.now()) / 1000);
    const countdown = document.querySelector('[data-countdown]');
    if (countdown) countdown.textContent = [Math.floor(Math.max(0, left) / 60), Math.max(0, left) % 60].map((part) => String(part).padStart(2, '0')).join(':');
    if (left > 0) {
      setTimeout(tick, 1000);
      return;
    }
    let page;
    try {
      const response = await fetch(location.href);
      if (response.redirected) {
        location.replace(response.url);
        return;
      }
      page = new DOMParser().parseFromString(await response.text(), 'text/html');
      if (!response.ok || !page.querySelector('[data-live]')) throw new Error(`Refresh failed: ${response.status}`);
    } catch {
      setTimeout(tick, 5000);
      return;
    }
    const next = page.querySelector('[data-live]');
    const { status } = next.dataset;
    if (status !== live.dataset.status) document.querySelector('[data-live-status]').textContent = status;
    const focused = document.activeElement;
    const focusWasLive = live.contains(focused);
    syncNode(live, next);
    if (focusWasLive && !focused.isConnected) {
      const heading = document.querySelector('[data-live] h1');
      heading.tabIndex = -1;
      heading.focus({ preventScroll: true });
    }
    startLive();
  };
  setTimeout(tick, 1000);
}
startLive();

// Menu page: real-time search, category switching, and sorting without full page reload.
const menuPage = document.querySelector('[data-menu-page]');
if (menuPage) {
  const searchForm = menuPage.querySelector('[data-menu-search]');
  const searchInput = searchForm.elements.q;
  const clearLink = searchForm.querySelector('[data-menu-clear]');
  const categoryHidden = searchForm.elements.category;
  const sortHidden = searchForm.elements.sort;
  const statusEl = menuPage.querySelector('[data-menu-status]');
  let debounceTimer;
  let controller;

  const buildMenuUrl = ({ q, category, sort }) => {
    const params = new URLSearchParams();
    if (q) params.set('q', q);
    if (category) params.set('category', category);
    if (sort && sort !== 'recommended') params.set('sort', sort);
    const qs = params.toString();
    return qs ? `/menu?${qs}` : '/menu';
  };

  const syncSearchControls = (url) => {
    const parsed = new URL(url, location.origin);
    const q = parsed.searchParams.get('q') || '';
    const category = parsed.searchParams.get('category') || '';
    const sort = parsed.searchParams.get('sort') || 'recommended';
    categoryHidden.value = category;
    categoryHidden.disabled = !category;
    sortHidden.value = sort;
    sortHidden.disabled = sort === 'recommended';
    clearLink.hidden = q === '';
    clearLink.href = buildMenuUrl({ q: '', category, sort });
  };

  const loadMenu = async (url, historyMode = 'push') => {
    clearTimeout(debounceTimer);
    if (controller) controller.abort();
    controller = new AbortController();
    const results = menuPage.querySelector('[data-menu-results]');
    results.setAttribute('aria-busy', 'true');
    syncSearchControls(url);

    try {
      const response = await fetch(url, { signal: controller.signal });
      if (!response.ok) throw new Error(`Menu fetch failed: ${response.status}`);
      const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
      const nextResults = doc.querySelector('[data-menu-results]');
      if (!nextResults) throw new Error('Missing menu results');
      nextResults.querySelectorAll('[data-reveal]').forEach((el) => el.classList.add('is-revealed'));
      results.replaceWith(nextResults);
      if (historyMode === 'push') history.pushState(null, '', url);
      else if (historyMode === 'replace') history.replaceState(null, '', url);
      if (statusEl) statusEl.textContent = nextResults.dataset.summary || '';
    } catch (error) {
      if (error.name !== 'AbortError') {
        results.removeAttribute('aria-busy');
        showToast('โหลดเมนูไม่สำเร็จ กรุณาลองอีกครั้ง', 'error');
      }
    }
  };

  const currentParams = () => ({
    q: searchInput.value.trim(),
    category: categoryHidden.disabled ? '' : categoryHidden.value,
    sort: sortHidden.disabled ? 'recommended' : sortHidden.value,
  });

  searchInput.addEventListener('input', () => {
    const next = currentParams();
    clearLink.hidden = next.q === '';
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadMenu(buildMenuUrl(next), 'replace'), 250);
  });

  searchForm.addEventListener('submit', (event) => {
    event.preventDefault();
    loadMenu(buildMenuUrl(currentParams()), 'replace');
  });

  clearLink.addEventListener('click', (event) => {
    event.preventDefault();
    searchInput.value = '';
    searchInput.focus();
    loadMenu(clearLink.getAttribute('href') || '/menu', 'push');
  });

  menuPage.addEventListener('click', (event) => {
    const link = event.target.closest('[data-menu-category], [data-menu-results] a[href="/menu"]');
    if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    const href = link.getAttribute('href') || '/menu';
    const targetUrl = new URL(href, location.origin);
    if (!targetUrl.searchParams.has('q')) searchInput.value = '';
    loadMenu(href, 'push');
  });

  menuPage.addEventListener('change', (event) => {
    const form = event.target.closest('[data-sort-form]');
    if (!form) return;
    const next = { ...currentParams(), sort: form.elements.sort.value };
    loadMenu(buildMenuUrl(next), 'push');
  });

  window.addEventListener('popstate', () => {
    const params = new URLSearchParams(location.search);
    searchInput.value = params.get('q') || '';
    loadMenu(location.pathname + location.search, 'none');
  });
} else {
  document.querySelector('[data-sort-form]')?.addEventListener('change', (event) => event.currentTarget.submit());
}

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
    // A link to a section of this page does not load a new page, so the menu must close itself.
    if (!menu.contains(event.target) || event.target.closest('a')) menu.open = false;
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

// Recommended dishes on the home page: the row moves one dish to the right every 3.5 seconds and never ends.
// Dishes that have left the row on one side are placed at the other side, so there are no copies of them.
// It waits while the customer points at it, touches it or uses the keyboard in it.
function startCarousel(area) {
  const track = area.querySelector('[data-carousel-track]');
  const cards = [...track.children];
  const controls = area.querySelector('[data-carousel-controls]');
  const toggle = controls.querySelector('[data-slide-toggle]');
  const calm = matchMedia('(prefers-reduced-motion: reduce)');
  let playing = !calm.matches;
  let inView = false;
  let looping = false;
  let touching = false;
  let step = 0; // Width of one dish and the space after it.
  let position = 0; // Number of the dish at the left edge.
  let timer;
  let settleTimer;

  // Puts each dish at the copy of its place that is nearest to the visible part.
  // One dish more than is visible stays on the left, ready for a swipe back.
  function place(scroll) {
    const round = step * cards.length;
    cards.forEach((card, index) => {
      const turns = Math.max(0, Math.ceil((scroll - (index + 2) * step - 1) / round));
      card.style.left = turns ? `${turns * round}px` : '';
    });
  }

  function jump(index) {
    position = index;
    place(index * step);
    track.scrollTo({ left: index * step, behavior: 'instant' });
  }

  // Between rests the row stays in its second round, so there is always a full round of dishes on the left.
  const settled = (index) => (index % cards.length) + cards.length;

  function measure() {
    const gap = parseFloat(getComputedStyle(track).columnGap);
    const width = cards[0]?.getBoundingClientRect().width ?? 0;
    const visible = Math.round((track.clientWidth + gap) / (width + gap));
    step = width + gap;
    looping = cards.length >= visible + 2;
    controls.hidden = !looping;
    if (looping) {
      jump(settled(position));
    } else {
      position = 0;
      cards.forEach((card) => { card.style.left = ''; });
    }
    schedule();
  }

  function move(by) {
    if (!looping) return;
    jump(settled(position));
    position += by;
    track.scrollTo({ left: position * step, behavior: calm.matches ? 'instant' : 'smooth' });
  }

  // Touch screens keep :hover and focus on the last tapped button, so those only count for a mouse and a keyboard.
  const inUse = () => touching || (matchMedia('(hover: hover)').matches && track.matches(':hover')) || track.querySelector(':focus-visible') !== null;

  // After a swipe, continue from the dish where it stopped.
  function settle() {
    if (touching) return;
    position = Math.round(track.scrollLeft / step);
    if (position !== settled(position)) jump(settled(position));
  }

  function schedule() {
    clearTimeout(timer);
    if (!playing || !looping || !inView || document.hidden) return;
    timer = setTimeout(() => {
      if (!inUse()) move(1);
      schedule();
    }, 3500);
  }

  function setPlaying(on) {
    playing = on;
    toggle.setAttribute('aria-label', on ? 'หยุดเลื่อนเมนู' : 'เลื่อนเมนูต่อ');
    for (const [name, visible] of [['pause', on], ['play', !on]]) {
      const part = toggle.querySelector(`[data-${name}]`);
      part.hidden = !visible;
      part.classList.toggle('contents', visible);
    }
    schedule();
  }

  track.addEventListener('scroll', () => {
    if (!looping) return;
    place(track.scrollLeft);
    clearTimeout(settleTimer);
    settleTimer = setTimeout(settle, 150);
  }, { passive: true });
  for (const [name, on] of [['touchstart', true], ['touchend', false], ['touchcancel', false]]) {
    track.addEventListener(name, () => {
      touching = on;
      schedule();
    }, { passive: true });
  }
  for (const name of ['pointerleave', 'focusout']) track.addEventListener(name, schedule);
  toggle.addEventListener('click', () => setPlaying(!playing));
  controls.querySelectorAll('[data-carousel-step]').forEach((button) => button.addEventListener('click', () => {
    move(Number(button.dataset.carouselStep));
    schedule();
  }));
  document.addEventListener('visibilitychange', schedule);
  new IntersectionObserver(([entry]) => {
    inView = entry.isIntersecting;
    // Dishes outside the row must be loaded before they slide in.
    if (inView) track.querySelectorAll('img').forEach((image) => { image.loading = 'eager'; });
    schedule();
  }, { rootMargin: '100px 0px' }).observe(area);
  let width = 0;
  new ResizeObserver(() => {
    if (track.clientWidth === width) return;
    width = track.clientWidth;
    measure();
  }).observe(track);

  setPlaying(playing);
}
const carousel = document.querySelector('[data-carousel]');
if (carousel) startCarousel(carousel);

// Checkout page: fill delivery fields from a saved address without reloading.
const savedAddressLinks = [...document.querySelectorAll('[data-saved-address]')];
savedAddressLinks.forEach((link) => {
  link.addEventListener('click', (event) => {
    const form = link.closest('form');
    if (!form) return;
    event.preventDefault();
    const data = JSON.parse(link.dataset.savedAddress);
    for (const [key, value] of Object.entries(data)) {
      if (form.elements[key]) form.elements[key].value = value;
    }
    if (form.elements.save_address) form.elements.save_address.checked = false;
    savedAddressLinks.forEach((other) => other.removeAttribute('aria-current'));
    link.setAttribute('aria-current', 'true');
    const title = link.querySelector('.font-bold')?.textContent?.trim();
    showToast(title ? `ใช้ที่อยู่ “${title}” แล้ว` : 'กรอกที่อยู่ที่เลือกแล้ว', 'info');
  });
});

// Scroll reveal: gentle fade-up with per-batch stagger, disabled for reduced-motion or missing IntersectionObserver.
const revealTargets = [...document.querySelectorAll('[data-reveal]')];
if (revealTargets.length && 'IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const cutoff = window.innerHeight * 0.94;
  const pending = [];
  for (const el of revealTargets) {
    if (el.getBoundingClientRect().top < cutoff) {
      el.classList.add('is-revealed');
    } else {
      pending.push(el);
    }
  }
  if (pending.length) {
    document.documentElement.classList.add('has-reveal');
    const observer = new IntersectionObserver(
      (entries) => {
        let index = 0;
        for (const entry of entries) {
          if (!entry.isIntersecting) continue;
          const el = entry.target;
          el.style.setProperty('--reveal-delay', `${Math.min(index, 7) * 65}ms`);
          el.classList.add('is-revealed');
          observer.unobserve(el);
          index++;
        }
      },
      { threshold: 0.08, rootMargin: '0px 0px -40px 0px' },
    );
    pending.forEach((el) => observer.observe(el));
  }
}

// Custom confirm modal for destructive forms carrying data-confirm-title.
const confirmModal = document.querySelector('[data-confirm-modal]');
if (confirmModal && typeof confirmModal.showModal === 'function') {
  const titleEl = confirmModal.querySelector('[data-confirm-title]');
  const bodyEl = confirmModal.querySelector('[data-confirm-body]');
  const okBtn = confirmModal.querySelector('[data-confirm-ok]');
  const cancelBtns = [...confirmModal.querySelectorAll('[data-confirm-cancel]')];
  let pendingForm = null;
  let pendingSubmitter = null;
  let lastTrigger = null;

  const closeModal = () => {
    pendingForm = null;
    pendingSubmitter = null;
    if (confirmModal.open) confirmModal.close();
  };

  confirmModal.addEventListener('close', () => {
    if (lastTrigger?.isConnected) lastTrigger.focus();
    lastTrigger = null;
  });

  cancelBtns.forEach((btn) => btn.addEventListener('click', closeModal));

  // Backdrop click closes the modal (clicks on the dialog box itself have target === confirmModal when outside inner div).
  confirmModal.addEventListener('click', (event) => {
    if (event.target === confirmModal) closeModal();
  });

  okBtn.addEventListener('click', () => {
    const form = pendingForm;
    const submitter = pendingSubmitter;
    lastTrigger = null;
    closeModal();
    if (!form) return;
    form.dataset.confirmed = '1';
    if (submitter && typeof form.requestSubmit === 'function') {
      form.requestSubmit(submitter);
    } else {
      form.submit();
    }
  });

  document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm-title]');
    if (!form) return;
    if (form.dataset.confirmed === '1') {
      delete form.dataset.confirmed;
      return;
    }
    event.preventDefault();
    pendingForm = form;
    pendingSubmitter = event.submitter || null;
    lastTrigger = event.submitter || document.activeElement;
    titleEl.textContent = form.dataset.confirmTitle || 'ยืนยันการดำเนินการ';
    bodyEl.textContent = form.dataset.confirmBody || '';
    bodyEl.hidden = !bodyEl.textContent;
    okBtn.textContent = form.dataset.confirmOk || 'ยืนยัน';
    confirmModal.showModal();
    // Focus the Cancel button by default so accidental Enter presses do not confirm destructive actions.
    cancelBtns[cancelBtns.length - 1]?.focus();
  });
}

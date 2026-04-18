/* ========== STATE ========== */
const BASE = '/babyhouse';
let products      = [];
let cart          = [];
let wishlist      = JSON.parse(localStorage.getItem('babyWish')) || [];
let currentFilter = 'all';
let currentUser   = JSON.parse(localStorage.getItem('babyUser')) || null;

/* ========== INIT ========== */
document.addEventListener('DOMContentLoaded', () => {
  loadProducts();
  updateBadges();
  updateAccountBtn();
  initNavbar();
  initSearch();
  initScrollTop();

  // Nav links smooth scroll
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      scrollToSection(link.getAttribute('href').substring(1));
      setActiveNav(link);
      document.getElementById('navLinks').classList.remove('open');
    });
  });

  document.getElementById('hamburger').addEventListener('click', () => {
    document.getElementById('navLinks').classList.toggle('open');
  });

  document.getElementById('cartBtn').addEventListener('click',     () => openCart());
  document.getElementById('wishlistBtn').addEventListener('click', () => openWishlist());
  document.getElementById('accountBtn').addEventListener('click',  () => openModal('accountModal'));

  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
      if (e.target === overlay) closeModal(overlay.id);
    });
  });

  // إذا المستخدم مسجل دخول، جيب السلة من السيرفر
  if (currentUser) loadCart();
});

/* ========== NAVBAR ========== */
function initNavbar() {
  window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
    ['home','about','products','contact'].forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      const rect = el.getBoundingClientRect();
      if (rect.top <= 100 && rect.bottom >= 100) {
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        const lnk = document.querySelector(`.nav-link[href="#${id}"]`);
        if (lnk) lnk.classList.add('active');
      }
    });
  });
}
function setActiveNav(link) {
  document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
  link.classList.add('active');
}

/* ========== SEARCH ========== */
function initSearch() {
  const bar   = document.getElementById('searchBar');
  const input = document.getElementById('searchInput');

  document.getElementById('searchToggle').addEventListener('click', () => {
    bar.classList.toggle('active');
    if (bar.classList.contains('active')) input.focus();
  });
  document.getElementById('closeSearch').addEventListener('click', () => bar.classList.remove('active'));

  const doSearch = () => {
    const q = input.value.trim();
    loadProducts(currentFilter, q);
    bar.classList.remove('active');
    scrollToSection('products');
  };
  document.getElementById('searchBtn').addEventListener('click', doSearch);
  input.addEventListener('keypress', e => { if (e.key === 'Enter') doSearch(); });
}

/* ========== SCROLL ========== */
function scrollToSection(id) {
  const el = document.getElementById(id);
  if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
function scrollToTop() { window.scrollTo({ top: 0, behavior: 'smooth' }); }
function initScrollTop() {
  const btn = document.getElementById('scrollTop');
  window.addEventListener('scroll', () => btn.classList.toggle('visible', window.scrollY > 400));
}

/* ========== PRODUCTS (من السيرفر) ========== */
function loadProducts(cat = 'all', search = '') {
  let url = `${BASE}/products.php?`;
  if (cat && cat !== 'all') url += `category=${cat}&`;
  if (search)               url += `search=${encodeURIComponent(search)}`;

  fetch(url)
    .then(r => r.json())
    .then(data => {
      products = data;
      renderProducts(products);
    })
    .catch(() => showToast('⚠️ Failed to load products'));
}

function renderProducts(list) {
  const grid = document.getElementById('productsGrid');
  if (!list.length) {
    grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><span>🔍</span><p>No products found!</p></div>`;
    return;
  }
  grid.innerHTML = list.map(createProductCard).join('');
}

function createProductCard(p) {
  const inWish = wishlist.some(w => w.id == p.id);
  const inCart = cart.some(c => c.product_id == p.id);
  return `
    <div class="product-card" id="card-${p.id}">
      <div class="product-img" onclick="openProduct(${p.id})">
        ${p.discount > 0 ? `<div class="product-badge">-${p.discount}%</div>` : ''}
        <div class="product-actions">
          <button class="action-btn ${inWish ? 'liked' : ''}" onclick="toggleWishlist(event,${p.id})" title="Wishlist">
            <i class="${inWish ? 'fas' : 'far'} fa-heart"></i>
          </button>
          <button class="action-btn" onclick="openProduct(${p.id})" title="Quick View">
            <i class="fas fa-eye"></i>
          </button>
        </div>
        <img src="${p.image}" alt="${p.name}" style="width:100%;height:200px;object-fit:cover;">
      </div>
      <div class="product-info">
        <div class="product-cat">${p.category}</div>
        <div class="product-name">${p.name}</div>
        <div class="product-footer">
          <div class="product-price">
            ${p.oldPrice > p.price ? `<span class="old-price">${p.oldPrice} DA</span>` : ''}
            ${p.price} DA
          </div>
          <button class="add-cart-btn" onclick="addToCart(${p.id})">
            <i class="fas fa-${inCart ? 'check' : 'plus'}"></i>
          </button>
        </div>
      </div>
    </div>`;
}

/* ========== FILTER ========== */
function filterProducts(cat) {
  currentFilter = cat;
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  const btn = [...document.querySelectorAll('.filter-btn')]
    .find(b => b.textContent.toLowerCase().trim() === cat || (cat === 'all' && b.textContent.trim() === 'All'));
  if (btn) btn.classList.add('active');
  loadProducts(cat);
  scrollToSection('products');
}

/* ========== CART ========== */
function loadCart() {
  if (!currentUser) return;
  fetch(`${BASE}/cart.php?action=get&user_id=${currentUser.id}`)
    .then(r => r.json())
    .then(data => { cart = data; updateBadges(); });
}

function addToCart(id) {
  if (!currentUser) {
    openModal('accountModal');
    showToast('👤 Please login to add to cart!');
    return;
  }
  fetch(`${BASE}/cart.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'add', user_id: currentUser.id, product_id: id })
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      const p = products.find(x => x.id == id);
      showToast(`✅ ${p ? p.name : 'Product'} added to cart!`);
      loadCart();
      renderProducts(products);
    }
  });
}

function removeFromCart(product_id) {
  fetch(`${BASE}/cart.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'remove', user_id: currentUser.id, product_id })
  })
  .then(() => { loadCart(); setTimeout(renderCartModal, 300); });
}

function updateQty(product_id, delta) {
  const item = cart.find(c => c.product_id == product_id);
  if (!item) return;
  const newQty = item.qty + delta;
  fetch(`${BASE}/cart.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'update', user_id: currentUser.id, product_id, qty: newQty })
  })
  .then(() => { loadCart(); setTimeout(renderCartModal, 300); });
}

function openCart() { if (currentUser) loadCart(); renderCartModal(); openModal('cartModal'); }

function renderCartModal() {
  const container = document.getElementById('cartItems');
  const totalEl   = document.getElementById('cartTotal');
  if (!cart.length) {
    container.innerHTML = `<div class="empty-state"><span>🛒</span><p>Your cart is empty</p></div>`;
    totalEl.textContent = '0';
    return;
  }
  container.innerHTML = cart.map(item => `
    <div class="cart-item">
      <img src="${item.image}" style="width:50px;height:50px;object-fit:cover;border-radius:5px;">
      <div class="cart-item-info">
        <h4>${item.name}</h4>
        <p>${item.price} DA × ${item.qty} = ${item.price * item.qty} DA</p>
      </div>
      <div class="cart-item-controls">
        <button class="qty-btn" onclick="updateQty(${item.product_id},-1)">−</button>
        <span class="qty-num">${item.qty}</span>
        <button class="qty-btn" onclick="updateQty(${item.product_id},1)">+</button>
        <button class="remove-btn" onclick="removeFromCart(${item.product_id})">Remove</button>
      </div>
    </div>`).join('');
  totalEl.textContent = cart.reduce((s, i) => s + i.price * i.qty, 0).toLocaleString();
}

function checkout() {
  if (!currentUser) { openModal('accountModal'); showToast('👤 Please login!'); return; }
  if (!cart.length) { showToast('🛒 Your cart is empty!'); return; }

  const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
  document.getElementById('cartItems').innerHTML = `
    <div style="display:flex;flex-direction:column;gap:12px;">
      <h3 style="font-size:1rem;font-weight:800;">📦 Complete Your Order</h3>
      <input id="orderName"    placeholder="Full Name"    value="${currentUser.name}"
             style="padding:12px;border:2px solid #e0eced;border-radius:12px;font-size:0.95rem;width:100%">
      <input id="orderPhone"   placeholder="Phone Number"
             style="padding:12px;border:2px solid #e0eced;border-radius:12px;font-size:0.95rem;width:100%">
      <input id="orderAddress" placeholder="Delivery Address"
             style="padding:12px;border:2px solid #e0eced;border-radius:12px;font-size:0.95rem;width:100%">
      <p style="font-weight:900;color:var(--primary);font-size:1.1rem;">Total: ${total.toLocaleString()} DA</p>
      <button class="btn-primary" onclick="confirmOrder()" style="justify-content:center;">
        Confirm Order ✅
      </button>
    </div>`;
  document.getElementById('cartTotal').textContent = total.toLocaleString();
}

function confirmOrder() {
  const name    = document.getElementById('orderName')?.value.trim();
  const phone   = document.getElementById('orderPhone')?.value.trim();
  const address = document.getElementById('orderAddress')?.value.trim();
  if (!name || !phone || !address) { showToast('⚠️ Please fill all fields'); return; }

  const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
  const items = cart.map(i => ({ product_id: i.product_id, name: i.name, price: i.price, qty: i.qty }));

  fetch(`${BASE}/orders.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ user_id: currentUser.id, name, phone, address, total, items })
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      showToast(`🎉 Order #${res.order_id} placed! Total: ${total.toLocaleString()} DA`);
      cart = []; updateBadges(); closeModal('cartModal');
      // نرجع الزر لحالته
      document.querySelector('.modal-footer .btn-primary').textContent = 'Checkout 💳';
      document.querySelector('.modal-footer .btn-primary').onclick = checkout;
    } else {
      showToast(`❌ ${res.msg}`);
    }
  });
}

/* ========== WISHLIST (localStorage) ========== */
function toggleWishlist(event, id) {
  event.stopPropagation();
  const product = products.find(p => p.id == id);
  const idx     = wishlist.findIndex(w => w.id == id);
  if (idx >= 0) {
    wishlist.splice(idx, 1);
    showToast(`💔 Removed from wishlist`);
  } else {
    wishlist.push(product);
    showToast(`❤️ Added to wishlist!`);
  }
  localStorage.setItem('babyWish', JSON.stringify(wishlist));
  updateBadges();
  renderProducts(products);
}

function openWishlist() { renderWishlistModal(); openModal('wishlistModal'); }

function renderWishlistModal() {
  const container = document.getElementById('wishlistItems');
  if (!wishlist.length) {
    container.innerHTML = `<div class="empty-state"><span>💔</span><p>Your wishlist is empty</p></div>`;
    return;
  }
  container.innerHTML = wishlist.map(item => `
    <div class="cart-item">
      <img src="${item.image}" style="width:50px;height:50px;object-fit:cover;border-radius:5px;">
      <div class="cart-item-info">
        <h4>${item.name}</h4>
        <p>${item.price} DA</p>
      </div>
      <div class="cart-item-controls">
        <button class="add-cart-btn" onclick="addToCart(${item.id}); renderWishlistModal();">Add to Cart</button>
        <button class="remove-btn"   onclick="toggleWishlist(event,${item.id}); renderWishlistModal();">Remove</button>
      </div>
    </div>`).join('');
}

/* ========== PRODUCT MODAL ========== */
function openProduct(id) {
  const p      = products.find(x => x.id == id);
  const inWish = wishlist.some(w => w.id == id);
  document.getElementById('productModalContent').innerHTML = `
    <div class="product-modal-content">
      <div class="modal-product-img">
        <img src="${p.image}" alt="${p.name}" style="width:100%;border-radius:15px;">
      </div>
      <div class="modal-product-info">
        <div class="product-cat">${p.category}</div>
        <h2>${p.name}</h2>
        <div class="price">
          ${p.oldPrice > p.price ? `<span style="font-size:1rem;color:#aaa;text-decoration:line-through;margin-right:8px">${p.oldPrice} DA</span>` : ''}
          ${p.price} DA
        </div>
        <p>Best quality ${p.name} for your baby.</p>
        <div class="modal-product-actions">
          <button class="btn-primary" onclick="addToCart(${p.id}); closeModal('productModal')">
            <i class="fas fa-cart-plus"></i> Add to Cart
          </button>
          <button class="btn-outline" onclick="toggleWishlist(event,${p.id}); closeModal('productModal')"
                  style="color:var(--primary);border-color:var(--primary)">
            <i class="${inWish ? 'fas' : 'far'} fa-heart"></i>
            ${inWish ? 'Remove from Wishlist' : 'Add to Wishlist'}
          </button>
        </div>
      </div>
    </div>`;
  openModal('productModal');
}

/* ========== AUTH ========== */
function openModal(id)  { document.getElementById(id).classList.add('active');    document.body.style.overflow = 'hidden'; }
function closeModal(id) { document.getElementById(id).classList.remove('active'); document.body.style.overflow = ''; }

function switchTab(tab) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
  document.getElementById(tab + 'Form').classList.add('active');
  const btns = document.querySelectorAll('.tab-btn');
  if (tab === 'login') btns[0].classList.add('active'); else btns[1].classList.add('active');
}

function login() {
  const email = document.getElementById('loginEmail').value.trim();
  const pass  = document.getElementById('loginPass').value;
  if (!email || !pass) { showToast('⚠️ Please fill all fields'); return; }

  fetch(`${BASE}/auth.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'login', email, password: pass })
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      currentUser = res.user;
      localStorage.setItem('babyUser', JSON.stringify(currentUser));
      showToast(`👋 Welcome back, ${currentUser.name}!`);
      closeModal('accountModal');
      updateAccountBtn();
      loadCart();
    } else {
      showToast(`❌ ${res.msg}`);
    }
  });
}


function register() {
  const name  = document.getElementById('regName').value.trim();
  const email = document.getElementById('regEmail').value.trim();
  const pass  = document.getElementById('regPass').value;
  if (!name || !email || !pass) { showToast('⚠️ Please fill all fields'); return; }

  fetch(`${BASE}/auth.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'register', name, email, password: pass })
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      currentUser = res.user;
      localStorage.setItem('babyUser', JSON.stringify(currentUser));
      showToast(`🎉 Welcome, ${currentUser.name}!`);
      closeModal('accountModal');
      updateAccountBtn();
    } else {
      showToast(`❌ ${res.msg}`);
    }
  });
}

function updateAccountBtn() {
  const btn = document.getElementById('accountBtn');
  if (!btn) return;
  btn.title     = currentUser ? currentUser.name : 'Account';
  btn.innerHTML = currentUser ? `<i class="fas fa-user-check"></i>` : `<i class="fas fa-user"></i>`;
}

/* ========== BADGES ========== */
function updateBadges() {
  const cartCount = cart.reduce((s, i) => s + parseInt(i.qty), 0);
  const wishCount = wishlist.length;
  const cb = document.getElementById('cartBadge');
  const wb = document.getElementById('wishBadge');
  if (cb) { cb.textContent = cartCount; cb.style.display = cartCount > 0 ? 'flex' : 'none'; }
  if (wb) { wb.textContent = wishCount; wb.style.display = wishCount > 0 ? 'flex' : 'none'; }
}

/* ========== CONTACT ========== */
function handleContact(e) {
  e.preventDefault();
  const form    = e.target;
  const name    = form[0].value.trim();
  const email   = form[1].value.trim();
  const message = form[2].value.trim();

  fetch(`${BASE}/contact.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name, email, message })
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      showToast('✉️ Message sent! We will contact you soon.');
      form.reset();
    } else {
      showToast(`❌ ${res.msg}`);
    }
  });
}

/* ========== TOAST ========== */
let toastTimer;
function showToast(msg) {
  const toast = document.getElementById('toast');
  toast.textContent = msg;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
}
// ============================================
// ChipsBrow — Shared Application Logic
// ============================================

// --- Product Data ---
const PRODUCTS = [
  {
    id: 'chipsbrow-kecil',
    name: 'ChipsBrow',
    variant: 'Kecil',
    weight: '30gr',
    price: 5000,
    image: 'static/images/chipsbrow.png',
    description: 'Brownies premium dengan chocolate chip berkualitas tinggi. Tekstur fudgy sempurna dalam kemasan praktis.'
  },
  {
    id: 'chipsbrow-besar',
    name: 'ChipsBrow',
    variant: 'Besar',
    weight: '110gr',
    price: 21000,
    image: 'static/images/chipsbrow.png',
    description: 'Brownies premium dengan chocolate chip berkualitas tinggi. Ukuran besar untuk dinikmati bersama keluarga.'
  },
  {
    id: 'brown-sugar-cookies',
    name: 'Brown Sugar Mini Cookies',
    variant: '',
    weight: '80gr',
    price: 10000,
    image: 'static/images/cookies.png',
    description: 'Mini cookies dengan brown sugar yang renyah di luar, chewy di dalam. Perfect snack untuk menemani harimu.'
  }
];

// --- LocalStorage Migration (chipbrow -> chipsbrow) ---
(function() {
  var keys = ['cart', 'orders', 'stock', 'users', 'current_user'];
  keys.forEach(function(key) {
    var oldKey = 'chipbrow_' + key;
    var newKey = 'chipsbrow_' + key;
    if (localStorage.getItem(oldKey) && !localStorage.getItem(newKey)) {
      localStorage.setItem(newKey, localStorage.getItem(oldKey));
    }
  });
})();


// --- Format Rupiah ---
function formatRupiah(num) {
  return 'Rp ' + num.toLocaleString('id-ID');
}

// --- Cart Management ---
function getCart() {
  return JSON.parse(localStorage.getItem('chipsbrow_cart') || '[]');
}

function saveCart(cart) {
  localStorage.setItem('chipsbrow_cart', JSON.stringify(cart));
  updateCartBadge();
}

function addToCart(productId, qty) {
  qty = qty || 1;
  var cart = getCart();
  var existing = cart.find(function(item) { return item.productId === productId; });
  if (existing) {
    existing.quantity += qty;
  } else {
    cart.push({ productId: productId, quantity: qty });
  }
  saveCart(cart);
}

function removeFromCart(productId) {
  var cart = getCart();
  cart = cart.filter(function(item) { return item.productId !== productId; });
  saveCart(cart);
}

function updateCartItemQty(productId, qty) {
  var cart = getCart();
  var item = cart.find(function(i) { return i.productId === productId; });
  if (item) {
    item.quantity = Math.max(1, Math.min(99, qty));
  }
  saveCart(cart);
}

function clearCart() {
  localStorage.removeItem('chipsbrow_cart');
  updateCartBadge();
}

function getCartTotal() {
  var cart = getCart();
  return cart.reduce(function(total, item) {
    var product = getProductById(item.productId);
    return total + (product ? product.price * item.quantity : 0);
  }, 0);
}

function getCartItemCount() {
  var cart = getCart();
  return cart.reduce(function(count, item) { return count + item.quantity; }, 0);
}

function getProductById(id) {
  return PRODUCTS.find(function(p) { return p.id === id; });
}

function getProductsByName(name) {
  return PRODUCTS.filter(function(p) { return p.name === name; });
}

// --- Cart Badge ---
function updateCartBadge() {
  var badges = document.querySelectorAll('.cart-badge');
  var count = getCartItemCount();
  badges.forEach(function(badge) {
    badge.textContent = count;
    badge.style.display = count > 0 ? 'flex' : 'none';
  });
}

// --- Order Management ---
function getOrders() {
  return JSON.parse(localStorage.getItem('chipsbrow_orders') || '[]');
}

function saveOrder(order) {
  var orders = getOrders();
  orders.push(order);
  localStorage.setItem('chipsbrow_orders', JSON.stringify(orders));
}

function getOrderById(orderId) {
  var orders = getOrders();
  return orders.find(function(o) { return o.id === orderId; });
}

function generateOrderId() {
  var now = new Date();
  var dateStr = now.getFullYear().toString().slice(2) +
    String(now.getMonth() + 1).padStart(2, '0') +
    String(now.getDate()).padStart(2, '0');
  var rand = Math.floor(Math.random() * 9000 + 1000);
  return 'CB-' + dateStr + '-' + rand;
}

function getPaymentLabel(value) {
  var labels = {
    'transfer': 'Transfer Bank (BCA/Mandiri/BNI)',
    'ewallet': 'E-Wallet (GoPay/OVO/DANA)',
    'cod': 'COD (Bayar di Tempat)'
  };
  return labels[value] || value;
}

function getStatusLabel(status) {
  var labels = {
    'pending': 'Menunggu Pembayaran',
    'processing': 'Diproses',
    'shipped': 'Dikirim',
    'completed': 'Selesai'
  };
  return labels[status] || status;
}

function updateOrderStatus(orderId, newStatus) {
  var orders = getOrders();
  for (var i = 0; i < orders.length; i++) {
    if (orders[i].id === orderId) {
      orders[i].status = newStatus;
      break;
    }
  }
  localStorage.setItem('chipsbrow_orders', JSON.stringify(orders));
}

// --- Stock Management ---
var DEFAULT_STOCK = {
  'chipsbrow-kecil': 50,
  'chipsbrow-besar': 30,
  'brown-sugar-cookies': 40
};

function initStock() {
  if (!localStorage.getItem('chipsbrow_stock')) {
    localStorage.setItem('chipsbrow_stock', JSON.stringify(DEFAULT_STOCK));
  }
}

function getAllStock() {
  initStock();
  return JSON.parse(localStorage.getItem('chipsbrow_stock'));
}

function getStock(productId) {
  var stock = getAllStock();
  return typeof stock[productId] === 'number' ? stock[productId] : 0;
}

function setStock(productId, qty) {
  var stock = getAllStock();
  stock[productId] = Math.max(0, qty);
  localStorage.setItem('chipsbrow_stock', JSON.stringify(stock));
}

function reduceStock(productId, qty) {
  var current = getStock(productId);
  setStock(productId, current - qty);
}

function checkStock(productId, qty) {
  return getStock(productId) >= qty;
}

// --- User / Auth Management ---
function getUsers() {
  return JSON.parse(localStorage.getItem('chipsbrow_users') || '[]');
}

function saveUsers(users) {
  localStorage.setItem('chipsbrow_users', JSON.stringify(users));
}

function getCurrentUser() {
  return JSON.parse(localStorage.getItem('chipsbrow_current_user') || 'null');
}

function setCurrentUser(user) {
  localStorage.setItem('chipsbrow_current_user', JSON.stringify(user));
}

function logout() {
  localStorage.removeItem('chipsbrow_current_user');
  window.location.href = 'index.html';
}

function registerUser(name, email, password, phone) {
  var users = getUsers();
  if (users.find(function(u) { return u.email === email; })) {
    return { success: false, message: 'Email sudah terdaftar.' };
  }
  users.push({ name: name, email: email, password: password, phone: phone, createdAt: new Date().toISOString() });
  saveUsers(users);
  return { success: true };
}

function loginUser(email, password) {
  var users = getUsers();
  var user = users.find(function(u) { return u.email === email && u.password === password; });
  if (user) {
    setCurrentUser({ name: user.name, email: user.email, phone: user.phone });
    return { success: true };
  }
  return { success: false, message: 'Email atau password salah.' };
}

// --- Navbar Helpers ---
function initNavbar() {
  var navMenuBtn = document.getElementById('navMenuBtn');
  var navLinks = document.getElementById('navLinks');

  if (navMenuBtn && navLinks) {
    navMenuBtn.addEventListener('click', function() {
      navLinks.classList.toggle('active');
      navMenuBtn.textContent = navLinks.classList.contains('active') ? '✕' : '☰';
    });

    navLinks.querySelectorAll('a').forEach(function(link) {
      link.addEventListener('click', function() {
        navLinks.classList.remove('active');
        navMenuBtn.textContent = '☰';
      });
    });
  }

  // Navbar scroll effect
  window.addEventListener('scroll', function() {
    var navbar = document.getElementById('navbar');
    if (navbar) {
      navbar.style.borderBottomColor = window.scrollY > 20
        ? 'rgba(212, 165, 116, 0.18)'
        : 'rgba(212, 165, 116, 0.12)';
    }
  });

  // Update cart badge
  updateCartBadge();

  // Update account link
  updateAccountLink();

  // Scroll animations
  var observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { root: null, rootMargin: '0px 0px -60px 0px', threshold: 0.1 });

  document.querySelectorAll('.animate-in').forEach(function(el) { observer.observe(el); });

  // Smooth scroll for hash links
  document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      var target = document.querySelector(this.getAttribute('href'));
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
}

function updateAccountLink() {
  var accountLink = document.getElementById('accountLink');
  if (accountLink) {
    var user = getCurrentUser();
    if (user) {
      accountLink.textContent = user.name.split(' ')[0];
      accountLink.href = 'history.html';
    } else {
      accountLink.textContent = 'Login';
      accountLink.href = 'login.html';
    }
  }
}

// --- Toast Notification ---
function showToast(message, duration) {
  duration = duration || 2500;
  var existing = document.querySelector('.toast-notification');
  if (existing) existing.remove();

  var toast = document.createElement('div');
  toast.className = 'toast-notification';
  toast.textContent = message;
  document.body.appendChild(toast);

  requestAnimationFrame(function() {
    toast.classList.add('show');
  });

  setTimeout(function() {
    toast.classList.remove('show');
    setTimeout(function() { toast.remove(); }, 400);
  }, duration);
}

// --- Initialize on DOMContentLoaded ---
document.addEventListener('DOMContentLoaded', function() {
  initNavbar();
});

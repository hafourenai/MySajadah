const WHATSAPP_NUMBER = "6281291474512";

// Product Data - Enhanced with better descriptions if possible, but keeping structure for now
const products = [
  { id: 1, name: "Mukena Zoya", category: "Mukena", price: 249000, image: "images/m1.jpg", badge: "Bestseller" },
  { id: 2, name: "Mukena Elzatta", category: "Mukena", price: 450000, image: "images/m2.jpg", badge: "New" },
  { id: 3, name: "Mukena Inayah", category: "Mukena", price: 1250000, image: "images/m3.jpg", badge: "Hot" },
  { id: 4, name: "Mukena Muyassara", category: "Mukena", price: 175000, image: "images/m4.jpg", badge: "Sale" },
  { id: 5, name: "Mukena Nada by Ifa Razak", category: "Mukena", price: 550000, image: "images/m5.jpg", badge: "Bestseller" },
  { id: 6, name: "Mukena Maria", category: "Mukena", price: 320000, image: "images/m6.jpg", badge: "New" },
  { id: 7, name: "Mukena Rabbani", category: "Mukena", price: 899000, image: "images/m7.jpg", badge: "Hot" },
  { id: 8, name: "Sajadah Turki Premium", category: "Sajadah", price: 899000, image: "images/m8.jpg", badge: null },
  { id: 9, name: "Sajadah Turki Premium", category: "Sajadah", price: 85000, image: "images/s1.jpg", badge: null },
  { id: 10, name: "Sajadah Anti Slip", category: "Sajadah", price: 85000, image: "images/s2.jpg", badge: null },
  { id: 11, name: "Sajadah Bulu Halus", category: "Sajadah", price: 85000, image: "images/ss3.jpg", badge: null },
  { id: 12, name: "Sajadah Karpet Tebal ", category: "Sajadah", price: 85000, image: "images/s4.jpg", badge: null },
  { id: 13, name: "Sarung BHS ", category: "Sarung", price: 500000, image: "images/r1.jpg", badge:"Bestseller" },
  { id: 14, name: "Sarung Tenun ", category: "Sarung", price: 550000, image: "images/r2.jpg", badge: "New" },
  { id: 15, name: "Sarung Batik ", category: "Sarung", price: 150000, image: "images/r3.jpg", badge: null },
  { id: 16, name: "Sarung Tenun ", category: "Sarung", price: 100000, image: "images/r4.jpg", badge: "Hot" },
  { id: 17, name: "Sarung Batik ", category: "Sarung", price: 85000, image: "images/r5.jpg", badge: null },
  { id: 18, name: "Sarung BHS ", category: "Sarung", price: 85000, image: "images/r6.jpg", badge: "Bestseller" },
  { id: 19, name: "Sarung Tenun ", category: "Sarung", price: 85000, image: "images/r7.jpg", badge: null },
];

let cart = [];
let currentFilter = "all";
let user = null;

// Initialization
document.addEventListener("DOMContentLoaded", () => {
  checkLoginStatus();
  renderProducts(products);
  loadCartFromStorage();
});

function checkLoginStatus() {
    const savedUser = localStorage.getItem('user');
    if (savedUser) {
        user = JSON.parse(savedUser);
        updateAuthUI();
    }
}

function updateAuthUI() {
    const authContainer = document.getElementById('authButtons');
    if (!authContainer) return; // Might not exist on all pages

    if (user) {
        authContainer.innerHTML = `
            <div class="user-profile" onclick="logout()">
                <span>Hai, ${user.name.split(' ')[0]}</span>
                <i class="fas fa-sign-out-alt" title="Logout"></i>
            </div>
        `;
    } else {
        authContainer.innerHTML = `
            <a href="login.html" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">Login</a>
        `;
    }
}

function logout() {
    if(confirm('Apakah Anda yakin ingin logout?')) {
        localStorage.removeItem('user');
        user = null;
        window.location.href = 'logout.php';
    }
}

// Product Rendering
function renderProducts(productsToRender) {
  const grid = document.getElementById("productsGrid");
  if (!grid) return;
  
  grid.innerHTML = "";

  productsToRender.forEach((product) => {
    const card = document.createElement("div");
    card.className = "product-card";
    card.innerHTML = `
            <div class="product-image-container">
                <img src="${product.image}" alt="${product.name}" class="product-image">
                ${product.badge ? `<span class="product-badge">${product.badge}</span>` : ""}
            </div>
            <div class="product-info">
                <div class="product-category">${product.category}</div>
                <h3 class="product-name">${product.name}</h3>
                <div class="product-price">Rp ${product.price.toLocaleString("id-ID")}</div>
                <div class="product-actions">
                    <button class="btn btn-primary" onclick="addToCart(${product.id})">
                        <i class="fas fa-cart-plus"></i> Tambah
                    </button>
                    <button class="btn btn-secondary" onclick="viewDetails(${product.id})">
                        <i class="fas fa-eye"></i> Detail
                    </button>
                </div>
            </div>
        `;
    grid.appendChild(card);
  });
}

// Filtering & Search
function filterProducts(category) {
  currentFilter = category;
  const filtered = category === "all" ? products : products.filter((p) => p.category === category);
  renderProducts(filtered);
}

function searchProducts() {
  const searchTerm = document.getElementById("searchInput").value.toLowerCase();
  const filtered = products.filter(
    (p) =>
      p.name.toLowerCase().includes(searchTerm) ||
      p.category.toLowerCase().includes(searchTerm)
  );
  renderProducts(filtered);
}

const searchInput = document.getElementById("searchInput");
if (searchInput) {
    searchInput.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
        searchProducts();
        }
    });
}

// Cart Management
function loadCartFromStorage() {
    const savedCart = localStorage.getItem('cart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        updateCartCount();
    }
}

function saveCartToStorage() {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function updateCartCount() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCountEl = document.querySelector(".cart-count");
    if (cartCountEl) cartCountEl.textContent = count;
}

function addToCart(productId) {
  const product = products.find((p) => p.id === productId);
  if (product) {
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ ...product, quantity: 1 });
    }
    
    saveCartToStorage();
    updateCartCount();
    showNotification();
    
    // Animate Cart Icon
    const cartIcon = document.querySelector(".cart-icon");
    if (cartIcon) {
        cartIcon.style.transform = "scale(1.3)";
        setTimeout(() => {
        cartIcon.style.transform = "scale(1)";
        }, 300);
    }
  }
}

function updateQuantity(index, change) {
    if (cart[index].quantity + change > 0) {
        cart[index].quantity += change;
        saveCartToStorage();
        updateCartCount();
        renderCart();
    }
}

function removeFromCart(index) {
  cart.splice(index, 1);
  saveCartToStorage();
  updateCartCount();
  renderCart();
}

function renderCart() {
  const container = document.getElementById("cartItemsContainer");
  if (!container) return;

  if (cart.length === 0) {
    container.innerHTML = '<div class="empty-cart" style="text-align:center; padding: 2rem;"><i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 1rem; color: #ddd;"></i><p>Keranjang belanja Anda kosong</p></div>';
    return;
  }

  const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

  container.innerHTML = `
        <div class="cart-items">
            ${cart.map((item, index) => `
                <div class="cart-item">
                    <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                    <div class="cart-item-details">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">Rp ${item.price.toLocaleString("id-ID")}</div>
                        <div class="cart-item-quantity">
                            <button class="quantity-btn" onclick="updateQuantity(${index}, -1)">-</button>
                            <span>${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                    </div>
                    <button class="remove-item" onclick="removeFromCart(${index})" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `).join("")}
        </div>
        <div class="cart-total">
            <span>Total:</span>
            <span>Rp ${total.toLocaleString("id-ID")}</span>
        </div>
        <button class="submit-btn" onclick="checkout()">
            <i class="fas fa-credit-card"></i> Checkout
        </button>
    `;
}

function toggleCart() {
  const modal = document.getElementById("cartModal");
  if (!modal) return;
  
  const isShown = modal.classList.contains("show");

  if (isShown) {
    modal.classList.remove("show");
  } else {
    renderCart();
    modal.classList.add("show");
  }
}

// Checkout Logic
function checkout() {
  if (cart.length === 0) return;

  const container = document.getElementById("cartItemsContainer");
  const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
  
  // Pre-fill if logged in
  const nameVal = user ? `value="${user.name}"` : '';
  const emailVal = user ? `value="${user.email}"` : '';
  const phoneVal = user && user.phone ? `value="${user.phone}"` : '';
  const addrVal = user && user.address ? user.address : '';

  container.innerHTML = `
        <h3 style="margin-bottom: 1.5rem; color: var(--dark-color);">Informasi Pembayaran</h3>
        <form id="checkoutForm" onsubmit="processCheckout(event)">
            <div class="form-group">
                <label for="checkoutName">Nama Lengkap *</label>
                <input type="text" id="checkoutName" required placeholder="Masukkan nama Anda" ${nameVal}>
            </div>
            <div class="form-group">
                <label for="checkoutEmail">Email *</label>
                <input type="email" id="checkoutEmail" required placeholder="nama@email.com" ${emailVal}>
            </div>
            <div class="form-group">
                <label for="checkoutPhone">Nomor Telepon *</label>
                <input type="tel" id="checkoutPhone" required placeholder="08123456789" pattern="[0-9]{10,13}" ${phoneVal}>
            </div>
            <div class="form-group">
                <label for="checkoutAddress">Alamat Pengiriman Lengkap *</label>
                <textarea id="checkoutAddress" required placeholder="Masukkan alamat lengkap dengan kode pos">${addrVal}</textarea>
            </div>
            <div class="form-group">
                <label for="checkoutPayment">Metode Pembayaran *</label>
                <select id="checkoutPayment" required>
                    <option value="">Pilih metode pembayaran</option>
                    <option value="transfer">Transfer Bank (BCA, Mandiri, BNI)</option>
                    <option value="cod">COD (Bayar di Tempat)</option>
                    <option value="ewallet">E-Wallet (OVO/GoPay/Dana)</option>
                </select>
            </div>
            <div class="cart-total">
                <span>Total Pembayaran:</span>
                <span>Rp ${total.toLocaleString("id-ID")}</span>
            </div>
            <button type="submit" class="submit-btn">
                <i class="fas fa-check-circle"></i> Konfirmasi Pesanan
            </button>
            <button type="button" class="btn btn-secondary" onclick="renderCart()" style="width: 100%; margin-top: 0.5rem; border-radius: 8px;">
                <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
            </button>
        </form>
    `;
}

async function processCheckout(e) {
  e.preventDefault();

  const orderData = {
    customer: {
      name: document.getElementById("checkoutName").value,
      email: document.getElementById("checkoutEmail").value,
      phone: document.getElementById("checkoutPhone").value,
      address: document.getElementById("checkoutAddress").value,
      payment: document.getElementById("checkoutPayment").value,
    },
    items: cart,
    total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
  };

  const submitBtn = e.target.querySelector('button[type="submit"]');
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
  submitBtn.disabled = true;

  try {
    const response = await fetch("checkout.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(orderData),
    });

    const result = await response.json();

    if (result.success) {
      const whatsappMessage = generateWhatsAppMessage(result);
      const waUrl = `https://api.whatsapp.com/send?phone=${WHATSAPP_NUMBER}&text=${encodeURIComponent(whatsappMessage)}`;

      cart = [];
      saveCartToStorage();
      updateCartCount();
      toggleCart();

      const notification = document.getElementById("notification");
      notification.innerHTML = '<i class="fas fa-check-circle"></i> Pesanan berhasil! Mengarahkan ke WhatsApp...';
      notification.classList.add("show");

      setTimeout(() => {
        window.open(waUrl, "_blank");
        notification.classList.remove("show");
      }, 1500);
    } else {
      alert("Terjadi kesalahan: " + result.message);
      submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Konfirmasi Pesanan';
      submitBtn.disabled = false;
    }
  } catch (error) {
    alert("Gagal memproses pesanan: " + error.message);
    submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Konfirmasi Pesanan';
    submitBtn.disabled = false;
  }
}

function generateWhatsAppMessage(orderResult) {
  let message = `*PESANAN BARU - MySajadah*\n`;
  message += `━━━━━━━━━━━━━━━━━━━━\n\n`;
  message += `*No. Pesanan:* ${orderResult.orderNumber}\n\n`;

  message += `*DATA PELANGGAN*\n`;
  message += `Nama: ${orderResult.customer.name}\n`;
  message += `Email: ${orderResult.customer.email}\n`;
  message += `Telepon: ${orderResult.customer.phone}\n`;
  message += `Alamat: ${orderResult.customer.address}\n\n`;

  message += `*DETAIL PESANAN*\n`;
  orderResult.items.forEach((item, index) => {
    message += `${index + 1}. ${item.name} (${item.quantity}x)\n`;
    message += `   @ Rp ${item.price.toLocaleString("id-ID")} = Rp ${(item.price * item.quantity).toLocaleString("id-ID")}\n`;
  });

  message += `\n━━━━━━━━━━━━━━━━━━━━\n`;
  message += `*TOTAL: Rp ${orderResult.total.toLocaleString("id-ID")}*\n`;
  message += `*Metode Bayar: ${getPaymentMethodName(orderResult.customer.payment)}*\n\n`;
  message += `Mohon konfirmasi pesanan ini. Terima kasih! 🙏`;

  return message;
}

function getPaymentMethodName(method) {
  const methods = {
    transfer: "Transfer Bank",
    cod: "COD (Bayar di Tempat)",
    ewallet: "E-Wallet",
  };
  return methods[method] || method.toUpperCase();
}

// Authentication Handlers
async function handleLogin(e) {
    e.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    
    try {
        const response = await fetch('login.php', {
            method: 'POST',
            body: JSON.stringify({email, password})
        });
        const result = await response.json();
        
        if(result.success) {
            localStorage.setItem('user', JSON.stringify(result.user));
            if (result.redirect) {
                window.location.href = result.redirect;
            } else {
                window.location.href = 'index.php';
            }
        } else {
            alert(result.message);
        }
    } catch(err) {
        alert('Login failed');
    }
}

async function handleRegister(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch('register.php', {
            method: 'POST',
            body: JSON.stringify(data)
        });
        const result = await response.json();
        
        if(result.success) {
            alert('Registrasi berhasil! Silakan login.');
            window.location.href = 'login.html';
        } else {
            alert(result.message);
        }
    } catch(err) {
        alert('Registration failed');
    }
}

// Utils
function showNotification() {
    const notification = document.getElementById("notification");
    if (!notification) return;
    
    notification.innerHTML = '<i class="fas fa-check-circle"></i> Produk berhasil ditambahkan ke keranjang!';
    notification.classList.add("show");
    setTimeout(() => {
        notification.classList.remove("show");
    }, 3000);
}

function viewDetails(productId) {
  const product = products.find((p) => p.id === productId);
  
  const modal = document.createElement('div');
  modal.style.cssText = `
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.8); display: flex;
    justify-content: center; align-items: center; z-index: 5000;
  `;

  const content = document.createElement('div');
  content.style.cssText = `
    background: white; padding: 20px; border-radius: 12px;
    max-width: 800px; width: 90%; display: grid;
    grid-template-columns: 1fr 1fr; gap: 20px; align-items: start;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  `;

  // Responsive for modal
  if (window.innerWidth < 768) {
      content.style.gridTemplateColumns = "1fr";
      content.style.maxHeight = "90vh";
      content.style.overflowY = "auto";
  }

  const imageContainer = document.createElement('div');
  imageContainer.style.cssText = `aspect-ratio: 1; width: 100%; overflow: hidden; border-radius: 8px;`;

  const image = document.createElement('img');
  image.src = product.image;
  image.alt = product.name;
  image.style.cssText = `width: 100%; height: 100%; object-fit: cover;`;

  imageContainer.appendChild(image);

  const details = `
    <div>
      <h2 style="margin-top: 0; margin-bottom: 10px;">${product.name}</h2>
      <p style="color: #666; margin-bottom: 5px;">Kategori: <strong>${product.category}</strong></p>
      <h3 style="color: var(--primary-color); font-size: 1.5rem; margin: 15px 0;">Rp ${product.price.toLocaleString("id-ID")}</h3>
      ${product.badge ? `<span style="background:var(--secondary-color); color:white; padding:4px 10px; border-radius:15px; font-size:0.8rem;">${product.badge}</span>` : ''}
      <p style="margin-top: 20px; line-height: 1.6; color: #555;">
        Dibuat dengan bahan berkualitas tinggi yang nyaman digunakan untuk beribadah sehari-hari. 
        Desain elegan dan modern yang cocok untuk segala usia.
      </p>
      <div style="margin-top: 30px; display: flex; gap: 10px;">
        <button class="btn btn-primary" onclick="addToCart(${product.id}); document.body.removeChild(this.closest('div').parentNode.parentNode)">
            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
        </button>
        <button class="btn btn-secondary" onclick="document.body.removeChild(this.closest('div').parentNode.parentNode)">
            Tutup
        </button>
      </div>
    </div>
  `;

  content.appendChild(imageContainer);
  content.innerHTML += details;
  modal.appendChild(content);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) document.body.removeChild(modal);
  });

  document.body.appendChild(modal);
}

// Global listeners
document.getElementById("cartModal")?.addEventListener("click", function (e) {
  if (e.target === this) toggleCart();
});

document.querySelector(".hamburger")?.addEventListener("click", () => {
  document.querySelector(".hamburger").classList.toggle("active");
  document.querySelector(".nav-menu").classList.toggle("active");
});

document.querySelectorAll(".filter-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    document.querySelectorAll(".filter-btn").forEach((b) => b.classList.remove("active"));
    this.classList.add("active");
    filterProducts(this.dataset.category);
  });
});

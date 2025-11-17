const WHATSAPP_NUMBER = "6281291474512";

const products = [
  {
    id: 1,
    name: "Mukena Zoya",
    category: "Mukena",
    price: 249000,
    image: "images/m1.jpg",
    badge: "Bestseller",
  },
  {
    id: 2,
    name: "Mukena Elzatta",
    category: "Mukena",
    price: 450000,
    image: "images/m2.jpg",
    badge: "New",
  },
  {
    id: 3,
    name: "Mukena Inayah",
    category: "Mukena",
    price: 1250000,
    image: "images/m3.jpg",
    badge: "Hot",
  },
  {
    id: 4,
    name: "Mukena Muyassara",
    category: "Mukena",
    price: 175000,
    image: "images/m4.jpg",
    badge: "Sale",
  },
  {
    id: 5,
    name: "Mukena Nada by Ifa Razak",
    category: "Mukena",
    price: 550000,
    image: "images/m5.jpg",
    badge: "Bestseller",
  },
  {
    id: 6,
    name: "Mukena Maria",
    category: "Mukena",
    price: 320000,
    image: "images/m6.jpg",
    badge: "New",
  },
  {
    id: 7,
    name: "Mukena Rabbani",
    category: "Mukena",
    price: 899000,
    image: "images/m7.jpg",
    badge: "Hot",
  },
  {
    id: 8,
    name: "Sajadah Turki Premium",
    category: "Sajadah",
    price: 899000,
    image: "images/m8.jpg",
    badge: null,
  },
  {
    id: 9,
    name: "Sajadah Turki Premium",
    category: "Sajadah",
    price: 85000,
    image:
      "images/s1.jpg",
    badge: null,
  },
  {
    id: 10,
    name: "Sajadah Anti Slip",
    category: "Sajadah",
    price: 85000,
    image:
      "images/s2.jpg",
    badge: null,
  },
  {
    id: 11,
    name: "Sajadah Bulu Halus",
    category: "Sajadah",
    price: 85000,
    image:
      "images/ss3.jpg",
    badge: null,
  },
  {
    id: 12,
    name: "Sajadah Karpet Tebal ",
    category: "Sajadah",
    price: 85000,
    image:
      "images/s4.jpg",
    badge: null,
  },
  {
    id: 13,
    name: "Sarung BHS ",
    category: "Sarung",
    price: 500000,
    image:
      "images/r1.jpg",
    badge:"Bestseller",
  },
  {
    id: 14,
    name: "Sarung Tenun ",
    category: "Sarung",
    price: 550000,
    image:
      "images/r2.jpg",
    badge: "New",
  },
  {
    id: 15,
    name: "Sarung Batik ",
    category: "Sarung",
    price: 150000,
    image:
      "images/r3.jpg",
    badge: null,
  },
  {
    id: 16,
    name: "Sarung Tenun ",
    category: "Sarung",
    price: 100000,
    image:
      "images/r4.jpg",
    badge: "Hot",
  },
  {
    id: 17,
    name: "Sarung Batik ",
    category: "Sarung",
    price: 85000,
    image:
      "images/r5.jpg",
    badge: null,
  },
  {
    id: 18,
    name: "Sarung BHS ",
    category: "Sarung",
    price: 85000,
    image:
      "images/r6.jpg",
    badge: "Bestseller",
  },
  {
    id: 19,
    name: "Sarung Tenun ",
    category: "Sarung",
    price: 85000,
    image:
      "images/r7.jpg",
    badge: null,
  },
];


let cart = [];
let currentFilter = "all";


function renderProducts(productsToRender) {
  const grid = document.getElementById("productsGrid");
  grid.innerHTML = "";

  productsToRender.forEach((product) => {
    const card = document.createElement("div");
    card.className = "product-card";
    card.innerHTML = `
            <div class="product-image-container">
                <img src="${product.image}" alt="${
      product.name
    }" class="product-image">
                ${
                  product.badge
                    ? `<span class="product-badge">${product.badge}</span>`
                    : ""
                }
            </div>
            <div class="product-info">
                <div class="product-category">${product.category}</div>
                <h3 class="product-name">${product.name}</h3>
                <div class="product-price">Rp ${product.price.toLocaleString(
                  "id-ID"
                )}</div>
                <div class="product-actions">
                    <button class="btn btn-primary" onclick="addToCart(${
                      product.id
                    })">
                        <i class="fas fa-cart-plus"></i> Tambah
                    </button>
                    <button class="btn btn-secondary" onclick="viewDetails(${
                      product.id
                    })">
                        <i class="fas fa-eye"></i> Detail
                    </button>
                </div>
            </div>
        `;
    grid.appendChild(card);
  });
}


function filterProducts(category) {
  currentFilter = category;
  const filtered =
    category === "all"
      ? products
      : products.filter((p) => p.category === category);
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

document
  .getElementById("searchInput")
  .addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
      searchProducts();
    }
  });


function updateCartCount() {
  document.querySelector(".cart-count").textContent = cart.length;
}

function addToCart(productId) {
  const product = products.find((p) => p.id === productId);
  if (product) {
    cart.push(product);
    updateCartCount();

    const notification = document.getElementById("notification");
    notification.innerHTML =
      '<i class="fas fa-check-circle"></i> Produk berhasil ditambahkan ke keranjang!';
    notification.classList.add("show");
    setTimeout(() => {
      notification.classList.remove("show");
    }, 3000);

    const cartIcon = document.querySelector(".cart-icon");
    cartIcon.style.transform = "scale(1.3)";
    setTimeout(() => {
      cartIcon.style.transform = "scale(1)";
    }, 300);
  }
}

function removeFromCart(index) {
  cart.splice(index, 1);
  updateCartCount();
  renderCart();
}

function renderCart() {
  const container = document.getElementById("cartItemsContainer");

  if (cart.length === 0) {
    container.innerHTML =
      '<div class="empty-cart"><i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 1rem;"></i><p>Keranjang belanja Anda kosong</p></div>';
    return;
  }

  const total = cart.reduce((sum, item) => sum + item.price, 0);

  container.innerHTML = `
        <div class="cart-items">
            ${cart
              .map(
                (item, index) => `
                <div class="cart-item">
                    <img src="${item.image}" alt="${
                  item.name
                }" class="cart-item-image">
                    <div class="cart-item-details">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">Rp ${item.price.toLocaleString(
                          "id-ID"
                        )}</div>
                    </div>
                    <button class="remove-item" onclick="removeFromCart(${index})" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `
              )
              .join("")}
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
  const isShown = modal.classList.contains("show");

  if (isShown) {
    modal.classList.remove("show");
  } else {
    renderCart();
    modal.classList.add("show");
  }
}


function checkout() {
  if (cart.length === 0) return;

  const container = document.getElementById("cartItemsContainer");
  const total = cart.reduce((sum, item) => sum + item.price, 0);

  container.innerHTML = `
        <h3 style="margin-bottom: 1.5rem; color: var(--dark-color);">Informasi Pembayaran</h3>
        <form id="checkoutForm" onsubmit="processCheckout(event)">
            <div class="form-group">
                <label for="checkoutName">Nama Lengkap *</label>
                <input type="text" id="checkoutName" required placeholder="Masukkan nama Anda">
            </div>
            <div class="form-group">
                <label for="checkoutEmail">Email *</label>
                <input type="email" id="checkoutEmail" required placeholder="nama@email.com">
            </div>
            <div class="form-group">
                <label for="checkoutPhone">Nomor Telepon *</label>
                <input type="tel" id="checkoutPhone" required placeholder="08123456789" pattern="[0-9]{10,13}">
            </div>
            <div class="form-group">
                <label for="checkoutAddress">Alamat Pengiriman Lengkap *</label>
                <textarea id="checkoutAddress" required placeholder="Masukkan alamat lengkap dengan kode pos"></textarea>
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
            <button type="button" class="btn btn-secondary" onclick="renderCart()" style="width: 100%; margin-top: 0.5rem;">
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
    total: cart.reduce((sum, item) => sum + item.price, 0),
  };

  const submitBtn = e.target.querySelector('button[type="submit"]');
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
  submitBtn.disabled = true;

  try {
    const response = await fetch("checkout.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(orderData),
    });

    const result = await response.json();

    if (result.success) {
      const whatsappMessage = generateWhatsAppMessage(result);

      const waUrl = `https://api.whatsapp.com/send?phone=6281291474512&text=${encodeURIComponent(
        whatsappMessage
      )}`;

      cart = [];
      updateCartCount();
      toggleCart();

      const notification = document.getElementById("notification");
      notification.innerHTML =
        '<i class="fas fa-check-circle"></i> Pesanan berhasil! Mengarahkan ke WhatsApp...';
      notification.classList.add("show");

      setTimeout(() => {
        window.open(waUrl, "_blank");
        notification.classList.remove("show");
      }, 1500);
    } else {
      alert("Terjadi kesalahan: " + result.message);
      submitBtn.innerHTML =
        '<i class="fas fa-check-circle"></i> Konfirmasi Pesanan';
      submitBtn.disabled = false;
    }
  } catch (error) {
    alert("Gagal memproses pesanan: " + error.message);
    console.error("Error:", error);
    submitBtn.innerHTML =
      '<i class="fas fa-check-circle"></i> Konfirmasi Pesanan';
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
    message += `${index + 1}. ${item.name}\n`;
    message += `   Rp ${item.price.toLocaleString("id-ID")}\n`;
  });

  message += `\n━━━━━━━━━━━━━━━━━━━━\n`;
  message += `*TOTAL: Rp ${orderResult.total.toLocaleString("id-ID")}*\n`;
  message += `*Metode Bayar: ${getPaymentMethodName(
    orderResult.customer.payment
  )}*\n\n`;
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

document.getElementById("cartModal").addEventListener("click", function (e) {
  if (e.target === this) {
    toggleCart();
  }
});


function viewDetails(productId) {
  const product = products.find((p) => p.id === productId);
  
  const modal = document.createElement('div');
  modal.style.cssText = `
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
  `;

  const content = document.createElement('div');
  content.style.cssText = `
    background: white;
    padding: 20px;
    border-radius: 8px;
    max-width: 800px;
    width: 90%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    align-items: start;
  `;

  const imageContainer = document.createElement('div');
  imageContainer.style.cssText = `
    aspect-ratio: 1;
    width: 100%;
    overflow: hidden;
  `;

  const image = document.createElement('img');
  image.src = product.image;
  image.alt = product.name;
  image.style.cssText = `
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 4px;
  `;

  imageContainer.appendChild(image);

  const details = `
    <div>
      <h2 style="margin-top: 0;">${product.name}</h2>
      <p>Kategori: ${product.category}</p>
      <p>Harga: Rp ${product.price.toLocaleString("id-ID")}</p>
      ${product.badge ? `<p>Badge: ${product.badge}</p>` : ''}
    </div>
  `;

  content.appendChild(imageContainer);
  content.innerHTML += details;
  modal.appendChild(content);

  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      document.body.removeChild(modal);
    }
  });

  document.body.appendChild(modal);
}



function handleContactSubmit(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  const data = Object.fromEntries(formData);

  const notification = document.getElementById("notification");
  notification.innerHTML =
    '<i class="fas fa-check-circle"></i> Pesan Anda berhasil dikirim!';
  notification.classList.add("show");
  setTimeout(() => {
    notification.classList.remove("show");
  }, 3000);

  e.target.reset();
  console.log("Form submitted:", data);
}


const hamburger = document.querySelector(".hamburger");
const navMenu = document.querySelector(".nav-menu");

hamburger.addEventListener("click", () => {
  hamburger.classList.toggle("active");
  navMenu.classList.toggle("active");
});

document.querySelectorAll(".nav-menu a").forEach((link) => {
  link.addEventListener("click", () => {
    hamburger.classList.remove("active");
    navMenu.classList.remove("active");
  });
});


document.querySelectorAll(".filter-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    document
      .querySelectorAll(".filter-btn")
      .forEach((b) => b.classList.remove("active"));
    this.classList.add("active");
    filterProducts(this.dataset.category);
  });
});


document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      });
    }
  });
});


document.addEventListener("DOMContentLoaded", () => {
  renderProducts(products);
});

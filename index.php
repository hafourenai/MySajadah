<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="MySajadah - Toko online terpercaya di Indonesia. Belanja sajadah, sarung, dan mukena berkualitas dengan harga terbaik."
    />
    <title>
      MySajadah - Koleksi Perlengkapan Ibadah Premium
    </title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <!-- HEADER -->
    <header>
      <nav>
        <a href="#home" class="logo">
          <i class="fas fa-moon"></i>
          MySajadah
        </a>
        <ul class="nav-menu">
          <li><a href="#home">Home</a></li>
          <li><a href="#shop">Shop</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#contact">Contact</a></li>
          <li class="cart-icon" onclick="toggleCart()">
            <i class="fas fa-shopping-bag"></i>
            <span class="cart-count">0</span>
          </li>
          <li id="authButtons">
              <!-- Will be populated by JS -->
          </li>
        </ul>
        <div class="hamburger">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </nav>
    </header>

    <!-- HERO SECTION -->
    <section class="hero" id="home">
      <div class="hero-content">
        <h1>Kenyamanan Ibadah<br>Dimulai dari Sini</h1>
        <p>
          Koleksi sajadah, mukena, dan sarung premium untuk menyempurnakan ibadah Anda.
          Kualitas terbaik dengan sentuhan desain modern.
        </p>
        <a href="#shop" class="cta-button">
          <i class="fas fa-shopping-bag"></i> Belanja Sekarang
        </a>
      </div>
    </section>

    <!-- FILTER SECTION -->
    <section class="filter-section" id="shop">
      <div class="container">
        <div class="filter-controls">
          <button class="filter-btn active" data-category="all">
            Semua Produk
          </button>
       
          <button class="filter-btn" data-category="Sajadah">
            Sajadah
          </button>
          <button class="filter-btn" data-category="Sarung">
            Sarung
          </button>
          <button class="filter-btn" data-category="Mukena">
            Mukena
          </button>
        </div>
        <div class="search-box">
          <input
            type="text"
            id="searchInput"
            placeholder="Cari produk yang Anda inginkan..."
            aria-label="Cari produk"
          />
          <button onclick="searchProducts()">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </section>

    <!-- PRODUCTS SECTION -->
    <section class="products-section">
      <div class="container">
        <h2 class="section-title">Koleksi Terbaru</h2>
        <div class="products-grid" id="productsGrid">
            <!-- Products will be rendered here -->
        </div>
      </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about-section" id="about">
      <div class="container">
        <h2 class="section-title">Kenapa MySajadah?</h2>
        <div class="about-features">
          <div class="feature-box">
            <i class="fas fa-check-circle"></i>
            <h3>Kualitas Premium</h3>
            <p>
              Bahan pilihan terbaik yang nyaman dan awet.
            </p>
          </div>
          <div class="feature-box">
            <i class="fas fa-shipping-fast"></i>
            <h3>Pengiriman Cepat</h3>
            <p>
              Melayani pengiriman ke seluruh wilayah Indonesia.
            </p>
          </div>
          <div class="feature-box">
            <i class="fas fa-headset"></i>
            <h3>Layanan Pelanggan</h3>
            <p>
              Siap membantu Anda 24/7 untuk pengalaman terbaik.
            </p>
          </div>
          <div class="feature-box">
            <i class="fas fa-star"></i>
            <h3>Terpercaya</h3>
            <p>Ribuan pelanggan puas dengan produk kami.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="contact-section" id="contact">
      <div class="container">
        <h2 class="section-title">Hubungi Kami</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 40px; justify-content: center;">
            <div style="flex: 1; min-width: 300px; max-width: 500px;">
                <h3 style="margin-bottom: 20px;">Informasi Kontak</h3>
                <p style="margin-bottom: 15px;"><i class="fas fa-map-marker-alt" style="width: 25px; color: var(--secondary-color);"></i> Jl. Timbul No. 12, Jakarta Selatan</p>
                <p style="margin-bottom: 15px;"><i class="fas fa-phone" style="width: 25px; color: var(--secondary-color);"></i> +62 812-9147-4512</p>
                <p style="margin-bottom: 15px;"><i class="fas fa-envelope" style="width: 25px; color: var(--secondary-color);"></i> info@mysajadah.id</p>
                <p style="margin-bottom: 15px;"><i class="fas fa-clock" style="width: 25px; color: var(--secondary-color);"></i> Senin - Sabtu: 09.00 - 18.00</p>
            </div>
            
            <div class="contact-form" style="flex: 1; min-width: 300px; max-width: 500px;">
                <form id="contactForm" onsubmit="handleContactSubmit(event)">
                <div class="form-group">
                    <input type="text" name="name" required placeholder="Nama Lengkap" />
                </div>
                <div class="form-group">
                    <input type="email" name="email" required placeholder="Email Address" />
                </div>
                <div class="form-group">
                    <textarea name="message" required placeholder="Pesan Anda..." style="height: 120px;"></textarea>
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </button>
                </form>
            </div>
        </div>
      </div>
    </section>

    <!-- CART MODAL -->
    <div class="cart-modal" id="cartModal">
      <div class="cart-modal-content">
        <div class="cart-modal-header">
          <h2 style="font-size: 1.5rem;"><i class="fas fa-shopping-bag"></i> Keranjang</h2>
          <span class="close-modal" onclick="toggleCart()">&times;</span>
        </div>
        <div id="cartItemsContainer">
        </div>
      </div>
    </div>

    <!-- FOOTER -->
    <footer>
      <div class="footer-content">
        <div class="footer-section">
          <h3 style="color: white">MySajadah</h3>
          <p style="color: #ccc; font-size: 0.9rem;">
            Toko online terpercaya yang menyediakan berbagai
            perlengkapan ibadah berkualitas premium.
          </p>
          <div class="social-icons">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/6281291474512" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>
        <div class="footer-section">
          <h3>Link</h3>
          <ul>
            <li><a href="#about">Tentang Kami</a></li>
            <li><a href="#contact">Kontak</a></li>
            <li><a href="#">Cara Belanja</a></li>
          </ul>
        </div>
        <div class="footer-section">
            <h3>Bantuan</h3>
            <ul>
              <li><a href="#">FAQ</a></li>
              <li><a href="#">Pengiriman</a></li>
              <li><a href="#">Retur</a></li>
            </ul>
          </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 MySajadah.id. All Rights Reserved.</p>
      </div>
    </footer>

    <!-- NOTIFICATION -->
    <div class="notification" id="notification">
      <i class="fas fa-check-circle"></i> Produk berhasil ditambahkan!
    </div>

    <script src="app.js"></script>
  </body>
</html>

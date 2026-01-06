<?php
// Define base URL jika belum didefinisikan
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    define('BASE_URL', $protocol . $_SERVER['HTTP_HOST'] . $base_path . '/');
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
}

// Deteksi halaman aktif untuk active state
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
/* === HEADER STYLING === */
#header {
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.navbar-brand img {
    transition: transform 0.3s ease;
}

.navbar-brand:hover img {
    transform: scale(1.05);
}

/* === FIX DROPDOWN CARET === */
.navbar .dropdown-toggle::after {
    display: inline-block !important;
    margin-left: 6px;
    vertical-align: middle;
    content: "";
    border-top: 0.35em solid;
    border-right: 0.35em solid transparent;
    border-bottom: 0;
    border-left: 0.35em solid transparent;
}

/* === MENU STYLING === */
.navbar .nav-link {
    font-weight: 500;
    color: #333;
    position: relative;
    transition: color 0.3s ease;
}

.navbar .nav-link:hover {
    color: #e91e63;
}

.navbar .nav-link.active {
    color: #e91e63;
}

.navbar .nav-link::after {
    content: none !important;
}

/* === DROPDOWN STYLING === */
.dropdown-menu {
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 10px;
    padding: 10px;
    margin-top: 10px;
}

.dropdown-item {
    border-radius: 8px;
    padding: 10px 15px;
    transition: all 0.3s ease;
    font-size: 14px;
}

.dropdown-item:hover {
    background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
    color: #fff;
}

/* === MOBILE TOGGLER === */
.navbar-toggler {
    font-size: 1.5rem;
    padding: 0.5rem;
    border: none;
    color: #333;
}

.navbar-toggler:focus {
    box-shadow: none;
}

/* === OFFCANVAS STYLING === */
.offcanvas-header {
    border-bottom: 1px solid #e0e0e0;
}

.offcanvas-title {
    font-weight: 600;
    color: #333;
}

/* === ICON STYLING === */
.icon-links {
    gap: 1.5rem;
}

.icon-links a {
    text-decoration: none;
    font-size: 1.3rem;
    transition: all 0.3s ease;
    position: relative;
}

.icon-links a:hover {
    transform: scale(1.1);
}

/* Cart badge (opsional, bisa ditambah jumlah item) */
.cart-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #e91e63;
    color: #fff;
    font-size: 10px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 10px;
    min-width: 18px;
    text-align: center;
}

/* === SEARCH BAR STYLING === */
.search-container {
    margin-right: 1rem;
}

.search-form-header {
    display: flex;
    align-items: center;
}

.search-wrapper {
    display: flex;
    align-items: center;
    background: #f5f5f5;
    border-radius: 25px;
    padding: 2px;
    transition: all 0.3s ease;
}

.search-wrapper:focus-within {
    background: #fff;
    box-shadow: 0 2px 8px rgba(233, 30, 99, 0.2);
}

.search-input-header {
    border: none;
    background: transparent;
    padding: 8px 15px;
    width: 250px;
    font-size: 14px;
    outline: none;
    transition: width 0.3s ease;
}

.search-input-header:focus {
    width: 300px;
}

.search-input-header::placeholder {
    color: #999;
}

.btn-search-header {
    background: transparent;
    border: none;
    padding: 8px 12px;
    cursor: pointer;
    font-size: 18px;
    transition: transform 0.2s ease;
}

.btn-search-header:hover {
    transform: scale(1.1);
}

/* === RESPONSIVE === */
@media (max-width: 991px) {
    .navbar-nav {
        margin-top: 20px;
    }
    
    .navbar-nav .nav-item {
        margin-bottom: 5px;
    }
    
    .search-container {
        width: 100%;
        margin: 15px 0;
        order: -1; /* Tampilkan di atas */
    }
    
    .search-wrapper {
        width: 100%;
    }
    
    .search-input-header {
        width: 100% !important;
    }
    
    .icon-links {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e0e0e0;
        justify-content: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
}

@media (max-width: 768px) {
    .search-input-header {
        width: 200px;
    }
    
    .search-input-header:focus {
        width: 240px;
    }
}
</style>

<header id="header" class="site-header py-3 sticky-top">
  <div class="container-fluid">
    <nav class="navbar navbar-expand-lg align-items-center">

      <!-- TOGGLER MOBILE -->
      <button class="navbar-toggler d-lg-none"
        type="button"
        data-bs-toggle="offcanvas"
        data-bs-target="#bdNavbar"
        aria-controls="bdNavbar"
        aria-label="Toggle navigation">
        ☰
      </button>

      <!-- LOGO MOBILE -->
      <a href="<?= BASE_URL ?>index.php" class="navbar-brand d-lg-none">
        <img src="<?= BASE_URL ?>images/logo.png" alt="Glowy Skincare Logo" style="max-height: 40px;">
      </a>

      <!-- OFFCANVAS -->
      <div class="offcanvas offcanvas-end" tabindex="-1" id="bdNavbar" aria-labelledby="bdNavbarLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="bdNavbarLabel">Menu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body align-items-center">

          <!-- LOGO DESKTOP -->
          <a href="<?= BASE_URL ?>index.php" class="navbar-brand d-none d-lg-block me-5">
            <img src="<?= BASE_URL ?>images/logo.png" alt="Glowy Skincare Logo" style="max-height: 50px;">
          </a>

          <!-- MENU -->
          <ul class="navbar-nav mx-auto">

            <li class="nav-item">
              <a class="nav-link px-4 <?= $current_page === 'index.php' ? 'active' : '' ?>" 
                 href="<?= BASE_URL ?>index.php">Home</a>
            </li>

            <li class="nav-item">
              <a class="nav-link px-4 <?= $current_page === 'bestseller.php' ? 'active' : '' ?>" 
                 href="<?= BASE_URL ?>bestseller.php">Best Seller</a>
            </li>

            <!-- KATEGORI -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle px-4"
                 href="#"
                 id="kategoriDropdown"
                 role="button"
                 data-bs-toggle="dropdown"
                 aria-expanded="false">
                Kategori
              </a>
              <ul class="dropdown-menu" aria-labelledby="kategoriDropdown">
                <li><a class="dropdown-item" href="<?= BASE_URL ?>skincare.php">Skincare</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>bodycare.php">Body Care</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>hair.php">Hair Essential</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>parfume.php">Parfume</a></li>
              </ul>
            </li>

            <!-- BRANDS -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle px-4"
                 href="#"
                 id="brandsDropdown"
                 role="button"
                 data-bs-toggle="dropdown"
                 aria-expanded="false">
                Brands
              </a>
              <ul class="dropdown-menu" aria-labelledby="brandsDropdown">
                <li><a class="dropdown-item" href="<?= BASE_URL ?>brand.php">All Brands</a></li>
              </ul>
            </li>

            <!-- LAPORAN (hanya untuk admin) -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li class="nav-item">
              <a class="nav-link px-4 <?= $current_page === 'lap transaksi.php' ? 'active' : '' ?>" 
                 href="<?= BASE_URL ?>lap transaksi.php">Laporan Penjualan</a>
            </li>
            <?php endif; ?>

          </ul>

          <!-- SEARCH BAR & ICON USER -->
          <ul class="list-unstyled d-flex align-items-center m-0 icon-links">
            
            <!-- SEARCH BAR -->
            <li class="search-container">
              <form action="<?= BASE_URL ?>search.php" method="GET" class="search-form-header">
                <div class="search-wrapper">
                  <input 
                    type="text" 
                    name="q" 
                    class="search-input-header" 
                    placeholder="Search products..." 
                    value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                    autocomplete="off"
                  >
                  <button type="submit" class="btn-search-header" title="Search">
                    🔍
                  </button>
                </div>
              </form>
            </li>
            
            <!-- CART ICON -->
            <li style="position: relative;">
              <a href="<?= BASE_URL ?>cart.php" aria-label="Shopping Cart" title="Keranjang Belanja">
                🛒
                <?php 
                if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): 
                ?>
                  <span class="cart-badge"><?= count($_SESSION['cart']) ?></span>
                <?php endif; ?>
              </a>
            </li>

            <!-- USER ICON -->
            <!-- ICON USER - Langsung ke Account -->
            <li class="nav-item">
              <a class="nav-link" href="<?= (trim($_SESSION['role']) === 'admin') ? 'admin/account.php' : 'customer/account.php'; ?>">
                <svg width="24" height="24">
                  <use xlink:href="#user"></use>
                </svg>
              </a>
            </li>
          </ul>

        </div>
      </div>
    </nav>
  </div>
</header>
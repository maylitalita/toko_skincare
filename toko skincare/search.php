<?php
include "koneksi.php";
require_once 'init.php';

// Ambil keyword dari GET
$keyword = isset($_GET['q']) ? mysqli_real_escape_string($koneksi, trim($_GET['q'])) : '';

// Query search produk
$query = "SELECT * FROM produk WHERE 1=1";
if (!empty($keyword)) {
    $query .= " AND (nama_produk LIKE '%$keyword%')";
}
$query .= " ORDER BY nama_produk ASC";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die('Query error: ' . mysqli_error($koneksi));
}

$jumlah = mysqli_num_rows($result);

// Fungsi rating bintang
function ratingStarSVG($rating) {
  $full = floor($rating);
  $half = ($rating - $full >= 0.5) ? 1 : 0;
  $empty = 5 - $full - $half;

  $html = '';

  for ($i = 0; $i < $full; $i++) {
    $html .= '<svg class="svg-yellow" width="16" height="16">
                <use xlink:href="#star"></use>
              </svg>';
  }

  if ($half) {
    $html .= '<svg class="svg-yellow" width="16" height="16" style="opacity:0.5">
                <use xlink:href="#star"></use>
              </svg>';
  }

  for ($i = 0; $i < $empty; $i++) {
    $html .= '<svg class="svg-muted" width="16" height="16">
                <use xlink:href="#star"></use>
              </svg>';
  }

  return $html;
}
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Search - Glowy Skincare</title>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="css/vendor.css">
  <link rel="stylesheet" type="text/css" href="style.css">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    body {
      background-color: #fff0f5;
      padding-top: 90px;
      font-family: 'Poppins', sans-serif;
    }

    .search-header {
      background: linear-gradient(135deg, #ff6fae, #ff9acb);
      padding: 40px 0;
      margin-bottom: 40px;
      border-radius: 20px;
    }

    .search-header h1 {
      color: white;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .search-header p {
      color: rgba(255,255,255,0.9);
      font-size: 18px;
    }

    .search-result-info {
      margin-bottom: 30px;
      padding: 20px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 30px;
      margin-bottom: 50px;
    }

    .product-card {
      background: white;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      text-decoration: none;
      color: inherit;
    }

    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .product-image {
      width: 100%;
      height: 240px;
      object-fit: contain;
      border-radius: 12px;
      margin-bottom: 15px;
      background: #f8f9fa;
    }

    .product-title {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 8px;
      color: #000;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 48px;
    }

    .product-price {
      font-size: 18px;
      font-weight: 700;
      color: #ff6fae;
      margin-bottom: 10px;
    }

    .stars {
      display: flex;
      gap: 2px;
      margin-bottom: 15px;
    }

    .svg-yellow {
      fill: #ffd700;
    }

    .svg-muted {
      fill: #ddd;
    }

    .btn-beli {
      display: block;
      width: 100%;
      background: #ff6fae;
      color: white;
      padding: 12px;
      border-radius: 10px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      text-align: center;
      transition: 0.3s;
      border: none;
    }

    .btn-beli:hover {
      background: #ff5098;
      color: white;
      transform: scale(1.02);
    }

    .no-results {
      text-align: center;
      padding: 60px 20px;
      background: white;
      border-radius: 20px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    }

    .no-results-icon {
      font-size: 80px;
      margin-bottom: 20px;
      opacity: 0.3;
    }

    .no-results h3 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .no-results p {
      color: #666;
      font-size: 16px;
    }

    .back-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 30px;
      background: #ff6fae;
      color: white;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s;
    }

    .back-btn:hover {
      background: #ff5098;
      color: white;
      transform: translateY(-2px);
    }

    /* Search form di halaman search */
    .search-form-page {
      max-width: 600px;
      margin: 0 auto 40px;
    }

    .search-form-page .input-group {
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border-radius: 15px;
      overflow: hidden;
    }

    .search-form-page input {
      border: none;
      padding: 15px 20px;
      font-size: 16px;
    }

    .search-form-page button {
      background: white;
      color: #ff6fae;
      border: none;
      padding: 15px 30px;
      font-weight: 600;
    }

    .search-form-page button:hover {
      background: #f8f9fa;
    }
  </style>
</head>

<body>
  <!-- SVG Symbols -->
  <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
    <symbol xmlns="http://www.w3.org/2000/svg" id="star" viewBox="0 0 24 24">
      <path fill="currentColor"
        d="M9.153 5.408C10.42 3.136 11.053 2 12 2s1.58 1.136 2.847 3.408l.328.588c.36.646.54.969.82 1.182s.63.292 1.33.45l.636.144c2.46.557 3.689.835 3.982 1.776c.292.94-.546 1.921-2.223 3.882l-.434.507c-.476.557-.715.836-.822 1.18c-.107.345-.071.717.001 1.46l.066.677c.253 2.617.38 3.925-.386 4.506s-1.918.051-4.22-1.009l-.597-.274c-.654-.302-.981-.452-1.328-.452s-.674.15-1.328.452l-.596.274c-2.303 1.06-3.455 1.59-4.22 1.01c-.767-.582-.64-1.89-.387-4.507l.066-.676c.072-.744.108-1.116 0-1.46c-.106-.345-.345-.624-.821-1.18l-.434-.508c-1.677-1.96-2.515-2.941-2.223-3.882S3.58 8.328 6.04 7.772l.636-.144c.699-.158 1.048-.237 1.329-.45s.46-.536.82-1.182z" />
    </symbol>
  </svg>

  <div class="container my-5">
    
    <!-- Search Header -->
    <div class="search-header">
      <div class="container">
        <?php if (!empty($keyword)) { ?>
          <p>Results for: <strong>"<?= htmlspecialchars($keyword); ?>"</strong></p>
        <?php } else { ?>
          <p>Find your favorite skincare products</p>
        <?php } ?>
      </div>
    </div>

    <!-- Search Form (bisa search ulang) -->
    <form action="search.php" method="GET" class="search-form-page">
      <div class="input-group">
        <input 
          type="text" 
          name="q" 
          class="form-control" 
          placeholder="Type product name, brand, or category..."
          value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
          autofocus
        >
        <button type="submit" class="btn">
          Search 🔍
        </button>
      </div>
    </form>

    <!-- Result Info -->
    <?php if (!empty($keyword)) { ?>
    <div class="search-result-info">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
          <h5 class="mb-0">
            Found <strong class="text-primary"><?= $jumlah; ?></strong> product(s)
          </h5>
        </div>
        <a href="index.php" class="btn btn-outline-primary rounded-pill">
          ← Back to Home
        </a>
      </div>
    </div>
    <?php } ?>

    <!-- Products Grid -->
    <?php if ($jumlah > 0) { ?>
      <div class="product-grid">
        <?php while ($p = mysqli_fetch_assoc($result)) { ?>
          <div class="product-card">
            
            <img src="image/<?= $p['gambar']; ?>" 
                 alt="<?= htmlspecialchars($p['nama_produk']); ?>" 
                 class="product-image">
            
            <h3 class="product-title">
              <?= htmlspecialchars($p['nama_produk']); ?>
            </h3>
            
            <div class="product-price">
              Rp<?= number_format($p['harga'], 0, ',', '.'); ?>
            </div>
            
            <div class="stars">
              <?= ratingStarSVG($p['rating']); ?>
            </div>
            
            <a href="cartadd.php?id=<?= $p['id_produk']; ?>" class="btn-beli">
              🛒 Add to Cart
            </a>
            
          </div>
        <?php } ?>
      </div>
    <?php } elseif (!empty($keyword)) { ?>
      <!-- No Results Found -->
      <div class="no-results">
        <div class="no-results-icon">🔍</div>
        <h3>No Products Found</h3>
        <p>Sorry, we couldn't find any products matching "<strong><?= htmlspecialchars($keyword); ?></strong>"</p>
        <p class="text-muted">Try searching with different keywords or browse our categories.</p>
        
        <div class="mt-4">
          <p class="mb-2"><strong>Suggestions:</strong></p>
          <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="search.php?q=serum" class="btn btn-sm btn-outline-secondary">Serum</a>
            <a href="search.php?q=moisturizer" class="btn btn-sm btn-outline-secondary">Moisturizer</a>
            <a href="search.php?q=cleanser" class="btn btn-sm btn-outline-secondary">Cleanser</a>
            <a href="search.php?q=sunscreen" class="btn btn-sm btn-outline-secondary">Sunscreen</a>
          </div>
        </div>
        
        <a href="index.php" class="back-btn">← Back to Home</a>
      </div>
    <?php } else { ?>
      <!-- Empty State (pertama kali buka search.php tanpa keyword) -->
      <div class="no-results">
        <div class="no-results-icon">🛍️</div>
        <h3>Start Searching!</h3>
        <p>Enter a product name, brand, or category in the search box above.</p>
        
        <div class="mt-4">
          <p class="mb-2"><strong>Popular Searches:</strong></p>
          <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="search.php?q=serum" class="btn btn-sm btn-outline-primary">Serum</a>
            <a href="search.php?q=moisturizer" class="btn btn-sm btn-outline-primary">Moisturizer</a>
            <a href="search.php?q=cleanser" class="btn btn-sm btn-outline-primary">Cleanser</a>
            <a href="search.php?q=toner" class="btn btn-sm btn-outline-primary">Toner</a>
            <a href="search.php?q=sunscreen" class="btn btn-sm btn-outline-primary">Sunscreen</a>
          </div>
        </div>
        
        <a href="index.php" class="back-btn">← Browse All Products</a>
      </div>
    <?php } ?>

  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
  
</body>
</html>
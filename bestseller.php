<?php
include "koneksi.php";

// Ambil kategori dari URL, default skincare
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'skincare';

// ⚠️ SECURITY FIX: Gunakan prepared statement untuk menghindari SQL injection
$stmt = mysqli_prepare($koneksi, "
  SELECT p.*, b.total_terjual
  FROM best_seller b
  JOIN produk p ON b.id_produk = p.id_produk
  JOIN produk_kategori k ON p.id_kategori = k.id_kategori
  WHERE k.nama_kategori = ?
  ORDER BY b.total_terjual DESC
  LIMIT 6
");
mysqli_stmt_bind_param($stmt, "s", $kategori);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

function ratingBintang($rating){
  $full = floor($rating);
  $empty = 5 - $full;
  return str_repeat('★', $full) . str_repeat('☆', $empty);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Best Seller - Glowy Skincare</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #fafafa;
    }

    .bestseller {
      padding: 50px 20px;
      text-align: center;
    }

    .bestseller-title {
      background: #f06292;
      color: #fff;
      padding: 12px 35px;
      border-radius: 30px;
      font-weight: bold;
      display: inline-block;
      margin-bottom: 30px;
      font-size: 20px;
    }

    .bestseller-category {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 35px;
      flex-wrap: wrap;
    }

    .bestseller-category a {
      text-decoration: none;
      background: #fde4ec;
      padding: 10px 24px;
      border-radius: 6px;
      color: #000;
      transition: all 0.3s ease;
    }

    .bestseller-category a:hover {
      background: #f8bbd0;
      transform: translateY(-2px);
    }

    .bestseller-category .active {
      background: #e91e63;
      color: #fff;
    }

    .bestseller-list {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      max-width: 1100px;
      margin: auto;
    }

    .product-card {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 6px 15px rgba(0,0,0,.08);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,.15);
    }

    .product-img {
      background: #f9f9f9;
      padding: 20px;
      position: relative;
    }

    .product-img img {
      width: 100%;
      height: 220px;
      object-fit: contain;
    }

    .badge-sale {
      position: absolute;
      top: 12px;
      left: 12px;
      background: #e91e63;
      color: #fff;
      padding: 5px 10px;
      font-size: 12px;
      border-radius: 5px;
      font-weight: bold;
    }

    .product-info {
      padding: 15px;
      text-align: left;
    }

    .product-brand {
      font-size: 12px;
      color: #888;
      font-weight: bold;
      text-transform: uppercase;
    }

    .product-name {
      font-size: 14px;
      margin: 5px 0;
      min-height: 40px;
      line-height: 1.4;
    }

    .product-price {
      font-size: 15px;
      font-weight: bold;
      color: #e91e63;
      margin: 8px 0;
    }

    .product-rating {
      color: #ffb400;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .product-rating span {
      color: #666;
      font-size: 13px;
    }

    .btn-beli {
      display: block;
      margin-top: 12px;
      background: #e91e63;
      color: #fff;
      text-align: center;
      padding: 10px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s ease;
    }

    .btn-beli:hover {
      background: #d81b60;
      color: #fff;
    }

    @media(max-width: 768px) {
      .bestseller-list {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
      }
    }

    @media(max-width: 480px) {
      .bestseller-list {
        grid-template-columns: 1fr;
      }
      
      .bestseller {
        padding: 30px 15px;
      }
    }
  </style>
</head>

<body>

<!-- INCLUDE HEADER -->
<?php include "header.php"; ?>

<section class="bestseller">

  <div class="bestseller-title">ALL TIME BESTSELLER</div>

  <div class="bestseller-category">
    <a href="?kategori=skincare" class="<?= $kategori=='skincare' ? 'active' : '' ?>">Skincare</a>
    <a href="?kategori=hair" class="<?= $kategori=='hair' ? 'active' : '' ?>">Hair</a>
    <a href="?kategori=body" class="<?= $kategori=='body' ? 'active' : '' ?>">Body</a>
  </div>

  <div class="bestseller-list">
    <?php 
    if(mysqli_num_rows($query) > 0) {
      while($p = mysqli_fetch_assoc($query)) { 
    ?>
      <div class="product-card">

        <div class="product-img">
          <span class="badge-sale">HOT</span>
          <img src="image/<?= htmlspecialchars($p['gambar']); ?>" alt="<?= htmlspecialchars($p['nama_produk']); ?>">
        </div>

        <div class="product-info">
          <div class="product-brand">
            <?= htmlspecialchars(strtoupper(explode(' ', $p['nama_produk'])[0])); ?>
          </div>
          <div class="product-name">
            <?= htmlspecialchars($p['nama_produk']); ?>
          </div>
          <div class="product-price">
            Rp<?= number_format($p['harga'], 0, ',', '.'); ?>
          </div>
          <div class="product-rating">
            <?= ratingBintang($p['rating']); ?>
            <span>(<?= number_format($p['rating'], 1); ?>)</span>
          </div>

          <a href="cartadd.php?id=<?= $p['id_produk']; ?>" class="btn-beli">
            🛒 Beli
          </a>
        </div>

      </div>
    <?php 
      }
    } else {
      echo '<p style="grid-column: 1/-1; color: #666;">Tidak ada produk bestseller untuk kategori ini.</p>';
    }
    ?>
  </div>

</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
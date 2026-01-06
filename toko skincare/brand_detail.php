<?php
require_once 'koneksi.php';

$id_brand = $_GET['id'] ?? 0;

// ⚠️ SECURITY FIX: Prepared statement untuk brand
$stmt_brand = mysqli_prepare($koneksi, "SELECT * FROM brand WHERE id_brand = ?");
mysqli_stmt_bind_param($stmt_brand, "i", $id_brand);
mysqli_stmt_execute($stmt_brand);
$result_brand = mysqli_stmt_get_result($stmt_brand);
$brand = mysqli_fetch_assoc($result_brand);

// Cek jika brand tidak ditemukan
if (!$brand) {
    header("Location: brand.php");
    exit;
}

// ⚠️ SECURITY FIX: Prepared statement untuk produk
$stmt_produk = mysqli_prepare($koneksi, "
    SELECT p.*, k.nama_kategori
    FROM produk p
    JOIN produk_kategori k ON p.id_kategori = k.id_kategori
    WHERE p.id_brand = ?
");
mysqli_stmt_bind_param($stmt_produk, "i", $id_brand);
mysqli_stmt_execute($stmt_produk);
$produk = mysqli_stmt_get_result($stmt_produk);
$total_produk = mysqli_num_rows($produk);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($brand['nama_brand']); ?> - Glowy Skincare</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            background: #fafafa;
        }
        
        .brand-hero {
            background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
            color: white;
            padding: 50px 0;
            margin-bottom: 40px;
        }
        
        .brand-logo-large {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 150px;
        }
        
        .brand-logo-large img {
            max-height: 100px;
            max-width: 200px;
            object-fit: contain;
        }
        
        .breadcrumb-custom {
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .breadcrumb-custom a {
            color: #e91e63;
            text-decoration: none;
        }
        
        .breadcrumb-custom a:hover {
            text-decoration: underline;
        }
        
        .product-card {
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,.15) !important;
        }
        
        .btn-beli {
            transition: all 0.3s ease;
        }
        
        .btn-beli:hover {
            transform: scale(1.02);
        }
        
        .stats-badge {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            padding: 15px 25px;
            border-radius: 12px;
            text-align: center;
        }
        
        .stats-badge h3 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stats-badge p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>

<!-- INCLUDE HEADER -->
<?php include "header.php"; ?>

<!-- BRAND HERO -->
<div class="brand-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="brand-logo-large">
                    <img src="image/<?= htmlspecialchars($brand['logo_brand']); ?>" 
                         alt="<?= htmlspecialchars($brand['nama_brand']); ?>">
                </div>
            </div>
            <div class="col-md-8">
                <h1 class="display-4 fw-bold mb-3">
                    <?= htmlspecialchars($brand['nama_brand']); ?>
                </h1>
                <p class="lead mb-4">
                    Jelajahi koleksi produk berkualitas dari brand terpercaya
                </p>
                <div class="row g-3">
                    <div class="col-6 col-md-4">
                        <div class="stats-badge">
                            <h3><?= $total_produk; ?></h3>
                            <p>Produk</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="stats-badge">
                            <h3>100%</h3>
                            <p>Original</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 pb-12">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-custom">
        <a href="index.php">Home</a> 
        <span class="mx-2">/</span>
        <a href="brand.php">Brands</a>
        <span class="mx-2">/</span>
        <span class="text-gray-600"><?= htmlspecialchars($brand['nama_brand']); ?></span>
    </div>

    <!-- PRODUCT COUNT -->
    <?php if($total_produk > 0) { ?>
    <div class="mb-4 text-gray-600">
        Menampilkan <strong class="text-pink-600"><?= $total_produk; ?></strong> produk
    </div>
    <?php } ?>

    <!-- GRID PRODUK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        <?php if($total_produk > 0) { ?>
            <?php while($p = mysqli_fetch_assoc($produk)) { ?>
                <div class="product-card bg-white rounded-xl shadow-md hover:shadow-lg p-4">

                    <!-- Gambar Produk -->
                    <div class="bg-gray-50 rounded-lg mb-3 overflow-hidden">
                        <img src="image/<?= htmlspecialchars($p['gambar']); ?>"
                             alt="<?= htmlspecialchars($p['nama_produk']); ?>"
                             class="h-48 w-full object-contain p-3">
                    </div>

                    <!-- Info Produk -->
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-1 line-clamp-2 min-h-[48px]">
                            <?= htmlspecialchars($p['nama_produk']); ?>
                        </h4>
                        
                        <p class="text-xs text-gray-500 uppercase font-medium mb-2">
                            <?= htmlspecialchars($p['nama_kategori']); ?>
                        </p>

                        <!-- Rating -->
                        <div class="flex items-center gap-1 text-sm mb-2">
                            <span class="text-yellow-500">⭐</span>
                            <span class="text-gray-700 font-medium">
                                <?= number_format($p['rating'], 1); ?>
                            </span>
                            <span class="text-gray-400 text-xs">
                                / 5.0
                            </span>
                        </div>

                        <!-- Harga -->
                        <p class="text-pink-600 font-bold text-lg mb-3">
                            Rp<?= number_format($p['harga'], 0, ',', '.'); ?>
                        </p>

                        <!-- Stok Info -->
                        <?php if($p['stok'] > 0) { ?>
                            <div class="text-xs text-green-600 mb-2 flex items-center gap-1">
                                <span>✓</span>
                                <span>Stok tersedia: <?= $p['stok']; ?></span>
                            </div>
                        <?php } else { ?>
                            <div class="text-xs text-red-600 mb-2 flex items-center gap-1">
                                <span>✗</span>
                                <span>Stok habis</span>
                            </div>
                        <?php } ?>

                        <!-- Tombol Beli -->
                        <?php if($p['stok'] > 0) { ?>
                            <a href="cartadd.php?id=<?= $p['id_produk']; ?>"
                               class="btn-beli block text-center bg-pink-600 text-white py-2.5 rounded-lg hover:bg-pink-700 font-medium">
                                🛒 Tambah ke Keranjang
                            </a>
                        <?php } else { ?>
                            <button class="block w-full bg-gray-300 text-gray-500 py-2.5 rounded-lg cursor-not-allowed font-medium" 
                                    disabled>
                                Stok Habis
                            </button>
                        <?php } ?>
                    </div>

                </div>
            <?php } ?>
            
        <?php } else { ?>
            <!-- Empty State -->
            <div class="col-span-full text-center py-16">
                <div class="text-6xl mb-4">📦</div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">
                    Belum Ada Produk
                </h3>
                <p class="text-gray-500 mb-4">
                    Produk dari brand ini akan segera hadir
                </p>
                <a href="brand.php" class="inline-block bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                    ← Lihat Brand Lainnya
                </a>
            </div>
        <?php } ?>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
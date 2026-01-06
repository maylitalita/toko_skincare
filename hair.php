<?php
require_once 'koneksi.php';

// Kategori HAIRCARE
$id_kategori = 2;

// ⚠️ SECURITY FIX: Gunakan prepared statement
$stmt = mysqli_prepare($koneksi, "
    SELECT p.*, k.nama_kategori
    FROM produk p
    JOIN produk_kategori k ON p.id_kategori = k.id_kategori
    WHERE p.id_kategori = ?
");
mysqli_stmt_bind_param($stmt, "i", $id_kategori);
mysqli_stmt_execute($stmt);
$produk = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hair Essential - Glowy Skincare</title>
    
    <!-- Bootstrap CSS (untuk header) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* Custom styling untuk konsistensi dengan header */
        body {
            background: #fafafa;
        }
        
        .page-title {
            background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
            text-align: center;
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
    </style>
</head>
<body>

<!-- INCLUDE HEADER -->
<?php include "header.php"; ?>

<!-- PAGE TITLE -->
<div class="page-title">
    <div class="container">
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Hair Essential Collection</h1>
        <p class="text-sm md:text-base opacity-90">Perawatan rambut terbaik untuk keindahan maksimal</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 pb-12">
    
    <!-- GRID PRODUK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        <?php if(mysqli_num_rows($produk) > 0) { ?>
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
                <h3 class="text-xl font-semibold text-gray-700 mb-2">
                    Belum Ada Produk
                </h3>
                <p class="text-gray-500">
                    Produk hair essential akan segera hadir!
                </p>
            </div>
        <?php } ?>

    </div>
</div>

<!-- Bootstrap JS (untuk header dropdown) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php
require_once 'koneksi.php';

$id_kategori = 1;

$skin_type    = $_GET['skin_type'] ?? [];
$skin_concern = $_GET['skin_concern'] ?? [];

// ⚠️ SECURITY FIX: Gunakan prepared statement dengan dynamic placeholders
$query = "SELECT * FROM produk WHERE id_kategori = ?";
$params = [$id_kategori];
$types = "i";

// FILTER SKIN TYPE
if (!empty($skin_type)) {
    $placeholders = implode(',', array_fill(0, count($skin_type), '?'));
    $query .= " AND skin_type IN ($placeholders)";
    $params = array_merge($params, $skin_type);
    $types .= str_repeat('s', count($skin_type));
}

// FILTER SKIN CONCERN
if (!empty($skin_concern)) {
    $placeholders = implode(',', array_fill(0, count($skin_concern), '?'));
    $query .= " AND skin_concern IN ($placeholders)";
    $params = array_merge($params, $skin_concern);
    $types .= str_repeat('s', count($skin_concern));
}

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$produk = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skincare - Glowy Skincare</title>
    
    <!-- Bootstrap CSS (untuk header) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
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
        
        .filter-sidebar {
            position: sticky;
            top: 100px;
            max-height: calc(100vh - 120px);
            overflow-y: auto;
        }
        
        .filter-sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .filter-sidebar::-webkit-scrollbar-thumb {
            background: #e91e63;
            border-radius: 3px;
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
        
        .filter-checkbox {
            accent-color: #e91e63;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .filter-label {
            cursor: pointer;
            transition: color 0.2s ease;
        }
        
        .filter-label:hover {
            color: #e91e63;
        }
        
        .badge-filter {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e91e63;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            margin-right: 8px;
            margin-bottom: 8px;
        }
        
        .clear-filters {
            color: #e91e63;
            font-size: 14px;
            text-decoration: underline;
            cursor: pointer;
        }
        
        .clear-filters:hover {
            color: #d81b60;
        }
    </style>
</head>
<body>

<!-- INCLUDE HEADER -->
<?php include "header.php"; ?>

<!-- PAGE TITLE -->
<div class="page-title">
    <div class="container">
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Skincare Collection</h1>
        <p class="text-sm md:text-base opacity-90">Temukan produk yang cocok untuk kulitmu</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 pb-12">
    
    <!-- ACTIVE FILTERS BADGES -->
    <?php if (!empty($skin_type) || !empty($skin_concern)) { ?>
    <div class="mb-6 bg-white rounded-xl shadow-sm p-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-semibold text-gray-700">Filter Aktif:</span>
            
            <?php foreach ($skin_type as $type) { ?>
                <span class="badge-filter">
                    <?= ucfirst(htmlspecialchars($type)); ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['skin_type' => array_diff($skin_type, [$type])])); ?>" 
                       class="text-white hover:text-gray-200">✕</a>
                </span>
            <?php } ?>
            
            <?php foreach ($skin_concern as $concern) { ?>
                <span class="badge-filter">
                    <?= ucfirst(htmlspecialchars($concern)); ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['skin_concern' => array_diff($skin_concern, [$concern])])); ?>" 
                       class="text-white hover:text-gray-200">✕</a>
                </span>
            <?php } ?>
            
            <a href="?" class="clear-filters ml-2">Hapus Semua Filter</a>
        </div>
    </div>
    <?php } ?>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        <!-- SIDEBAR FILTER -->
        <aside class="lg:col-span-1">
            <form method="GET" class="filter-sidebar bg-white rounded-xl shadow-md p-5">
                
                <hr class="mb-4 border-gray-200">

                <!-- SKIN TYPE FILTER -->
                <div class="mb-6">
                    <h4 class="font-bold text-gray-700 mb-3 text-sm uppercase tracking-wide">
                        Tipe Kulit
                    </h4>

                    <?php
                    $types = [
                        'normal'      => ['label' => 'Normal'],
                        'dry'         => ['label' => 'Dry'],
                        'combination' => ['label' => 'Combination'],
                        'sensitive'   => ['label' => 'Sensitive']
                    ];

                    foreach ($types as $value => $data) {
                    ?>
                        <label class="flex items-center gap-3 mb-3 filter-label group">
                            <input type="checkbox"
                                   name="skin_type[]"
                                   value="<?= $value ?>"
                                   class="filter-checkbox"
                                   onchange="this.form.submit()"
                                   <?= in_array($value, $skin_type) ? 'checked' : '' ?>>
                            <span class="text-gray-700 group-hover:text-pink-600">
                                <?= $data['label'] ?>
                            </span>
                        </label>
                    <?php } ?>
                </div>

                <hr class="my-4 border-gray-200">

                <!-- SKIN CONCERN FILTER -->
                <div>
                    <h4 class="font-bold text-gray-700 mb-3 text-sm uppercase tracking-wide">
                        Masalah Kulit
                    </h4>

                    <?php
                    $concerns = [
                        'acne'         => ['label' => 'Acne'],
                        'brightening'  => ['label' => 'Brightening'],
                        'blackheads'   => ['label' => 'Blackheads'],
                        'moisturising' => ['label' => 'Moisturising']
                    ];

                    foreach ($concerns as $value => $data) {
                    ?>
                        <label class="flex items-center gap-3 mb-3 filter-label group">
                            <input type="checkbox"
                                   name="skin_concern[]"
                                   value="<?= $value ?>"
                                   class="filter-checkbox"
                                   onchange="this.form.submit()"
                                   <?= in_array($value, $skin_concern) ? 'checked' : '' ?>>
                            <span class="text-gray-700 group-hover:text-pink-600">
                                <?= $data['label'] ?>
                            </span>
                        </label>
                    <?php } ?>
                </div>

                <?php if (!empty($skin_type) || !empty($skin_concern)) { ?>
                <hr class="my-4 border-gray-200">
                <a href="?" class="block text-center bg-gray-100 text-gray-700 py-2 rounded-lg hover:bg-gray-200 transition">
                    🔄 Reset Filter
                </a>
                <?php } ?>

            </form>
        </aside>

        <!-- PRODUK GRID -->
        <div class="lg:col-span-3">
            
            <!-- Jumlah Produk -->
            <div class="mb-4 text-gray-600">
                Menampilkan <strong class="text-pink-600"><?= mysqli_num_rows($produk); ?></strong> produk
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <?php if (mysqli_num_rows($produk) > 0) { ?>
                    <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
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

                                <!-- Tags -->
                                <div class="flex gap-1 mb-2 flex-wrap">
                                    <span class="text-xs bg-pink-50 text-pink-600 px-2 py-1 rounded">
                                        <?= ucfirst(htmlspecialchars($p['skin_type'])); ?>
                                    </span>
                                    <span class="text-xs bg-purple-50 text-purple-600 px-2 py-1 rounded">
                                        <?= ucfirst(htmlspecialchars($p['skin_concern'])); ?>
                                    </span>
                                </div>

                                <!-- Rating -->
                                <div class="flex items-center gap-1 text-sm mb-2">
                                    <span class="text-yellow-500">⭐</span>
                                    <span class="text-gray-700 font-medium">
                                        <?= number_format($p['rating'], 1); ?>
                                    </span>
                                    <span class="text-gray-400 text-xs">/ 5.0</span>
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
                                <?php if ($p['stok'] > 0) { ?>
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
                        <div class="text-6xl mb-4">🔍</div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">
                            Produk Tidak Ditemukan
                        </h3>
                        <p class="text-gray-500 mb-4">
                            Coba ubah atau hapus filter untuk melihat lebih banyak produk
                        </p>
                        <a href="?" class="inline-block bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700">
                            Reset Filter
                        </a>
                    </div>
                <?php } ?>

            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JS (untuk header dropdown) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
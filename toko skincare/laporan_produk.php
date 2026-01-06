<?php
session_start();
if (!isset($_SESSION['role']) || trim($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$kategori = $_GET['kategori'] ?? '';
$brand = $_GET['brand'] ?? '';

$where = [];
if ($kategori) {
  $where[] = "p.id_kategori = '$kategori'";
}
if ($brand) {
  $where[] = "p.id_brand = '$brand'";
}

$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$query = "
SELECT 
    p.id_produk,
    p.nama_produk,
    pk.nama_kategori,
    b.nama_brand,
    p.harga,
    p.stok,
    p.rating
FROM produk p
JOIN produk_kategori pk ON p.id_kategori = pk.id_kategori
LEFT JOIN brand b ON p.id_brand = b.id_brand
$where_sql
ORDER BY p.id_produk ASC
";

$result = mysqli_query($koneksi, $query);

// Data untuk filter
$list_kategori = mysqli_query($koneksi, "SELECT * FROM produk_kategori ORDER BY nama_kategori");
$list_brand = mysqli_query($koneksi, "SELECT * FROM brand ORDER BY nama_brand");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
  * {
    font-family: 'Poppins', sans-serif;
  }
  
  body {
    background: #f8f9fa;
    padding-left: 250px;
  }

  .sidebar {
    background: linear-gradient(180deg, #e91e63 0%, #d81b60 100%);
    min-height: 100vh;
    padding: 30px 0;
    position: fixed;
    width: 250px;
    left: 0;
    top: 0;
    z-index: 1000;
  }
  
  .sidebar-brand {
    padding: 0 30px 30px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
    margin-bottom: 30px;
  }
  
  .sidebar-brand h3 {
    color: white;
    font-weight: 700;
    margin: 0;
    font-size: 24px;
  }
  
  .sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  
  .sidebar-menu a {
    display: flex;
    align-items: center;
    padding: 15px 30px;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
  }
  
  .sidebar-menu a:hover,
  .sidebar-menu a.active {
    background: rgba(255,255,255,0.2);
    border-left: 4px solid white;
  }
  
  .sidebar-menu i {
    margin-right: 15px;
    width: 20px;
  }

  .container {
    padding: 30px;
  }

  .laporan-title {
    font-weight: 600;
    margin-bottom: 25px;
    color: #333;
  }
  
  .filter-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
  }
  
  .table-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  }
  
  .table-laporan th {
    background-color: #f5f6f8;
    text-align: center;
    vertical-align: middle;
    font-size: 14px;
    font-weight: 600;
    color: #666;
  }
  
  .table-laporan td {
    vertical-align: middle;
    font-size: 14px;
  }
  
  .badge-stock {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
  }
  
  .stock-low {
    background: #fee;
    color: #c00;
  }
  
  .stock-medium {
    background: #ffeaa7;
    color: #d63031;
  }
  
  .stock-high {
    background: #d4edda;
    color: #155724;
  }
  
  .rating-stars {
    color: #ffc107;
  }
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="sidebar-brand">
    <h3>Glowy Admin</h3>
  </div>
  
  <ul class="sidebar-menu">
    <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
    <li><a href="laporan_produk.php" class="active"><i class="fas fa-box"></i> Laporan Produk</a></li>
    <li><a href="laporan_customer.php"><i class="fas fa-users"></i> Laporan Customer</a></li>
    <li><a href="laporan_penjualan.php"><i class="fas fa-chart-line"></i> Laporan Penjualan</a></li>
    <li style="margin-top: 30px;"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<div class="container">

  <h5 class="laporan-title"><i class="fas fa-box me-2"></i>Laporan Data Produk</h5>

  <!-- FILTER -->
  <div class="filter-card">
    <form method="GET" class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-select">
          <option value="">Semua Kategori</option>
          <?php while($k = mysqli_fetch_assoc($list_kategori)) { ?>
            <option value="<?= $k['id_kategori'] ?>" <?= $kategori == $k['id_kategori'] ? 'selected' : '' ?>>
              <?= $k['nama_kategori'] ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Brand</label>
        <select name="brand" class="form-select">
          <option value="">Semua Brand</option>
          <?php while($b = mysqli_fetch_assoc($list_brand)) { ?>
            <option value="<?= $b['id_brand'] ?>" <?= $brand == $b['id_brand'] ? 'selected' : '' ?>>
              <?= $b['nama_brand'] ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="col-md-4 d-flex align-items-end gap-2">
        <button class="btn btn-primary"><i class="fas fa-filter me-2"></i>Filter</button>
        <a href="laporan_produk.php" class="btn btn-secondary"><i class="fas fa-redo me-2"></i>Reset</a>
        <a href="cetak_produk.php?kategori=<?= $kategori ?>&brand=<?= $brand ?>" 
           target="_blank" class="btn btn-success">
           <i class="fas fa-print me-2"></i>Cetak
        </a>
      </div>
    </form>
  </div>

  <!-- TABEL LAPORAN -->
  <div class="table-card">
    <div class="table-responsive">
      <table class="table table-bordered table-laporan">
        <thead>
          <tr>
            <th style="width:50px;">No</th>
            <th style="width:80px;">ID</th>
            <th>Nama Produk</th>
            <th style="width:120px;">Kategori</th>
            <th style="width:120px;">Brand</th>
            <th style="width:130px;">Harga</th>
            <th style="width:90px;">Stok</th>
            <th style="width:90px;">Rating</th>
          </tr>
        </thead>
        <tbody>
  <?php
  $no = 1;
  $total_produk = 0;
  $total_stok = 0;

  while ($row = mysqli_fetch_assoc($result)) {
    $total_produk++;
    $total_stok += $row['stok'];
    
    // Tentukan warna badge stok
    $stock_class = 'stock-high';
    if ($row['stok'] < 50) {
      $stock_class = 'stock-low';
    } elseif ($row['stok'] < 100) {
      $stock_class = 'stock-medium';
    }
  ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td class="text-center"><?= $row['id_produk'] ?></td>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td class="text-center"><?= $row['nama_kategori'] ?></td>
            <td class="text-center"><?= $row['nama_brand'] ?? '-' ?></td>
            <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td class="text-center">
              <span class="badge-stock <?= $stock_class ?>"><?= $row['stok'] ?></span>
            </td>
            <td class="text-center">
              <span class="rating-stars">
                <?php for($i = 0; $i < floor($row['rating']); $i++) { ?>
                  <i class="fas fa-star"></i>
                <?php } ?>
                <?= number_format($row['rating'], 1) ?>
              </span>
            </td>
          </tr>
  <?php } ?>
        </tbody>
        <tfoot>
          <tr style="background: #f9fafb; font-weight: 600;">
            <th colspan="6" class="text-end">Total Produk: <?= $total_produk ?></th>
            <th class="text-center"><?= number_format($total_stok) ?></th>
            <th></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['role']) || trim($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$where = "";
if ($tgl_awal && $tgl_akhir) {
  $where = "WHERE t.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$query = "
SELECT 
    t.id_transaksi,
    t.tanggal,
    l.email,
    l.nama_depan,
    l.nama_belakang,
    pm.nama_payment,
    t.total_harga,
    COUNT(td.id_detail) as total_item
FROM transaksi t
JOIN login l ON t.id = l.id
LEFT JOIN payment_method pm ON t.id_payment = pm.id_payment
LEFT JOIN transaksi_detail td ON t.id_transaksi = td.id_transaksi
$where
GROUP BY t.id_transaksi
ORDER BY t.tanggal DESC, t.id_transaksi DESC
";

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Penjualan</title>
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
  
  .stats-row {
    margin-bottom: 20px;
  }
  
  .stat-box {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    text-align: center;
  }
  
  .stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #e91e63;
  }
  
  .stat-label {
    color: #999;
    font-size: 14px;
    margin-top: 5px;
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
  
  .grand-total-row th {
    font-weight: 700;
    background-color: #f9fafb;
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
    <li><a href="laporan_produk.php"><i class="fas fa-box"></i> Laporan Produk</a></li>
    <li><a href="laporan_customer.php"><i class="fas fa-users"></i> Laporan Customer</a></li>
    <li><a href="laporan_penjualan.php" class="active"><i class="fas fa-chart-line"></i> Laporan Penjualan</a></li>
    <li style="margin-top: 30px;"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<div class="container">

  <h5 class="laporan-title"><i class="fas fa-chart-line me-2"></i>Laporan Penjualan</h5>

  <!-- STATISTIK -->
  <?php
  $total_penjualan = 0;
  $total_transaksi = 0;
  $total_item = 0;
  
  mysqli_data_seek($result, 0);
  while ($row = mysqli_fetch_assoc($result)) {
    $total_penjualan += $row['total_harga'];
    $total_transaksi++;
    $total_item += $row['total_item'];
  }
  mysqli_data_seek($result, 0);
  
  $rata_rata = $total_transaksi > 0 ? $total_penjualan / $total_transaksi : 0;
  ?>
  
  <div class="row stats-row g-3">
    <div class="col-md-3">
      <div class="stat-box">
        <div class="stat-value"><?= number_format($total_transaksi) ?></div>
        <div class="stat-label">Total Transaksi</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-box">
        <div class="stat-value"><?= number_format($total_item) ?></div>
        <div class="stat-label">Total Item Terjual</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-box">
        <div class="stat-value">Rp<?= number_format($total_penjualan / 1000, 0) ?>K</div>
        <div class="stat-label">Total Penjualan</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-box">
        <div class="stat-value">Rp<?= number_format($rata_rata / 1000, 0) ?>K</div>
        <div class="stat-label">Rata-rata Transaksi</div>
      </div>
    </div>
  </div>

  <!-- FILTER -->
  <div class="filter-card">
    <form method="GET" class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Tanggal Awal</label>
        <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label">Tanggal Akhir</label>
        <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
      </div>

      <div class="col-md-6 d-flex align-items-end gap-2">
        <button class="btn btn-primary"><i class="fas fa-filter me-2"></i>Filter</button>
        <a href="laporan_penjualan.php" class="btn btn-secondary"><i class="fas fa-redo me-2"></i>Reset</a>
        <a href="cetak_penjualan.php?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>"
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
            <th style="width:110px;">ID Transaksi</th>
            <th style="width:120px;">Tanggal</th>
            <th>Customer</th>
            <th style="width:120px;">Payment</th>
            <th style="width:90px;">Item</th>
            <th style="width:150px;">Total</th>
          </tr>
        </thead>
        <tbody>
  <?php
  $no = 1;
  $grand_total = 0;

  mysqli_data_seek($result, 0);
  while ($row = mysqli_fetch_assoc($result)) {
    $grand_total += $row['total_harga'];
    $nama_customer = trim($row['nama_depan'] . ' ' . $row['nama_belakang']);
  ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td class="text-center">#<?= str_pad($row['id_transaksi'], 5, '0', STR_PAD_LEFT) ?></td>
            <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
            <td>
              <div style="font-weight: 500;"><?= $nama_customer ?: 'Belum diisi' ?></div>
              <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
            </td>
            <td class="text-center">
              <span class="badge bg-info"><?= $row['nama_payment'] ?: '-' ?></span>
            </td>
            <td class="text-center"><?= $row['total_item'] ?> item</td>
            <td class="text-end" style="font-weight: 600;">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
          </tr>
  <?php } ?>
        </tbody>
        <tfoot>
          <tr class="grand-total-row">
            <th colspan="6" class="text-end">Grand Total</th>
            <th class="text-end">Rp <?= number_format($grand_total, 0, ',', '.') ?></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
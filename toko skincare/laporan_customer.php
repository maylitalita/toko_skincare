<?php
session_start();
if (!isset($_SESSION['role']) || trim($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$search = $_GET['search'] ?? '';

$where = "WHERE l.role = 'customer'";

if ($search) {
  $where .= " AND (
      l.email LIKE '%$search%' 
      OR l.nama_depan LIKE '%$search%' 
      OR l.nama_belakang LIKE '%$search%'
  )";
}

$query = "
SELECT 
    l.id,
    l.email,
    l.nama_depan,
    l.nama_belakang,
    l.gender,
    l.tanggal_lahir,
    l.no_hp,
    COUNT(t.id_transaksi) AS total_transaksi,
    COALESCE(SUM(t.total_harga), 0) AS total_belanja
FROM login l
LEFT JOIN transaksi t ON l.id = t.id
$where
GROUP BY l.id
ORDER BY total_belanja DESC
";

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Customer</title>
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
  
  .badge-vip {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }
  
  .customer-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e91e63, #f06292);
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
    margin-right: 10px;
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
    <li><a href="laporan_customer.php" class="active"><i class="fas fa-users"></i> Laporan Customer</a></li>
    <li><a href="laporan_penjualan.php"><i class="fas fa-chart-line"></i> Laporan Penjualan</a></li>
    <li style="margin-top: 30px;"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<div class="container">

  <h5 class="laporan-title"><i class="fas fa-users me-2"></i>Laporan Data Customer</h5>

  <!-- FILTER -->
  <div class="filter-card">
    <form method="GET" class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Cari Customer</label>
        <input type="text" name="search" class="form-control" 
               placeholder="Cari berdasarkan email atau nama..." 
               value="<?= htmlspecialchars($search) ?>">
      </div>

      <div class="col-md-4 d-flex align-items-end gap-2">
        <button class="btn btn-primary"><i class="fas fa-search me-2"></i>Cari</button>
        <a href="laporan_customer.php" class="btn btn-secondary"><i class="fas fa-redo me-2"></i>Reset</a>
        <a href="cetak_customer.php?search=<?= $search ?>" 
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
            <th style="width:70px;">ID</th>
            <th>Customer</th>
            <th style="width:100px;">Gender</th>
            <th style="width:130px;">No. HP</th>
            <th style="width:120px;">Tgl Lahir</th>
            <th style="width:100px;">Transaksi</th>
            <th style="width:150px;">Total Belanja</th>
          </tr>
        </thead>
        <tbody>
  <?php
  $no = 1;
  $total_customer = 0;
  $total_transaksi = 0;
  $grand_total_belanja = 0;

  while ($row = mysqli_fetch_assoc($result)) {
    $total_customer++;
    $total_transaksi += $row['total_transaksi'];
    $grand_total_belanja += $row['total_belanja'];
    
    $nama_lengkap = trim($row['nama_depan'] . ' ' . $row['nama_belakang']);
    $initial = strtoupper(substr($row['email'], 0, 1));
    
    // VIP jika total belanja > 1 juta
    $is_vip = $row['total_belanja'] > 1000000;
  ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td class="text-center"><?= $row['id'] ?></td>
            <td>
              <div class="d-flex align-items-center">
                <div class="customer-avatar"><?= $initial ?></div>
                <div>
                  <div style="font-weight: 500;">
                    <?= $nama_lengkap ?: 'Belum diisi' ?>
                    <?php if ($is_vip) { ?>
                      <span class="badge-vip ms-2">VIP</span>
                    <?php } ?>
                  </div>
                  <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
                </div>
              </div>
            </td>
            <td class="text-center"><?= $row['gender'] ?: '-' ?></td>
            <td class="text-center"><?= $row['no_hp'] ?: '-' ?></td>
            <td class="text-center">
              <?= $row['tanggal_lahir'] ? date('d/m/Y', strtotime($row['tanggal_lahir'])) : '-' ?>
            </td>
            <td class="text-center">
              <span class="badge bg-primary"><?= $row['total_transaksi'] ?>x</span>
            </td>
            <td class="text-end">Rp <?= number_format($row['total_belanja'], 0, ',', '.') ?></td>
          </tr>
  <?php } ?>
        </tbody>
        <tfoot>
          <tr style="background: #f9fafb; font-weight: 600;">
            <th colspan="6" class="text-end">Total: <?= $total_customer ?> Customer</th>
            <th class="text-center"><?= $total_transaksi ?>x</th>
            <th class="text-end">Rp <?= number_format($grand_total_belanja, 0, ',', '.') ?></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
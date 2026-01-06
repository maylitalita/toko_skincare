<?php
session_start();

// Cek login dan harus admin
if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

if (trim($_SESSION['role']) !== 'admin') {
    header("Location: index.php");
    exit;
}

require_once 'koneksi.php';

// ========== STATISTIK ==========
// Total Produk
$total_produk = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk")
)['total'];

// Total Customer
$total_customer = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) as total FROM login WHERE role='customer'")
)['total'];

// Total Transaksi
$total_transaksi = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi")
)['total'];

// Total Revenue (dari transaksi)
$total_revenue = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi")
)['total'] ?? 0;

// ========== PRODUK TERLARIS (dari best_seller) ==========
$produk_terlaris = mysqli_query($koneksi, "
    SELECT 
        p.nama_produk, 
        b.total_terjual
    FROM best_seller b
    JOIN produk p ON b.id_produk = p.id_produk
    ORDER BY b.total_terjual DESC
    LIMIT 5
");

// ========== TRANSAKSI TERBARU ==========
$transaksi_terbaru = mysqli_query($koneksi, "
    SELECT 
        t.id_transaksi,
        t.tanggal,
        t.total_harga,
        l.email,
        pm.nama_payment
    FROM transaksi t
    JOIN login l ON t.id = l.id
    LEFT JOIN payment_method pm ON t.id_payment = pm.id_payment
    ORDER BY t.tanggal DESC, t.id_transaksi DESC
    LIMIT 5
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Glowy Skincare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        .sidebar {
            background: linear-gradient(180deg, #e91e63 0%, #d81b60 100%);
            min-height: 100vh;
            padding: 30px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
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
        
        .sidebar-brand p {
            color: rgba(255,255,255,0.8);
            margin: 0;
            font-size: 14px;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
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
            text-align: center;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        
        .top-bar {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar h4 {
            margin: 0;
            color: #333;
            font-weight: 600;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e91e63, #f06292);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .stat-icon.blue {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .stat-icon.green {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
        }
        
        .stat-icon.orange {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }
        
        .stat-icon.pink {
            background: linear-gradient(135deg, #fa709a, #fee140);
            color: white;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #999;
            font-size: 14px;
        }
        
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-top: 30px;
        }
        
        .table-card h5 {
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }
        
        .table {
            margin: 0;
        }
        
        .table thead {
            background: #f8f9fa;
        }
        
        .table th {
            font-weight: 600;
            font-size: 14px;
            color: #666;
            border: none;
        }
        
        .table td {
            vertical-align: middle;
            font-size: 14px;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 12px;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <h3>Glowy Admin</h3>
                <p>Dashboard Panel</p>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="dashboard.php" class="active">
                        <i class="fas fa-home"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="laporan_produk.php">
                        <i class="fas fa-box"></i>
                        Laporan Produk
                    </a>
                </li>
                <li>
                    <a href="laporan_customer.php">
                        <i class="fas fa-users"></i>
                        Laporan Customer
                    </a>
                </li>
                <li>
                    <a href="laporan_penjualan.php">
                        <i class="fas fa-chart-line"></i>
                        Laporan Penjualan
                    </a>
                </li>
                <li style="margin-top: 30px;">
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </li>
            </ul>
        </div>
        
        <!-- MAIN CONTENT -->
        <div class="main-content">
            
            <!-- TOP BAR -->
            <div class="top-bar">
                <h4>Dashboard Overview</h4>
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['email'], 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 600;"><?= $_SESSION['email'] ?></div>
                        <div style="font-size: 12px; color: #999;">Administrator</div>
                    </div>
                </div>
            </div>
            
            <!-- STATISTICS CARDS -->
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-value"><?= number_format($total_produk) ?></div>
                        <div class="stat-label">Total Produk</div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value"><?= number_format($total_customer) ?></div>
                        <div class="stat-label">Total Customer</div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-value"><?= number_format($total_transaksi) ?></div>
                        <div class="stat-label">Total Transaksi</div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon pink">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-value">Rp<?= number_format($total_revenue, 0, ',', '.') ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- PRODUK TERLARIS -->
                <div class="col-md-6">
                    <div class="table-card">
                        <h5><i class="fas fa-fire text-danger me-2"></i>Produk Terlaris</h5>
                        
                        <?php if (mysqli_num_rows($produk_terlaris) > 0) { ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Produk</th>
                                            <th class="text-end">Terjual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($pt = mysqli_fetch_assoc($produk_terlaris)) { ?>
                                        <tr>
                                            <td><?= htmlspecialchars($pt['nama_produk']) ?></td>
                                            <td class="text-end">
                                                <span class="badge bg-success"><?= number_format($pt['total_terjual']) ?> pcs</span>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <div class="no-data">
                                <i class="fas fa-box-open fa-3x mb-3" style="color: #ddd;"></i>
                                <p>Belum ada data produk terlaris</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                
                <!-- TRANSAKSI TERBARU -->
                <div class="col-md-6">
                    <div class="table-card">
                        <h5><i class="fas fa-clock text-primary me-2"></i>Transaksi Terbaru</h5>
                        
                        <?php if (mysqli_num_rows($transaksi_terbaru) > 0) { ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Customer</th>
                                            <th>Tanggal</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($tr = mysqli_fetch_assoc($transaksi_terbaru)) { ?>
                                        <tr>
                                            <td>
                                                <div><?= htmlspecialchars($tr['email']) ?></div>
                                                <?php if (!empty($tr['nama_payment'])) { ?>
                                                    <small class="text-muted"><?= htmlspecialchars($tr['nama_payment']) ?></small>
                                                <?php } ?>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($tr['tanggal'])) ?></td>
                                            <td class="text-end">
                                                <strong>Rp<?= number_format($tr['total_harga'], 0, ',', '.') ?></strong>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <div class="no-data">
                                <i class="fas fa-shopping-cart fa-3x mb-3" style="color: #ddd;"></i>
                                <p>Belum ada transaksi</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
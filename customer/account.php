<?php
// Include file init (sudah ada session_start di dalamnya)
require_once '../init.php';

// Define base URL jika belum ada
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $base_path = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');
    define('BASE_URL', $protocol . $_SERVER['HTTP_HOST'] . $base_path . '/');
}

// Cek apakah user sudah login dan role-nya customer
if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: " . BASE_URL . "login.php");
    exit;
}

$id = $_SESSION['id'];

// Gunakan prepared statement untuk keamanan
$stmt = mysqli_prepare($koneksi, "SELECT * FROM login WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Jika user tidak ditemukan di database
if (!$user) {
    session_destroy();
    header("Location: " . BASE_URL . "login.php");
    exit;
}

$page = $_GET['page'] ?? 'profile';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Akun Saya - Glowy Skincare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #f8f9fa;
    min-height: 100vh;
}

/* Account Wrapper */
.account-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 30px 20px;
}

.account-wrapper {
    display: flex;
    gap: 30px;
    min-height: calc(100vh - 200px);
}

/* Sidebar Styles */
.sidebar-wrapper {
    flex: 0 0 280px;
    background: #fff;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    height: fit-content;
    position: sticky;
    top: 100px;
}

.user-info {
    text-align: center;
    padding-bottom: 25px;
    border-bottom: 1px solid #e0e0e0;
    margin-bottom: 20px;
}

.user-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 36px;
    color: #fff;
    font-weight: 600;
}

.user-name {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.user-email {
    font-size: 13px;
    color: #666;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
}

.sidebar-menu li {
    margin-bottom: 8px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    color: #666;
    text-decoration: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.sidebar-menu a:hover {
    background: #f8f9fa;
    color: #e91e63;
}

.sidebar-menu a.active {
    background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
    color: #fff;
}

.sidebar-menu a span {
    margin-right: 12px;
    font-size: 18px;
}

.logout-btn {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}

.logout-btn a {
    background: #fff;
    border: 2px solid #e0e0e0;
    color: #666;
}

.logout-btn a:hover {
    background: #fee;
    border-color: #e91e63;
    color: #e91e63;
}

/* Content Area */
.content-wrapper {
    flex: 1;
    background: #fff;
    border-radius: 15px;
    padding: 35px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.content-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.content-header h2 {
    font-size: 28px;
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
}

.content-header p {
    font-size: 14px;
    color: #666;
    margin: 0;
}

.breadcrumb {
    background: transparent;
    padding: 0;
    margin-bottom: 20px;
    font-size: 13px;
}

.breadcrumb-item a {
    color: #e91e63;
    text-decoration: none;
}

.breadcrumb-item.active {
    color: #666;
}

/* Alert Styling */
.alert {
    border-radius: 10px;
    border: none;
    padding: 15px 20px;
    font-size: 14px;
}

.alert-danger {
    background: #ffe5e5;
    color: #d32f2f;
}

/* Loading Animation */
.loading {
    text-align: center;
    padding: 40px;
    color: #999;
}

.loading::after {
    content: '...';
    animation: dots 1.5s infinite;
}

@keyframes dots {
    0%, 20% { content: '.'; }
    40% { content: '..'; }
    60%, 100% { content: '...'; }
}

/* Responsive */
@media (max-width: 992px) {
    .account-wrapper {
        flex-direction: column;
    }
    
    .sidebar-wrapper {
        flex: 1;
        position: relative;
        top: 0;
    }
    
    .user-info {
        display: flex;
        align-items: center;
        text-align: left;
        gap: 15px;
    }
    
    .user-avatar {
        margin: 0;
        width: 60px;
        height: 60px;
        font-size: 28px;
    }
    
    .sidebar-menu {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .sidebar-menu li {
        flex: 1;
        min-width: 150px;
        margin: 0;
    }
}

@media (max-width: 576px) {
    .account-container {
        padding: 15px 10px;
    }
    
    .content-wrapper {
        padding: 20px 15px;
    }
    
    .content-header h2 {
        font-size: 22px;
    }
    
    .sidebar-menu {
        flex-direction: column;
    }
    
    .sidebar-menu li {
        width: 100%;
    }
}
</style>
</head>

<body>

<?php include '../header.php'; ?>

<div class="account-container">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Akun Saya</li>
        </ol>
    </nav>

    <div class="account-wrapper">

        <!-- Sidebar -->
        <div class="sidebar-wrapper">
            <div class="user-info">
                <div class="user-avatar">
                    <?= strtoupper(substr($user['email'], 0, 1)) ?>
                </div>
                <div>
                    <div class="user-name">
                        <?= htmlspecialchars($user['nama'] ?? 'User') ?>
                    </div>
                    <div class="user-email">
                        <?= htmlspecialchars($user['email']) ?>
                    </div>
                </div>
            </div>

            <?php if (file_exists('sidebar.php')): ?>
                <?php include 'sidebar.php'; ?>
            <?php else: ?>
                <ul class="sidebar-menu">
                    <li>
                        <a href="?page=profile" class="<?= $page === 'profile' ? 'active' : '' ?>">
                            <span>👤</span> Profil Saya
                        </a>
                    </li>
                    <li>
                        <a href="?page=edit" class="<?= $page === 'edit' ? 'active' : '' ?>">
                            <span>✏️</span> Edit Profil
                        </a>
                    </li>
                    <li>
                        <a href="?page=orders">
                            <span>📦</span> Pesanan Saya
                        </a>
                    </li>
                    <li>
                        <a href="?page=wishlist">
                            <span>❤️</span> Wishlist
                        </a>
                    </li>
                </ul>
                
                <div class="logout-btn">
                    <a href="<?= BASE_URL ?>logout.php">
                        <span>🚪</span> Keluar
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Content Area -->
        <div class="content-wrapper">
            <?php
            // Validasi page untuk keamanan
            $allowed_pages = ['profile', 'edit', 'orders', 'wishlist'];
            
            if (!in_array($page, $allowed_pages)) {
                $page = 'profile';
            }
            
            // Load halaman sesuai page parameter
            if ($page === 'profile' && file_exists('profile.php')) {
                include 'profile.php';
            } elseif ($page === 'edit' && file_exists('editp.php')) {
                include 'editp.php';
            } elseif ($page === 'orders' && file_exists('orders.php')) {
                include 'orders.php';
            } elseif ($page === 'wishlist' && file_exists('wishlist.php')) {
                include 'wishlist.php';
            } else {
                // Fallback jika file tidak ditemukan
                if (file_exists('profile.php')) {
                    include 'profile.php';
                } else {
                    echo '<div class="content-header">';
                    echo '<h2>Halaman Tidak Ditemukan</h2>';
                    echo '</div>';
                    echo '<div class="alert alert-danger">';
                    echo '<strong>⚠️ Error!</strong> File yang Anda cari tidak ditemukan.';
                    echo '</div>';
                }
            }
            ?>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
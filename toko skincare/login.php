<?php
require_once 'init.php';

// Define base URL
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    define('BASE_URL', $protocol . $_SERVER['HTTP_HOST'] . $base_path . '/');
}

/* =========================
   JIKA SUDAH LOGIN → REDIRECT
   ========================= */
if (isset($_SESSION['email']) && isset($_SESSION['role'])) {
    if (trim($_SESSION['role']) === 'admin') {
        header("Location: " . BASE_URL . "index.php");
    } else {
        header("Location: " . BASE_URL . "customer/account.php");
    }
    exit;
}

/* =========================
   PROSES LOGIN
   ========================= */
$error = '';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email dan password harus diisi!";
    } else {
        // Gunakan prepared statement untuk keamanan
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM login WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        // Ganti bagian redirect di login.php (sekitar baris 44-50)
if ($data && $password === $data['password']) {
    // SIMPAN SESSION
    $_SESSION['id']    = $data['id'];
    $_SESSION['email'] = $data['email'];
    $_SESSION['role']  = trim($data['role']);

    // REDIRECT SESUAI ROLE
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard.php"); // ← UBAH INI
    } else {
        header("Location: index.php"); // ← Customer ke index
    }
    exit;
}

            $error = "Email atau password salah!";
        }
        mysqli_stmt_close($stmt);
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Glowy Skincare</title>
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-container {
    width: 100%;
    max-width: 450px;
    animation: fadeInUp 0.6s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-box {
    background: #fff;
    padding: 45px 40px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.login-logo {
    text-align: center;
    margin-bottom: 35px;
}

.login-logo h1 {
    font-size: 36px;
    font-weight: 700;
    background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
}

.login-logo p {
    font-size: 14px;
    color: #666;
    font-weight: 400;
}

.form-label {
    font-weight: 500;
    color: #333;
    margin-bottom: 8px;
    font-size: 14px;
}

.form-control {
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #e91e63;
    box-shadow: 0 0 0 0.25rem rgba(233, 30, 99, 0.1);
    outline: none;
}

.form-control::placeholder {
    color: #aaa;
}

.remember-forgot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 20px 0;
}

.remember-me {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #666;
    cursor: pointer;
}

.remember-me input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #e91e63;
}

.forgot-link {
    font-size: 14px;
    color: #e91e63;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.forgot-link:hover {
    color: #d81b60;
}

.btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #e91e63 0%, #d81b60 100%);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(233, 30, 99, 0.4);
}

.btn-login:active {
    transform: translateY(0);
}

.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 30px 0;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #e0e0e0;
}

.divider span {
    padding: 0 15px;
    color: #999;
    font-size: 14px;
}

.register-link {
    text-align: center;
    font-size: 14px;
    color: #666;
}

.register-link a {
    color: #e91e63;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.register-link a:hover {
    color: #d81b60;
}

.alert {
    border-radius: 10px;
    padding: 12px 16px;
    margin-bottom: 20px;
    border: none;
    font-size: 14px;
}

.alert-danger {
    background: #ffe5e5;
    color: #d32f2f;
}

/* Responsive */
@media (max-width: 576px) {
    .login-box {
        padding: 35px 25px;
    }
    
    .login-logo h1 {
        font-size: 30px;
    }
}
</style>
</head>

<body>

<div class="login-container">
    <div class="login-box">
        
        <div class="login-logo">
            <h1>Glowy Skincare</h1>
            <p>Selamat datang kembali! 👋</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <strong>⚠️ Error!</strong> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="nama@email.com"
                    value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Masukkan password"
                    required>
            </div>

            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    <span>Ingat saya</span>
                </label>
                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            <button type="submit" name="login" class="btn-login">
                Masuk
            </button>

        </form>

        <div class="divider">
            <span>atau</span>
        </div>

        <div class="register-link">
            Belum punya akun? <a href="<?= BASE_URL ?>register.php">Daftar sekarang</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
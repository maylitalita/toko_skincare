<?php
require_once 'koneksi.php';

// Handle DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Ambil nama gambar untuk dihapus
    $query = "SELECT gambar FROM produk WHERE id_produk = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $produk = mysqli_fetch_assoc($result);
    
    // Hapus gambar dari folder
    if (!empty($produk['gambar']) && file_exists('image/' . $produk['gambar'])) {
        unlink('image/' . $produk['gambar']);
    }
    
    // Hapus data dari database
    $delete_query = "DELETE FROM produk WHERE id_produk = ?";
    $stmt = mysqli_prepare($koneksi, $delete_query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: laporan_produk.php?msg=delete_success");
        exit;
    }
}

// Handle INSERT
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_produk'])) {
    $nama_produk = $_POST['nama_produk'];
    $id_kategori = $_POST['id_kategori'];
    $id_brand = $_POST['id_brand'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $skin_type = $_POST['skin_type'];
    $skin_concern = $_POST['skin_concern'];
    $rating = $_POST['rating'];
    
    // Handle upload gambar
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $gambar = time() . '_' . $filename;
            move_uploaded_file($_FILES['gambar']['tmp_name'], 'image/' . $gambar);
        }
    }
    
    // Insert ke database (TANPA DESKRIPSI)
    $query = "INSERT INTO produk (nama_produk, id_kategori, id_brand, harga, stok, skin_type, skin_concern, rating, gambar) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "siiisssds", 
        $nama_produk, $id_kategori, $id_brand, $harga, $stok, 
        $skin_type, $skin_concern, $rating, $gambar
    );
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: laporan_produk.php?msg=add_success");
        exit;
    }
}

// Handle UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_produk'])) {
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $id_kategori = $_POST['id_kategori'];
    $id_brand = $_POST['id_brand'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $skin_type = $_POST['skin_type'];
    $skin_concern = $_POST['skin_concern'];
    $rating = $_POST['rating'];
    
    // Ambil gambar lama
    $query = "SELECT gambar FROM produk WHERE id_produk = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_produk);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $old_data = mysqli_fetch_assoc($result);
    $gambar = $old_data['gambar'];
    
    // Handle upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            // Hapus gambar lama
            if (!empty($gambar) && file_exists('image/' . $gambar)) {
                unlink('image/' . $gambar);
            }
            
            $gambar = time() . '_' . $filename;
            move_uploaded_file($_FILES['gambar']['tmp_name'], 'image/' . $gambar);
        }
    }
    
    // Update ke database (TANPA DESKRIPSI)
    $query = "UPDATE produk SET nama_produk=?, id_kategori=?, id_brand=?, harga=?, stok=?, 
              skin_type=?, skin_concern=?, rating=?, gambar=? 
              WHERE id_produk=?";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "siiisssdsi", 
        $nama_produk, $id_kategori, $id_brand, $harga, $stok, 
        $skin_type, $skin_concern, $rating, $gambar, $id_produk
    );
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: laporan_produk.php?msg=edit_success");
        exit;
    }
}

// Ambil data produk dengan join (GUNAKAN produk_kategori)
$query = "SELECT p.*, k.nama_kategori, b.nama_brand 
          FROM produk p 
          LEFT JOIN produk_kategori k ON p.id_kategori = k.id_kategori
          LEFT JOIN brand b ON p.id_brand = b.id_brand
          ORDER BY p.id_produk DESC";
$produk = mysqli_query($koneksi, $query);

// Ambil data kategori dan brand untuk form (GUNAKAN produk_kategori)
$kategori_query = mysqli_query($koneksi, "SELECT * FROM produk_kategori ORDER BY nama_kategori");
$brand_query = mysqli_query($koneksi, "SELECT * FROM brand ORDER BY nama_brand");

// Untuk edit form
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_query = "SELECT * FROM produk WHERE id_produk = ?";
    $stmt = mysqli_prepare($koneksi, $edit_query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $edit_data = mysqli_fetch_assoc($result);
    
    // Reload kategori dan brand untuk edit form
    $kategori_query = mysqli_query($koneksi, "SELECT * FROM produk_kategori ORDER BY nama_kategori");
    $brand_query = mysqli_query($koneksi, "SELECT * FROM brand ORDER BY nama_brand");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Produk - Glowy Skincare</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #fafafa 0%, #f5f5f5 100%);
        }
        
        .page-header {
            background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .card-header {
            background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
            color: white;
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
            padding: 16px 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
            font-size: 14px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }
        
        .table {
            font-size: 14px;
        }
        
        .table thead {
            background: #f8f9fa;
        }
        
        .table thead th {
            border: none;
            color: #495057;
            font-weight: 600;
            padding: 14px 12px;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        
        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .btn-action {
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .btn-edit {
            background: #17a2b8;
            color: white;
            border: none;
        }
        
        .btn-edit:hover {
            background: #138496;
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
        }
        
        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-1px);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .img-thumbnail {
            max-width: 80px;
            max-height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .badge-stok {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-available {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-low {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-out {
            background: #f8d7da;
            color: #721c24;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            padding: 16px 20px;
        }
        
        .required {
            color: #e91e63;
        }
        
        .image-preview {
            max-width: 150px;
            max-height: 150px;
            margin-top: 10px;
            border-radius: 8px;
            display: none;
        }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-header">
    <div class="container">
        <h1 class="text-3xl font-bold mb-2">📊 Laporan Produk</h1>
        <p class="opacity-90">Kelola data produk skincare Anda</p>
    </div>
</div>

<div class="container pb-5">
    
    <!-- Alert Messages -->
    <?php if (isset($_GET['msg'])) { ?>
        <?php if ($_GET['msg'] == 'add_success') { ?>
            <div class="alert alert-success alert-dismissible fade show">
                <strong>✓ Berhasil!</strong> Produk berhasil ditambahkan.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } elseif ($_GET['msg'] == 'edit_success') { ?>
            <div class="alert alert-info alert-dismissible fade show">
                <strong>✓ Berhasil!</strong> Produk berhasil diupdate.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } elseif ($_GET['msg'] == 'delete_success') { ?>
            <div class="alert alert-warning alert-dismissible fade show">
                <strong>✓ Berhasil!</strong> Produk berhasil dihapus.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>
    <?php } ?>
    
    <!-- Form Tambah/Edit Produk -->
    <div class="card">
        <div class="card-header">
            <?= $edit_data ? '✏️ Edit Produk' : '➕ Tambah Produk Baru' ?>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_produk" value="<?= $edit_data['id_produk'] ?? '' ?>">
                
                <div class="row">
                    <!-- Nama Produk -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk <span class="required">*</span></label>
                        <input type="text" name="nama_produk" class="form-control" 
                               value="<?= htmlspecialchars($edit_data['nama_produk'] ?? '') ?>" 
                               placeholder="Nama produk" required>
                    </div>
                    
                    <!-- Kategori -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kategori <span class="required">*</span></label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">Pilih</option>
                            <?php 
                            mysqli_data_seek($kategori_query, 0);
                            while ($kat = mysqli_fetch_assoc($kategori_query)) { 
                            ?>
                                <option value="<?= $kat['id_kategori'] ?>"
                                    <?= ($edit_data && $edit_data['id_kategori'] == $kat['id_kategori']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <!-- Brand -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Brand <span class="required">*</span></label>
                        <select name="id_brand" class="form-select" required>
                            <option value="">Pilih</option>
                            <?php 
                            mysqli_data_seek($brand_query, 0);
                            while ($brand = mysqli_fetch_assoc($brand_query)) { 
                            ?>
                                <option value="<?= $brand['id_brand'] ?>"
                                    <?= ($edit_data && $edit_data['id_brand'] == $brand['id_brand']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($brand['nama_brand']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Harga -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Harga (Rp) <span class="required">*</span></label>
                        <input type="number" name="harga" class="form-control" 
                               value="<?= $edit_data['harga'] ?? '' ?>" 
                               placeholder="150000" min="0" required>
                    </div>
                    
                    <!-- Stok -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Stok <span class="required">*</span></label>
                        <input type="number" name="stok" class="form-control" 
                               value="<?= $edit_data['stok'] ?? '' ?>" 
                               placeholder="100" min="0" required>
                    </div>
                    
                    <!-- Skin Type -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tipe Kulit <span class="required">*</span></label>
                        <select name="skin_type" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="normal" <?= ($edit_data && $edit_data['skin_type'] == 'normal') ? 'selected' : '' ?>>Normal</option>
                            <option value="dry" <?= ($edit_data && $edit_data['skin_type'] == 'dry') ? 'selected' : '' ?>>Dry</option>
                            <option value="combination" <?= ($edit_data && $edit_data['skin_type'] == 'combination') ? 'selected' : '' ?>>Combination</option>
                            <option value="sensitive" <?= ($edit_data && $edit_data['skin_type'] == 'sensitive') ? 'selected' : '' ?>>Sensitive</option>
                        </select>
                    </div>
                    
                    <!-- Skin Concern -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Masalah Kulit <span class="required">*</span></label>
                        <select name="skin_concern" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="acne" <?= ($edit_data && $edit_data['skin_concern'] == 'acne') ? 'selected' : '' ?>>Acne</option>
                            <option value="brightening" <?= ($edit_data && $edit_data['skin_concern'] == 'brightening') ? 'selected' : '' ?>>Brightening</option>
                            <option value="blackheads" <?= ($edit_data && $edit_data['skin_concern'] == 'blackheads') ? 'selected' : '' ?>>Blackheads</option>
                            <option value="moisturising" <?= ($edit_data && $edit_data['skin_concern'] == 'moisturising') ? 'selected' : '' ?>>Moisturising</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Rating -->
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Rating <span class="required">*</span></label>
                        <input type="number" name="rating" class="form-control" 
                               value="<?= $edit_data['rating'] ?? '' ?>" 
                               placeholder="4.5" min="0" max="5" step="0.1" required>
                    </div>
                    
                    <!-- Gambar -->
                    <div class="col-md-10 mb-3">
                        <label class="form-label">
                            Gambar <?= $edit_data ? '' : '<span class="required">*</span>' ?>
                        </label>
                        <input type="file" name="gambar" class="form-control" 
                               accept="image/*" 
                               onchange="previewImage(this)"
                               <?= $edit_data ? '' : 'required' ?>>
                        <?php if ($edit_data && $edit_data['gambar']) { ?>
                            <img src="image/<?= $edit_data['gambar'] ?>" class="image-preview" style="display:block;" id="preview">
                        <?php } else { ?>
                            <img id="preview" class="image-preview">
                        <?php } ?>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <?php if ($edit_data) { ?>
                        <button type="submit" name="edit_produk" class="btn btn-primary">
                            ✓ Update Produk
                        </button>
                        <a href="laporan_produk.php" class="btn btn-secondary">
                            ✕ Batal
                        </a>
                    <?php } else { ?>
                        <button type="submit" name="tambah_produk" class="btn btn-primary">
                            ✓ Simpan Produk
                        </button>
                    <?php } ?>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Tabel Produk -->
    <div class="card">
        <div class="card-header">
            📋 Daftar Produk (<?= mysqli_num_rows($produk) ?> Produk)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Brand</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Rating</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        mysqli_data_seek($produk, 0);
                        while ($p = mysqli_fetch_assoc($produk)) { 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <img src="image/<?= htmlspecialchars($p['gambar']) ?>" 
                                     class="img-thumbnail" 
                                     alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($p['nama_produk']) ?></strong>
                                <br>
                                <small class="text-muted">
                                    <?= ucfirst($p['skin_type']) ?> • <?= ucfirst($p['skin_concern']) ?>
                                </small>
                            </td>
                            <td><?= htmlspecialchars($p['nama_kategori']) ?></td>
                            <td><?= htmlspecialchars($p['nama_brand']) ?></td>
                            <td><strong>Rp<?= number_format($p['harga'], 0, ',', '.') ?></strong></td>
                            <td>
                                <?php if ($p['stok'] > 20) { ?>
                                    <span class="badge-stok badge-available"><?= $p['stok'] ?></span>
                                <?php } elseif ($p['stok'] > 0) { ?>
                                    <span class="badge-stok badge-low"><?= $p['stok'] ?></span>
                                <?php } else { ?>
                                    <span class="badge-stok badge-out">Habis</span>
                                <?php } ?>
                            </td>
                            <td>
                                <span class="text-warning">⭐</span> 
                                <strong><?= number_format($p['rating'], 1) ?></strong>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="laporan_produk.php?edit=<?= $p['id_produk'] ?>" 
                                       class="btn btn-action btn-edit" 
                                       title="Edit">
                                        ✏️
                                    </a>
                                    <a href="laporan_produk.php?delete=<?= $p['id_produk'] ?>" 
                                       class="btn btn-action btn-delete" 
                                       onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                       title="Hapus">
                                        🗑️
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Auto scroll ke form saat edit
<?php if ($edit_data) { ?>
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
<?php } ?>
</script>

</body>
</html>
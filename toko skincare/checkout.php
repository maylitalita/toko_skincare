<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id'])) {
    die('Silakan login terlebih dahulu');
}

if (empty($_SESSION['cart'])) {
    die('Keranjang kosong');
}

if (!isset($_POST['id_payment'])) {
    die('Metode pembayaran belum dipilih');
}

$id_user    = $_SESSION['id']; // HARUS ADA di tabel login
$id_payment = $_POST['id_payment'];
$tanggal    = date('Y-m-d');

/* HITUNG TOTAL */
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['harga'] * $item['qty'];
}

/* SIMPAN TRANSAKSI */
$simpan = mysqli_query($koneksi,"
INSERT INTO transaksi
(id, tanggal, total_harga, id_payment)
VALUES
('$id_user','$tanggal','$total','$id_payment')
");

if ($simpan) {

    $id_transaksi = mysqli_insert_id($koneksi); // INI YANG BENAR

    foreach ($_SESSION['cart'] as $id_produk => $item) {
        $sub = $item['harga'] * $item['qty'];

        mysqli_query($koneksi,"
        INSERT INTO transaksi_detail
        (id_transaksi,id_produk,jumlah,sub_total)
        VALUES
        ('$id_transaksi','$id_produk',
         '{$item['qty']}','$sub')
        ");
    }

    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Checkout</title>

  <!-- SWEETALERT -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php if ($simpan) { ?>

<script>
Swal.fire({
    icon: 'success',
    title: 'Checkout Berhasil!',
    text: 'Pesanan kamu berhasil diproses',
    confirmButtonText: 'OK'
}).then(() => {
    window.location = "success.php";
});
</script>

<?php } else { 
  $error = mysqli_error($koneksi);
?>

<script>
Swal.fire({
    icon: 'error',
    title: 'Checkout Gagal!',
    text: '<?= $error ?>',
    confirmButtonText: 'OK'
}).then(() => {
    window.history.back();
});
</script>

<?php } ?>

</body>
</html>
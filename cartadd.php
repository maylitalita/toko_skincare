<?php
session_start();
include 'koneksi.php';

$id_produk = $_GET['id'];

$q = mysqli_query($koneksi,"
  SELECT harga FROM produk WHERE id_produk='$id_produk'
");
$p = mysqli_fetch_assoc($q);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id_produk])) {
    $_SESSION['cart'][$id_produk]['qty'] += 1;
} else {
    $_SESSION['cart'][$id_produk] = [
        'harga' => $p['harga'],
        'qty'   => 1
    ];
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
<?php
session_start();

$id  = $_GET['id'];
$act = $_GET['act'];

if (!isset($_SESSION['cart'][$id])) {
    header("Location: cart.php");
    exit;
}

if ($act == 'plus') {
    $_SESSION['cart'][$id]['qty']++;
}

if ($act == 'min') {
    $_SESSION['cart'][$id]['qty']--;

    // kalau qty 0 → hapus item
    if ($_SESSION['cart'][$id]['qty'] <= 0) {
        unset($_SESSION['cart'][$id]);
    }
}

header("Location: cart.php");
exit;
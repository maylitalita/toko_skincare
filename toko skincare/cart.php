<?php
session_start();
include 'koneksi.php';

/* =========================
   HITUNG TOTAL SEKALI SAJA
========================= */
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['harga'] * $item['qty'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>My Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="cart.css">

<style>
  body {
    background-color: #fff0f5; /* pink muda banget */
  }

  #header {
  background-color: #fff1f4; /* samain warna header kamu */
  z-index: 1050;
}

.cart-img {
  width: 80px;
  height: 100px;
  object-fit: cover;
  border-radius: 6px;
}
</style>
</head>
<?php include 'header.php'; ?>
<body>

<div class="container my-5">
  <div class="row g-4">

    <!-- LEFT : CART LIST -->
    <div class="col-lg-8">
      <h2>SHOPPING BAG</h2>

      <div class="d-flex justify-content-between align-items-center mb-2">
        <label>
          <input type="checkbox" checked> Select all
        </label>
        <a href="cart-clear.php" class="text-danger">Delete</a>
      </div>

      <hr>

      <?php if (!empty($_SESSION['cart'])): ?>
        <?php foreach ($_SESSION['cart'] as $id_produk => $item): 
          $q = mysqli_query($koneksi,"
            SELECT nama_produk, gambar 
            FROM produk 
            WHERE id_produk='$id_produk'
          ");
          $p = mysqli_fetch_assoc($q);

          $subtotal = $item['harga'] * $item['qty'];
        ?>

        <div class="d-flex gap-3 mb-3 align-items-center">

          <input type="checkbox" checked>

          <img src="image/<?= $p['gambar']; ?>" class="cart-img">

          <div class="flex-grow-1">
            <strong><?= $p['nama_produk']; ?></strong>

            <div class="d-flex justify-content-between align-items-center mt-2">
              <span class="text-danger fw-semibold">
                Rp<?= number_format($item['harga'],0,',','.'); ?>
              </span>

              <div class="qty">
                <a href="cartup.php?id=<?= $id_produk ?>&act=min" class="btn btn-sm btn-light">-</a>
                <span class="mx-2"><?= $item['qty']; ?></span>
                <a href="cartup.php?id=<?= $id_produk ?>&act=plus" class="btn btn-sm btn-light">+</a>
              </div>
            </div>
          </div>
        </div>

        <hr>

        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-muted">Keranjang masih kosong</p>
      <?php endif; ?>
    </div>

    <!-- RIGHT : SUMMARY -->
    <div class="col-lg-4">
      <div class="border p-3 rounded">

        <h6 class="fw-semibold">Redeem Your Rewards</h6>
        <p class="small text-muted">
          Pilih voucher, payment promotion, redeem e-Gift Card, dan Soco Point
        </p>

        <button class="btn btn-outline-danger w-100 mb-3">
          🎁 Redeem Now!
        </button>

        <hr>

        <!-- TOTAL -->
        <div class="d-flex justify-content-between mb-3">
          <strong>Subtotal</strong>
          <strong class="text-danger">
            Rp<?= number_format($total,0,',','.'); ?>
          </strong>
        </div>

        <!-- CHECKOUT -->
        <form action="checkout.php" method="post">

          <label class="fw-semibold mb-1">Metode Pembayaran</label>
          <select name="id_payment" class="form-select mb-3" required>
            <option value="">-- Pilih Pembayaran --</option>

            <?php
            $pm = mysqli_query($koneksi,"
              SELECT * FROM payment_method WHERE status='aktif'
            ");
            while ($p = mysqli_fetch_assoc($pm)):
            ?>
              <option value="<?= $p['id_payment']; ?>">
                <?= $p['nama_payment']; ?>
              </option>
            <?php endwhile; ?>
          </select>

          <button class="btn btn-danger w-100 py-2">
            Checkout
          </button>
        </form>

        <div class="mt-3 small">
          🌱 Pesananmu akan dikirim dengan aman
          dalam satu eco-friendly box
        </div>

      </div>
    </div>

  </div>
</div>

</body>
</html>
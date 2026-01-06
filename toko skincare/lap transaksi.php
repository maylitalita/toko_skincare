<?php
include 'koneksi.php';

$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$where = "";
if ($tgl_awal && $tgl_akhir) {
  $where = "WHERE t.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$query = "
SELECT 
    t.tanggal,
    t.id_transaksi,
    p.nama_produk,
    p.id_produk,
    d.sub_total,
    d.jumlah,
    (d.sub_total * d.jumlah) AS subtotal
FROM transaksi t
JOIN transaksi_detail d ON t.id_transaksi = d.id_transaksi
JOIN produk p ON d.id_produk = p.id_produk
$where
ORDER BY t.tanggal DESC
";

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Data Transaksi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    background-color: #fff0f5; /* pink muda banget */
  }

  #header {
  background-color: #fff1f4; /* samain warna header kamu */
  z-index: 1050;
}

  .laporan-title {
    font-weight: 600;
    margin-bottom: 20px;
  }
  .table-laporan th {
    background-color: #f5f6f8;
    text-align: center;
    vertical-align: middle;
  }
  .table-laporan td {
    vertical-align: middle;
  }
  .text-right {
    text-align: right;
  }
  .grand-total-row th {
    font-weight: 700;
    background-color: #f9fafb;
  }
</style>
</head>
<?php include 'header.php'; ?>
<body>
<div class="container mt-4">

  <!-- JUDUL -->
  <h5 class="laporan-title">Laporan Data Transaksi</h5>

  <!-- FILTER -->
  <form method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
      <label class="form-label">Tanggal Awal</label>
      <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">Tanggal Akhir</label>
      <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
    </div>

    <div class="col-md-6 d-flex align-items-end gap-2">
      <button class="btn btn-primary">Filter</button>
      <a href="lap_transaksi.php" class="btn btn-secondary">Reset</a>
      <a href="cetak_laporan.php?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>"
         target="_blank" class="btn btn-success">Cetak</a>
    </div>
  </form>

  <!-- TABEL LAPORAN -->
  <table class="table table-bordered table-laporan">
    <thead>
      <tr>
        <th style="width:50px;">No</th>
        <th style="width:130px;">Tanggal</th>
        <th>Produk</th>
        <th style="width:130px;">Harga</th>
        <th style="width:90px;">Jumlah</th>
        <th style="width:150px;">Subtotal</th>
      </tr>
    </thead>
    <tbody>
<?php
$no = 1;
$grand_total = 0;

while ($row = mysqli_fetch_assoc($result)) {
  $grand_total += $row['subtotal'];
?>
      <tr>
        <td class="text-center"><?= $no++ ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td><?= $row['nama_produk'] ?> (<?= $row['id_produk'] ?>)</td>
        <td class="text-right">Rp <?= number_format($row['sub_total'],0,',','.') ?></td>
        <td class="text-center"><?= $row['jumlah'] ?></td>
        <td class="text-right">Rp <?= number_format($row['subtotal'],0,',','.') ?></td>
      </tr>
<?php } ?>
    </tbody>
    <tfoot>
      <tr class="grand-total-row">
        <th colspan="5" class="text-right">Grand Total</th>
        <th class="text-right">Rp <?= number_format($grand_total,0,',','.') ?></th>
      </tr>
    </tfoot>
  </table>

</div>
</body>
</html>
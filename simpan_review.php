<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$komentar = $_POST['komentar'];
$rating = $_POST['rating'];

mysqli_query($koneksi, "
  INSERT INTO reviews (nama, komentar, rating)
  VALUES ('$nama','$komentar','$rating')
");

header("Location: index.php");
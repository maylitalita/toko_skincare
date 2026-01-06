<?php
require('fpdf/fpdf.php');
include 'koneksi.php';

// ambil filter tanggal (kalau ada)
$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$where = "";
if ($tgl_awal && $tgl_akhir) {
  $where = "WHERE t.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

// QUERY (SESUAI PUNYA KAMU)
$query = "
SELECT 
    p.id_produk,
    p.nama_produk,
    d.jumlah,
    d.sub_total,
    (d.sub_total * d.jumlah) AS total,
    (d.sub_total * d.jumlah * 0.10) AS diskon,
    ((d.sub_total * d.jumlah) - (d.sub_total * d.jumlah * 0.10)) AS total_harga
FROM transaksi t
JOIN transaksi_detail d ON t.id_transaksi = d.id_transaksi
JOIN produk p ON d.id_produk = p.id_produk
$where
ORDER BY p.id_produk ASC
";

$result = mysqli_query($koneksi, $query);

// INIT PDF
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// JUDUL
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,8,'Laporan Penjualan',0,1,'C');
$pdf->Cell(0,8,'Glowy Skincare',0,1,'C');
$pdf->Ln(5);

// HEADER TABEL
$pdf->SetFont('Arial','B',10);
$pdf->Cell(25,8,'Kode Barang',1,0,'C');
$pdf->Cell(45,8,'Nama Barang',1,0,'C');
$pdf->Cell(18,8,'Jumlah',1,0,'C');
$pdf->Cell(25,8,'Harga',1,0,'C');
$pdf->Cell(25,8,'Total',1,0,'C');
$pdf->Cell(22,8,'Diskon',1,0,'C');
$pdf->Cell(30,8,'Total Harga',1,1,'C');

// ISI DATA
$pdf->SetFont('Arial','',10);
$grand_total = 0;

while ($row = mysqli_fetch_assoc($result)) {

  $pdf->Cell(25,8,$row['id_produk'],1,0);
  $pdf->Cell(45,8,$row['nama_produk'],1,0);
  $pdf->Cell(18,8,$row['jumlah'],1,0,'C');
  $pdf->Cell(25,8,number_format($row['sub_total'],0,',','.'),1,0,'R');
  $pdf->Cell(25,8,number_format($row['total'],0,',','.'),1,0,'R');
  $pdf->Cell(22,8,number_format($row['diskon'],0,',','.'),1,0,'R');
  $pdf->Cell(30,8,number_format($row['total_harga'],0,',','.'),1,1,'R');

  $grand_total += $row['total_harga'];
}

// TOTAL KESELURUHAN
$pdf->SetFont('Arial','B',10);
$pdf->Cell(160,8,'TOTAL HARGA KESELURUHAN',1,0,'C');
$pdf->Cell(30,8,number_format($grand_total,0,',','.'),1,1,'R');

// OUTPUT PDF
$pdf->Output('I','Laporan_Penjualan.pdf');
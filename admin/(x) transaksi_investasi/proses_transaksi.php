<?php
include '../../koneksi.php';

$ilb = $_POST['id_laporan_bahan'];
$jumlah_butuh = $_POST['jumlah_butuh'];
$biaya = $_POST['biaya'];

// Rumus jumlah_butuh * biaya
$total_biaya = $jumlah_butuh * $biaya;

mysqli_query($koneksi,"INSERT INTO tbl_transaksi_investasi VALUES('','4',NOW(),'$total_biaya',1)");
mysqli_query($koneksi,"UPDATE tbl_laporan_bahan SET status=3 WHERE id_laporan_bahan='$ilb'");

header('location: ../index.php');

?>
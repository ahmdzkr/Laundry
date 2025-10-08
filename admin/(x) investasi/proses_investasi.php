<?php
// Mengambil koneksi
include '../../koneksi.php';

// Menampung value dari form
$jenis_investasi = $_POST['jenis_investasi'];
$deskripsi = $_POST['deskripsi'];
$jumlah = $_POST['jumlah'];
$biaya = $_POST['biaya'];

// Menghitung total dari jumlah dan biaya
$total = $jumlah * $biaya;
// Menambah data ke tbl_investasi
mysqli_query($koneksi,"INSERT INTO tbl_investasi VALUES('',NOW(),'$jenis_investasi','$deskripsi','$jumlah','$biaya','$total')");

// Mengalihkan ke halaman utama dan menambah pesan di URL
header('location:../?pesan=berhasilBuatInv');

?>
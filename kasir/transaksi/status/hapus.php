<?php
session_start();

// Koneksi
include '../../../koneksi.php';

// Tampungan
$id_kasir = $_SESSION['id_user'];

// Menghapus data di tbl_transaksi yang statusnya sudah selesai dan sesuai id_kasir yang melayani
mysqli_query($koneksi,"DELETE FROM tbl_transaksi WHERE id_kasir=$id_kasir AND status=2");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../../?pesan=berhasilHapusTransaksi');
?>
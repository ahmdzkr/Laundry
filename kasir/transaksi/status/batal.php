<?php
// Untuk mengambil koneksi
include '../../../koneksi.php';

// Tampungan
$id_transaksi = $_GET['id_transaksi'];
$id_pesan = $_GET['id_pesan'];

// Update status data transaksi menjadi 'batal'
mysqli_query($koneksi, "UPDATE tbl_transaksi SET status = 3 WHERE id_transaksi = '$id_transaksi'");

// Update status data pesanan menjadi 'Selesai' kembali
mysqli_query($koneksi, "UPDATE tbl_pesan SET status = 3 WHERE id_pesan = '$id_pesan'");

header('location: ../../?pesan=berhasilBatalTransaksi');
?>
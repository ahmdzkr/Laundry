<?php
// Untuk mengambil koneksi
include '../../../koneksi.php';

// Menampung id_pesan dari link
$id_transaksi = $_GET['id_transaksi'];

// update status transaksi menjadi 'Selesai'
mysqli_query($koneksi, "UPDATE tbl_transaksi SET status = 2 WHERE id_transaksi = '$id_transaksi'");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../../?pesan=berhasilSelesaiTransaksi');
?>
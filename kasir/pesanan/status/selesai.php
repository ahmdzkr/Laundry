<?php
// Untuk mengambil koneksi
include '../../../koneksi.php';

// Menampung id_pesan dari link
$id_pesan = $_GET['id_pesan'];

// Update status pesanan tertentu menjadi 'selesai'
mysqli_query($koneksi, "UPDATE tbl_pesan SET status = 3 WHERE id_pesan = '$id_pesan'");

header('location: ../../?pesan=berhasilSelesaiPesanan');
?>
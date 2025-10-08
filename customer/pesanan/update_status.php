<?php
// Untuk mengambil koneksi
include '../../koneksi.php';

// Menampung id_pesan dari link
$id_pesan = $_GET['id_pesan'];

// Update pesanan tertentu menjadi 'Batal'
mysqli_query($koneksi, "UPDATE tbl_pesan SET status = 4 WHERE id_pesan = '$id_pesan'");

// Mengalihkan ke halaman utama
header('location:../?pesan=berhasilBatalPesanan');
?>
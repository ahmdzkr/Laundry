<?php
// Untuk mengambil koneksi
include '../../../koneksi.php';

// Tampungan
$id_pesan = $_GET['id_pesan'];
$id_kasir = $_GET['id_kasir'];

// Update status pesanan tertentu menjadi 'batal' dan id_kasir
mysqli_query($koneksi, "UPDATE tbl_pesan SET status = 4, id_kasir='$id_kasir' WHERE id_pesan = '$id_pesan'");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location:../../?pesan=berhasilBatalPesanan');

?>
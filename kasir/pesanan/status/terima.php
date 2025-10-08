<?php
// Untuk mengambil koneksi
include '../../../koneksi.php';

// Tampungan
$id_pesan = $_GET['id_pesan'];
$id_kasir = $_GET['id_kasir'];

// Update status pesanan tertentu menjadi 'Proses' dan mengedit id_kasir menjadi id_kasir yang melayaninya
mysqli_query($koneksi, "UPDATE tbl_pesan SET status = 2, id_kasir='$id_kasir' WHERE id_pesan = '$id_pesan'");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../../?pesan=berhasilTerimaPesanan');
?>
<?php
// Mengambil koneksi
include '../../koneksi.php';

// Tampungan id_layanan yang mau dihapus
$id_layanan = $_GET['id_layanan'];

// Menghapus data tertentu dari tbl_layanan
mysqli_query($koneksi,"DELETE FROM tbl_layanan WHERE id_layanan='$id_layanan'");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../?pesan=berhasilHapusL');
?>
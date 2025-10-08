<?php
// mengambil koneksi
include '../../koneksi.php';

// tampungan
$id_laporan_bahan = $_GET['id_laporan_bahan'];

// update status data tertentu menjadi batal
$update = mysqli_query($koneksi, "UPDATE tbl_laporan_bahan SET status = 3 WHERE id_laporan_bahan = '$id_laporan_bahan'");

// mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../?pesan=berhasilLB');
?>
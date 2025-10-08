<?php
// mengambil koneksi
include '../../koneksi.php';

// tampungan
$id_bahan = $_GET['id_bahan'];

// update status data tertentu menjadi batal
$update = mysqli_query($koneksi, "DELETE FROM tbl_data_bahan WHERE id_bahan = $id_bahan");

// mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../?pesan=berhasilHapusB');
?>
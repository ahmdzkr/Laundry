<?php
// Include koneksi
include '../../koneksi.php';

// nampung value dari form
$idb = $_POST['id_bahan'];
$namaB = $_POST['nama_bahan'];

// Query
mysqli_query($koneksi,"UPDATE tbl_data_bahan SET nama_bahan='$namaB' WHERE id_bahan=$idb");

header('location: ../?pesan=berhasilEditB');

?>
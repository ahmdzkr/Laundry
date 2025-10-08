<?php
// Mengambil koneksi
include '../../koneksi.php';

// Menampung id_pesan dan status dari edit_status.php
$ip = $_POST['id_pesan'];
$status = $_POST['status'];

mysqli_query($koneksi,"UPDATE tbl_pesan SET status='$status' WHERE id_pesan='$ip'");

header('location: ../index.php');

?>
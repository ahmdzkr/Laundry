<?php
include '../../koneksi.php';

$ip = $_POST['id_transaksi'];
$status = $_POST['status'];

mysqli_query($koneksi,"UPDATE tbl_transaksi SET status='$status' WHERE id_transaksi='$ip'");

header('location: ../index.php');

?>
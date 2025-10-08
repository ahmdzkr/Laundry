<?php
include '../../koneksi.php';

$id_transaksi_investasi = $_GET['id_transaksi_investasi'];

$update = mysqli_query($koneksi, "UPDATE tbl_transaksi_investasi SET status = 4 WHERE id_transaksi_investasi = '$id_transaksi_investasi'");

if ($update) {
    echo "<script>alert('Berhasil di batalkan')</script>";
    header('location: ../index.php');

} else {
    echo "<script>alert('Gagal membatalkan')</script>";
    header('location: ../index.php');
}
?>
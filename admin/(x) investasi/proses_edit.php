<?php
// Mengambil koneksi
include '../../koneksi.php';

// Menampung value dari form
$ii = $_POST['id_investasi'];
$jenis_investasi = $_POST['jenis_investasi'];
$deskripsi = $_POST['deskripsi'];
$jumlah = $_POST['jumlah'];
$biaya = $_POST['biaya'];

// Menghitung total dari jumlah dan biaya
$total = $jumlah * $biaya;
// Update tbl_investasi dari tampungan
mysqli_query($koneksi,"UPDATE tbl_investasi SET jenis_investasi='$jenis_investasi', deskripsi='$deskripsi', jumlah='$jumlah', biaya='$biaya', total_biaya='$total' WHERE id_investasi='$ii'");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location:../?pesan=berhasilEditInv');

?>
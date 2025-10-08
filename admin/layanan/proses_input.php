<?php
// Mengambil koneksi
include '../../koneksi.php';

// tampungan
$nl = $_POST['nama_layanan'];
$harga = $_POST['harga'];
$jenis_layanan = $_POST['jenis_layanan'];
$estimasi = $_POST['estimasi'];

// Ngecek nama_layanan, apakah sudah ada atau belum
$cek = mysqli_query($koneksi, "SELECT nama_layanan FROM tbl_layanan WHERE nama_layanan = '$nl'");
if ($cek < 0) {
	# jika sudah ada, maka akan gagal
	header('location: ../?pesan=gagalInputLay');
}else{
	mysqli_query($koneksi, "INSERT INTO tbl_layanan VALUES('','$nl','$harga','$jenis_layanan','$estimasi')");
	header('location: ../?pesan=berhasilInputLay');
}
?>

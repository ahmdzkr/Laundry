<?php 
// Mengambil koneksi
include '../../koneksi.php';

// tampungan
$id = $_POST['id_user'];
$nama_bahan = $_POST['nama_bahan'];
$stok =  $_POST['stok'];

// jika jumlah sisa yang diinput adalah 0 maka keterangannya adalah 'Habis'
if ($stok == 0) {
	mysqli_query($koneksi,"INSERT INTO tbl_data_bahan VALUES('','$nama_bahan','$stok',2)");
} elseif ($stok > 0) {
		// Jika jumlah sisa yang diinput lebih dari 0 maka keterangannya adalah 'tersisa'
	mysqli_query($koneksi,"INSERT INTO tbl_data_bahan VALUES('','$nama_bahan','$stok',1)");
}

// Mengalihkan ke halaman utama
header('location: ../?pesan=berhasilTambahB');
?>
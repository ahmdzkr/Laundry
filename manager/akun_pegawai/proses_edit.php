<?php
// Mengambil koneksi
include '../../koneksi.php';

// tampungan
$id = $_POST['id_user'];
$username = $_POST['username'];
$password = $_POST['password'];
$level = $_POST['level'];

	// Update akun dengan id_user yang dipilih
	mysqli_query($koneksi,"UPDATE tbl_user SET level='$level', password='$password' WHERE id_user='$id'");
	// Mengalihkan ke halaman utama dan membuat pesan di URL
	header('location:../?pesan=berhasilUbahAkun');

?>
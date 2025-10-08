<?php
// Menghubungkan file proses dengan koneksi
include '../../koneksi.php';

// Tampungan
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_tlp = $_POST['no_tlp'];
$username = $_POST['username'];
$password = $_POST['password'];
$level = $_POST['level'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$noTlp = $_POST['no_tlp'];

// Kondisi jika username sudah/pernah terdaftar
$check = mysqli_query($koneksi,"SELECT username FROM tbl_user WHERE username='$username'");
if (mysqli_num_rows($check) > 0) {
	// Jika sudah ada, maka dikembalikan ke halaman daftar.php dengan alert di URL
	header('location:daftar.php?alert=gagal');
}else{
	// Menginput data ke database tbl_user
	mysqli_query($koneksi,"INSERT INTO tbl_user values(NULL,'$nama','$alamat','$no_tlp','$username','$password','$level','default.png')");
	// Mengalihkan halaman ke halaman utama
	header('location:../?pesan=berhasilBuatAkun');
}

?>
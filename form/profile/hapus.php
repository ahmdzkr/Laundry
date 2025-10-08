<?php
// mulai session
session_start();

// Menangkap $_SESSION['']
$level = $_SESSION['level'];

// Include koneksi
include '../../koneksi.php';

// Nangkep dari link dan ditampung di variabel
$id = $_GET['id_user'];
$foto = $_GET['foto'];

// Jika $foto bukan 'default.png' atau foto bawaan dari sistem
if ($foto != 'default.png') {
	// Mengecek data di column 'foto' berdasakan id_user
	$data = mysqli_query($koneksi,"SELECT foto FROM tbl_user WHERE id_user='$id'");
	$d = mysqli_fetch_assoc($data)['foto'];
	// Menghapus foto
	unlink('gambar/'.$d);

	// Update foto menjadi bawaan 'default.png'
	mysqli_query($koneksi,"UPDATE tbl_user SET foto='default.png' WHERE id_user='$id'");

	// Mengalihkan ke halaman level masing-masing + pesan Pop Up Sweetalert
	header('location: ../../'.$level.'/?pesan=berhasilUpProfile');
}else{
	// Mengalihkan ke halaman level masing-masing + pesan Pop Up Sweetalert
	header('location: ../../'.$level.'/?pesan=gagalHapusFotoDefault');
}
?>
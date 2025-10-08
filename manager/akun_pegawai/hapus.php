<?php
// Memulai session
session_start();

// mengambil Koneksi
include '../../koneksi.php';

// Tampungan
$id_pegawai = $_GET['id_user'];

// Menghapus riwayat pesanan yang kondisinya statusnya transaksi dan tgl pengambilannya kurang dari hari ini
mysqli_query($koneksi,"DELETE FROM tbl_user WHERE id_user='$id_pegawai'");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../?pesan=berhasilhPeg');


?>
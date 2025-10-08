<?php
session_start();

// Koneksi
include '../../../koneksi.php';

// Tampungan
$id_kasir = $_SESSION['id_user'];

// Menghapus riwayat pesanan yang kondisinya statusnya transaksi dan tgl pengambilannya kurang dari hari ini
mysqli_query($koneksi,"DELETE FROM tbl_pesan WHERE id_kasir IN($id_kasir,0) AND status IN(4,5) AND tgl_pengambilan < NOW()");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../../?pesan=berhasilHapusPesanan');


?>
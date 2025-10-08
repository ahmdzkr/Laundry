<?php
// Koneksi
include '../../koneksi.php';

// Menghapus/membersihkan semua data yang ada di tbl_laporan_bahan
mysqli_query($koneksi,"TRUNCATE tbl_laporan_bahan");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../?pesan=berhasilbersihLB');


?>
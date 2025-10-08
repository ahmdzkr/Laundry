<?php
// Mengambil Koneksi
include '../../koneksi.php';

// Menghapus/membersihkan semua data yang ada di tbl_investasi
mysqli_query($koneksi,"TRUNCATE tbl_investasi");

// Mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../?pesan=berhasilbersihInv');


?>
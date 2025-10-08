<?php
// Mengambil koneksi
include '../../koneksi.php';

// Tampungan
$il = $_POST['id_layanan'];
$nl = $_POST['nama_layanan'];
$harga = $_POST['harga'];
$estimasi = $_POST['estimasi'];
$jenis_layanan = $_POST['jenis_layanan'];

// Update data tertentu di tbl_layanan
mysqli_query($koneksi,"UPDATE tbl_layanan SET nama_layanan='$nl', harga='$harga', estimasi='$estimasi' , jenis_layanan='$jenis_layanan' WHERE id_layanan='$il'");

// mengalihkan ke halaman utama dan membuat pesan di URL
header('location: ../?pesan=berhasilEditLay');

?>
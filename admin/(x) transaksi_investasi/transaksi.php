<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Transaksi Investasi</title>
</head>
<body>
	<form action="proses_transaksi.php" method="POST">
		<table border="1px">
			<thead>
				<tr>
					<th>TRANSAKSI INVESTASI</th>
				</tr>
			</thead>
			<tbody>
				<?php
					include '../../koneksi.php';
					$ilb = $_GET['id_laporan_bahan'];
					$data = mysqli_query($koneksi,"SELECT * FROM tbl_laporan_bahan WHERE id_laporan_bahan = '$ilb'");
					while($d=mysqli_fetch_array($data)){
				?>
				<tr>
					<input type="hidden" name="id_laporan_bahan" value="<?php echo $d['id_laporan_bahan'];?>" >
					<td>Nama Bahan : <input type="text" name="nama_bahan" value="<?php echo $d['nama_bahan']; ?>" readonly></td>
				</tr>
				<tr>
					<td>Jumlah Tersisa : <input type="number" name="jumlah_sisa" value="<?php echo $d['jumlah_sisa']; ?>" readonly></td>
				</tr>
				<tr>
					<td>Keterangan : <input type="text" name="keterangan" value="<?php echo $d['keterangan']; ?>" readonly></td>
				</tr>
				<tr>
					<td>Jumlah Butuh : <input type="number" name="jumlah_butuh" value="<?php echo $d['jumlah_butuh']; ?>" readonly></td>
				</tr>
				<tr>
					<td>Biaya yang dibutuhkan (satuan) : <input type="number" name="biaya"></td>
				</tr>
			<?php } ?>
			</tbody>
			<tfoot>
				<tr>
					<td><input type="submit" value="Transaksi"></td>
				</tr>
			</tfoot>
		</table>
	</form>
</body>
</html>
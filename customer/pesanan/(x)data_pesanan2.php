<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<center>
		<h2>JIT Laundry</h2>
		<?php
		include '../../koneksi.php'; // koneksi.php
	    $id_pesan=$_GET['id_pesan'];
	    $id_customer=$_GET['id_customer'];
		$data = mysqli_query($koneksi,"SELECT * FROM tbl_pesan INNER JOIN tbl_user ON tbl_pesan.id_customer=tbl_user.id_user WHERE tbl_pesan.id_customer='$id_customer' AND tbl_pesan.id_pesan='$id_pesan'");
		while ($d = mysqli_fetch_array($data)) {
		?>
		<p>username : <?= $d['username']?></p>
		<p>id : <?= $d['id_user']?></p>
	<?php } ?>
	</center>
	<table border=1 align="center">
		<thead>
			<tr>
				<th colspan="3">DATA PESANAN</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$data = mysqli_query($koneksi,"SELECT * FROM tbl_pesan INNER JOIN tbl_layanan ON tbl_pesan.id_layanan = tbl_layanan.id_layanan WHERE id_pesan='$id_pesan'");
			while ($d = mysqli_fetch_array($data)) {
			?>
			<tr>
				<td>ID Pesan</td>
				<td>:</td>
				<td><?= $d['id_pesan']?></td>
			</tr>
			<tr>
				<td>ID Customer</td>
				<td>:</td>
				<td><?= $d['id_customer']?></td>
			</tr>
			<tr>
				<td>Jenis Layanan</td>
				<td>:</td>
				<td><?= $d['nama_layanan']?></td>
			</tr>
			<tr>
				<td>Metode Pengambilan</td>
				<td>:</td>
				<td><?= $d['metode_pengambilan']?></td>
			</tr>
			<tr>
				<td>Tanggal Pesan</td>
				<td>:</td>
				<td><?= $d['tgl_pesan']?></td>
			</tr>
			<tr>
				<td>Tanggal pengambilan</td>
				<td>:</td>
				<td><?= $d['tgl_pengambilan']?></td>
			</tr>
			<tr>
				<td>Total Biaya</td>
				<td>:</td>
				<td><?= $d['total_biaya']?></td>
			</tr>
			<tr>
				<td>Status</td>
				<td>:</td>
				<td><?= $d['status']?></td>
			</tr>
		<?php } ?>
		</tbody>
		<tfoot>
			<tr>
				<td><a href="download.php?id_pesan=<?php echo $id_pesan ?>&id_customer=<?php echo $id_customer ?>">Coba Download</a></td>
			</tr>
		</tfoot>
	</table>
</body>
</html>
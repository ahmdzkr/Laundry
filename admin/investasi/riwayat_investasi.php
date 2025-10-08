<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Riwayat Investasi</title>
</head>
<body>
	<script>
		// Clear Investasi
		function bersihInv() {
			var result = confirm("Apakah Anda yakin ingin menghapus semua riwayat investasi?");
			if (result) {
                // Redirect ke halaman untuk memproses pembatalan pesanan
                window.location.href = "investasi/clear.php";
            }
        }

        // Clear investasi
        <?php
        if (isset($_GET['pesan'])) {
        	if ($_GET['pesan'] == 'berhasilbersihInv') {
        		?>
        		Swal.fire({
        			icon: 'success',
        			title: 'Berhasil membersihkan!',
        			allowOutsideClick: false,
        			allowEscapeKey: false,
        			confirmButtonText: 'Ok'
        		}).then((result) => {
        			if (result.isConfirmed) {
        				window.location = "../admin/"
        			}
        		})
        		<?php
        	}
        }
        ?>

		// Edit Investasi
		<?php
		if (isset($_GET['pesan'])) {
			if ($_GET['pesan'] == 'berhasilEditInv') {
				?>
				Swal.fire({
					icon: 'success',
					title: 'Berhasil mengedit Investasi!',
					allowOutsideClick: false,
					allowEscapeKey: false,
					confirmButtonText: 'Ok'
				}).then((result) => {
					if (result.isConfirmed) {
						window.location = "../admin/"
					}
				})
				<?php
			}
		}
		?>

		// Buat Investasi
		<?php
		if (isset($_GET['pesan'])) {
			if ($_GET['pesan'] == 'berhasilBuatInv') {
				?>
				Swal.fire({
					icon: 'success',
					title: 'Berhasil membuat Investasi!',
					allowOutsideClick: false,
					allowEscapeKey: false,
					confirmButtonText: 'Ok'
				}).then((result) => {
					if (result.isConfirmed) {
						window.location = "../admin/"
					}
				})
				<?php
			}
		}
		?>
	</script>

	<!-- Button trigger modal -->
	<button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#investasi">
		Daftar <br> Investasi
	</button>

	<!-- Modal -->
	<div class="modal fade" id="investasi" tabindex="-1" aria-labelledby="investasiLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
			<div class="modal-content bordered border-primary border-3">
				<div class="modal-header bordered border-dark border-bot-2">
					<h1 class="modal-title fs-5" id="investasiLabel">Daftar Investasi</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<table class="table table-bordered border-dark text-center" border="01">
						<thead class="table table-bordered border-dark table-primary">
							<tr>
								<th>No</th>
								<th>Tanggal <br> Investasi</th>
								<th>Jenis Investasi</th>
								<th>Deskripsi</th>
								<th>Jumlah</th>
								<th>Total Biaya</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<?php
						include '../koneksi.php';
						$no = 1;
						$data = mysqli_query($koneksi,"SELECT * FROM tbl_investasi");
						while ($d = mysqli_fetch_array($data)) {
							?>
							<tbody class="table table-bordered border-dark table-warning">
								<tr>
									<td><?php echo $no++; ?></td>
									<td><?php echo $d['tgl_investasi']; ?></td>
									<td><?php echo $d['jenis_investasi']; ?></td>
									<td><textarea cols="10" rows="1" class="bg-white" readonly><?php echo $d['deskripsi']; ?></textarea></td>
									<td><?php echo $d['jumlah']; ?></td>
									<td>Rp. <?php echo number_format($d['total_biaya'],'0','','.');?></td>
									<td><form action="investasi/edit.php" method="POST">
										<input type="hidden" name="id_investasi" value="<?php echo $d['id_investasi'] ?>">
										<input type="submit" value="Edit" class="btn btn-success">
									</form>
								</td>
							</tr>
						</tbody>
						<?php
					}
					?>
				</table>

			</div>
			<div class="modal-footer bordered border-dark border-top-2">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
				<button class="btn btn-danger" onclick="bersihInv()">Bersihkan</button>
				<a href="investasi/investasi.php" class="btn btn-primary" type="button">Buat Investasi</a>
			</div>
		</div>
	</div>
</div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- Icon Title -->
	<link rel="icon" href="../../style/logo/logo.png" type="image/x-icon">
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="../../style/FR FRONTEND/BOOSTRAP/assets/icon/font/bootstrap-icons.css">
	<link rel="stylesheet" href="../../style/FR FRONTEND/BOOSTRAP/assets/icon/font/bootstrap-icons.min.css">
	<!-- Style Bootstrap -->
	<link rel="stylesheet" href="../../style/FR FRONTEND/BOOSTRAP/assets/css/bootstrap.min.css">
	<!-- Style CSS -->
	<link rel="stylesheet" href="../../style/style.css">
	<!-- SweetAlert2 -->
	<link rel="stylesheet" href="../../style/FR FRONTEND/SWEETALERT2/assets/css/sweetalert2.min.css">
	<link rel="stylesheet" href="../../style/FR FRONTEND/SWEETALERT2/assets/css/animate.min.css">
	<script src="../../style/FR FRONTEND/SWEETALERT2/assets/js/sweetalert2.min.js"></script>
	<title>Investasi</title>
</head>
<body>
	<?php
	include '../../koneksi.php';
	$ii = $_POST['id_investasi'];
	$data = mysqli_query($koneksi,"SELECT * FROM tbl_investasi WHERE id_investasi='$ii'");
	while($d = mysqli_fetch_array($data)){
		?>
		<div class="container">
			<form action="proses_edit.php" method="POST">
				<input type="hidden" name="id_investasi" value="<?php echo $d['id_investasi'] ?>">
				<div class="card position-absolute top-50 start-50 translate-middle bordered border-dark" style="width: 22rem">
					<h3 class="card-header bg-primary text-white text-center bordered border-dark">
						Edit Investasi
					</h3>
					<div class="card-body">
						<div class="mb-3">
							<label class="form-label">Jenis Investasi</label>
							<select name="jenis_investasi" class="form-control" style="border: 1px solid #FF7D2D">
								<?php
								include '../../koneksi.php';
								$data = mysqli_query($koneksi,"SHOW COLUMNS FROM tbl_investasi WHERE FIELD='jenis_investasi'");
								$row = mysqli_fetch_assoc($data);
								$enum_values = explode("','", substr($row['Type'], 6, -2));
								foreach ($enum_values as $value) {
									?>
									<option value="<?php echo $value ?>"><?php echo $value ?></option>
								<?php } ?>
							</select>
						</div>
						<div class="mb-3">
							<label class="form-label">Deskripsi</label>
							<textarea name="deskripsi" class="form-control" style="border: 1px solid #FF7D2D" cols="20" rows="2"><?php echo $d['deskripsi'] ?></textarea>
						</div>
						<div class="mb-3">
							<label class="form-label">Jumlah</label>
							<input type="number" name="jumlah" class="form-control" style="border: 1px solid #FF7D2D" value="<?php echo $d['jumlah'] ?>">
						</div>
						<div class="mb-3">
							<label class="form-label">Biaya Satuan</label>
							<input type="number" name="biaya" class="form-control" style="border: 1px solid #FF7D2D" value="<?php echo $d['biaya'] ?>">
						</div>
						<div class="text-center">
							<!-- Untuk memisahkan div atas dengan bawah -->
							<input type="submit" value="Buat" class="btn btn-primary">
						</div>
					</div>
					<div class="card-footer text-center bordered border-dark">
						<a href="../" style="color: #FF7D2D">Kembali</a>
					</div>
				</div>
			<?php } ?>
		</form>
	</div>
</body>
<script src="../../style/FR FRONTEND/BOOSTRAP/assets/js/bootstrap.bundle.js"></script>
</html>
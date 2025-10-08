<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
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
    <title>Review</title>
</head>
<body>
    <!-- Bikin pop up pesan pake sweetalert2 dari review/proses.php -->
    <!-- Header -->
    <?php include '../../header.html' ?>
    <main>
        <section>
            <div class="container">
                <div class="d-flex justify-content-center">
                    <form action="proses.php" method="POST">
                        <div class="card bordered border-dark" style="width: 22rem">
                          <h3 class="card-header bg-primary text-white text-center bordered border-dark">Beri Ulasan</h3>
                          <div class="card-body">
                            <?php
                            include '../../koneksi.php';
                            $id_pesan = $_GET['id_pesan'];
                            $data = mysqli_query($koneksi,"SELECT * FROM tbl_transaksi WHERE id_pesan='$id_pesan'");
                            while($d = mysqli_fetch_array($data)){
                                ?>
                                <input type="hidden" name="id_pesan" value="<?= $d['id_pesan'];?>">
                                <input type="hidden" name="id_customer" value="<?= $d['id_customer'];?>">
                                <div class="mb-3">
                                    <label class="form-label">Ulasan</label>
                                    <textarea name="ulasan" cols="10" rows="3" class="form-control" style="border: 1px solid #FF7D2D" placeholder="Masukkan Ulasan Anda Disini"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Penilaian 1 - 5</label>
                                    <!-- <input type="range" name="rating" class="form-range" min="1" max="5"> -->
                                    <input name="rating" class="form-range" id="pi_input" type="range" min="0" max="5" step="0.1" value="0" />
                                    <p>Penilaian dari Anda : <output id="value"></output></p>
                                    <script>
                                        const value = document.querySelector("#value");
                                        const input = document.querySelector("#pi_input");
                                        value.textContent = input.value;
                                        input.addEventListener("input", (event) => {
                                        value.textContent = event.target.value;
                                        });
                                    </script>
                                </div>
                                <div class="text-center">
                                    <input type="submit" value="Kirim" class="btn btn-primary">
                                </div>
                            </div>
                        <?php } ?>
                        <div class="card-footer text-center bordered border-dark">
                          <a href="../" style="color: #FF7D2D">Kembali</a>
                      </div>
                  </div>
              </form>
                </div>
                
      </div>
  </section>
</main>

</body>
<script src="../../style/FR FRONTEND/BOOSTRAP/assets/js/bootstrap.bundle.js"></script>
</html>
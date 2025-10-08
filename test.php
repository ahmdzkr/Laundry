<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<!-- Style Bootstrap --> 
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <!-- Icon Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="style/FR FRONTEND/SWEETALERT2/assets/css/animate.min.css">
  <link rel="stylesheet" href="style/FR FRONTEND/SWEETALERT2/assets/css/sweetalert2.min.css">
  <script src="style\FR FRONTEND\SWEETALERT2\assets\js\sweetalert2.min.js"></script>
  <title>Document</title>
</head>
<body>
	<!-- Mengambil code dari script jquery -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  Hari : 
  <input type="text" id="hari" name="hari" value="1"><br>

  Harga : 
  <input type="text" id="harga" value="<?php echo $d['harga_mobil']?>">
  <br>
  <!-- <p id="total"></p> -->
  Total :
  <input type="number" id="total">

  <script>
    const hari = document.getElementById("hari");
    const harga = document.getElementById("harga");
    const total = document.getElementById("total");

    qty.addEventListener("keyup", () => {
    // Mengambil nilai dari inputan
    const hari_value = hari.value;
    const harga_value = harga.value;

    // Menghitung total biaya
    const total_biaya = hari_value * harga_value;

    // Menampilkan total biaya
    total.value = total_biaya;
  });

  </script>
</body>
</html>
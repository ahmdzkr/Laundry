<?php
session_start();
?>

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
    <title>Order Laundry</title>
</head>
<body>
    <form action="proses_pesanan.php" method="POST">
        <table border="1px">
            <thead>
                <tr>
                    <th colspan="5">Order Laundry</th>
                </tr>
            </thead>
            <tbody>
                <input type="hidden" name="id_customer" value="<?php echo $_SESSION['id_user']; ?>">
                <tr>
                    <td colspan="5">Pilih no layanan yang ingin Anda pesan</td>
                </tr>
                <tr>
                    <!-- Pemilihan layanan dengan menggunakan select option -->
                    <td>
                        <select name="id_layanan">
                        <?php 
                            include '../../koneksi.php';
                            $no = 1;
                            $data = mysqli_query($koneksi,"SELECT * FROM tbl_layanan");
                            while($d = mysqli_fetch_array($data)){
                        ?>
                            <option value="<?php echo $d['id_layanan']; ?>"><?php echo $no++.'. '.$d['nama_layanan']." | Rp. ".$d['harga']; ?></option>
                        <?php } ?>
                        </select>
                    </td>
                    <!-- Pemilihan layanan dengan menggunakan number -->
                    <!-- <td><input type="number" name="id_layanan" value="1" min="1"></td> -->
                </tr>
                <!-- Input Jumlah -->
                <tr>
                    <td colspan="5">Jumlah <input type="number" name="jumlah" value="1" min="1" max="10"></td>
                </tr>
                <tr>
                    <td colspan="5">Tanggal Pengambilan</td>
                </tr>
                <tr>
                    <td><input type="date" name="tgl_pengambilan"></td>
                </tr>
                <tr>
                    <td>Metode Pengambilan</td>
                </tr>
                <tr>
                    <td><select name="metode_pengambilan">
                        <option value="1">Sendiri</option>
                    </select></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td><input type="submit" value="Kirim"></td>
                </tr>
            </tfoot>
        </table>
    </form>
</body>
<script src="../../style/FR FRONTEND/BOOSTRAP/assets/js/bootstrap.bundle.js"></script>
</html>
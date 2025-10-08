<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
</head>
<body>
    <form action="proses_transaksi.php" method="POST">
        <table border="1px">
            <thead>
                <tr>
                    <th>TRANSAKSI</th>
                </tr>
            </thead>
            <tbody>
            <?php
                include '../../koneksi.php';
                $ip = $_POST['id_pesan'];
                $data = mysqli_query($koneksi,"SELECT * FROM tbl_pesan WHERE id_pesan='$ip'");
                while($d = mysqli_fetch_array($data)){
                ?>
                    <input type="hidden" name="id_pesan" value="<?php echo $d['id_pesan'];?>">
                    <input type="hidden" name="id_kasir" value="<?php echo $d['id_kasir'];?>">
                    <input type="hidden" name="id_customer" value="<?php echo $d['id_customer'];?>">
                <tr><td>Tanggal Pesan : <?php echo $d['tgl_pesan']; ?></td></tr>
                <tr><td>Total Biaya : Rp. <?php echo $d['total_biaya'];?><input type="hidden" name="total_biaya" value="<?php echo $d['total_biaya'];?>"></td></tr>
                <tr><td>Metode Pembayaran <select name="metode_pembayaran">
                    <option value="Cash">Cash</option>
                </select></td></tr>
                <tr>
                </tr>
                <tr><td>Metode Pengambilan</td></tr>
                <tr>
                <td><input type="text" value="<?php echo $d['metode_pengambilan'] ?>" readonly></td></tr>
                <tr>
                    <td>Rating/Review (Opsional)</td>
                </tr>
                <tr>
                    <td><textarea name="catatan" maxlength=100></textarea></td>
                </tr>
            </tbody>
            <?php } ?>
            <tfoot>
                <tr>
                    <td><input type="submit" value="Bayar"></td>
                </tr>
            </tfoot>
        </table>
    </form>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi Investasi</title>
</head>
<body>
    <div style="padding-top: 10px;">
    <table border="1px">
        <thead>
            <tr><th colspan="10">Riwayat Transaksi Investasi</th></tr>
            <tr>
                <th>ID Transaksi</th>
                <th>ID Admin</th>
                <th>Tanggal<br>Transaksi</th>
                <th>Total Biaya</th>
                <th>Status<br>Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include '../koneksi.php';
            $data = mysqli_query($koneksi,"SELECT * FROM tbl_transaksi_investasi");
            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $d['id_transaksi_investasi']; ?></td>
                <td><?php echo $d['id_admin'] ?></td>
                <td><?php echo $d['tgl_transaksi']; ?></td>
                <td>Rp. <?php echo number_format($d['total_biaya'],'0','','.'); ?></td>
                <td><?php echo $d['status']; ?>
                </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
</body>
</html>
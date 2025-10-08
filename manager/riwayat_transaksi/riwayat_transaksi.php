<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Transaksi Kasir</title>
</head>
<body>
  

 <!-- Button trigger modal -->
 <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#riwayatTransaksi">
  Lihat Daftar <br> Transaksi (Kasir)
</button>

<!-- Modal -->
<div class="modal fade" id="riwayatTransaksi" tabindex="-1" aria-labelledby="riwayatTransaksiLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content bordered border-primary border-3">
      <div class="modal-header bordered border-dark border-bot-2">
        <h1 class="modal-title fs-5" id="riwayatTransaksiLabel">Daftar Transaksi (Kasir)</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <table border="1px" class="table table-bordered border-dark">
        <thead class="table table-bordered table-primary border-dark">
          <tr>
            <th>ID Transaksi</th>
            <th>ID Kasir</th>
            <th>Tanggal Transaksi</th>
            <th>Metode<br>Pembayaran</th>
            <th>Total Biaya</th>
            <th>Status<br>Transaksi</th>
          </tr>
        </thead>
        <tbody class="table table-bordered border-dark table-warning">
          <?php
          include '../koneksi.php';
          $data = mysqli_query($koneksi,"SELECT * FROM tbl_transaksi");
          while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
              <td><?php echo $d['id_transaksi']; ?></td>
              <td><?php echo $d['id_kasir'] ?></td>
              <td><?php echo $d['tgl_transaksi']; ?></td>
              <td><?php echo $d['metode_pembayaran']; ?></td>
              <td>Rp. <?php echo number_format($d['total_biaya'],'0','','.'); ?></td>
              <td><?php echo $d['status']; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <div class="modal-footer bordered border-dark border-top-2">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
    </div>
  </div>
</div>
</div>
</body>
</html>
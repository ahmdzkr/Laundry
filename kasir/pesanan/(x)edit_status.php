<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit status pesan</title>
  </head>
  <body>
  <a href="riwayat_pesanan.php">&LeftArrow;</a>
  <!-- Mengambil id_pesan dari link -->
    <?php
      include '../../koneksi.php';
      $ip = $_GET['id_pesan'];
      $data = mysqli_query($koneksi,"SELECT * FROM tbl_pesan WHERE id_pesan='$ip'");
      while($d = mysqli_fetch_array($data)){
    ?>
    <form action="proses_edit.php" method="POST">
      <table border="1px">
          <tbody>
            <tr>
              <td>Ubah Status (Diterima/Dibatalkan)
              <input type="hidden" name="id_pesan" value="<?php echo $d['id_pesan'];?>">
              </td>
            </tr>
            <tr>
            <td><select name="status">
              <option value="2">Terima</option>
              <option value="3">Selesai</option>
              <option value="4">Batal</option>
            </select></td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td><input type="submit" value="Simpan" /></td>
          </tr>
          <?php
          }
          ?>
        </tfoot>
      </table>
    </form>
  </body>
</html>

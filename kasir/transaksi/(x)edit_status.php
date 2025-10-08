<?php
session_start();

  // cek apakah yang mengakses halaman ini sudah login
  if($_SESSION['level']==""){
    header("location:../index.php?pesan=gagal");
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Status Transaksi</title>
</head>
<body>
    <?php
    include '../../koneksi.php';
    $it = $_GET['id_transaksi'];
    $data = mysqli_query($koneksi,"SELECT * FROM tbl_transaksi WHERE id_transaksi='$it'");
    while ($d = mysqli_fetch_array($data)) {
    ?>
    <form action="proses_edit.php" method="POST">
      <table border="1px">
          <tbody>
            <tr>
              <td>Ubah Status (Diterima/Dibatalkan)
              <input type="hidden" name="id_transaksi" value="<?php echo $d['id_transaksi'];?>">\
              </td>
            </tr>
            <tr>
            <td><select name="status">
              <option value="2">Selesai</option>
              <option value="3">Batal</option>
            </select></td>
            <!-- <td><input type="radio" name="status" value="Proses">Terima <input type="radio" name="status" value="Batal">Batal</td> -->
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
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width= , initial-scale=1.0">
  <title>Document</title>
  <!-- SweetAlert2 -->
    <link rel="stylesheet" href="../../style/FR FRONTEND/SWEETALERT2/assets/css/sweetalert2.min.css">
    <link rel="stylesheet" href="../../style/FR FRONTEND/SWEETALERT2/assets/css/animate.min.css">
    <script src="../../style/FR FRONTEND/SWEETALERT2/assets/js/sweetalert2.min.js"></script>

</head>
<body>
  
<script>
              /*function pop() {
                    var result = confirm("Apakah Anda yakin ingin membatalkan pesanan?");
                    if (result) {
                        // Redirect ke halaman untuk memproses pembatalan pesanan
                        alert('Pesanan anda berhasil di batalkan');
                        // window.location.href = "pesanan/update_status.php?id_pesan=<?php echo $d['id_pesan'];?>";
                    }
                    return result;
                  }*/
                  <?php 
                    if(isset($_GET['pesan'])){
                      if($_GET['pesan']=="batal"){
                  ?>
                          Swal.fire({
                            title: 'Apakah anda yakin ingin membatalkan pesanan?',
                            text: "Anda tidak akan bisa mengembalikannya lagi kecuali anda memesan ulang!",
                            icon: 'warning',
                            showDenyButton: true,
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Yes, delete it!',
                            denyButtonText: `Don't save`
                          }).then((result) => {
                            if (result.isConfirmed) {
                              Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
                                'success'
                              )
                            }else if (result.isDenied) {
                              window.location = "../customer/";
                            }
                          })
                  <?php } } ?>
            </script>
</body>
</html>
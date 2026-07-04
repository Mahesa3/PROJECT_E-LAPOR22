<?php
session_start();
if($_SESSION['adm']==null)
{
  header("location:Admin_Login.php");
  exit();
}
?>
<head>
    <title>Halaman Menejemen Laporan</title>
    <link rel="Stylesheet" href="../resources/css/Admin.css" />
    <script src="../resources/js/JqueryAutoRefresh.js"></script>
    <script src="../resources/js/SweetAlert.js"></script>
</head>
<body>
    <div class="HEADER">
        <img src="../resources/assets/Polda Jateng.png">
        <h1>Halaman Pengelolaan Laporan dan Pengguna</h1>
        <hr>
    </div>
    <div class="CONTAINER">
        <form method="GET">
          <table class="Dashboard">
            <tr>
              <td><button type="submit" name="btnLaporan">Laporan</button></td>
              <td><button type="submit" name="btnTerdaftar">Daftar Pengguna</button></td>
            </tr>
          </table>
        </form>
        <fieldset class="Pages">
        <div id="Menu" class="Menu">
        <?php
            require_once '../controllers/Admin_Controller.php';
        ?>
        </div>
        </fieldset>
    </div>
    <div class="FOOTER">
      <br>
        <a href="../views/Admin_Login.php">Logout</a>
        <a href="https://wa.me/+6289619621439">Permintaan bantuan aplikasi</a>
      <br>
    </div>
</body>
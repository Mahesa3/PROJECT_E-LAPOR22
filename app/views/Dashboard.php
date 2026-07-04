<?php 
session_start();
if($_SESSION['id_profile']==null){
    $url="Login.php";
    header("location:".$url);
    exit();
}
require_once '../models/Connection.php';
require_once '../models/Pengguna.php';
$id = $_SESSION['id_profile'];
$test = new MyConnection();
$conn = $test->Connection();
$sql = "select * from pengguna where id_user=$id";
$vw = new Pengguna();
$profile=$vw->show($conn,$sql);
?>
<head>
<title>Dashboard Page</title>
<link rel="Stylesheet" href="../resources/css/Dashboard.css">
</head>
<body>
  <div class="DASHBOARD">
     <div class="Header">
        <br>
        <table>
            <tr>
            <th colspan="2">
                <h3>Detail Pengguna</h3>
            </th>
            </tr>
            <tr>
              <td>No Id</td>
              <td>:</td>
            <tr>
              <td class="user" colspan="2"><?php echo $profile['id_user'];?></td>
            </tr>
            </tr>
            <tr>
            <td>No Telp/Whatsapp </td>
            <td>:</td>
            </tr>
            <tr>
              <td class="user" colspan="2"><?php echo $profile['nomor'];?></td>
            </tr>
            <tr>
            <td>Alamat Lengkap </td>
            <td>:</td>
            </tr>
            <tr>
            <td class="user" colspan="2"><?php echo $profile['alamat'];?></td>
            </tr>
        </table>
     </div>
     <div class="Content">
        <br>
        <img class="Ico" src="../resources/assets/Pengguna2.png">
        <h1>Selamat Datang</h1><h2>
        <?php
          echo $_SESSION['username'];
        ?></h2>
        <hr>
      <h2><u>Layanan</u></h2>
      <form method="POST" action="../controllers/Dashboard_Controller.php">
        <button type="submit" name="btnBuat">Buat Laporan</button><br><p id="Coord" name="txtCoord"></p><br>
        <button type="submit" name="btnAlur">Alur Penggunaan Layanan</button>
      </form>
      <fieldset class="INFO">
        <p>PENTING</p>
        <li>
            Aplikasi digunakan untuk permintaan bantuan darurat saja
        </li>
        <li>
            Aktifkan GPS anda sebelum melaporkan laporan.
        </li>
        <li>
            Aplikasi ini akan mengambil data lokasi anda
        </li>
        <li>Sebelum membuat laporan pastikan nomor telpon atau aplikasi whatsapp anda aktif</li>
        <li>
            Siapkan foto(jika menyertakan laporan berfoto)sebelum membuat laporan
        </li>
        <li>
            Jika laporan menyertakan file gambar,tunggulah beberapa saat setelah menekan tombol LAPORKAN sampai muncul notifikasi.
        </li>
      </fieldset>
     </div><br>
     <div class="Footer">
        <br>
          <a href="../../public/index.php">Logout</a>
          <a href="https://wa.me/+6289619621439">Permintaan bantuan aplikasi</a>
        <br>
        <br>
     </div>
  </div>
</body>
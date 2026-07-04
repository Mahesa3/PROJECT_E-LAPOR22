<?php
 if($_GET['id']==null){
    header("location:../Login.php");
    exit();
 }
?>
<head>
    <link rel="Stylesheet" href="../../resources/css/Lapor.css"/>
    <title>Halaman Pembuatan Laporan Baru</title>
    <script src="../../resources/js/SweetAlert.js"></script>
    <script src="../../resources/js/Googlemaps.js"></script>
</head>
<body>
  <div class="LAPOR">
    <fieldset>
      <div class="HEADER">
        <table>
            <tr>
                <td colspan="3">
                  <img src="../../resources/assets/Pengguna2.png">
                </td>
            </tr>
            <tr>
              <td>ID Pengguna</td>
              <td> : </td>
              <td>
              <?php echo$_GET['id']?>
              </td>
            </tr>
        </table>
        <hr>
      </div>
      <div class="CONTENT">
        <form method="POST" enctype="multipart/form-data">
            <label>Wilayah TKP</label>
            <select name="txtTKP" aria-placeholder="pilih" required>
              <option value="">-Kecamatan-</option>
              <option value="Bojong">Bojong</option>
              <option value="Bumijawa">Bumijawa</option>
            </select>
            <label>Sertakan Gambar</label>
            <input type="file" name="Foto" /><br>
            <textarea placeholder="Keterangan Laporan" name="txtNote" required></textarea>
            <input type="checked" id="Location" name="coord" class="hidden" readonly/>
            <button type="submit" name="btnLapor">LAPORKAN</button>
        </form>
      </div>
      <?php
        session_start();
        echo '<script src="../../resources/js/Googlemaps.js"></script>';
        $_SESSION['id'] = $_GET['id'];
        require_once '../../controllers/Laporan_Controller.php';
      ?>
    </fieldset>
  </div>
</body>
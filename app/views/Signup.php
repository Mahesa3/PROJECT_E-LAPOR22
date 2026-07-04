<head>
    <title>Daftar Pengguna E-Lapor Cepat</title>
    <link rel="Stylesheet" href="../resources/css/Signup.css">
    <script src="../resources/js/SweetAlert.js"></script>
</head>
<body>
  <div class="CONTAINER">
    <fieldset>
        <form method="POST">
            <img src="../resources/assets/Daftar.png" /><br>
            <h1>Daftar Pengguna<br>E-Lapor Cepat Daerah Kabupaten Tegal<br>Jawa Tengah</h1><br>
            <input type="text" placeholder="Email / Username" name="txtUsername" required><br>
            <input type="number" placeholder="No.Telp / Whatsapp Aktif" name="txtNo" required><br>
            <select name="txtKecamatan" required>
              <option>--Pilih Kecamatan--</option>
              <option value="Bumijawa">Bumijawa</option>
              <option value="Bojong">Bojong</option>
            </select><br><br>
            <input type="text" placeholder="Desa" name="txtDesa" required><br>
            <textarea placeholder="Rt/Rw No.Rumah,Detail Rumah" name="txtRumah" required></textarea><br><br>
            <hr>
            <h2>Buat Password</h2>
            <input type="text" placeholder="Password Akun Baru" name="txtPassword" required><br><br>
            <button type="submit" name="btnDaftar">Daftar</button><br>
        </form><br>
        <a href="../../public/">Login</a>
    </fieldset>
  </div>
  <div class="Controller">
    <?php
      //file req
      if(isset($_POST['btnDaftar']))
      {
        require_once '../controllers/Signup_Controller.php';
      }
    ?>
  </div>
</body>
<head>
    <title>Login Pengguna</title>
    <link rel="Stylesheet" href="../resources/css/Login.css">
    <script src="../resources/js/SweetAlert.js"></script>
</head>
<body>
    <div class="LOGIN">
      <fieldset>  
        <form method="POST" action="../controllers/Auth_Log.php">
            <img class="Title" src="../resources/assets/Polda Jateng.png" /><br>
            <h1>Aplikasi E-Lapor Cepat<br>Wilayah Kabupaten Tegal<br>Jawa Tengah</h1><br>
            <img src="../resources/assets/Pengguna.png" class="icon" />
            <input type="text" placeholder="username" name="txtUsername" required><br><br>
            <img src="../resources/assets/Password.png" class="icon" />
            <input type="password" placeholder="password" name="txtPassword" required><br><br>
            <button type="submit" name="btnLogin">Masuk</button><br>
        </form>
        <a href="Signup.php">Daftar pengguna</a>
        <a href="Admin_Login.php">Masuk sebagai pengelola</a>
        <a href="https://wa.me/+6289619621439">Lupa password? hubungi pengembang sekarang</a>
      </fieldset>
    </div>
</body>
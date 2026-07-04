<head>
 <title>Login Admin</title>
 <link rel="Stylesheet" href="../resources/css/Login.css">
 <script src="../resources/js/SweetAlert.js"></script>
</head>
<body>
    <div class="LOGIN">
      <fieldset>
        <form method="POST" action="../controllers/Admin_Auth.php">
            <img class="Title" src="../resources/assets/Polda Jateng.png" />
            <h1>Admin Login</h1>
            <img src="../resources/assets/Pengguna.png" class="icon">
            <input type="text" placeholder="username" name="txtAdmin"><br><br>
            <img src="../resources/assets/Password.png" class="icon">
            <input type="password" placeholder="password" name="txtCode"><br><br>
            <button type="submit" name="btnAccess">Masuk</button>
        </form>
        <a href="http://wa.me/+6289619621439">Lupa Password? Hubungi Pihak pengembang sekarang</a>
      </fieldset>
    </div>
</body>
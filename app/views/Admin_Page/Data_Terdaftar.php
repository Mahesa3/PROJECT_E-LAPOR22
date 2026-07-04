<head>
    <link rel="Stylesheet" href="../resources/css/Admin_Menu.css">
    <script src="../resources/js/SweetAlert.js"></script>
</head>
<body>
    <h3>Daftar Pengguna Terdaftar</h3>
    <form method="POST">
    <table class="Searching">
        <tr>
            <td class="Input"><input name="txtCari" placeholder="Cari pengguna berdasarkan"></td>
            <td>
                <select name="Berdasarkan">
                    <option value="username">Nama Pengguna</option>
                    <option value="id_user">Nomor Identitas</option>
                </select>
            </td>
            <td class="Proccess"><button type="submit" name="btnCari" class="search">Cari</button></td>
        </tr>
        <tr>
            <td colspan="3"><button type="submit" name="btnAll">Tampilkan Semua Pengguna</button></td>
        </tr>
    </table><br>
    </form>
    <div class="Terdaftar">
    <?php 
        require '../controllers/Admin_Menu/Terdaftar_Controller.php';
    ?>
    </div>
</body>
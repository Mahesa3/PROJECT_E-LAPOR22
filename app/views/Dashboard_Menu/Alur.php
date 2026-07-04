<?php 
session_start();
if($_SESSION['id_profile']==null){
    $url="Login.php";
    header("location:".$url);
    exit();
}
?>
<head>
<title>Gambaran Alur Penggunaan</title>
<link rel="Stylesheet" href="../../resources/css/Alur.css">
</head>
<body>
  <div class="Alur">
    <img src="../../resources/assets/Alur.jpeg" />
    <p>
      <h2>Penjelasan detil alur pelaporan pengguna</h2>
      1).  Pengguna mengakses aplikasi Web,link: <a href="http://e-laporcepatkabtegal.xyz/public">http://e-laporcepatkabtegal.xyz/public</a><br>
      2).  Pengguna melakukan login akun, jika belum memiliki akun segera melakukan pendaftaran akun pengguna dan harus sesuai.<br>
      3).  Pengguna memilih menu laporan untuk melakukan pelaporan, Baca "info penting" di halaman dashboard pengguna untuk memahami ketentuan-ketentuan sebelum melakukan pelaporan.<br>
      4).  Pengguna mengisi data laporan dengan benar.<br>
      5).  Jika sudah mengisi klik tombol laporkan.<br>
      6).  Tunggu respon pihak kepolisian atas laporan yang telah pengguna kirim.<br>
      7).  Pastikan nomor telpon atau whatsapp aktif(sesuai nomor telpon yang didaftar pengguna) untuk menerima kabar dari pihak kepolisian dalam menyampaikan informasi tindakan yang selanjutnya akan dilakukan untuk menyelesaikan laporan.<br>
      <br>Catatan : Jika respon pihak kepolisian lama atau ada masalah lain pengguna bisa hubungi 089619621439
    </p>
  </div>
</body>
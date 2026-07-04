<?php
  //requ files
  require_once'../../models/Connection.php';
  require_once'../../models/Lapor.php';
  date_default_timezone_set("ASIA/JAKARTA");
  //global var
  class Laporan{
    function Send($Data){
          #get location
          $sql = "insert into laporan values(date('hh:mm'),$Data[0],'$Data[1]','$Data[2]','$Data[3]','$Data[4]','$Data[5]')";
          #to_Db
          $myconn = new MyConnection();
          $conn=$myconn->Connection();
          $query = new Lapor();
          $sent=$query->Create($conn,$sql);
          //condition foto
          if($sent){
          $text="Tunggu jawaban dari petugas ";
          echo "<script>
          swal({
              title: 'Laporan Terkirim',
              text: '$text',
              icon: 'success',
          });
          </script>";
          }
          else{
          $text="Cek kembali data yang dimasukan";
          echo "<script>
          swal({
              title: 'Laporan Tidak Terkirim',
              text: '$text',
              icon: 'warning',
          });
          </script>";
          }
    }
    function Load(){
        $s="Fungsi ini Digunakan juga di halaman Adminer.php untuk mengeload";
    }
  }
  if(isset($_POST['btnLapor'])){
    $note = $_POST['txtNote'];
    $waktu = date("d/m/y - H:i")." WIB";//waktu ditambah jam dan menit setting device
    $tkp = $_POST['txtTKP'];
    $url = $_POST['coord'];
    $map = $_GET['Coordinates'];
    $id_user = $_SESSION['id'];
    if($_FILES['Foto']['name']==null){
      //files
      $default="../resources/assets/Noimg.jpg";
      $Doc = array($id_user,$waktu,$tkp,$url,$default,$note);
      $Send = new Laporan();
      $Send->Send($Doc);
    }
    else
    {
      //files
      $nama_file=$_FILES['Foto']['name'];
      $path="../resources/document/foto_laporan/".$nama_file;
      $Doc = array($id_user,$waktu,$tkp,$url,$path,$note);
      $Send = new Laporan();
      $Send->Send($Doc);
      #move file
      $src = $_FILES['Foto']['tmp_name'];
      $img_path="../../resources/document/foto_laporan/".$nama_file; 
      move_uploaded_file($src,$img_path);
    }
  }
?>
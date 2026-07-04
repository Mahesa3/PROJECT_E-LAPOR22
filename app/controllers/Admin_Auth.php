<?php
  require_once '../models/Connection.php';
  require_once '../models/Pengguna.php';
  class AdmAuth{
    function construct(){
      //code here
    }
    #via sql
    function AccessDB($adm,$code)
    {
      //get Connection
      $get = new MyConnection();
      $conn = $get->Connection();
      //get Document
      $sql = 'select * from adminer where kecamatan="'.$adm.'" and pass="'.$code.'"';
      $person = new Pengguna();
      $acc=$person->Show($conn,$sql);
      if($acc!=null)
      {
        session_start();
        $_SESSION['adm']=$adm;
        $_SESSION['code']=$code;
        header("location:../views/Adminer.php?adm=$adm");
      }
      else
      {
        require_once '../views/Admin_Login.php';
        echo "<script>
              swal({
                title: 'Gagal Masuk',
                text: 'Cek kembali username dan password',
                icon: 'warning',
              });
        </script>";
      }
    }
    #via json
    function Access($adm,$code){
      //login user password via json
      $path = "../resources/document/json/Adminer.json";
      if(file_exists($path)==true)
      {
        $file=file_get_contents($path);
        $auth=json_decode($file,true);
        #revisi model masuk
        if($auth['Sektor'][$adm][$code]=="Unlock"){
          session_start();
          $_SESSION['adm']=$adm;
          $_SESSION['code']=$code;
          header("location:../views/Adminer.php?adm=$adm");
        }
        else{
          require_once '../views/Admin_Login.php';
          echo "<script>
                swal({
                  title: 'Gagal Masuk',
                  text: 'Cek kembali username dan password',
                  icon: 'warning',
                });
              </script>";
        }
      }
      else
      {
        header("location:../views/Admin_Login.php");
        echo "
        <script>
          swal({
            title: 'File Rusak/Hilang',
            text: 'Hubungi pihak pengembang atau klik lupa password',
            icon: 'error',
          });
        </script>
        ";
      }
    }
  }
  if(isset($_POST['btnAccess'])){
    $Admin = $_POST['txtAdmin'];
    $Pass = $_POST['txtCode'];
    $acc = new AdmAuth();
    $acc->AccessDB($Admin,$Pass);
  }
?>
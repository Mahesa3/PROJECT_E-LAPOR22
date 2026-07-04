<?php 
    //req files
    require_once '../models/Connection.php';
    require_once '../models/Pengguna.php';
    class Authentic
    {
        function ButtonLogin($data)
        {
            $usr=$data[0];
            $pass=$data[1];
            //get Connection
            $get = new MyConnection();
            $conn = $get->Connection();
            //get Document
            $sql = "SELECT * FROM pengguna WHERE username='$usr' and pass='$pass'";
            $person = new Pengguna();
            $id = $person->Show($conn,$sql);
            if($id!=null)
            {
                session_start();
                $_SESSION['id_profile']=$id['id_user'];
                $_SESSION['username']=$id['username'];
                //move
                $no=$id['id_user'];
                header("location:../views/Dashboard.php?id=$no");
            }
            else{
                require_once '../views/Signup.php';
                //sweet alert
                $text="Cek username dan password.Jika belum mendaftar isi data diri di halaman Daftar Pengguna ini";
                echo'<script src="../resources/js/SweetAlert.js"></script>';
                echo"<script>swal({
                    title: 'Pengguna tidak dikenal',
                    text: '$text',
                    icon: 'warning',
                });</script>";
            }
        }
    }
    if(isset($_POST['btnLogin'])){
        $doc = array($_POST['txtUsername'],$_POST['txtPassword']);
        $acc = new Authentic();
        $acc->ButtonLogin($doc);
    }
?>
<?php
    //REVISI return field need fix+success+testing+perbaikan variabel $SQL line 17
    //file req
    require_once '../models/Pengguna.php';
    require_once '../models/Connection.php';
    //controller signup
    class Signup
    {
        function ButtonSignup($data)
        {
            //get connection
            $get = new MyConnection();
            $conn = $get->Connection();
            //add data user/ auto increment id_user
            $usr=$data[0];
            $pass=$data[1];
            $no=$data[2];
            $alamat=$data[3];
            $sql = "insert into pengguna values(date('dd-mm-yyyy:hh-mm'),'$usr','$pass','$no','$alamat')";
            $pairing = "select * from pengguna where username='$usr' and pass='$pass'";
            //show
            $sh = new Pengguna();
            $prog = $sh->Show($conn,$pairing);
            $inf = $prog;
            //if return
            if($inf==null){
                //success
                $inst = new Pengguna();
                if($inst->Create($conn,$sql)){
                    $text="Pengguna telah didaftarkan";
                    echo"<script>swal({
                        title: 'Berhasil',
                        text: '$text',
                        icon: 'success',
                    });</script>";
                }
                else{
                    $text="Harap periksa identitas kembali";
                    echo "
                <script>
                  swal({
                      title: 'Gagal',
                      text: '$text',
                      icon: 'error',
                  });
                </script>";
                }
            }
            else{
                //gagal mendaftar
                $ex="Nama pengguna sudah terdaftar,coba nama pengguna baru";
                echo "
                <script>
                  swal({
                      title: 'Gagal Mendaftar',
                      text: '$ex',
                      icon: 'warning',
                  });
                </script>
                ";
            }
        }
    }
    //data
    $user = $_POST['txtUsername'];
    $new_pass = $_POST['txtPassword'];
    $telp = $_POST['txtNo'];
    $address = $_POST['txtKecamatan']." - ".$_POST['txtDesa'].",Lokasi : ".$_POST['txtRumah'];
    $data = array($user,$new_pass,$telp,$address);
    //to class
    $sign = new Signup();
    $sign->ButtonSignup($data);
?>
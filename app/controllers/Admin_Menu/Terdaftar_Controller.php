<?php
require_once '../models/Connection.php';
require_once '../models/Pengguna.php';
    class Terdaftar
    {
        function Tampilkan($result)
        {
            echo '<table><tr>
            <td class="id">No identitas</td>
            <td class="username">Nama pengguna</td>
            <td class="nomor">Nomor telephone / WA</td>
            <td class="alamat">Alamat</td>
            </tr>';
            foreach($result as $data){
                echo "<tr>";
                echo '<td class="id">'.$data[0].'</td>';
                echo '<td class="username">'.$data[1].'</td>';
                echo '<td class="nomor">'.$data[3].'</td>';
                echo '<td class="alamat">'.$data[4].'</td>';
                echo "</tr>";
            }
            echo '<table>';
        }
        function Tampilkan_Pencarian($result)
        {
            echo '<table><tr>
            <td class="id">No Identitas</td>
            <td class="username">Nama Pengguna</td>
            <td class="nomor">Nomor Telephone / WA</td>
            <td class="alamat">Alamat</td>
            </tr>';
            echo "<tr>";
            echo '<td class="id">'.$result['id_user'].'</td>';
            echo '<td class="username">'.$result['username'].'</td>';
            echo '<td class="nomor">'.$result['nomor'].'</td>';
            echo '<td class="alamat">'.$result['alamat'].'</td>';
            echo "</tr>";
            echo '<table>';
        }
    }
    if(isset($_POST['btnCari']))
    {
        #properties
        $field = $_POST['txtCari'];
        $optional = $_POST['Berdasarkan'];
        #sql
        $sql="select * from pengguna where $optional='$field'";
        #get data
        $connection = new MyConnection();
        $conn = $connection->Connection();
        $ex = new Pengguna();
        $result=$ex->Show($conn,$sql);
        if($result==null)
        {
            $text="Data yang diminta tidak ditemukan";
            echo"
            <script>
                swal({
                    title:'Data Tidak Ada',
                    text:'$text',
                    icon:'warning'
                });
            </script>";
        }
        else
        {
            $auto = new Terdaftar();
            $auto->Tampilkan_Pencarian($result);
        }
    }
    elseif(isset($_POST['btnAll']))
    {
        $sql="select * from pengguna order by username asc";
        $connection = new MyConnection();
        $conn = $connection->Connection();
        $ex = new Pengguna();
        $result=$ex->Show_All($conn,$sql);
        if($result==null)
        {
            $text="Tidak ada satupun data pendaftar ditemukan";
            echo"
            <script>
                swal({
                    title:'Data Kosong',
                    text:'$text',
                    icon:'warning'
                });
            </script>
            ";
        }
        else
        {
            $auto = new Terdaftar();
            $auto->Tampilkan($result);
        }
    }
?>
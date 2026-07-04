<head>
    <link rel="Stylesheet" href="../../resources/css/Admin_Menu.css"/> 
</head>
<body>
<?php
    require_once '../../models/Connection.php';
    require_once '../../models/Lapor.php';
    $connection = new MyConnection();
    $conn = $connection->Connection();
    class Cetak{
        function Tampilan($Data)
        {
            echo '<table id="Document" class="Cetakan">
            <tr>
                <th colspan="3"><h2>Detail Laporan</h2></th>
            </tr>
            <tr>
            <td>No ID Laporan </td>
            <td>:</td>
            <td>'.$Data['id_laporan'].'</td>
            </tr>
            <tr>
            <td>No ID Pelapor </td>
            <td>:</td>
            <td>'.$Data['id_user'].'</td>
            </tr>
            <tr>
            <td>No Telp Pelapor</td>
            <td>:</td>
            <td>'.$Data['nomor'].'</td>
            </tr>
            <tr>
            <td>Wilayah Sektor </td>
            <td>:</td>
            <td>'.$Data['tkp'].'</td>
            </tr>
            <tr>
            <td>Waktu Kejadian </td>
            <td>:</td>
            <td>'.$Data['waktu'].'</td>
            </tr>
            <tr>
            <td>Posisi Pelapor </td>
            <td>:</td>
            <td><a href="'.$Data['koordinat'].'">'.$Data['koordinat'].'</a></td>
            </tr>
            <tr>
            <td>Keterangan Laporan </td>
            <td>:</td>
            <td>'.$Data['keterangan'].'</td>
            </tr>
            <tr>
            <td colspan="3"><img style="width:25%;height:auto;" src="../'.$Data['dokumen'].'"></td>
            </tr>
            </table>';
            echo '<div class="Special"><button id="btnPDF" class="btnCetak">Cetak PDF</button></div>';
            echo '<script src="../../resources/js/print.js"></script>';
        }
        function Hapus()
        {
            echo '<script src="../../resources/js/SweetAlert.js"></script>';
            $connection = new MyConnection();
            $conn = $connection->Connection();
            $sql='select * from laporan where id_laporan='.$_GET['id'].'';
            $lapor = new Lapor();
            $result = $lapor->Show_One($conn,$sql);
            if($result['dokumen'] == "../resources/assets/Noimg.jpg"){
                echo '<script>swal({
                    title:"Terhapus",text:"No Laporan '.$_GET['id'].' berhasil dihapus",icon:"success",
                })</script>';
            }
            else
            {
                echo '<script>swal({
                    title:"Terhapus",text:"No Laporan '.$_GET['id'].' berhasil dihapus",icon:"success",
                })</script>';
                $file='../'.$result['dokumen'];
                if(file_exists($file))
                {
                    unlink($file);
                }
            }
        }
    }
    if($_GET['type']==1)
    {
        //tombol cetak & view laporan lengkap
        $sql='select * from laporan inner join pengguna on laporan.id_user = pengguna.id_user where id_laporan='.$_GET['id'].'';
        $print = new Lapor();
        $result = $print->Show_One($conn,$sql);
        $view = new Cetak();
        $view->Tampilan($result);
    }
    elseif($_GET['type']==2)
    {
        //hapus
        $sql='delete from laporan where id_laporan='.$_GET['id'].'';
        $del = new Lapor();
        $hapus = new Cetak();
        $hapus->Hapus($_GET['id']);
        $query = $del->Delete($conn,$sql);
        #revisi alert
        echo '<script src="../../resources/js/SweetAlert.js"></script>';
        if($query!=false){
            $text="Laporan telah dihapus";
            echo "<script>
        swal({
            title:'Laporan Terhapus',
            text:'$text',
            icon:'success',
        });
        </script>";
        header("location:../../views/Adminer.php?btnLaporan=");
        }
        else{
            $text="Laporan gagal dihapus";
            echo "<script>
            swal({
            title:'Gagal',
            text:'$text',
            icon:'error',
            });
        </script>";
        header("location:../../views/Adminer.php?btnLaporan=");
        }
    }
?>
</body>
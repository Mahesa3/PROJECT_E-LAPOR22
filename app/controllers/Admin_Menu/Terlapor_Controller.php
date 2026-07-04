<?php
require_once '../../models/Connection.php';
require_once '../../models/Lapor.php';
class Terlapor
{
    function Tampilkan($result)
    {
        if($result==null)
        {
            echo'<td colspan="5">Tidak Ada Laporan Terkini</td>';  
        }
        else
        {
            foreach($result as $data)
            {
                echo "<tr>";
                echo '<td rowspan="3">'.$data[0].'</td>';
                echo '<td class="pelapor">'.$data[8].'<br>(id:'.$data[1].')</td>';
                echo '<td class="waktu">'.$data[2].'</td>';
                echo '<td class="tkp">'.$data[3].'</td>';
                echo '</tr><tr>';
                echo '<td class="keterangan">
                Nomor telp Pelapor :'.$data[10].'<br>
                Posisi Pelapor :<br>'.$data[4].'<br>
                Keterangan :<br>'.$data[6].'</td>';
                echo '<td colspan="2" class="image"><img src="'.$data[5].'" /></td>';
                echo '</tr>';
                echo '
                <tr>
                    <td><a href="../controllers/Admin_Menu/Manage_Controller.php?id='.$data[0].'&&type=1"><button class="manage" name="Cetak">Cetak Laporan</button></a></td>
                    <td colspan="2"><a href="../controllers/Admin_Menu/Manage_Controller.php?id='.$data[0].'&&type=2"><button class="manage" name="Hapus">Hapus Laporan</button></a><audio id="Alert"><source src="../resources/document/audio/Alert.mp3" type="audio/mpeg"></audio></td>
                </tr>';
            }
            echo '<script>var audio = document.getElementById("Alert");
            audio.play();</script>';
        }
    }
    function Hapus($unlink)
    {
        unlink($unlink);
    }
}
if(isset($_POST['Hapus']))
{
    //get connection
    $Connection = new MyConnection();
    $Connection = $conn->Connection();
    $query = new Lapor();
    $unlink=$query->Show_One($conn,"select * from laporan where id_laporan=$id");
    #delete file
    $foto="../"+$unlink['dokumen'];
    unlink($foto);
    echo "<td>$foto</td>";
    #model delete
    $delete = "delete from laporan WHERE id_laporan=$id";
    $query->Delete($conn,$delete);
}
elseif(isset($_POST['Cetak']))
{
    
}
else
{
    $Connection = new MyConnection();
    $conn = $Connection->Connection();
    $query = new Lapor();
    $result=$query->Show($conn,"select * from laporan inner join pengguna on laporan.id_user = pengguna.id_user");
    $Auto = new Terlapor();
    $Auto->Tampilkan($result);
}
?>
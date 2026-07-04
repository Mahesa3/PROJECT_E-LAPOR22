<?php
    //action button
    if(isset($_GET['btnLaporan']))
    {
        //load Page refresh
        echo "<script>
        $(document).ready(function(){
            $('.Menu').load('Admin_Page/Data_Laporan.php');
            Load();
        });
        function Load()
        {
            setInterval(function(){
                $('.Menu').load('Admin_Page/Data_Laporan.php');
            },10500); 
        }
        </script>";
    }
    else if(isset($_GET['btnTerdaftar']))
    {
        //load Page non refresh
        require 'Admin_Page/Data_Terdaftar.php';
        //load Page refresh auto
    }
    else
    {
        require 'Admin_Page/Menu.php';
    }
?>
<?php
    class Dashboard
    {
        function ButtonBuat($user)
        {
            echo "<script>function latitdude(){
                return Coord;
            }</script>";
            header("Location:../views/Dashboard_Menu/Laporan.php?id=$user");
        }
        function ButtonAlur($user)
        {
            header("Location:../views/Dashboard_Menu/Alur.php?id=$user");
        }
        function ButtonLogout()
        {
            $url="../views/Login.php";
            header ("HTTP/1.1 301 Moved Permanently");
            header ("Location: ".$url);
            exit();
        }
    }
    //action button
    if(isset($_POST['btnBuat'])){
        session_start();
        $id=$_SESSION['id_profile'];
        $make = new Dashboard();
        $make->ButtonBuat($id);
    }
    elseif(isset($_POST['btnAlur'])){
        #view 
        $change = new Dashboard();
        $change->ButtonAlur($_SESSION['id_profile']);
    }
    elseif(isset($_POST['btnLogout'])){
        $out = new Dashboard();
        $out->ButtonLogout();
    }
?>
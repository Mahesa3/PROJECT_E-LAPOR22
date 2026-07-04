<?php
    class MyConnection
    {
        function Connection()
        {
            //conn properties hosting
            #$host = "localhost:3306";
            #$username = "elaporce_POLRI22";
            #$password = "Polri_Tegal";
            #$db = "elaporce_Lapor_Cepat";
            //localhost
            $host = "127.0.0.1:3306";
            $username = "root";
            $password = "";
            $db = "lapor_cepat";
            $get = mysqli_connect($host,$username,$password,$db) or die();
            return $get;
        }
    }
?>
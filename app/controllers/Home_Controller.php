<?php
    //class Home
    class Home
    {
        function __construct($params)
        {
            //load page
            if($params[0] == "POLRI2022")
            {
                //load page admin
                header("location:../app/views/Admin_Login.php");
            }
            else
            {
                //load page login
                header("location:../app/views/Login.php");
            }
        }
    }
?>

<?php
//requirement page
require_once '../app/controllers/Home_Controller.php';
//conditional jika parameter diisi benar
if(isset($_GET['adm']))
{
    //get params
    $adm=$_GET['adm'];
    //to array
    $parameter=array($adm);
    //controller class Home
    $acc = new Home($parameter);
}
else{
    $unset = new Home($parameter=null);
}
?>
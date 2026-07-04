<?php
class Pengguna
{
    function Create($conn,$sql){
        $Query = mysqli_query($conn,$sql);
        return $Query;
    }
    function Show($conn,$sql){
        $view = mysqli_query($conn,$sql);
        //array assoc
        $arr = mysqli_fetch_array($view);
        return $arr;
    }
    function Show_All($conn,$sql){
        $view = mysqli_query($conn,$sql);
        //fetch all
        $arr = mysqli_fetch_all($view);
        return $arr;
    }
    function Delete($conn,$sql){
        $Query = mysqli_query($conn,$sql);
        $Results = mysqli_fetch_array($Query);
        return $Results;
    }
}
?>
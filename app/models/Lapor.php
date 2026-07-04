<?php
  class Lapor{
      function Create($conn,$sql){
        $Query=mysqli_query($conn,$sql);
        return $Query;
      }
      function Show($conn,$sql){
        $Query=mysqli_query($conn,$sql);
        $Result = mysqli_fetch_all($Query);
        return $Result;
      }
      function Show_One($conn,$sql)
      {
        $Query = mysqli_query($conn,$sql);
        $Result = mysqli_fetch_array($Query);
        return $Result;
      }
      function Delete($conn,$sql){
        $Query=mysqli_query($conn,$sql);
        return $Query;
      }
  }
?>
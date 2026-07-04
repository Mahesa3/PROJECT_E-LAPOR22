<head>
  <link rel="Stylesheet" href="../resources/css/Admin_Menu.css">
  <style>
    .Terlapor table
    {
      width: 100%;
    }
    .Terlapor table td
    {
      width: 10%;
    }
    .Terlapor table .pelapor{
      width: 25%;
      padding: 0.5%;
      text-align: center;
    }
    .Terlapor table .waktu
    {
      width: 13%;
      padding: 0.5%;
      text-align: center;
    }
    .Terlapor table .tkp{
      width: 15%;
      padding: 0.5%;
      text-align: center;
    }
    .Terlapor .keterangan{
      width: 30%;
      padding: 0.5%;
      text-align: left;
    }
    .Terlapor .image{
      width: 30%;
      height: 30%;
      padding: 0.5%;
      text-align: center;
    }
    .Terlapor img{
      width: 28%;
      height: 28%;
      padding: 0.5%;
      text-align: center;
    }
    .Terlapor .manage
    {
      font-size: medium;
      color:white;
      background-color: rgb(207, 90, 90);
      box-shadow: 2px 2px 2px rgb(0, 0, 0);
      border: solid;
      border-color: rgb(207, 90, 90);
      border-radius: 10px;
      margin: auto;
      width:100%;
      padding: 1.2%;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="Terlapor">
  <h3>Laporan Masuk</h3>
  <table>
    <tr>
    <td>id</td>
    <td class="pelapor">Nama Pelapor</td>
    <td class="waktu">Waktu Pelaporan</td>
    <td class="tkp">Wilayah Sektor</td>
    </tr>
    <?php
      require_once '../../controllers/Admin_Menu/Terlapor_Controller.php';
    ?>
  </table>
  </div>
</body>
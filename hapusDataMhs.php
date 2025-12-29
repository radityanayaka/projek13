<?php
require "koneksi.php";
$id=$_GET["kode"];
$sqlb="delete from mhs where id=$id";
mysqli_query($koneksi,$sqlb);
header("location:tampilDataMhs.php");
?>
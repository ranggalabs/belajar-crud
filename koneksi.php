<?php

$host = "localhost";
$username = "root";
$pass = "";
$db = "akademik";

$koneksi = mysqli_connect($host,$username,$pass,$db);
if(!$koneksi){
    die("Tidak Bisa Koneksi Ke Database");
}
?>
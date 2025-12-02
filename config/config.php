<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mading_db";

$connect = mysqli_connect($servername, $username, $password, $dbname);

if(!$connect){
    die("Koneksi gagal :" . mysqli_connect_error());
}
?>
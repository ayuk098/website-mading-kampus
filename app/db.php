<?php
require_once __DIR__ . '/../config/config.php';
$connect = mysqli_connect($servername, $username, $password, $dbname);
if(!$connect){
    die("Koneksi gagal : " . mysqli_connect_error()); 
}

//helper untuk mengeksekusi query SQL
function query($sql){
    global $connect;
    $result = mysqli_query($connect, $sql);
    if(!$result){
        die("Query gagal :" . mysqli_error($connect));
    }
    return $result;
}

//helper untuk prepaed statement
function stmt_prepare($sql) {
    global $connect;
    $stmt = mysqli_prepare($connect, $sql);

    if (!$stmt) {
        die("Statement preparation failed: " . mysqli_error($connect));
    }

    return $stmt;
}

?>
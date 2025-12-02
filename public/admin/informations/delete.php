<?php
require_once __DIR__.'/../../../app/auth.php';
require_admin();
require_once __DIR__.'/../../../app/db.php';

$id = isset($_GET['id'])?(int)$_GET['id']:0;
if(!$id){ header('Location:index.php?error=no_id'); exit; }

// ambil gambar
$stmt=stmt_prepare("SELECT featured_image FROM informasi WHERE id=?");
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt,$image_path_from_db);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// hapus data
$stmt=stmt_prepare("DELETE FROM informasi WHERE id=?");
mysqli_stmt_bind_param($stmt,"i",$id);
$ok=mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// hapus gambar jika ada
if($ok && !empty($image_path_from_db)){
    $path_di_server=__DIR__.'/../../../public/'.$image_path_from_db;
    if(file_exists($path_di_server)) @unlink($path_di_server);
}

header('Location:index.php?deleted=1');
exit;

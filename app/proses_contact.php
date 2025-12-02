<?php
include __DIR__ . '/db.php';

//cek metode request
if($_SERVER['REQUEST_METHOD'] !== "POST"){
    header("Location: ../public/contact.php");
    exit;
}

//kolom nama, email dan pesan
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

//misal ada salah satu dari datanya yang kosong
if($nama === '' || $email === '' || $message === ''){
    header("Location: ../public/contact.php?error=" . urlencode("Semua field wajib diisi"));
    exit;
}

$nama = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$pesan = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

//logika menambah data ke database
$stmt = mysqli_prepare($connect, "INSERT INTO contacts (nama, email, message) VALUES (?,?,?)");
if($stmt){
    mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $pesan);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    //input data berhasil
    if($ok){
        header("Location: ../public/contact.php?success=1");
        exit;
    } else {
        header("Location: ../public/contact.php?error=" . urlencode("Gagal menyimpan data"));
        exit;
    }
} else {
    header("Location: ../public/contact.php?error=" . urlencode("Terjadi kesalahan server"));
    exit;
}

mysqli_close($connect);
?>
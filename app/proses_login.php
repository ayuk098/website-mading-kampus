<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../public/login.php");
    exit;
}

// Ambil data dari form
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi input
if ($email === '' || $password === '') {
    header("Location: ../public/login.php?error=" . urlencode("Email & Password wajib diisi"));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../public/login.php?error=" . urlencode("Email tidak valid"));
    exit;
}

// Ambil user dari database
$stmt = mysqli_prepare($connect, "SELECT id, name, password_hash, role FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

// Jika user tidak ditemukan
if (mysqli_stmt_num_rows($stmt) === 0) {
    mysqli_stmt_close($stmt);
    header("Location: ../public/login.php?error=" . urlencode("Email atau password salah"));
    exit;
}

// Ambil hasil query
mysqli_stmt_bind_result($stmt, $id, $name, $password_hash, $role);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Verifikasi password
if (!password_verify($password, $password_hash)) {
    header("Location: ../public/login.php?error=" . urlencode("Email atau password salah"));
    exit;
}

// Login sukses
session_regenerate_id(true);
$_SESSION['user_id'] = $id;
$_SESSION['user_name'] = $name;
$_SESSION['user_role'] = $role;

// Redirect sesuai role
if ($role === 'admin') {
    header("Location: ../public/admin/informations/index.php");
    exit;
} else {
    header("Location: ../public/index.php");
    exit;
}
?>

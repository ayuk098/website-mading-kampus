<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

//helper functions
if(!function_exists('e')){
    require_once __DIR__ . '/functions.php';
}

//cek apakah user sudah login
function is_logged_in(){
    return isset($_SESSION['user_id']);
}

//dapat data user yang login
function current_user(){
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'role' => $_SESSION['user_role'] ?? null
    ];
}

//akses cepat ke masing masing properti user
function current_user_id(){
    return $_SESSION['user_id'] ?? null;
}
function current_user_name(){
    return $_SESSION['user_name'] ?? null;
}
function current_user_email(){
    return $_SESSION['user_email'] ?? null;
}
function current_user_role(){
    return $_SESSION['user_role'] ?? null;
}

//proteksi halaman hanya untuk user yang sudah login
function require_login(){
    if(!is_logged_in()){
        header("Location: /mading/public/login.php?next=" . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

//proteksi halaman hanya untuk admin
function require_admin(){
    require_login();
    if(current_user_role() !== 'admin'){
        header($_SERVER['SERVER_PROTOCOL'] . "403 Forbidden");
        echo "<h1>403 - Akses Ditolak</h1>";
        echo "<p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>";
        exit;
    }
}
?>
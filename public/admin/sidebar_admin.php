<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../app/db.php'; // koneksi database

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit();
}

$username = $_SESSION['user_name'];
$role = $_SESSION['user_role'];

// Base path untuk konsistensi
$base = '/mading/public';

$avatar_url = "https://cdn-icons-png.flaticon.com/128/3177/3177440.png";

// Ambil jumlah pesan di contacts
$contact_count = 0;
$res = mysqli_query($connect, "SELECT COUNT(*) AS total FROM contacts");
if ($res) {
    $data = mysqli_fetch_assoc($res);
    $contact_count = $data['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin E-Mading</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">

<!-- Sidebar -->
<aside class="fixed top-0 left-0 w-64 h-full bg-white text-gray-700 shadow-lg flex flex-col justify-between z-50 border-r border-rose-100">
    
    <!-- Header Sidebar -->
    <div class="p-6 border-b border-rose-100 bg-rose-50">
        <a href="<?= $base ?>/admin/admin_dashboard.php" class="text-xl font-bold text-rose-600 flex items-center gap-3">
            <div class="w-10 h-10 bg-rose-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-newspaper text-white"></i>
            </div>
            E-Mading
        </a>
    </div>

    <!-- User Profile Section -->
    <div class="p-4 border-t border-rose-100 bg-white text-center">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="<?= $avatar_url ?>" alt="avatar" 
                     class="w-10 h-10 rounded-full object-cover border-2 border-rose-200">
                <div>
                    <div class="text-xs text-gray-500 mb-1">Signed in as</div>
                    <div class="font-medium text-gray-800"><?= htmlspecialchars($username) ?></div>
                    <div class="text-xs text-rose-500 font-medium mt-1">Role: <?= ucfirst($role) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 px-2">
            Main Menu
        </div>

        <a href="<?= $base ?>/admin/informations/" 
           class="flex items-center gap-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-rose-50 hover:text-rose-600 font-medium transition-all duration-200 <?= strpos($_SERVER['PHP_SELF'], 'informations') !== false ? 'bg-rose-50 text-rose-600 font-semibold' : '' ?>">
            <i class="fas fa-newspaper w-5 text-center text-rose-500"></i>
            Kelola Informasi
        </a>

        <!-- Lihat Pesan -->
        <a href="<?= $base ?>/admin/pesan.php" 
           class="flex items-center justify-between gap-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-rose-50 hover:text-rose-600 font-medium transition-all duration-200 <?= strpos($_SERVER['PHP_SELF'], 'contacts') !== false ? 'bg-rose-50 text-rose-600 font-semibold' : '' ?>">
            <span class="flex items-center gap-3">
                <i class="fas fa-envelope w-5 text-center text-rose-500"></i>
                Lihat Pesan
            </span>
        </a>

        <!-- Divider -->
        <div class="border-t border-rose-100 my-4"></div>

        <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 px-2">
            Quick Actions
        </div>

        <a href="<?= $base ?>/admin/informations/create.php" 
           class="flex items-center gap-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-rose-50 hover:text-rose-600 font-medium transition-all duration-200">
            <i class="fas fa-plus-circle w-5 text-center text-rose-500"></i>
            Tambah Informasi
        </a>
    </nav>

    <!-- Action Buttons -->
    <div class="border-t border-rose-100 p-4 space-y-3 bg-rose-50">
        <!-- Back to Home -->
        <a href="<?= $base ?>/index.php" 
           class="flex items-center gap-3 px-3 py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-all duration-200">
            <i class="fas fa-home w-5 text-center text-rose-500"></i>
            Kembali ke Halaman Utama
        </a>
        
        <!-- Logout -->
        <a href="<?= $base ?>/logout.php" 
           class="flex items-center gap-3 px-3 py-3 rounded-lg bg-red-500 hover:bg-red-600 text-white font-semibold transition-all duration-200 justify-center">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</aside>

<!-- Main Content -->
<main class="ml-64 min-h-screen bg-gray-50">



<?php 
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../app/functions.php';

// deteksi halaman aktif untuk highlight menu
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?? 'Mading Kampus' ?></title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

  <!-- Header -->
  <header class="bg-red-700 text-white shadow">
    <div class="max-w-6xl mx-auto px-3 py-4 flex items-center justify-between">
      <h1 class="text-xl font-semibold tracking-wide">E-Mading UPN</h1>

      <nav class="flex gap-5 text-sm items-center relative">
        <a href="index.php" 
           class="<?= $current === 'index.php' ? 'font-semibold text-rose-100 border-b-2 border-rose-100' : 'hover:text-white' ?>">
          Beranda
        </a>
        <a href="informations.php" 
           class="<?= $current === 'informations.php' ? 'font-semibold text-rose-100 border-b-2 border-rose-100' : 'hover:text-white' ?>">
          Berita
        </a>
        <a href="about.php" 
           class="<?= $current === 'about.php' ? 'font-semibold text-rose-100 border-b-2 border-rose-100' : 'hover:text-white' ?>">
          Tentang
        </a>
        <a href="contact.php" 
           class="<?= $current === 'contact.php' ? 'font-semibold text-rose-100 border-b-2 border-rose-100' : 'hover:text-white' ?>">
          Kontak
        </a>

        <?php if(isset($_SESSION['user_role'])): ?>
            <?php if($_SESSION['user_role'] === 'user'): ?>
                <!-- User info -->
                <div class="flex items-center gap-2 ml-4">
                    <img src="<?= $_SESSION['user_avatar'] ?? 'default-avatar.png' ?>" 
                         alt="Avatar" class="w-8 h-8 rounded-full object-cover border-2 border-white">
                    <span><?= $_SESSION['user_name'] ?></span>
                    <a href="logout.php" class="text-red-200 hover:text-white font-medium ml-2">Logout</a>
                </div>
            <?php elseif($_SESSION['user_role'] === 'admin'): ?>

                <!-- Admin info with dropdown -->
                <div class="relative ml-4">
                    <button id="adminDropdownBtn" class="flex items-center gap-2 focus:outline-none">
                        <img src="<?= $_SESSION['user_avatar'] ?? 'default-avatar.png' ?>" 
                             alt="Admin Avatar" class="w-8 h-8 rounded-full object-cover border-2 border-white">
                        <span><?= $_SESSION['user_name'] ?></span>
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    
                  <!-- Dropdown menu -->
                  <div id="adminDropdown" class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg py-2 hidden z-50">
                    <a href="admin/informations/index.php" class="block px-4 py-2 hover:bg-gray-100">Kelola Informasi</a>
                    <a href="logout.php" class="block px-4 py-2 hover:bg-gray-100">Logout</a>
                    <a href="index.php" class="block px-4 py-2 hover:bg-gray-100">Beranda</a>
                </div>
                </div>
                <script>
                    const btn = document.getElementById('adminDropdownBtn');
                    const menu = document.getElementById('adminDropdown');
                    btn.addEventListener('click', () => {
                        menu.classList.toggle('hidden');
                    });
                    document.addEventListener('click', (e) => {
                        if(!btn.contains(e.target) && !menu.contains(e.target)){
                            menu.classList.add('hidden');
                        }
                    });
                </script>
            <?php endif; ?>
        <?php else: ?>
            <!-- Login/Register untuk guest -->
            <a href="login.php" 
               class="<?= $current === 'login.php' ? 'font-semibold text-rose-100 border-b-2 border-rose-100' : 'hover:text-white' ?>">
                Login
            </a>
            <a href="register.php" 
               class="<?= $current === 'register.php' ? 'font-semibold text-rose-100 border-b-2 border-rose-100' : 'hover:text-white' ?>">
                Register
            </a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <!-- Main content wrapper -->
  <main class="max-w-6xl mx-auto px-4 py-8">



<?php 
session_start();
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/functions.php';

// Hanya user yang login yang boleh akses
if (!isset($_SESSION['user_role']) || ($_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !== 'user')) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Ambil ID artikel dari query string
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Ambil data artikel
$query = "SELECT informasi.*, users.name AS author_name 
          FROM informasi 
          LEFT JOIN users ON informasi.author_id = users.id 
          WHERE informasi.id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {
    header('Location: index.php'); // jika artikel tidak ditemukan
    exit;
}

$row = mysqli_fetch_assoc($result);

// Set judul halaman
$page_title = $row['title'];

include '_header.php';
?>

<!-- Modal untuk gambar yang diklik -->
<div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-80 z-50 flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
        <button id="closeModal" class="absolute -top-10 right-0 text-white text-2xl hover:text-gray-300">
            &times;
        </button>
        <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain rounded-lg">
    </div>
</div>

<section class="max-w-5xl mx-auto px-4 py-8">
    <!-- Layout Gambar + Keterangan -->
    <div class="flex flex-col md:flex-row gap-6 mb-8 items-start">
        <!-- Gambar -->
        <?php if (!empty($row['featured_image'])): ?>
            <div class="md:w-1/2">
                <img src="<?= htmlspecialchars($row['featured_image']) ?>" 
                     alt="<?= htmlspecialchars($row['title']) ?>" 
                     class="w-full h-64 md:h-full object-cover rounded-lg shadow-md cursor-pointer transition-transform duration-300 hover:scale-105"
                     id="featuredImage">
            </div>
        <?php endif; ?>

        <!-- Keterangan -->
        <div class="md:w-1/2 flex flex-col justify-between">
            <div>
            <a href="index.php" class="inline-flex items-center text-rose-600 hover:text-rose-800 font-medium transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 leading-tight"><?= htmlspecialchars($row['title']) ?></h1>

                <div class="flex flex-col sm:flex-row sm:items-center justify-start text-sm text-gray-500 gap-2 mb-4">
                    <span class="bg-rose-100 text-rose-800 px-3 py-1 rounded-full text-xs font-medium">
                        <?= htmlspecialchars($row['author_name'] ?? 'Admin') ?>
                    </span>
                    <span><?= date('d M Y', strtotime($row['created_at'])) ?></span>
                </div>
                <div class="prose max-w-none text-gray-700 leading-relaxed">
                    <?= $row['content'] ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const featuredImage = document.getElementById('featuredImage');
    const imageModal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const closeModal = document.getElementById('closeModal');
    
    if (featuredImage) {
        featuredImage.addEventListener('click', function() {
            modalImage.src = this.src;
            modalImage.alt = this.alt;
            imageModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Mencegah scroll di background
        });
    }
    
    closeModal.addEventListener('click', function() {
        imageModal.classList.add('hidden');
        document.body.style.overflow = 'auto'; // Mengembalikan scroll
    });
    
    imageModal.addEventListener('click', function(e) {
        if (e.target === imageModal) {
            imageModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !imageModal.classList.contains('hidden')) {
            imageModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    });
});
</script>

<?php include '_footer.php'; ?>

<?php
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/functions.php';

$query = "SELECT informasi.*, users.name AS author_name 
          FROM informasi 
          LEFT JOIN users ON informasi.author_id = users.id 
          ORDER BY informasi.created_at DESC 
          LIMIT 6";
$result = mysqli_query($connect, $query);

// Debug jika query gagal
if (!$result) {
    die("Query error: " . mysqli_error($connect));
}

$slider_images = [
    [
        'url' => 'https://plus.unsplash.com/premium_photo-1680807869624-07b389d623e8',
        'title' => 'Selamat Datang di E-Mading UPN',
        'description' => 'Portal informasi terkini untuk seluruh civitas akademika UPN'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1606761568499-6d2451b23c66',
        'title' => 'Informasi Terkini Kampus',
        'description' => 'Dapatkan update terbaru seputar kegiatan dan pengumuman kampus'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1586760517845-88f3ea745618',
        'title' => 'Komunitas & Organisasi',
        'description' => 'Temukan berbagai komunitas dan organisasi mahasiswa di kampus'
    ]
];
?>

<?php include '_header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="relative h-80 md:h-[450px] overflow-hidden">
    <div class="swiper mySwiper h-full">
        <div class="swiper-wrapper">
            
            <?php foreach($slider_images as $image): ?>
                <div class="swiper-slide relative">
                    <img src="<?= htmlspecialchars($image['url']) ?>" 
                         alt="<?= htmlspecialchars($image['title']) ?>" 
                         class="w-full h-full object-cover">
                    
                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center text-center text-white p-6">
                        <div>
                            <h1 class="text-2xl md:text-4xl font-bold mb-3"><?= $image['title'] ?></h1>
                            <p class="text-base md:text-lg"><?= $image['description'] ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            
        </div>
        
        <div class="swiper-pagination"></div>
        
        <div class="swiper-button-next text-white"></div>
        <div class="swiper-button-prev text-white"></div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-6 py-10">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Informasi Terbaru</h2>
        <a href="informations.php" class="text-rose-600 hover:text-rose-800 font-medium">Lihat Semua Informasi →</a>
    </div>
    
    <!-- Grid Artikel -->
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php 
        $count = 0;
        while (($row = mysqli_fetch_assoc($result)) && $count < 3): 
            $count++;
        ?>
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-4">
                <?php if (!empty($row['featured_image'])): ?>
                    <img 
                      src="<?= htmlspecialchars($row['featured_image']) ?>" 
                      alt="<?= htmlspecialchars($row['title']) ?>" 
                      class="w-full h-48 object-cover rounded-md mb-3"
                    >
                <?php else: ?>
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 mb-3">
                        <span>Tidak ada gambar</span>
                    </div>
                <?php endif; ?>
                
                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                    <?= htmlspecialchars($row['title']) ?>
                </h3>
                <p class="text-sm text-gray-500 mb-3">
                    <?= htmlspecialchars($row['author_name'] ?? 'Admin') ?> · <?= date('d M Y', strtotime($row['created_at'])) ?>
                </p>
                <p class="text-gray-700 text-sm mb-4">
                    <?= substr(strip_tags($row['content']), 0, 100) ?>...
                </p>

                <?php 
                   $link = "detail_informasi.php?id=" . $row['id'];
                   if (!isset($_SESSION['user_role'])) {
                       $link = "login.php?redirect=" . urlencode($link);
                   }
                ?>
            <a href="<?= $link ?>" 
                class="text-rose-600 hover:text-rose-800 font-medium">
                    Baca selengkapnya
            </a>

            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-span-3 text-center text-gray-500 py-10">
            Belum ada artikel yang tersedia.
        </div>
    <?php endif; ?>
</div>


<section class="bg-rose-50 py-12">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">HIMPUNAN MAHASISWA FAKULTAS TEKNIK INDSUTRI</h2>
        
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            
            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden">
                <img src="https://images.unsplash.com/photo-1492538368677-f6e0afe31dcc?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1170" alt="Himpunan Mahasiswa Sistem Informasi" class="w-full h-48 object-cover">
                <div class="p-5 text-left">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Himpunan Mahasiswa Sistem Informasi</h3>
                    <p class="text-sm text-gray-600">Wadah aspirasi dan pengembangan diri bagi mahasiswa program studi Sistem Informasi.</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1171" alt="Himpunan Mahasiswa Teknik Industri" class="w-full h-48 object-cover">
                <div class="p-5 text-left">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Himpunan Mahasiswa Teknik Industri</h3>
                    <p class="text-sm text-gray-600">Mengembangkan potensi mahasiswa Teknik Industri dalam bidang akademik dan non-akademik.</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden">
                <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1232" alt="Himpunan Mahasiswa Teknik Informatika" class="w-full h-48 object-cover">
                <div class="p-5 text-left">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Himpunan Mahasiswa Teknik Informatika</h3>
                    <p class="text-sm text-gray-600">Sarana kolaborasi, inovasi, dan kreativitas bagi seluruh mahasiswa Teknik Informatika.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var swiper = new Swiper(".mySwiper", {
        loop: true, // Biar bisa berputar terus
        autoplay: {
            delay: 5000, 
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true, 
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
});
</script>

<?php include '_footer.php'; ?>

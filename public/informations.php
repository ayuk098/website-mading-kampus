<?php
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/functions.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$where = '';
if ($search !== '') {
  $safe = mysqli_real_escape_string($connect, $search);
  $where = "WHERE title LIKE '%$safe%'";
}

$query = "SELECT informasi.*, users.name AS author_name 
          FROM informasi 
          LEFT JOIN users ON informasi.author_id = users.id 
          $where
          ORDER BY informasi.created_at DESC";
$result = mysqli_query($connect, $query);
?>

<?php include '_header.php'; ?>

<main class="max-w-7xl mx-auto px-6 py-10">
  <!-- Header -->
  <div class="flex flex-col md:flex-row justify-between md:items-center mb-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-4 md:mb-0">Artikel</h1>

    <form method="GET" class="flex w-full md:w-auto">
      <input 
        type="text" 
        name="q" 
        placeholder="Cari artikel..." 
        value="<?= htmlspecialchars($search) ?>" 
        class="w-full md:w-72 rounded-l-xl border border-rose-200 px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:outline-none"
      >
      <button type="submit" class="bg-rose-200 text-white font-semibold px-5 rounded-r-xl hover:bg-rose-200 transition">
        <p class="text-gray-900 font-semibold">Cari</p>
      </button>
    </form>
  </div>

  <!-- Artikel Grid -->
<div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                <?php if (!empty($row['featured_image'])): ?>
                    <img 
                      src="<?= htmlspecialchars($row['featured_image']) ?>" 
                      alt="<?= htmlspecialchars($row['title']) ?>" 
                      class="w-full h-48 object-cover"
                    >
                <?php else: ?>
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                        <span>No Image</span>
                    </div>
                <?php endif; ?>

                <div class="p-5">
                    <h2 class="text-lg font-semibold text-gray-900 mb-1">
                        <?= htmlspecialchars($row['title']) ?>
                    </h2>
                    <p class="text-sm text-gray-500 mb-3">
                        <?= htmlspecialchars($row['author_name'] ?? 'Admin') ?> · <?= date('d M Y', strtotime($row['created_at'])) ?>
                    </p>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        <?= substr(strip_tags($row['content']), 0, 120) ?>...
                    </p>

                    <?php
                        $link = "detail_informasi.php?id=" . $row['id'];
                            if(!isset($_SESSION['user_role'])) {
                              // Belum login → redirect ke login dulu, dengan parameter redirect supaya bisa balik ke halaman artikel
                          $link = "login.php?redirect=" . urlencode($link);
                    }
                ?>
                <a href="<?= $link ?>" class="inline-block mt-4 text-rose-400 font-medium hover:text-rose-800">
                Baca selengkapnya →
                </a>

                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-gray-500 text-center col-span-full">
            Tidak ada artikel ditemukan.
        </p>
    <?php endif; ?>
</div>

</main>

<?php include '_footer.php'; ?>



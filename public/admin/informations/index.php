<?php
require_once __DIR__ . '/../../../app/auth.php';
require_admin();
require_once __DIR__ . '/../../../app/db.php';
require_once __DIR__ . '/../sidebar_admin.php';

$search  = isset($_GET['q']) ? trim($_GET['q']) : '';
$created = isset($_GET['created']) ? (int)$_GET['created'] : 0;
$updated = isset($_GET['updated']) ? (int)$_GET['updated'] : 0;
$deleted = isset($_GET['deleted']) ? (int)$_GET['deleted'] : 0;

$where = '';
if ($search !== '') {
    $safe  = mysqli_real_escape_string($connect, $search);
    $where = "WHERE informasi.title LIKE '%$safe%' OR informasi.content LIKE '%$safe%'";
}

$query  = "
SELECT informasi.id, informasi.title, informasi.featured_image, informasi.created_at, users.name AS author_name
FROM informasi
LEFT JOIN users ON informasi.author_id = users.id
$where
ORDER BY informasi.created_at DESC
";
$result = mysqli_query($connect, $query);
if (!$result) die("Query Gagal: " . mysqli_error($connect));
?>

<main class="ml-20 min-h-screen p-8 bg-gray-50">
  <div class="max-w-7xl mx-auto bg-gray-50">

    <!-- Notifikasi -->
    <?php if ($created): ?>
      <div id="notifCreated" class="mb-6 p-4 rounded bg-green-100 border border-green-200 text-green-800 shadow">
         Data berhasil ditambahkan.
      </div>
    <?php endif; ?>
    <?php if ($updated): ?>
      <div id="notifUpdated" class="mb-6 p-4 rounded bg-yellow-100 border border-yellow-200 text-yellow-800 shadow">
         Data berhasil diperbarui.
      </div>
    <?php endif; ?>
    <?php if ($deleted): ?>
      <div id="notifDeleted" class="mb-6 p-4 rounded bg-red-100 border border-red-200 text-red-800 shadow">
         Data berhasil dihapus.
      </div>
    <?php endif; ?>

    <script>
      setTimeout(() => {
        ['notifCreated','notifUpdated','notifDeleted'].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.remove();
        });
      }, 5000);
    </script>

    <div class="flex flex-col md:flex-row justify-between md:items-center mb-10">
      <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-1 md:mb-0">Kelola Informasi</h1>
        <p class="text-gray-500 text-sm">Total artikel: <?= mysqli_num_rows($result) ?></p>
      </div>

      <form method="GET" class="flex w-full md:w-auto mt-4 md:mt-0">
        <input type="text" name="q" placeholder="Cari artikel..." value="<?= htmlspecialchars($search) ?>" class="w-full md:w-72 rounded-l-xl border border-rose-200 px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:outline-none">
        <button type="submit" class="bg-rose-200 text-white font-semibold px-5 rounded-r-xl hover:bg-rose-200 transition">
          <p class="text-gray-900 font-semibold">Cari</p>
        </button>
      </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-100 text-gray-700">
          <tr>
            <th class="px-4 py-3 text-left">NO</th>
            <th class="px-4 py-3 text-left">JUDUL</th>
            <th class="px-4 py-3 text-left">THUMBNAIL</th>
            <th class="px-4 py-3 text-left">AUTHOR</th>
            <th class="px-4 py-3 text-left">TANGGAL</th>
            <th class="px-4 py-3 text-center">AKSI</th>
          </tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($result) > 0): $no=1; while($row=mysqli_fetch_assoc($result)): ?>
            <tr class="border-b hover:bg-rose-50 transition">
              <td class="px-4 py-2 text-gray-700"><?= $no++; ?></td>
              <td class="px-4 py-2 font-semibold text-gray-800"><?= htmlspecialchars($row['title']); ?></td>
              <td class="px-4 py-2">
                <?php if(!empty($row['featured_image'])): ?>
                  <img src="../../<?= htmlspecialchars($row['featured_image']); ?>" alt="<?= htmlspecialchars($row['title']); ?>" class="w-12 h-12 object-cover rounded-md shadow-sm">
                <?php else: ?>
                  <div class="w-12 h-12 bg-gray-100 flex items-center justify-center text-gray-400 rounded-md">No Image</div>
                <?php endif; ?>
              </td>
              <td class="px-4 py-2 text-gray-700"><?= htmlspecialchars($row['author_name'] ?? 'Admin'); ?></td>
              <td class="px-4 py-2 text-gray-600"><?= date('d M Y', strtotime($row['created_at'])); ?></td>
              <td class="px-4 py-2 text-center space-x-2">
                <a href="update.php?id=<?= $row['id']; ?>" class="text-blue-500 hover:text-blue-700 text-lg" title="Edit">✏️</a>
                <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus artikel ini?')" class="text-red-500 hover:text-red-700 text-lg" title="Hapus">🗑️</a>
              </td>
            </tr>
          <?php endwhile; else: ?>
            <tr>
              <td colspan="6" class="text-center text-gray-500 py-4">Belum ada artikel yang tersedia.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>


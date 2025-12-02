<?php
// Start session 
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../../app/auth.php';
require_admin();
require_once __DIR__ . '/../../../app/db.php'; 
require_once __DIR__ . '/../../../app/functions.php';

$errors = [];
$title = $content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author_id = $_SESSION['user_id'] ?? null;

    if (!$author_id) die('User belum login.');

    if ($title === '' || $content === '') {
        $errors[] = 'Judul dan konten wajib diisi.';
    }

    
    $featured_image_path_db = null;

    if (!empty($_FILES['featured_image']['name'])) {
        $file = $_FILES['featured_image'];
        $allowed = ['image/jpeg','image/png','image/webp', 'image/gif']; 
        // 1. Validasi Tipe File
        if (!in_array($file['type'], $allowed)) {
            $errors[] = 'Tipe file tidak diperbolehkan. Gunakan JPG/PNG/WEBP/GIF.';
        
        } else {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $featured_image_path_db = 'uploads/' . uniqid('img_') . '.' . $ext;
            $target_server_path = __DIR__ . '/../../../public/' . $featured_image_path_db;

            
            $upload_dir_on_server = dirname($target_server_path);
            if (!is_dir($upload_dir_on_server)) {
                mkdir($upload_dir_on_server, 0755, true);
            }
            
           
            if (!is_writable($upload_dir_on_server)) {
                 $errors[] = 'Folder uploads tidak bisa ditulisi! Cek izin folder (permissions).';
            } 
           
            elseif (!move_uploaded_file($file['tmp_name'], $target_server_path)) {
                $errors[] = 'Gagal memindahkan file yang diunggah.';
                $featured_image_path_db = null;
            }
           
        }
    }
   
    if (empty($errors)) {
        
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $title), '-'));

        
        $stmt = stmt_prepare("
            INSERT INTO informasi (title, slug, content, featured_image, author_id, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        
        
        mysqli_stmt_bind_param($stmt, "ssssi", $title, $slug, $content, $featured_image_path_db, $author_id);
        
        if (mysqli_stmt_execute($stmt)) {
            header('Location: index.php?created=1'); exit;
        } else {
            $errors[] = 'Gagal menyimpan: ' . mysqli_error($connect); }
        mysqli_stmt_close($stmt);
    }
}


// Include sidebar admin 
include __DIR__ . '/../sidebar_admin.php';
?>

<main class="flex-1 p-8 ml-5 bg-gray-50 min-h-screen">
  <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8">
    <h1 class="text-2xl font-semibold mb-4">Tambah Informasi Baru</h1>

    <?php if ($errors): ?>
      <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form id="infoForm" action="" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow space-y-4">
      <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Judul</label>
        <input 
          type="text" 
          id="title" 
          name="title" 
          value="<?= htmlspecialchars($title) ?>" 
          class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200" 
          required
        >
      </div>

      <div>
        <label for="content" class="block text-sm font-medium text-gray-700">Konten</label>
        <textarea 
          id="editor" 
          name="content" 
          rows="12" 
          class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200"
          required
        ><?= htmlspecialchars($content) ?></textarea>
      </div>

      <div>
        <label for="featured_image" class="block text-sm font-medium text-gray-700">Gambar Unggulan</label>
        <input 
          type="file" 
          id="featured_image" 
          name="featured_image" 
          accept="image/*"
          class="mt-1 block w-full text-sm text-gray-600"
        >
      </div>

      <div class="flex items-center gap-3">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Simpan</button>
        <a href="index.php" class="text-sm text-gray-600 hover:underline">Batal</a>
      </div>
    </form>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    tinymce.init({
      selector: '#editor',
      height: 400,
      plugins: 'image link media table lists code',
      toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | code',
      menubar: false
    });

    var form = document.getElementById('infoForm');
    if (form) {
        form.addEventListener('submit', function() {
            tinymce.triggerSave(); 
        });
    }
});
</script>





<?php
session_start();
include __DIR__ . '/sidebar_admin.php';
require_once __DIR__ . '/../../app/db.php';

// Pastikan hanya admin atau user yang login bisa mengakses
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], ['admin', 'user'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Ambil semua pesan
$query = "SELECT * FROM contacts ORDER BY created_at DESC";
$result = mysqli_query($connect, $query);
if (!$result) {
    die("Query Error: " . mysqli_error($connect));
}
?>

<main class="ml-30 min-h-screen p-8 bg-gray-50">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Pesan Masuk</h1>

        <?php if(mysqli_num_rows($result) > 0): ?>
            <div class="space-y-4 max-h-[70vh] overflow-y-auto pr-2">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="bg-rose-400 p-5 rounded-lg shadow-md border border-gray-100 hover:shadow-lg transition-all duration-200">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-2">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                <span class="font-semibold text-gray-700"><?= htmlspecialchars($row['nama']) ?></span>
                                <span class="text-gray-500 text-sm">&lt;<?= htmlspecialchars($row['email']) ?>&gt;</span>
                            </div>
                            <div class="text-gray-400 text-xs"><?= date('d M Y H:i', strtotime($row['created_at'])) ?></div>
                        </div>
                        <div class="text-gray-700 mt-2 whitespace-pre-line"><?= htmlspecialchars($row['message']) ?></div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500 text-center mt-6">Belum ada pesan masuk.</p>
        <?php endif; ?>
    </div>
</main>


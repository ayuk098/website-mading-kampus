<?php
include __DIR__ . '/_header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-10">
  <h2 class="text-2xl font-semibold mb-2 text-gray-800">Kontak Kami</h2>
  <p class="text-sm text-gray-600 mb-6">
    Punya pertanyaan, saran, atau kritik untuk mading? Kirimkan pesanmu di bawah.
  </p>

  <!-- Alert Sukses / Error -->
  <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">
      Pesan kamu sudah terkirim, terima kasih!
    </div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="mb-4 p-3 rounded bg-red-100 text-red-800 border border-red-200">
      <?= htmlspecialchars($_GET['error']) ?>
    </div>
  <?php endif; ?>

  <!-- Grid: Form + Info Kontak -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

    <!-- Form Kontak -->
    <form action="../app/proses_contact.php" method="POST" class="bg-white p-10 rounded-lg shadow space-y-6">
      <div>
        <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-rose-200"
        />
      </div>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" id="email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-rose-200"
        />
      </div>

      <div>
        <label for="message" class="block text-sm font-medium text-gray-700">Pesan</label>
        <textarea
          name="message"
          id="message"
          rows="5"
          required
          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-rose-200"
        ></textarea>
      </div>

      <div class="flex items-center gap-3">
        <button type="submit" class="bg-rose-200 text-rose-900 px-4 py-2 rounded hover:bg-rose-300 transition">
          Kirim Pesan
        </button>
        <button type="reset" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-900 transition">
          Reset
        </button>
      </div>
    </form>

    <!-- Info Kontak -->
    <aside class="bg-white p-6 rounded-lg shadow space-y-4">
      <div>
        <h3 class="font-semibold text-gray-800 mb-3">Info Kontak</h3>
        <p class="text-sm text-gray-600 mb-2"> Email    : <a href="mailto:admin@gmail.com" class="text-rose-600 hover:underline">etminmadingupn@gmail.com</a>
        </p>
        <p class="text-sm text-gray-600 mb-2"> Telepon  : <a href="tel:+62123456789" class="text-rose-600 hover:underline">+62 123 456 789</a>
        </p>
        <p class="text-sm text-gray-600 mb-4">Alamat    : Jl. Babarsari Jl. Tambak Bayan No.2, Janti, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281</p>
      </div>

      <div>
        <h3 class="font-semibold text-gray-800 mb-3">Lokasi Kami</h3>
        <div class="w-full h-64 rounded overflow-hidden">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4174.40327142823!2d110.41204501083605!3d-7.782149077184606!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a599155555555%3A0x536eb168b1dca148!2sUniversitas%20Pembangunan%20Nasional%20%22Veteran%22%20Yogyakarta%20-%20Kampus%202%20Babarsari!5e1!3m2!1sid!2sid!4v1761570755800!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            width="100%"
            height="100%"
            style="border:10;"
            allowfullscreen=""
            loading="lazy"
          ></iframe>
        </div>
      </div>
    </aside>
  </div>
</div>

<?php include __DIR__ . '/_footer.php'; ?>

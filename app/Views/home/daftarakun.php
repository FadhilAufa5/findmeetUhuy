<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Find Meet</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="container mx-auto max-w-4xl bg-white rounded-lg shadow-lg flex overflow-hidden">
    <!-- Left Panel -->
    <div class="left-panel bg-blue-600 text-white flex flex-col items-center justify-center p-10 w-1/2">
      <h2 class="text-3xl font-bold mb-6 text-center">Ayo Bergabung dengan <span class="text-yellow-300">FindMeet!</span></h2>
      <img src="<?= base_url('img/icon.png') ?>" alt="logo" class="w-40 h-40 object-contain" />
    </div>

    <!-- Right Panel -->
    <div class="right-panel p-10 w-1/2">
      <p class="text-right text-sm text-gray-600 mb-2">
        Sudah punya akun? 
        <a href="<?= base_url('masukakun') ?>" class="text-blue-600 hover:underline">Masuk</a>
      </p>

      <h3 class="text-2xl font-semibold mb-3">Buat Akun FindMeet</h3>
      <p class="text-gray-600 mb-6">Silakan isi form berikut untuk melanjutkan.</p>

      <form action="<?= base_url('masukakun/save')?>" method="post" class="space-y-5">
      <?= csrf_field() ?>
        <input
          type="text"
          name="nama_lengkap"
          placeholder="Nama Lengkap"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <input
          type="email"
          name="email"
          placeholder="Email"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <input
          type="password"
          name="password"
          placeholder="Password"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <input
          type="password"
          placeholder="Konfirmasi Password"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
        />

        <label class="inline-flex items-center space-x-2 text-gray-700">
          <input type="checkbox" class="form-checkbox h-5 w-5 text-blue-600" />
          <span>Ingat saya</span>
        </label>

        <button
          type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded transition-colors"
        >
          Daftar
        </button>
      </form>
    </div>
  </div>

</body>
</html>

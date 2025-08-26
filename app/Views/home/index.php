<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Find Meet</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-[Poppins] text-gray-800 bg-white">

  <!-- Navbar -->
<nav class="bg-white shadow-md px-6 py-4">
  <div class="max-w-7xl mx-auto flex items-center justify-between">
    <div class="text-2xl font-bold text-blue-600">FindMeet</div>

    <!-- Mobile menu button -->
    <button id="menu-toggle" class="md:hidden focus:outline-none text-gray-600">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <!-- Desktop Menu -->
    <div class="hidden md:flex items-center gap-6">
      <ul class="flex gap-4">
        <li><a href="<?= base_url('Tentang') ?>" class="text-gray-700 hover:text-blue-600">Tentang</a></li>
        <li><a href="<?= base_url('Kemitraan') ?>" class="text-gray-700 hover:text-blue-600">Kemitraan</a></li>
      </ul>
      <div class="flex gap-3">
        <button class="border border-blue-500 text-blue-500 px-4 py-2 rounded hover:bg-blue-50 transition"
                onclick="window.location.href='<?= base_url('masukakun')?>'">Masuk</button>
        <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition"
                onclick="window.location.href='<?= base_url('Daftarakun')?>'">Daftar</button>
      </div>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="md:hidden hidden flex-col gap-4 mt-4 px-2">
    <a href="<?= base_url('Tentang') ?>" class="block text-gray-700 hover:text-blue-600">Tentang</a>
    <a href="<?= base_url('Kemitraan') ?>" class="block text-gray-700 hover:text-blue-600">Kemitraan</a>
    <button class="w-full border border-blue-500 text-blue-500 px-4 py-2 rounded hover:bg-blue-50 transition mt-2"
            onclick="window.location.href='<?= base_url('Masukakun')?>'">Masuk</button>
    <button class="w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition mt-2"
            onclick="window.location.href='<?= base_url('Daftarakun')?>'">Daftar</button>
  </div>
</nav>


  <!-- WhatsApp Button -->
  <a href="https://wa.me/6289614247311" target="_blank" class="fixed bottom-6 right-6 w-14 h-14">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp Icon" class="w-full h-full">
  </a>

  <!-- Hero Section -->
  <section class="py-16 px-6 bg-gray-50">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 items-center">
      <div class="space-y-4 animate-slide-in-left">
        <span class="text-sm text-green-600 font-semibold uppercase">#1 Platform Pertemuan Terbaik</span>
        <h1 class="text-4xl font-bold leading-tight">
          Temukan Acara <span class="text-blue-500">Menarik</span> di Platform Pertemuan <span class="text-blue-500">Terbaik</span>
        </h1>
        <p class="text-gray-600">Dapatkan berbagai informasi acara yang menarik untuk meningkatkan pengetahuan dan keterampilan melalui seminar dan webinar dengan pembicara yang profesional dalam satu platform.</p>
        <button class="bg-white text-blue-500 border border-blue-500 px-6 py-2 rounded hover:bg-blue-50 transition" onclick="window.location.href='<?= base_url('Daftarakun')?>'">Gabung Sekarang</button>
      </div>
      <div class="animate-slide-in-right">
    
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-white border-t mt-10">
    <div class="border-t border-gray-200"></div>
    <div class="max-w-7xl mx-auto py-10 px-6 grid md:grid-cols-3 gap-8">
      <div>
        <div class="text-2xl font-bold text-blue-600 mb-4">FindMeet</div>
        <p class="text-sm text-gray-600">
          Jl. Rangga Gading No.01,<br>
          Gudang, Kecamatan Bogor Tengah,<br>
          Kota Bogor, Jawa Barat 16123
        </p>
      </div>
      <div>
        <h3 class="text-lg font-semibold mb-2">Temukan Seminar dan Webinar dalam Satu Platform</h3>
        <ul class="text-sm text-gray-600 space-y-1">
          <li><a href="#about" class="hover:underline">Tentang Kami</a></li>
          <li><a href="#contact" class="hover:underline">Hubungi Kami</a></li>
        </ul>
      </div>
      <div>
        <h3 class="text-lg font-semibold mb-2">Sosial Media Kami</h3>
        <div class="flex space-x-4">
          <a href="https://wa.me/6289614247311"><img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" class="w-6 h-6"></a>
          <a href="https://www.instagram.com/findmeet.id/"><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="Instagram" class="w-6 h-6"></a>
          <a href="https://t.me/FindMeet10"><img src="https://upload.wikimedia.org/wikipedia/commons/8/83/Telegram_2019_Logo.svg" alt="Telegram" class="w-6 h-6"></a>
        </div>
      </div>
    </div>
    <div class="bg-gray-100 text-center py-4 text-sm text-gray-500">
      © 2024 FindMeet. All Rights Reserved
    </div>
  </footer>

  <!-- Custom Animations -->
  <style>
    @keyframes slide-in-left {
      from { opacity: 0; transform: translateX(-50px); }
      to { opacity: 1; transform: translateX(0); }
    }
    @keyframes slide-in-right {
      from { opacity: 0; transform: translateX(50px); }
      to { opacity: 1; transform: translateX(0); }
    }
    .animate-slide-in-left {
      animation: slide-in-left 0.8s ease-out both;
    }
    .animate-slide-in-right {
      animation: slide-in-right 0.8s ease-out both;
    }
  </style>

<script>
  const toggle = document.getElementById("menu-toggle");
  const menu = document.getElementById("mobile-menu");

  toggle.addEventListener("click", () => {
    menu.classList.toggle("hidden");
  });
</script>

</body>
</html>

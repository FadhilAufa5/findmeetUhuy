<?= $this->extend('template/index') ?>

<?= $this->section('content') ?>

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: {
      extend: {
        colors: {
          primary: '#2563eb', // contoh warna utama
        },
      }
    }
  }
</script>

<div class="bg-white dark:bg-gray-900 py-4 border-b dark:border-gray-700">
  <div class="container mx-auto px-4 flex justify-between items-center mb-4">
    <h1 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">Kelola <?= $title; ?></h1>
    <div class="flex items-center">
      <nav class="text-sm text-gray-500 dark:text-gray-400 space-x-2">
        <a href="<?= base_url(); ?>" class="hover:underline text-blue-600 dark:text-blue-400">Home</a>
        <span>/</span>
        <span>Kelola <?= $title; ?></span>
      </nav>
      <button id="darkToggle" class="ml-4 p-2 rounded bg-gray-200 dark:bg-gray-700">🌓</button>
    </div>
  </div>
</div>

<section class="py-6 bg-gray-50 dark:bg-gray-800">
  <div class="container mx-auto px-4">
    <div class="mb-4">
      <a href="<?= base_url($link . '/new'); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">New</a>
    </div>
    <div class="bg-white dark:bg-gray-900 shadow rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 text-lg font-medium text-gray-700 dark:text-gray-200">
        Kelola <?= $title; ?>
      </div>
      <div class="p-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left" id="table2">
          <thead class="bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-400 uppercase text-xs">
            <tr>
              <th class="px-4 py-2">No</th>
              <th class="px-4 py-2">Image</th>
              <th class="px-4 py-2">Username</th>
              <th class="px-4 py-2">Name</th>
              <th class="px-4 py-2">Role</th>
              <th class="px-4 py-2">Email</th>
              <th class="px-4 py-2">Active</th>
              <th class="px-4 py-2">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-gray-700 dark:text-gray-300">
            <?php $a=1; foreach ($data as $d): ?>
              <tr class="hover:bg-gray-100 dark:hover:bg-gray-700">
                <td class="px-4 py-2"><?= $a++; ?></td>
                <td class="px-4 py-2">
                  <img src="<?= base_url(); ?>public/assets/uploads/users/<?= $d['image']; ?>" alt=""
                    class="w-16 h-16 object-cover rounded">
                </td>
                <td class="px-4 py-2"><?= $d['username']; ?></td>
                <td class="px-4 py-2"><?= $d['name']; ?></td>
                <td class="px-4 py-2"><?= $d['title']; ?></td>
                <td class="px-4 py-2"><?= $d['email']; ?></td>
                <td class="px-4 py-2">
                  <a class="toggle-btn inline-block w-12 h-6 bg-red-500 rounded-full relative transition-colors duration-300"
                     data-active="<?= $d['is_active']; ?>"
                     href="<?= base_url($link . '/active/' . $d['id'] . '/' . ($d['is_active']==1 ? 0:1)); ?>">
                    <span class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-300"></span>
                  </a>
                </td>
                <td class="px-4 py-2 space-y-1">
                  <a class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs inline-block" 
                     href="<?= base_url($link . '/' . $d['id'] . '/edit'); ?>">Edit</a>
                  <form class="inline-block" action="<?= base_url($link . '/' . $d['id']); ?>" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="_method" value="DELETE"/>
                    <button type="button" onclick="deleteTombol(this)"
                      class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                      Delete
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- Modal -->
<div id="modalDelete" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center">
  <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-sm">
    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Konfirmasi Hapus</h2>
    <p class="text-gray-600 dark:text-gray-300 mb-6">Apakah Anda yakin ingin menghapus data ini?</p>
    <div class="flex justify-end space-x-3">
      <button id="cancelBtn" class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">Batal</button>
      <button id="confirmBtn" class="px-4 py-2 bg-red-600 text-white hover:bg-red-700 rounded">Hapus</button>
    </div>
  </div>
</div>

<script>
  // Dark mode
  (() => {
    const root = document.documentElement;
    const toggle = document.getElementById('darkToggle');
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      root.classList.add('dark');
    }
    toggle.addEventListener('click', () => {
      if (root.classList.toggle('dark')) localStorage.theme = 'dark';
      else delete localStorage.theme;
    });
  })();

  // Setup toggle animations
  document.querySelectorAll('.toggle-btn').forEach(btn => {
    const dot = btn.querySelector('.dot');
    const isActive = btn.dataset.active === '1';
    if (isActive) {
      btn.classList.replace('bg-red-500', 'bg-green-500');
      dot.style.transform = 'translateX(1.5rem)';
    }
  });

  // Modal delete
  let currentForm = null;
  function deleteTombol(el) {
    currentForm = el.closest('form');
    document.getElementById('modalDelete').classList.remove('hidden');
  }
  document.getElementById('cancelBtn').addEventListener('click', () => {
    document.getElementById('modalDelete').classList.add('hidden');
    currentForm = null;
  });
  document.getElementById('confirmBtn').addEventListener('click', () => {
    if (currentForm) currentForm.submit();
  });
</script>
<?= $this->endSection('content') ?>

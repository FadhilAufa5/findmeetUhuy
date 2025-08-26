<?= $this->extend('template/index') ?>

<?= $this->section('content') ?>
<script src="https://cdn.tailwindcss.com"></script>

<!-- Content Header -->
<div class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 py-4 mb-6">
  <div class="container mx-auto px-4">
    <div class="flex flex-col md:flex-row justify-between items-center">
      <h1 class="text-2xl font-semibold text-blue-600 dark:text-blue-400 flex items-center space-x-2">
        <i class="fas fa-calendar-alt"></i>
        <span>Kelola <?= $title; ?></span>
      </h1>
      <ol class="flex items-center space-x-2 mt-4 md:mt-0 text-sm text-gray-600 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 px-4 py-2 rounded">
        <li><a href="<?= base_url(); ?>" class="hover:underline text-blue-500">Home</a></li>
        <li>/</li>
        <li class="text-gray-800 dark:text-white">Kelola <?= $title; ?></li>
      </ol>
    </div>
  </div>
</div>

<!-- Main content -->
<section class="py-6 bg-gray-50 dark:bg-gray-900">
  <div class="container mx-auto px-4">
    <div class="mb-4">
      <a href="<?= base_url($link . '/new'); ?>" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white text-sm px-4 py-2 rounded shadow">
        <i class="fas fa-plus-circle mr-2"></i> Tambah Event Baru
      </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-auto">
      <div class="bg-blue-600 text-white px-6 py-3 text-lg font-medium flex items-center space-x-2">
        <i class="fas fa-table"></i>
        <span>Tabel Event</span>
      </div>
      <div class="p-4">
        <table class="min-w-full table-auto text-sm text-left border border-gray-200 dark:border-gray-700">
          <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">
            <tr>
              <th class="px-3 py-2">No</th>
              <th class="px-3 py-2">Poster</th>
              <th class="px-3 py-2">Nama Event</th>
              <th class="px-3 py-2">Kategori</th>
              <th class="px-3 py-2">Lokasi</th>
              <th class="px-3 py-2">Tanggal</th>
              <th class="px-3 py-2">Jam Mulai</th>
              <th class="px-3 py-2">Jam Selesai</th>
              <th class="px-3 py-2">Harga</th>
              <th class="px-3 py-2">Deskripsi</th>
              <th class="px-3 py-2">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-gray-800 dark:text-gray-200">
            <?php $no = 1; foreach ($data as $d): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-3 py-2"><?= $no++; ?></td>
                <td class="px-3 py-2">
                  <img src="<?= base_url('uploads/posters/' . $d['poster']); ?>" width="80" height="80" alt="Poster" class="rounded shadow-sm">
                </td>
                <td class="px-3 py-2 font-semibold"><?= esc($d['name']); ?></td>
                <td class="px-3 py-2">
                  <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-800 dark:text-blue-100">
                    <?= esc($d['category']); ?>
                  </span>
                </td>
                <td class="px-3 py-2">
                  <i class="fas fa-map-marker-alt text-red-500 mr-1"></i><?= esc($d['location']); ?>
                </td>
                <td class="px-3 py-2">
                  <i class="far fa-calendar-alt mr-1"></i><?= esc($d['date']); ?>
                </td>
                <td class="px-3 py-2"><?= esc($d['start_time']); ?></td>
                <td class="px-3 py-2"><?= esc($d['end_time']); ?></td>
                <td class="px-3 py-2 text-green-600 dark:text-green-400 font-bold">
                  Rp <?= number_format($d['price'], 0, ',', '.'); ?>
                </td>
                <td class="px-3 py-2"><?= word_limiter(strip_tags($d['description']), 10); ?></td>
                <td class="px-3 py-2 space-y-1">
                  <a href="<?= base_url($link . '/' . $d['id'] . '/edit'); ?>"
                     class="inline-flex items-center bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 text-xs rounded shadow mb-1">
                    <i class="fas fa-edit mr-1"></i> Edit
                  </a>
                  <form action="<?= base_url($link . '/' . $d['id']); ?>" method="post" class="inline-block">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit"
                            onclick="return confirm('Yakin ingin menghapus event ini?')"
                            class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-2 py-1 text-xs rounded shadow">
                      <i class="fas fa-trash-alt mr-1"></i> Delete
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

<?= $this->endSection('content') ?>

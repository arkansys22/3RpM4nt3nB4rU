<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Gaji Saya - <?= date('F Y', strtotime($periode . '-01')) ?></title>
    <link rel="icon" href="<?= favicon_url() ?>" type="image/x-icon">
    <link href="<?php echo base_url()?>assets/backend/style.css" rel="stylesheet" type="text/css"/>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body
    x-data="{ page: 'dashboard', 'loaded': true, 'darkMode': true, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }"
    x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode'));
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
    :class="{'dark text-bodydark bg-boxdark-2': darkMode === true}"
  >
  <!-- ===== Preloader Start ===== -->
  <div x-show="loaded" x-init="window.addEventListener('DOMContentLoaded', () => {setTimeout(() => loaded = false, 500)})" class="fixed left-0 top-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black">
    <div class="h-16 w-16 animate-spin rounded-full border-4 border-solid border-primary border-t-transparent">
    </div>
  </div>
  <!-- ===== Preloader End ===== -->
  <!-- ===== Page Wrapper Start ===== -->
  <div class="flex h-screen overflow-hidden">
    <?php $this->load->view('backend/sidebar')?>

    <!-- ===== Content Area Start ===== -->
    <div class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden">
      <?php $this->load->view('backend/header')?>

      <!-- ===== Main Content Start ===== -->
      <main>
        <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
          <div class="grid grid-cols-12 gap-4 md:gap-6 2xl:gap-9">
            <div class="col-span-12 rounded-sm border border-stroke bg-white px-5 pb-5 pt-7.5 shadow-default dark:border-strokedark dark:bg-boxdark sm:px-7.5">
                <div class="flex justify-between items-center mb-4">
                <h1 class="text-xl sm:text-2xl font-bold">Rekap Gaji Saya</h1>
                <a href="<?= site_url('panel') ?>" class="flex items-center gap-2 bg-blue-500 text-white p-3 rounded-md hover:bg-blue-700 focus:outline-none">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                  </svg>
                </a>
                </div>

                <!-- Navigasi bulan -->
                <div class="flex items-center justify-between mb-5 gap-3">
                  <a href="<?= site_url('gaji-saya/' . $periode_sebelumnya) ?>" class="bg-gray-200 dark:bg-neutral-700 text-gray-700 dark:text-gray-200 px-3 sm:px-4 py-2 rounded-md hover:bg-gray-300 dark:hover:bg-neutral-600 text-sm whitespace-nowrap">
                    &laquo; <span class="hidden sm:inline"><?= date('F Y', strtotime($periode_sebelumnya . '-01')) ?></span>
                  </a>

                  <form method="get" onsubmit="return false;">
                    <input
                      type="month"
                      value="<?= $periode ?>"
                      class="border border-stroke dark:border-strokedark rounded-md px-3 py-2 dark:bg-boxdark dark:text-white"
                      onchange="window.location.href = '<?= site_url('gaji-saya/') ?>' + this.value"
                    >
                  </form>

                  <a href="<?= site_url('gaji-saya/' . $periode_berikutnya) ?>" class="bg-gray-200 dark:bg-neutral-700 text-gray-700 dark:text-gray-200 px-3 sm:px-4 py-2 rounded-md hover:bg-gray-300 dark:hover:bg-neutral-600 text-sm whitespace-nowrap">
                    <span class="hidden sm:inline"><?= date('F Y', strtotime($periode_berikutnya . '-01')) ?></span> &raquo;
                  </a>
                </div>

                <div class="p-4 sm:p-5 rounded-lg bg-white dark:bg-neutral-800 shadow-md">
                  <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Detail Gaji - <?= date('F Y', strtotime($periode . '-01')) ?></p>

                  <?php if (empty($detail_gaji)): ?>
                    <div class="p-6 text-center text-sm text-gray-700 dark:text-gray-400">
                      Anda belum memiliki kategori salary. Hubungi Finance/Admin untuk pengaturannya.
                    </div>
                  <?php else: ?>
                    <div class="overflow-x-auto">
                      <table class="min-w-full text-left text-sm">
                        <thead class="text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-neutral-600">
                          <tr>
                            <th class="py-2 pr-3">Kategori</th>
                            <th class="py-2 pr-3">Perhitungan</th>
                            <th class="py-2 text-right">Jumlah</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($detail_gaji as $d): ?>
                            <tr class="border-b border-gray-100 dark:border-neutral-700 align-top">
                              <td class="py-2 pr-3 text-gray-800 dark:text-gray-200">
                                <?= $d['nama_kategori'] ?>
                                <span class="block text-xs text-gray-400"><?= $d['satuan_gaji'] ?></span>
                              </td>
                              <td class="py-2 pr-3 text-gray-500 dark:text-gray-400"><?php $this->load->view('backend/_rincian_hadir', ['d' => $d]); ?></td>
                              <td class="py-2 text-right font-medium text-gray-800 dark:text-gray-200 whitespace-nowrap">Rp <?= number_format($d['jumlah'], 0, ',', '.') ?></td>
                            </tr>
                          <?php endforeach; ?>
                          <tr>
                            <td colspan="2" class="py-2 pr-3 font-semibold text-gray-800 dark:text-gray-200">Total</td>
                            <td class="py-2 text-right font-semibold text-gray-800 dark:text-gray-200 whitespace-nowrap">Rp <?= number_format($total_gaji_periode, 0, ',', '.') ?></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  <?php endif; ?>
                </div>
            </div>
          </div>
        </div>
      </main>
      <!-- ===== Main Content End ===== -->
    </div>
    <!-- ===== Content Area End ===== -->
  </div>
  <script defer src="<?php echo base_url()?>assets/backend/bundle.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pricelist</title>
    <link rel="icon" href="<?= favicon_url() ?>" type="image/x-icon">
    <link href="<?php echo base_url()?>assets/backend/style.css" rel="stylesheet" type="text/css"/>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body
    x-data="{ page: 'projects', 'loaded': true, 'darkMode': true, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }"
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
              <h1 class="text-2xl font-bold mb-4">Edit Pricelist</h1>
              <form action="<?= site_url('potensial-clients-pricelist/update/'.$pc->data_pricelist_idsession) ?>" method="post" class="bg-white p-6 shadow-md rounded">
              <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <label class="block mb-2">Judul</label>
                <input type="text" name="judul" value="<?= $pc->data_pricelist_judul ?>" class="w-full px-4 py-2 border rounded mb-4" required>

                <label class="block mb-2">Harga</label>
                <input type="text" name="harga" id="formattedNumber" value="<?= number_format($pc->data_pricelist_harga ?? 0, 0, ',', '.') ?>" class="w-full px-4 py-2 border rounded mb-4" oninput="formatNumber(this)" required>

                <label class="block mb-2">HargaPromo</label>
                <input type="text" name="promo" id="formattedNumber" value="<?= number_format($pc->data_pricelist_hargapromo  ?? 0, 0, ',', '.') ?>" class="w-full px-4 py-2 border rounded mb-4" oninput="formatNumber(this)" required>

                <label class="block mb-2">Diskon Max</label>
                <input type="text" name="diskon" id="formattedNumber" value="<?= number_format($pc->data_pricelist_diskonmax ?? 0, 0, ',', '.') ?>" class="w-full px-4 py-2 border rounded mb-4" oninput="formatNumber(this)" required>

                <label class="block mb-2">Deskripsi</label>
                <textarea name="deskripsi" class="w-full px-4 py-2 border rounded mb-4" rows="15" required><?= $pc->data_pricelist_deskripsi?></textarea>

                <label class="block mb-2">Kategori</label>
                <select name="kategori" class="w-full px-4 py-2 border rounded mb-4" required>
                    <option value="">---</option>
                    <option value="MC" <?= $pc->data_pricelist_type == 'MC' ? 'selected' : '' ?> >MC</option>
                    <option value="WP dan WO" <?= $pc->data_pricelist_type == 'WP dan WO' ? 'selected' : '' ?> >WP dan WO</option>
                    <option value="Dokumentasi" <?= $pc->data_pricelist_type == 'Dokumentasi' ? 'selected' : '' ?> >Dokumentasi</option>
                    <option value="Dekorasi" <?= $pc->data_pricelist_type == 'Dekorasi' ? 'selected' : '' ?> >Dekorasi</option>
                    <option value="Catering" <?= $pc->data_pricelist_type == 'Catering' ? 'selected' : '' ?> >Catering</option>
                    <option value="Entertainment" <?= $pc->data_pricelist_type == 'Entertainment' ? 'selected' : '' ?> >Entertainment</option>
                    <option value="Makeup & Busana" <?= $pc->data_pricelist_type == 'Makeup & Busana' ? 'selected' : '' ?> >Makeup & Busana</option>
                    <option  value="Venue Pernikahan" <?= $pc->data_pricelist_type == 'Venue Pernikahan' ? 'selected' : '' ?> >Venue Pernikahan</option>
                    <option value="Souvenir" <?= $pc->data_pricelist_type == 'Souvenir' ? 'selected' : '' ?> >Souvenir</option>
                    <option  value="Paket Pernikahan" <?= $pc->data_pricelist_type == 'Paket Pernikahan' ? 'selected' : '' ?> >Paket Pernikahan</option>
                    <option  value="Paket Wedding Organizer" <?= $pc->data_pricelist_type == 'Paket Wedding Organizer' ? 'selected' : '' ?> >Paket Wedding Organizer</option>
                    <option  value="Paket Lamaran" <?= $pc->data_pricelist_type == 'Paket Lamaran' ? 'selected' : '' ?> >Paket Lamaran</option>
                    <option  value="Paket Wedding Gedung" <?= $pc->data_pricelist_type == 'Paket Wedding Gedung' ? 'selected' : '' ?> >Paket Wedding Gedung</option>
                    <option  value="Paket Wedding Rumah" <?= $pc->data_pricelist_type == 'Paket Wedding Rumah' ? 'selected' : '' ?> >Paket Wedding Rumah</option>
                </select>

                <label class="block mb-2">Link di Web Mantenbaru</label>
                <input type="text" name="urlweb" value="<?= $pc->data_pricelist_url ?>" class="w-full px-4 py-2 border rounded mb-4">

                <label class="block mb-2">Visibilitas</label>
                <select name="visibilitas" class="w-full px-4 py-2 border rounded mb-4" required>
                    <option value="">---</option>
                    <option value="Public" <?= $pc->data_pricelist_visibilitas == 'Public' ? 'selected' : '' ?> >Public</option>
                    <option value="Private" <?= $pc->data_pricelist_visibilitas == 'Private' ? 'selected' : '' ?> >Private</option>
                </select>        

                
                <div class="flex flex-col sm:flex-row justify-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded w-full hover:bg-blue-600 sm:w-24 mb-2 sm:mb-0 text-center">Update</button>
                <a href="<?= site_url('potensial-clients-pricelist/lihat/'.$pc->data_pricelist_idsession) ?>" class="sm:ml-2 bg-gray-500 text-white px-4 py-2 rounded w-full hover:bg-gray-600 sm:w-24 text-center">Batal</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </main>
      <!-- ===== Main Content End ===== -->
    </div>
    <!-- ===== Content Area End ===== -->
  </div>
  <script>
    function formatNumber(input) {
        let value = input.value.replace(/\D/g, ''); // Hanya angka
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // Tambah titik setiap 3 digit
        input.value = value;
    }
  </script>
  <script defer src="<?php echo base_url()?>assets/backend/bundle.js"></script>
</body>
</html>

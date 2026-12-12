<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi Crew</title>
    <link rel="icon" href="<?= favicon_url() ?>" type="image/x-icon">
    <link href="<?php echo base_url()?>assets/backend/style.css" rel="stylesheet" type="text/css"/>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body
    x-data="{ page: 'project', 'loaded': true, 'darkMode': true, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }"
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
              <h1 class="text-2xl font-bold mb-4">Edit Crew <?= $project->project_name ?> <?= $project->event_date ?> | <?= $project->location ?></h1>
              <form action="<?= site_url('finance-project/update2/' . $project->id_session . '/' . $transaction->id_session) ?>" method="post" enctype="multipart/form-data" class="bg-white p-6 shadow-md rounded">
              <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                <input type="hidden" name="project_id_session" value="<?= $project->id_session ?>">

                <label class="block mb-2">Nama Transaksi Crew</label>
                <input type="text" name="nama_transaksi" class="w-full px-4 py-2 border rounded mb-4" value="<?= $transaction->nama_transaksi ?>" required>

                <label class="block mb-2">Pilih Crew</label>
                <select name="detail" class="w-full px-4 py-2 border rounded mb-4" required> 
                        <option value="-">-</option>
                        <?php foreach ($crews as $p): ?>
                            <option value="<?= $p['id_session'] ?>" <?= $transaction->detail == $p['id_session'] ? 'selected' : '' ?>>
                                <?= $p['role'] ?> - <?= $p['crew_name'] ?>
                            </option>
                        <?php endforeach; ?>
                  </select>

                <label class="block mb-2">Tanggal Transaksi</label>
                <input type="date" name="event_date" class="w-full px-4 py-2 border rounded mb-4" value="<?= $transaction->tanggal_transaksi ?>" required>

                <label class="block mb-2">Nominal</label>
                <input type="text" id="formattedNumber" value="<?= number_format($transaction->nominal_transaksi ?? 0, 0, ',', '.') ?>" class="w-full px-4 py-2 border rounded mb-4" oninput="formatNumber(this)" name="value" required>

                <label class="block mb-2">Metode Pembayaran</label>
                <select name="metode" class="w-full px-4 py-2 border rounded mb-4" required>
                    <option>-- Pilihan Metode Pembayaran --</option>
                    <option value="Transfer" <?= $transaction->metode_transaksi == 'Transfer' ? 'selected' : '' ?>>Transfer Bank</option>
                    <option value="Cash" <?= $transaction->metode_transaksi == 'Cash' ? 'selected' : '' ?>>Cash</option>
                </select>

                <label class="block mb-2">Kategori</label>
                <div id="kategoriBox" class="relative mb-4">
                <button type="button" id="kategoriTombol" class="flex w-full items-center justify-between px-4 py-2 border rounded text-left"><span id="kategoriTeks">-</span><span class="ml-2 text-xs">&#9660;</span></button>
                <div id="kategoriPanel" class="absolute left-0 right-0 z-50 mt-1 hidden rounded border bg-white shadow-lg dark:bg-boxdark">
                    <input type="text" id="kategoriCari" placeholder="Cari kategori (kode atau nama)..." autocomplete="off" class="w-full px-4 py-2 border-b outline-none bg-transparent">
                    <ul id="kategoriDaftar" class="max-h-60 overflow-y-auto"></ul>
                </div>
                <select name="kategori" id="kategoriSelect" tabindex="-1" style="position:absolute;left:0;bottom:0;width:100%;height:1px;opacity:0;pointer-events:none;" required>

                    <?php if (empty($kategori)) { ?>
                        <option value="">-- Belum di isi --</option>
                    <?php } else { ?>

                        <option value="">-- Pilih Kategori --</option>

                        <?php foreach ($kategori as $p) { 
                            $selected = ($transaction->kategori == $p['nomer_kategori']) ? 'selected' : '';
                            // Hanya kelas 6000 (Biaya) dan turunannya; kategori tersimpan tetap ditampilkan (data lama)
                            if (strpos((string) $p['nomer_kategori'], '6') !== 0 && $selected === '') { continue; }
                        ?>
                            <option <?= $selected ?> value="<?= $p['nomer_kategori'] ?>">
                                <?= $p['nomer_kategori'] ?> - <?= $p['nama_kategori'] ?>
                            </option>
                        <?php } ?>

                    <?php } ?>

                </select>
                </div>

                <?php $bukti_lama = $this->finance_project_model->bukti_by_key($project->id_session, !empty($transaction->kelompok_id) ? $transaction->kelompok_id : $transaction->id_session); $this->load->view('projectacc/_bukti_form', ['bukti_lama' => $bukti_lama]); ?>

                <div class="flex flex-col sm:flex-row justify-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded w-full hover:bg-blue-600 sm:w-24 mb-2 sm:mb-0 text-center">Update</button>
                <a href="<?= site_url('finance-project/lihat/'.$project->id_session) ?>" class="sm:ml-2 bg-gray-500 text-white px-4 py-2 rounded w-full hover:bg-gray-600 sm:w-24 text-center">Batal</a>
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
  <script defer src="<?php echo base_url()?>assets/backend/bundle.js">
  </script>
  <script>
    function formatNumber(input) {
        let value = input.value.replace(/\D/g, ''); // Hanya angka
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // Tambah titik setiap 3 digit
        input.value = value;
    }

    // Kategori dengan pencarian di dalam kotak pilihan: klik untuk membuka daftar, ketik untuk menyaring
    (function () {
        var select = document.getElementById('kategoriSelect');
        var box = document.getElementById('kategoriBox');
        var tombol = document.getElementById('kategoriTombol');
        var teks = document.getElementById('kategoriTeks');
        var panel = document.getElementById('kategoriPanel');
        var cari = document.getElementById('kategoriCari');
        var daftar = document.getElementById('kategoriDaftar');
        var semua = Array.prototype.map.call(select.options, function (o) {
            return { value: o.value, text: o.text };
        });

        function pilih(o) {
            select.value = o.value;
            teks.textContent = o.text;
            tutup();
            select.dispatchEvent(new Event('change'));
        }
        function render() {
            var q = cari.value.trim().toLowerCase();
            daftar.innerHTML = '';
            var ada = false;
            semua.forEach(function (o) {
                if (q !== '' && o.text.toLowerCase().indexOf(q) === -1) { return; }
                ada = true;
                var li = document.createElement('li');
                li.textContent = o.text;
                li.className = 'cursor-pointer px-4 py-2 hover:bg-gray-100 dark:hover:bg-meta-4' + (o.value === select.value ? ' font-semibold' : '');
                li.addEventListener('mousedown', function (e) { e.preventDefault(); pilih(o); });
                daftar.appendChild(li);
            });
            if (!ada) {
                var kosong = document.createElement('li');
                kosong.textContent = 'Kategori tidak ditemukan';
                kosong.className = 'px-4 py-2 text-gray-500';
                daftar.appendChild(kosong);
            }
        }
        function buka() { panel.classList.remove('hidden'); cari.value = ''; render(); cari.focus(); }
        function tutup() { panel.classList.add('hidden'); }

        teks.textContent = select.options[select.selectedIndex].text;
        tombol.addEventListener('click', function () { panel.classList.contains('hidden') ? buka() : tutup(); });
        cari.addEventListener('input', render);
        cari.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { tutup(); tombol.focus(); }
            if (e.key === 'Enter') {
                e.preventDefault();
                var q = cari.value.trim().toLowerCase();
                var cocok = semua.filter(function (o) { return q === '' || o.text.toLowerCase().indexOf(q) !== -1; });
                if (cocok.length) { pilih(cocok[0]); }
            }
        });
        document.addEventListener('click', function (e) { if (!box.contains(e.target)) { tutup(); } });
    })();
  </script>

</body>
</html>
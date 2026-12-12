<?php
// Pecah detail hasil form item: "Nama item (qty x harga) - catatan". Data lama (tanpa detail) -> nama transaksi jadi nama item.
$detail_raw = trim((string) ($pc->detail ?? ''));
$item_nama = $detail_raw !== '' ? $detail_raw : (string) $pc->nama_transaksi;
$item_qty = 1; $item_harga = (int) $pc->nominal_transaksi; $detail_umum = '';
if (preg_match('/^(.*) \(([0-9.,]+) x ([0-9.]+)\)(?: - (.*))?$/su', $detail_raw, $m)) {
    $item_nama = $m[1]; $item_qty = (float) str_replace(',', '.', $m[2]);
    $item_harga = (int) str_replace('.', '', $m[3]); $detail_umum = isset($m[4]) ? trim($m[4], ' -') : '';
}
// Transaksi dari form multi-item (punya kelompok_id): nama & tanggal hanya tampil, diubah lewat tombol "Ubah" di daftar.
// Data lama berdiri sendiri: nama & tanggal tetap bisa diedit di sini.
$terkunci = !empty($pc->kelompok_id);
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Operational Finance</title>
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
              <h1 class="text-2xl font-bold mb-4">Edit Operational Finance</h1>
              <?php if ($this->session->flashdata('Error')): ?>
                <div class="mb-4 p-3 rounded-md bg-red-100 text-red-700 text-sm"><?= html_escape($this->session->flashdata('Error')) ?></div>
              <?php endif; ?>
              <form action="<?= site_url('finance-operational/update/' . $pc->id_session) ?>" method="post" enctype="multipart/form-data" class="bg-white p-6 shadow-md rounded">
              <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                <label class="block mb-2">Tanggal Transaksi</label>
                <?php if ($terkunci): ?>
                <input type="hidden" name="tgl_transaksi" value="<?= html_escape($pc->tanggal_transaksi) ?>">
                <p class="mb-4 font-semibold"><?= html_escape(tgl_indo($pc->tanggal_transaksi)) ?></p>
                <?php else: ?>
                <input type="date" name="tgl_transaksi" value="<?= html_escape($pc->tanggal_transaksi) ?>" class="w-full px-4 py-2 border rounded mb-4" required>
                <?php endif; ?>

                <label class="block mb-2">Nama Transaksi</label>
                <?php if ($terkunci): ?>
                <input type="hidden" name="nama_transaksi" value="<?= html_escape($pc->nama_transaksi) ?>">
                <p class="mb-4 font-semibold"><?= html_escape($pc->nama_transaksi) ?></p>
                <?php else: ?>
                <input type="text" name="nama_transaksi" value="<?= html_escape($pc->nama_transaksi) ?>" class="w-full px-4 py-2 border rounded mb-4" required>
                <?php endif; ?>

                <label class="block mb-2 font-semibold">Item Transaksi</label>
                <div id="itemDaftar" class="mb-2"></div>
                <button type="button" id="tambahItem" class="mb-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Tambah Item</button>

                <label class="block mb-2">Detail</label>
                <textarea name="detail" class="w-full px-4 py-2 border rounded mb-4"><?= html_escape($detail_umum) ?></textarea>

                <label class="block mb-2 font-semibold">Total Transaksi</label>
                <input type="text" id="totalTransaksi" class="w-full px-4 py-2 border rounded mb-4 font-semibold bg-gray-100 dark:bg-meta-4" value="Rp 0" readonly>

                <template id="itemTemplate">
                  <div class="item-baris mb-3 rounded border p-3">
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                      <div class="md:col-span-3">
                        <label class="block mb-1 text-sm">Kategori</label>
                        <div class="kat-box relative">
                          <button type="button" class="kat-tombol flex w-full items-center justify-between px-3 py-2 border rounded text-left"><span class="kat-teks truncate">-- Pilih Kategori --</span><span class="ml-2 text-xs">&#9660;</span></button>
                          <div class="kat-panel absolute left-0 right-0 z-50 mt-1 hidden rounded border bg-white shadow-lg dark:bg-boxdark">
                            <input type="text" class="kat-cari w-full px-3 py-2 border-b outline-none bg-transparent" placeholder="Cari kode atau nama..." autocomplete="off">
                            <ul class="kat-daftar max-h-60 overflow-y-auto"></ul>
                          </div>
                        <select name="item_kategori[]" class="item-kategori" tabindex="-1" style="position:absolute;left:0;bottom:0;width:100%;height:1px;opacity:0;pointer-events:none;" required>
                          <option value="">-- Pilih Kategori --</option>
                          <?php foreach ($kategori as $p) { ?>
                          <option value="<?= html_escape($p['nomer_kategori']) ?>"><?= html_escape($p['nomer_kategori']) ?> | <?= html_escape($p['nama_kategori']) ?></option>
                          <?php } ?>
                        </select>
                        </div>
                      </div>
                      <div class="md:col-span-3">
                        <label class="block mb-1 text-sm">Nama Item</label>
                        <input type="text" name="item_nama[]" class="w-full px-3 py-2 border rounded" required>
                      </div>
                      <div class="md:col-span-2">
                        <label class="block mb-1 text-sm">Harga Satuan</label>
                        <input type="text" name="item_harga[]" class="item-harga w-full px-3 py-2 border rounded" inputmode="numeric" required>
                      </div>
                      <div class="md:col-span-1">
                        <label class="block mb-1 text-sm">Qty</label>
                        <input type="number" name="item_qty[]" class="item-qty w-full px-3 py-2 border rounded" min="0.01" step="any" value="1" required>
                      </div>
                      <div class="md:col-span-2">
                        <label class="block mb-1 text-sm">Total</label>
                        <input type="text" class="item-total w-full px-3 py-2 border rounded bg-gray-100 dark:bg-meta-4" value="Rp 0" readonly>
                      </div>
                      <div class="md:col-span-1 flex items-end">
                        <button type="button" class="item-hapus w-full bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600">Hapus</button>
                      </div>
                    </div>

                    <!-- Hanya muncul kalau kategori item = 6201.01 (Biaya Gaji, Lembur & THR): gaji dikaitkan ke satu staff crew -->
                    <div class="item-staff-wrap mt-3 hidden md:w-1/2">
                      <label class="block mb-1 text-sm">Staff</label>
                      <select name="item_staff[]" class="w-full px-3 py-2 border rounded">
                        <option value="">- Pilih Staff -</option>
                        <?php foreach ($crew_list as $c): ?>
                        <option value="<?= html_escape($c->id_session) ?>"><?= html_escape($c->nama) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <!-- Hanya muncul kalau kategori item = 6100.02 (Biaya komisi): pilih user penerima komisi -->
                    <div class="item-komisi-wrap mt-3 hidden md:w-1/2">
                      <label class="block mb-1 text-sm">Penerima Komisi</label>
                      <select name="item_komisi[]" class="w-full px-3 py-2 border rounded">
                        <option value="">- Pilih User -</option>
                        <?php foreach (($komisi_list ?? []) as $u): ?>
                        <option value="<?= html_escape($u->id_session) ?>"><?= html_escape($u->nama) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                </template>


                <label class="block mb-2">Periode</label>
                <select name="periode" class="w-full px-4 py-2 border rounded mb-4">
                    <option value="">-</option>
                    <?php foreach (($periode ?? []) as $p): ?>
                    <option value="<?= html_escape($p['operational_acc_periode_id']) ?>"<?= isset($pc) && (string) $pc->periode === (string) $p['operational_acc_periode_id'] ? ' selected' : '' ?>><?= html_escape($p['operational_acc_periode_nama']) ?></option>
                    <?php endforeach; ?>
                </select>

                <?php $bukti_lama = $this->bukti_finance->daftar(Bukti_finance::OWNER_OPERASIONAL, !empty($pc->kelompok_id) ? $pc->kelompok_id : $pc->id_session); $this->load->view('projectacc/_bukti_form', ['bukti_lama' => $bukti_lama]); ?>

                <div class="flex flex-col sm:flex-row justify-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded w-full hover:bg-blue-600 sm:w-24 mb-2 sm:mb-0 text-center">Update</button>
                <a href="<?= site_url('finance-operational') ?>" class="sm:ml-2 bg-gray-500 text-white px-4 py-2 rounded w-full hover:bg-gray-600 sm:w-24 text-center">Batal</a>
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

    // Item transaksi: tambah/hapus baris, hitung total per item dan total transaksi
    (function () {
        var daftar = document.getElementById('itemDaftar');
        var tpl = document.getElementById('itemTemplate');
        var totalBox = document.getElementById('totalTransaksi');
        function rp(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }
        function angka(s) { return parseInt(String(s).replace(/\D/g, ''), 10) || 0; }

        function hitung() {
            var total = 0;
            daftar.querySelectorAll('.item-baris').forEach(function (b) {
                var sub = angka(b.querySelector('.item-harga').value) * (parseFloat(b.querySelector('.item-qty').value) || 0);
                b.querySelector('.item-total').value = rp(sub);
                syncKat(b);
                total += sub;
            });
            totalBox.value = rp(total);
        }
        function tambah(d) {
            var frag = tpl.content.cloneNode(true);
            if (d) {
                frag.querySelector('.item-kategori').value = d.kategori;
                frag.querySelector('[name="item_nama[]"]').value = d.nama;
                frag.querySelector('.item-harga').value = String(d.harga).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                frag.querySelector('.item-qty').value = d.qty;
                frag.querySelector('[name="item_staff[]"]').value = d.staff || '';
                frag.querySelector('[name="item_komisi[]"]').value = d.staff || '';
            }
            daftar.appendChild(frag);
            hitung();
        }
        // Kategori per item: klik untuk membuka daftar, ketik untuk menyaring
        function syncKat(row) {
            var sel = row.querySelector('.item-kategori');
            row.querySelector('.kat-teks').textContent = sel.options[sel.selectedIndex] ? sel.options[sel.selectedIndex].text : '-- Pilih Kategori --';
            // Pilihan Staff / Penerima Komisi hanya relevan untuk kategori tertentu
            row.querySelector('.item-staff-wrap').classList.toggle('hidden', sel.value !== '6201.01');
            row.querySelector('.item-komisi-wrap').classList.toggle('hidden', sel.value !== '6100.02');
        }
        function tutupSemuaKat() {
            daftar.querySelectorAll('.kat-panel').forEach(function (p) { p.classList.add('hidden'); });
        }
        function renderKat(box) {
            var sel = box.querySelector('.item-kategori');
            var ul = box.querySelector('.kat-daftar');
            var q = box.querySelector('.kat-cari').value.trim().toLowerCase();
            ul.innerHTML = '';
            var ada = false;
            Array.prototype.forEach.call(sel.options, function (o) {
                if (o.value === '' || (q !== '' && o.text.toLowerCase().indexOf(q) === -1)) { return; }
                ada = true;
                var li = document.createElement('li');
                li.textContent = o.text;
                li.dataset.value = o.value;
                li.className = 'cursor-pointer px-3 py-2 hover:bg-gray-100 dark:hover:bg-meta-4' + (o.value === sel.value ? ' font-semibold' : '');
                ul.appendChild(li);
            });
            if (!ada) {
                var kosong = document.createElement('li');
                kosong.textContent = 'Kategori tidak ditemukan';
                kosong.className = 'px-3 py-2 text-gray-500';
                ul.appendChild(kosong);
            }
        }
        function pilihKat(box, value) {
            var sel = box.querySelector('.item-kategori');
            sel.value = value;
            box.querySelector('.kat-panel').classList.add('hidden');
            syncKat(box.closest('.item-baris'));
        }
        daftar.addEventListener('click', function (e) {
            var tombol = e.target.closest('.kat-tombol');
            if (tombol) {
                var box = tombol.closest('.kat-box');
                var panel = box.querySelector('.kat-panel');
                var buka = panel.classList.contains('hidden');
                tutupSemuaKat();
                if (buka) {
                    panel.classList.remove('hidden');
                    box.querySelector('.kat-cari').value = '';
                    renderKat(box);
                    box.querySelector('.kat-cari').focus();
                }
                return;
            }
            var li = e.target.closest('.kat-daftar li');
            if (li && li.dataset.value) { pilihKat(li.closest('.kat-box'), li.dataset.value); }
        });
        daftar.addEventListener('input', function (e) {
            if (e.target.classList.contains('kat-cari')) { renderKat(e.target.closest('.kat-box')); }
        });
        daftar.addEventListener('keydown', function (e) {
            if (!e.target.classList.contains('kat-cari')) { return; }
            var box = e.target.closest('.kat-box');
            if (e.key === 'Escape') { tutupSemuaKat(); }
            if (e.key === 'Enter') {
                e.preventDefault();
                var li = box.querySelector('.kat-daftar li[data-value]');
                if (li) { pilihKat(box, li.dataset.value); }
            }
        });
        document.addEventListener('click', function (e) { if (!e.target.closest('.kat-box')) { tutupSemuaKat(); } });

        daftar.addEventListener('input', function (e) {
            if (e.target.classList.contains('item-harga')) { formatNumber(e.target); }
            hitung();
        });
        daftar.addEventListener('click', function (e) {
            if (!e.target.classList.contains('item-hapus')) { return; }
            if (daftar.querySelectorAll('.item-baris').length > 1) {
                e.target.closest('.item-baris').remove();
                hitung();
            }
        });
        document.getElementById('tambahItem').addEventListener('click', function () { tambah(); });
        tambah(<?= json_encode(["kategori" => (string) $pc->kategori, "nama" => $item_nama, "harga" => $item_harga, "qty" => $item_qty, "staff" => (string) ($pc->staff_id_session ?? '')]) ?>);
    })();
  </script>

</body>
</html>

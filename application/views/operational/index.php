<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operational Finance</title>
    <link rel="icon" href="<?= favicon_url() ?>" type="image/x-icon">
    <link href="<?php echo base_url()?>assets/backend/style.css" rel="stylesheet" type="text/css"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
</head>
<body
    x-data="{ page: 'operational', 'loaded': true, 'darkMode': true, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }"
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
              <h1 class="text-2xl font-bold mb-4">Operational Finance</h1>

              <div class="col-span-12 flex flex-wrap items-center justify-between gap-3">

                <div class="relative">
                  <!-- Tombol tambah potensial clients-->
                  <a href="<?= site_url('finance-operational/create') ?>">
                    <button class="bg-blue-500 text-white p-3 rounded-md hover:bg-blue-700 focus:outline-none">                    
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"></path>
                        </svg>                    
                    </button>
                  </a>
                 
                </div>

              </div>


              <?php
              // Sortir bulanan: ?periode=YYYY-MM (default bulan ini), ?periode=semua untuk seluruh transaksi
              $periode = (string) $this->input->get('periode');
              $semua_bulan = ($periode === 'semua');
              if (!$semua_bulan && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
                  $periode = date('Y-m');
              }
              $total_bulan = 0;
              if (!$semua_bulan) {
                  $ops = array_values(array_filter($ops, function ($o) use ($periode) {
                      return substr((string) $o->tanggal_transaksi, 0, 7) === $periode;
                  }));
              }
              foreach ($ops as $o) { $total_bulan += (float) $o->nominal_transaksi; }
              $nama_bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
              $url_op = site_url('finance-operational');
              if (!$semua_bulan) {
                  $prev = date('Y-m', strtotime($periode . '-01 -1 month'));
                  $next = date('Y-m', strtotime($periode . '-01 +1 month'));
                  $label_periode = $nama_bulan[(int) substr($periode, 5, 2)] . ' ' . substr($periode, 0, 4);
              } else {
                  $label_periode = 'Semua Bulan';
              }
              ?>
              <div class="mt-6 flex flex-wrap items-center gap-2">
                <?php if (!$semua_bulan): ?>
                  <a href="<?= $url_op . '?periode=' . $prev ?>" class="rounded-md border border-stroke px-3 py-2 text-sm hover:bg-whiter dark:border-strokedark dark:hover:bg-meta-4">&laquo; Sebelumnya</a>
                <?php endif; ?>
                <span class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-white"><?= $label_periode ?></span>
                <?php if (!$semua_bulan): ?>
                  <a href="<?= $url_op . '?periode=' . $next ?>" class="rounded-md border border-stroke px-3 py-2 text-sm hover:bg-whiter dark:border-strokedark dark:hover:bg-meta-4">Berikutnya &raquo;</a>
                <?php endif; ?>
                <input type="month" value="<?= $semua_bulan ? '' : $periode ?>" onchange="if(this.value){location.href='<?= $url_op ?>?periode='+this.value}" class="rounded-md border border-stroke px-3 py-2 text-sm dark:border-strokedark dark:bg-boxdark">
                <a href="<?= $url_op . '?periode=' . date('Y-m') ?>" class="rounded-md border border-stroke px-3 py-2 text-sm hover:bg-whiter dark:border-strokedark dark:hover:bg-meta-4">Bulan Ini</a>
                <a href="<?= $url_op . '?periode=semua' ?>" class="rounded-md border px-3 py-2 text-sm <?= $semua_bulan ? 'border-primary bg-primary text-white' : 'border-stroke hover:bg-whiter dark:border-strokedark dark:hover:bg-meta-4' ?>">Semua Bulan</a>
              </div>
              <p class="mt-3 text-sm">Total <?= $label_periode ?>: <strong>Rp <?= number_format($total_bulan, 0, ',', '.') ?></strong> (<?= count($ops) ?> transaksi)</p>
              <!-- ====== Daftar transaksi (dikelompokkan per judul, seperti Finance Project) ====== -->
              <?php
              $nama_kat = [];
              foreach ($this->Crud_m->view_ordering('operational_kategori', 'nomer_kategori', 'asc') as $k) {
                  $nama_kat[$k['nomer_kategori']] = $k['nama_kategori'];
              }
              // Satu simpan form = satu judul dengan beberapa item (kolom kelompok_id sama); baris tanpa kelompok_id tampil sendiri
              $grup = [];
              foreach ($ops as $o) {
                  $k = !empty($o->kelompok_id) ? $o->kelompok_id : 's_' . $o->id_session;
                  $grup[$k][] = $o;
              }
              // Gambar bukti per transaksi (kunci = kelompok_id, atau id_session untuk transaksi tunggal)
              $bukti_map = $this->bukti_finance->peta(Bukti_finance::OWNER_OPERASIONAL);
              $tampil_bukti = function ($key) use ($bukti_map) {
                  if (empty($bukti_map[$key])) { return ''; }
                  $h = '<div class="mt-2 flex flex-wrap gap-1 font-normal">';
                  foreach ($bukti_map[$key] as $b) {
                      $u = html_escape(base_url('assets/uploads/bukti_finance/' . $b->file_name));
                      $h .= '<a href="' . $u . '" target="_blank" rel="noopener" title="Lihat bukti"><img src="' . $u . '" alt="Bukti" loading="lazy" class="h-10 w-10 rounded border object-cover"></a>';
                  }
                  return $h . '</div>';
              };
              ?>
              <div class="mt-4 mb-3">
                <input type="text" id="cariOperational" placeholder="Cari transaksi, item, atau kategori..." class="w-full md:w-1/3 rounded-md border border-stroke px-3 py-2 text-sm dark:border-strokedark dark:bg-boxdark">
              </div>
              <div class="rounded-sm border border-stroke bg-white px-5 pb-2.5 pt-6 shadow-default dark:border-strokedark dark:bg-boxdark">
                <div class="max-w-full overflow-x-auto">
                  <table class="w-full table-auto" id="operationalTable">
                    <thead>
                      <tr class="bg-gray-2 text-left dark:bg-meta-4">
                        <th class="px-4 py-4"></th>
                        <th class="px-4 py-4">Date</th>
                        <th class="px-4 py-4">Nama Transaksi</th>
                        <th class="px-4 py-4">Kategori</th>
                        <th class="px-4 py-4 text-right">Nominal</th>
                      </tr>
                    </thead>
                    <?php if (empty($grup)): ?>
                    <tbody><tr><td colspan="5" class="px-4 py-6 text-center text-sm">Belum ada transaksi pada periode ini.</td></tr></tbody>
                    <?php endif; ?>
                    <?php foreach ($grup as $kelompok_id => $items):
                        $p = $items[0];
                        $banyak = count($items) > 1;
                        $total_grup = 0;
                        foreach ($items as $it) { $total_grup += (int) $it->nominal_transaksi; }
                        $teks_cari = $p->nama_transaksi;
                        foreach ($items as $it) { $teks_cari .= ' ' . ($it->detail ?? '') . ' ' . ($nama_kat[$it->kategori] ?? ''); }
                    ?>
                    <tbody class="grup-op" data-cari="<?= html_escape(mb_strtolower($teks_cari)) ?>">
                    <?php if ($banyak): ?>
                      <tr class="border-t bg-blue-50 dark:bg-meta-4">
                        <td class="px-4 py-4">
                          <a href="<?= site_url('finance-operational/delete_kelompok/' . $kelompok_id) ?>"
                             onclick="return confirm('Yakin ingin menghapus transaksi <?= html_escape($p->nama_transaksi) ?> beserta <?= count($items) ?> itemnya?')"
                             class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600"><i class="fa fa-trash"></i></a>
                        </td>
                        <td class="px-4 py-4"><?= tgl_indo($p->tanggal_transaksi) ?></td>
                        <td class="px-4 py-4 font-semibold">
                          <form method="post" action="<?= site_url('finance-operational/rename_kelompok/' . $kelompok_id) ?>" class="flex flex-wrap items-center gap-2" x-data="{ ubah: false }">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <span x-show="!ubah"><?= html_escape($p->nama_transaksi) ?> <span class="text-xs font-normal text-gray-500">(<?= count($items) ?> item)</span></span>
                            <input x-show="ubah" x-cloak type="text" name="nama_transaksi" value="<?= html_escape($p->nama_transaksi) ?>" maxlength="255" class="rounded border px-2 py-1 font-normal" required :disabled="!ubah">
                            <input x-show="ubah" x-cloak type="date" name="tanggal_transaksi" value="<?= html_escape($p->tanggal_transaksi) ?>" class="rounded border px-2 py-1 font-normal" required :disabled="!ubah">
                            <button type="button" x-show="!ubah" @click="ubah = true" class="text-xs font-normal text-blue-600 hover:underline" title="Ubah nama dan tanggal transaksi"><i class="fa fa-pen"></i> Ubah</button>
                            <button type="submit" x-show="ubah" x-cloak class="rounded bg-green-500 px-2 py-1 text-xs font-normal text-white hover:bg-green-600">Simpan</button>
                            <button type="button" x-show="ubah" x-cloak @click="ubah = false" class="rounded bg-gray-400 px-2 py-1 text-xs font-normal text-white hover:bg-gray-500">Batal</button>
                          </form>
                          <?= $tampil_bukti($kelompok_id) ?>
                        </td>
                        <td class="px-4 py-4"></td>
                        <td class="px-4 py-4 text-right font-semibold">Rp <?= number_format($total_grup, 0, ',', '.') ?></td>
                      </tr>
                      <?php foreach ($items as $it):
                          $item_txt = trim(preg_replace('/(\s*-\s*)+$/u', '', trim((string) ($it->detail ?? '')))); ?>
                      <tr class="hover:bg-gray-100 dark:hover:bg-meta-4 text-sm">
                        <td class="px-4 py-2"></td>
                        <td class="px-4 py-2"></td>
                        <td class="px-4 py-2 pl-8">
                          <a href="<?= site_url('finance-operational/edit/' . $it->id_session) ?>" class="text-blue-700 hover:underline" title="Klik untuk edit item ini">
                            <i class="fa fa-pen text-xs"></i> <?= html_escape($item_txt !== '' ? $item_txt : $it->nama_transaksi) ?>
                          </a>
                        </td>
                        <td class="px-4 py-2"><?= html_escape($nama_kat[$it->kategori] ?? 'Belum di input') ?></td>
                        <td class="px-4 py-2 text-right">Rp <?= number_format($it->nominal_transaksi, 0, ',', '.') ?></td>
                      </tr>
                      <?php endforeach; ?>
                    <?php else:
                        $item_txt = trim(preg_replace('/(\s*-\s*)+$/u', '', trim((string) ($p->detail ?? '')))); ?>
                      <tr class="hover:bg-gray-100 dark:hover:bg-meta-4 border-t">
                        <td class="px-4 py-4">
                          <a href="<?= site_url('finance-operational/permanent_delete/' . $p->id_session) ?>"
                             onclick="return confirm('Yakin ingin menghapus <?= html_escape($p->nama_transaksi) ?> ?')"
                             class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600"><i class="fa fa-trash"></i></a>
                        </td>
                        <td class="px-4 py-4"><?= tgl_indo($p->tanggal_transaksi) ?></td>
                        <td class="px-4 py-4">
                          <a href="<?= site_url('finance-operational/edit/' . $p->id_session) ?>" class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200" title="Klik untuk edit">
                            <i class="fa fa-pen text-sm"></i>
                            <?= html_escape($p->nama_transaksi) ?><?= $item_txt !== '' ? ' - ' . html_escape($item_txt) : '' ?>
                          </a>
                          <?= $tampil_bukti(!empty($p->kelompok_id) ? $p->kelompok_id : $p->id_session) ?>
                        </td>
                        <td class="px-4 py-4"><?= html_escape($nama_kat[$p->kategori] ?? 'Belum di input') ?></td>
                        <td class="px-4 py-4 text-right">Rp <?= number_format($p->nominal_transaksi, 0, ',', '.') ?></td>
                      </tr>
                    <?php endif; ?>
                    </tbody>
                    <?php endforeach; ?>
                  </table>
                </div>
              </div>
              <!-- ====== Daftar transaksi End -->
            </div>
          </div>
        </div>
      </main>
      <!-- ===== Main Content End ===== -->
    </div>
    <!-- ===== Content Area End ===== -->
  </div>
  <script defer src="<?php echo base_url()?>assets/backend/bundle.js"></script>
  <script>
  // Pencarian sederhana: sembunyikan transaksi (judul + semua itemnya) yang tidak cocok
  document.getElementById('cariOperational').addEventListener('input', function () {
      var q = this.value.trim().toLowerCase();
      document.querySelectorAll('#operationalTable tbody.grup-op').forEach(function (t) {
          t.style.display = (q === '' || t.dataset.cari.indexOf(q) !== -1) ? '' : 'none';
      });
  });
  </script>
</body>
</html>

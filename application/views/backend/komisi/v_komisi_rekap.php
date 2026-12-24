<?php
// Rekap komisi bulanan per sales. Variabel: $periode, $sebelumnya, $berikutnya, $rekap
$bln = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$nama_periode = function ($p) use ($bln) { return $bln[(int) substr($p, 5, 2)] . ' ' . substr($p, 0, 4); };
$rp = function ($n) { return lk_rp_penuh($n); };
$sales = $rekap['sales'];
$input = 'rounded-md border border-stroke dark:border-strokedark px-3 py-2 text-sm dark:bg-boxdark dark:text-white';
$this->load->view('backend/komisi/layout_atas', ['judul' => 'Rekap Komisi - ' . $nama_periode($periode), 'nav' => 'rekap']);
?>

<div class="flex flex-wrap items-center gap-3 mb-4">
  <a href="<?= site_url('sales-komisi/periode/' . $sebelumnya) ?>" class="bg-gray-200 dark:bg-neutral-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-md hover:bg-gray-300">&laquo; <?= $nama_periode($sebelumnya) ?></a>
  <input type="month" value="<?= lk_h($periode) ?>" class="<?= $input ?>" onchange="if (this.value) window.location.href = '<?= site_url('sales-komisi/periode/') ?>' + this.value">
  <a href="<?= site_url('sales-komisi/periode/' . $berikutnya) ?>" class="bg-gray-200 dark:bg-neutral-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-md hover:bg-gray-300"><?= $nama_periode($berikutnya) ?> &raquo;</a>
</div>

<?php if ($rekap['jenis_aktif'] === 0): ?>
  <div class="mb-4 p-3 rounded-md bg-amber-100 text-amber-800 text-sm">&#9888; Belum ada produk yang diberi jenis komisi, jadi semua komisi masih Rp 0. Atur dulu di tab <a href="<?= site_url('sales-komisi/setting') ?>" class="underline font-semibold">Setting Komisi</a>.</div>
<?php endif; ?>

<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 mb-4">
  <div class="rounded-lg border border-stroke dark:border-strokedark p-3"><p class="text-xs text-gray-500">Total Komisi Bulan Ini</p><p class="text-xl font-bold text-green-600"><?= $rp($rekap['total_komisi']) ?></p></div>
  <div class="rounded-lg border border-stroke dark:border-strokedark p-3"><p class="text-xs text-gray-500">Nilai Produk Berkomisi</p><p class="text-xl font-bold"><?= $rp($rekap['total_basis']) ?></p></div>
  <div class="rounded-lg border border-stroke dark:border-strokedark p-3"><p class="text-xs text-gray-500">Project Tercapai</p><p class="text-xl font-bold"><?= (int) $rekap['total_proyek'] ?></p></div>
  <div class="rounded-lg border border-stroke dark:border-strokedark p-3"><p class="text-xs text-gray-500">Sales</p><p class="text-xl font-bold"><?= count($sales) ?></p></div>
</div>

<p class="mb-4 text-xs text-gray-500 dark:text-gray-400">
  Komisi dihitung dari produk pada penawaran tiap project yang <b>tercapai</b> di bulan ini (Pembayaran Kesatu Paid dan Pembayaran Kedua Paid pada bulan ini &mdash; sama dengan pencapaian sales):
  nilai produk = harga promo &times; qty &minus; diskon (sesuai mode promo di invoice), dikalikan persen jenis komisi produk tersebut. Memakai setting komisi saat ini.
  <?php if ($rekap['proyek_tanpa_rincian'] > 0): ?><span class="text-amber-700">&#9888; <?= (int) $rekap['proyek_tanpa_rincian'] ?> project tidak punya rincian produk penawaran sehingga komisinya Rp 0.</span><?php endif; ?>
</p>

<div class="overflow-x-auto rounded-lg shadow-md mb-4">
  <table class="min-w-full text-sm text-left whitespace-nowrap bg-white dark:bg-neutral-800">
    <thead class="uppercase tracking-wider text-xs border-b-2 border-gray-200 dark:border-neutral-600 bg-gray-100 dark:bg-neutral-700">
      <tr>
        <th class="px-3 py-3">Sales</th>
        <th class="px-3 py-3 text-right">Project</th>
        <th class="px-3 py-3 text-right">Nilai Produk Berkomisi</th>
        <th class="px-3 py-3 text-right">Komisi</th>
        <th class="px-3 py-3 text-right" title="Komisi (Finance Operational, akun 6100.02) yang dicatat pada bulan ini">Sudah Dicatat Dibayar</th>
        <th class="px-3 py-3 text-right">Selisih</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($sales)): ?><tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada project tercapai pada bulan ini.</td></tr><?php endif; ?>
      <?php foreach ($sales as $s): $selisih = $s['komisi'] - $s['dibayar']; ?>
        <tr class="border-b border-gray-200 dark:border-neutral-600">
          <td class="px-3 py-3 font-semibold"><?= lk_h($s['nama']) ?></td>
          <td class="px-3 py-3 text-right"><?= (int) $s['n_proyek'] ?></td>
          <td class="px-3 py-3 text-right"><?= $rp($s['basis']) ?></td>
          <td class="px-3 py-3 text-right font-bold text-green-600"><?= $rp($s['komisi']) ?></td>
          <td class="px-3 py-3 text-right"><?= $s['dibayar'] > 0 ? $rp($s['dibayar']) : '-' ?></td>
          <td class="px-3 py-3 text-right <?= $selisih > 0 ? 'text-amber-600' : ($selisih < 0 ? 'text-red-600' : 'text-gray-400') ?>"><?= $selisih == 0 ? '-' : $rp($selisih) ?></td>
        </tr>
        <?php if (!empty($s['proyek'])): ?>
          <tr class="border-b border-gray-200 dark:border-neutral-600 bg-gray-50 dark:bg-neutral-900">
            <td colspan="6" class="px-3 py-2">
              <details>
                <summary class="cursor-pointer text-xs text-blue-600">Rincian <?= (int) $s['n_proyek'] ?> project</summary>
                <?php foreach ($s['proyek'] as $pr): $p = $pr['project']; ?>
                  <div class="mt-3 ml-2">
                    <p class="font-semibold text-sm whitespace-normal"><?= lk_h($p->project_name) ?>
                      <span class="font-normal text-xs text-gray-500">&middot; <?= lk_h($p->client_name) ?> &middot; acara <?= lk_tgl($p->event_date) ?> &middot; nilai project <?= $rp($p->value) ?></span>
                      &rarr; komisi <span class="text-green-600"><?= $rp($pr['komisi']) ?></span>
                      <a href="<?= site_url('sales-komisi/pdf/' . $periode . '/' . $p->id_session) ?>" class="ml-2 inline-block rounded bg-red-600 px-2 py-0.5 text-xs font-semibold text-white hover:bg-red-700">Download PDF</a></p>
                    <?php if (empty($pr['baris'])): ?>
                      <p class="text-xs text-amber-700 ml-2">Tidak ada rincian produk pada penawaran project ini.</p>
                    <?php else: ?>
                      <table class="mt-1 text-xs min-w-full border border-gray-200 dark:border-neutral-600">
                        <thead class="bg-gray-100 dark:bg-neutral-700"><tr><th class="px-2 py-1 text-left">Produk</th><th class="px-2 py-1 text-left">Tipe</th><th class="px-2 py-1 text-right">Qty</th><th class="px-2 py-1 text-right">Nilai</th><th class="px-2 py-1 text-left">Jenis Komisi</th><th class="px-2 py-1 text-right">Komisi</th></tr></thead>
                        <tbody>
                          <?php foreach ($pr['baris'] as $b): ?>
                            <tr class="border-t border-gray-200 dark:border-neutral-600 <?= $b['jenis'] === null ? 'text-gray-400' : '' ?>">
                              <td class="px-2 py-1 whitespace-normal"><?= lk_h($b['produk']) ?></td>
                              <td class="px-2 py-1"><?= lk_h($b['tipe']) ?></td>
                              <td class="px-2 py-1 text-right"><?= (int) $b['qty'] ?></td>
                              <td class="px-2 py-1 text-right"><?= $rp($b['dasar']) ?></td>
                              <td class="px-2 py-1"><?= $b['jenis'] === null ? 'tanpa komisi' : lk_h($b['jenis']) . ' (' . rtrim(rtrim(number_format($b['persen'], 2, ',', '.'), '0'), ',') . '%)' ?></td>
                              <td class="px-2 py-1 text-right font-semibold"><?= $b['jenis'] === null ? '-' : $rp($b['komisi']) ?></td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                        <tfoot class="border-t-2 border-gray-300 dark:border-neutral-500 bg-gray-100 dark:bg-neutral-700 font-bold">
                          <tr>
                            <td class="px-2 py-1" colspan="3">Total</td>
                            <td class="px-2 py-1 text-right"><?= $rp(array_sum(array_column($pr['baris'], 'dasar'))) ?></td>
                            <td class="px-2 py-1"></td>
                            <td class="px-2 py-1 text-right text-green-600"><?= $rp($pr['komisi']) ?></td>
                          </tr>
                        </tfoot>
                      </table>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </details>
            </td>
          </tr>
        <?php endif; ?>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<p class="text-xs text-gray-500">Selisih = komisi hasil hitung &minus; komisi yang sudah dicatat di Finance Operational (kategori Biaya Komisi) pada bulan yang sama. Pembayaran komisi tetap dicatat manual di Finance Operational.</p>
<?php $this->load->view('backend/komisi/layout_bawah'); ?>

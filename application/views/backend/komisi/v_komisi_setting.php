<?php
// Setting komisi. Variabel: $jenis_list, $produk, $tipe_list, $tipe, $q, $st, $edit, $old
$csrf_nama = $this->security->get_csrf_token_name();
$csrf_hash = $this->security->get_csrf_hash();
$input = 'w-full rounded-md border border-stroke dark:border-strokedark px-3 py-2 text-sm dark:bg-boxdark dark:text-white';
$val = function ($k, $d = '') use ($old, $edit) {
    if (is_array($old) && isset($old[$k])) return $old[$k];
    if ($edit && isset($edit->$k)) return (string) $edit->$k;
    return $d;
};
$persen_teks = function ($p) { return rtrim(rtrim(number_format((float) $p, 2, ',', '.'), '0'), ','); };
$qs_balik = http_build_query(array_filter(['tipe' => $tipe, 'q' => $q, 'status' => $st], function ($v) { return $v !== ''; }));
$this->load->view('backend/komisi/layout_atas', ['judul' => 'Setting Komisi', 'nav' => 'setting']);
?>

<h2 class="font-semibold text-lg mb-1">1. Jenis Komisi</h2>
<p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Buat jenis komisi beserta persennya (mis. &quot;Komisi Standar 2,5%&quot;, &quot;Komisi Paket 1%&quot;), lalu pilihkan jenisnya untuk tiap produk di bawah.</p>

<div class="mb-4 p-4 rounded-lg bg-gray-50 dark:bg-neutral-700 max-w-4xl">
  <form method="post" action="<?= site_url('sales-komisi/jenis_simpan') ?>" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
    <input type="hidden" name="<?= $csrf_nama ?>" value="<?= $csrf_hash ?>">
    <input type="hidden" name="id" value="<?= $edit ? (int) $edit->id : 0 ?>">
    <div class="md:col-span-4"><label class="block text-xs text-gray-500 mb-1">Nama Jenis</label><input type="text" name="nama" required maxlength="100" value="<?= lk_h($val('nama')) ?>" placeholder="Komisi Standar" class="<?= $input ?>"></div>
    <div class="md:col-span-2"><label class="block text-xs text-gray-500 mb-1">Persen (%)</label><input type="text" inputmode="decimal" name="persen" required value="<?= lk_h($edit && !is_array($old) ? $persen_teks($edit->persen) : $val('persen')) ?>" placeholder="2,5" class="<?= $input ?>"></div>
    <div class="md:col-span-4"><label class="block text-xs text-gray-500 mb-1">Keterangan (opsional)</label><input type="text" name="keterangan" maxlength="255" value="<?= lk_h($val('keterangan')) ?>" class="<?= $input ?>"></div>
    <?php if ($edit): ?>
      <div class="md:col-span-2 text-sm"><label class="block text-xs text-gray-500 mb-1">Status</label><label class="inline-flex items-center gap-2"><input type="checkbox" name="aktif" value="1" <?= (int) $edit->aktif === 1 ? 'checked' : '' ?>> Aktif</label></div>
    <?php endif; ?>
    <div class="md:col-span-12 flex gap-2">
      <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded-md hover:bg-green-700 font-semibold text-sm"><?= $edit ? 'Simpan Perubahan' : '+ Tambah Jenis' ?></button>
      <?php if ($edit): ?><a href="<?= site_url('sales-komisi/setting') ?>" class="bg-gray-400 text-white px-5 py-2 rounded-md hover:bg-gray-500 font-semibold text-sm">Batal</a><?php endif; ?>
    </div>
  </form>
</div>

<div class="overflow-x-auto rounded-lg shadow-md max-w-4xl mb-8">
  <table class="min-w-full text-sm text-left bg-white dark:bg-neutral-800">
    <thead class="uppercase tracking-wider text-xs border-b-2 border-gray-200 dark:border-neutral-600 bg-gray-100 dark:bg-neutral-700">
      <tr><th class="px-4 py-3">Jenis Komisi</th><th class="px-4 py-3 text-right">Persen</th><th class="px-4 py-3">Keterangan</th><th class="px-4 py-3 text-right">Produk</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th></tr>
    </thead>
    <tbody>
      <?php if (empty($jenis_list)): ?><tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada jenis komisi.</td></tr><?php endif; ?>
      <?php foreach ($jenis_list as $j): ?>
        <tr class="border-b border-gray-200 dark:border-neutral-600">
          <td class="px-4 py-2 font-semibold"><?= lk_h($j->nama) ?></td>
          <td class="px-4 py-2 text-right font-bold"><?= $persen_teks($j->persen) ?>%</td>
          <td class="px-4 py-2 text-gray-600 dark:text-gray-300"><?= lk_h($j->keterangan) ?></td>
          <td class="px-4 py-2 text-right"><?= (int) $j->jumlah_produk ?></td>
          <td class="px-4 py-2"><span class="px-2 py-1 rounded text-xs font-semibold <?= (int) $j->aktif === 1 ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' ?>"><?= (int) $j->aktif === 1 ? 'Aktif' : 'Nonaktif' ?></span></td>
          <td class="px-4 py-2">
            <div class="flex gap-1">
              <a href="<?= site_url('sales-komisi/setting?ubah=' . (int) $j->id) ?>" class="bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600">Ubah</a>
              <form method="post" action="<?= site_url('sales-komisi/jenis_hapus/' . (int) $j->id) ?>" onsubmit="return confirm('Hapus jenis ini? <?= (int) $j->jumlah_produk ?> produk yang memakainya menjadi tanpa komisi.')">
                <input type="hidden" name="<?= $csrf_nama ?>" value="<?= $csrf_hash ?>">
                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<h2 class="font-semibold text-lg mb-1">2. Komisi per Produk (Daftar Harga)</h2>
<p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Tentukan jenis komisi tiap produk. Produk dengan &quot;Tanpa komisi&quot; tidak menghasilkan komisi. Hanya produk berstatus Aktif yang ditampilkan.</p>

<form method="get" class="mb-3 flex flex-wrap items-end gap-3">
  <div><label class="block text-xs text-gray-500 mb-1">Cari produk</label><input type="text" name="q" value="<?= lk_h($q) ?>" class="<?= $input ?>"></div>
  <div><label class="block text-xs text-gray-500 mb-1">Tipe</label>
    <select name="tipe" class="<?= $input ?>"><option value="">Semua tipe</option>
      <?php foreach ($tipe_list as $t): ?><option value="<?= lk_h($t) ?>" <?= $tipe === $t ? 'selected' : '' ?>><?= lk_h($t) ?></option><?php endforeach; ?></select></div>
  <div><label class="block text-xs text-gray-500 mb-1">Status komisi</label>
    <select name="status" class="<?= $input ?>"><option value="">Semua</option><option value="ada" <?= $st === 'ada' ? 'selected' : '' ?>>Sudah diatur</option><option value="tidak" <?= $st === 'tidak' ? 'selected' : '' ?>>Tanpa komisi</option></select></div>
  <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 font-semibold text-sm">Terapkan</button>
  <a href="<?= site_url('sales-komisi/setting') ?>" class="px-2 py-2 text-sm text-gray-600 hover:underline">Reset</a>
</form>

<form method="post" action="<?= site_url('sales-komisi/produk_simpan') ?>">
  <input type="hidden" name="<?= $csrf_nama ?>" value="<?= $csrf_hash ?>">
  <input type="hidden" name="balik" value="<?= lk_h($qs_balik) ?>">

  <div class="mb-3 flex flex-wrap items-center gap-2 text-sm">
    <span class="text-gray-600 dark:text-gray-300">Atur semua <b><?= count($produk) ?></b> produk yang tampil ke:</span>
    <select id="massal" class="<?= $input ?> !w-auto">
      <option value="">Tanpa komisi</option>
      <?php foreach ($jenis_list as $j): ?><option value="<?= (int) $j->id ?>"><?= lk_h($j->nama) ?> (<?= $persen_teks($j->persen) ?>%)</option><?php endforeach; ?>
    </select>
    <button type="button" id="btn-massal" class="bg-gray-700 text-white px-4 py-2 rounded-md hover:bg-gray-800 text-sm">Terapkan ke semua yang tampil</button>
    <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded-md hover:bg-green-700 font-semibold text-sm">Simpan Pengaturan</button>
  </div>

  <div class="overflow-x-auto rounded-lg shadow-md mb-4">
    <table class="min-w-full text-sm text-left bg-white dark:bg-neutral-800">
      <thead class="uppercase tracking-wider text-xs border-b-2 border-gray-200 dark:border-neutral-600 bg-gray-100 dark:bg-neutral-700">
        <tr><th class="px-3 py-3">Tipe</th><th class="px-3 py-3">Produk</th><th class="px-3 py-3 text-right">Harga Promo</th><th class="px-3 py-3">Jenis Komisi</th></tr>
      </thead>
      <tbody>
        <?php if (empty($produk)): ?><tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Tidak ada produk yang cocok.</td></tr><?php endif; ?>
        <?php foreach ($produk as $p): ?>
          <tr class="border-b border-gray-200 dark:border-neutral-600">
            <td class="px-3 py-2 text-gray-500 whitespace-nowrap"><?= lk_h($p->tipe) ?></td>
            <td class="px-3 py-2"><?= lk_h($p->judul) ?></td>
            <td class="px-3 py-2 text-right whitespace-nowrap"><?= lk_rp_penuh($p->harga_promo > 0 ? $p->harga_promo : $p->harga) ?></td>
            <td class="px-3 py-2">
              <select name="jenis[<?= lk_h($p->id_session) ?>]" class="pilih-jenis rounded-md border border-stroke dark:border-strokedark px-2 py-1 text-sm dark:bg-boxdark dark:text-white">
                <option value="">Tanpa komisi</option>
                <?php foreach ($jenis_list as $j): ?>
                  <option value="<?= (int) $j->id ?>" <?= (string) $p->jenis_id === (string) $j->id ? 'selected' : '' ?>><?= lk_h($j->nama) ?> (<?= $persen_teks($j->persen) ?>%)<?= (int) $j->aktif === 1 ? '' : ' - nonaktif' ?></option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if (!empty($produk)): ?><button type="submit" class="bg-green-600 text-white px-6 py-2.5 rounded-md hover:bg-green-700 font-semibold">Simpan Pengaturan</button><?php endif; ?>
</form>

<?php
$skrip = <<<'JS'
<script>
  document.getElementById('btn-massal').addEventListener('click', function () {
    var v = document.getElementById('massal').value;
    document.querySelectorAll('.pilih-jenis').forEach(function (s) { s.value = v; });
  });
</script>
JS;
$this->load->view('backend/komisi/layout_bawah', ['skrip' => $skrip]);
?>

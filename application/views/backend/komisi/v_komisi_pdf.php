<?php
// PDF rincian komisi satu project (dompdf). Variabel: $periode, $nama_sales, $pr (project + baris + komisi)
$bln = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$p = $pr['project'];
$persen = function ($n) { return rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ','); };
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 28px 26px; }
  body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #222; }
  h1 { font-size: 15px; margin: 0 0 2px; }
  .sub { color: #666; margin: 0 0 10px; }
  table { width: 100%; border-collapse: collapse; }
  .info { margin-bottom: 10px; }
  .info td { padding: 2px 0; }
  .info td.label { width: 90px; color: #666; }
  .rinci th, .rinci td { border: 1px solid #ccc; padding: 4px 5px; vertical-align: top; }
  .rinci th { background: #eee; text-align: left; }
  .rinci .r { text-align: right; white-space: nowrap; }
  .rinci tr.total td { background: #eee; font-weight: bold; }
  .komisi { font-size: 13px; font-weight: bold; color: #15803d; }
</style>
</head>
<body>
  <h1>Rincian Komisi Sales</h1>
  <p class="sub">Periode <?= $bln[(int) substr($periode, 5, 2)] . ' ' . substr($periode, 0, 4) ?> &middot; dicetak <?= lk_tgl(date('Y-m-d')) ?></p>

  <table class="info">
    <tr><td class="label">Sales</td><td>: <?= lk_h($nama_sales) ?></td></tr>
    <tr><td class="label">Project</td><td>: <?= lk_h($p->project_name) ?></td></tr>
    <tr><td class="label">Klien</td><td>: <?= lk_h($p->client_name) ?></td></tr>
    <tr><td class="label">Tanggal acara</td><td>: <?= lk_tgl($p->event_date) ?></td></tr>
    <tr><td class="label">Nilai project</td><td>: <?= lk_rp_penuh($p->value) ?></td></tr>
    <tr><td class="label">Komisi</td><td>: <span class="komisi"><?= lk_rp_penuh($pr['komisi']) ?></span></td></tr>
  </table>

  <?php if (empty($pr['baris'])): ?>
    <p>Tidak ada rincian produk pada penawaran project ini.</p>
  <?php else: ?>
  <table class="rinci">
    <thead><tr><th>Produk</th><th>Tipe</th><th class="r">Qty</th><th class="r">Nilai</th><th>Jenis Komisi</th><th class="r">Komisi</th></tr></thead>
    <tbody>
      <?php foreach ($pr['baris'] as $b): ?>
      <tr>
        <td><?= lk_h($b['produk']) ?></td>
        <td><?= lk_h($b['tipe']) ?></td>
        <td class="r"><?= (int) $b['qty'] ?></td>
        <td class="r"><?= lk_rp_penuh($b['dasar']) ?></td>
        <td><?= $b['jenis'] === null ? 'tanpa komisi' : lk_h($b['jenis']) . ' (' . $persen($b['persen']) . '%)' ?></td>
        <td class="r"><?= $b['jenis'] === null ? '-' : lk_rp_penuh($b['komisi']) ?></td>
      </tr>
      <?php endforeach; ?>
      <tr class="total">
        <td colspan="3">Total</td>
        <td class="r"><?= lk_rp_penuh(array_sum(array_column($pr['baris'], 'dasar'))) ?></td>
        <td></td>
        <td class="r"><?= lk_rp_penuh($pr['komisi']) ?></td>
      </tr>
    </tbody>
  </table>
  <?php endif; ?>
</body>
</html>

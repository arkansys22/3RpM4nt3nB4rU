<?php // Kolom "Perhitungan" satu baris gaji. Kalau baris itu dihitung dari absensi ($d['rincian']), teksnya bisa diklik untuk melihat tanggalnya. ?>
<?php if (empty($d['rincian'])): ?>
  <?= $d['keterangan'] ?>
<?php else: ?>
  <details>
    <summary class="cursor-pointer">
      <?= $d['keterangan'] ?>
      <span class="block text-xs text-blue-500">Lihat tanggal (<?= count($d['rincian']) ?>)</span>
    </summary>
    <ul class="mt-2 min-w-[260px] divide-y divide-gray-100 dark:divide-neutral-700 rounded-md border border-gray-200 dark:border-neutral-600 text-xs">
      <?php foreach ($d['rincian'] as $r): ?>
        <li class="flex items-start justify-between gap-3 px-3 py-2">
          <div>
            <span class="text-gray-800 dark:text-gray-200"><?= hari($r['tanggal']) ?>, <?= trim(tgl_indo($r['tanggal'])) ?></span>
            <span class="block text-gray-400">
              <?= htmlspecialchars($r['status']) ?>
              <?php if ($r['jam_masuk']): ?>
                &middot; <?= substr($r['jam_masuk'], 0, 5) ?> - <?= $r['jam_keluar'] ? substr($r['jam_keluar'], 0, 5) : 'belum absen keluar' ?>
              <?php endif; ?>
              <?php if ($r['terlambat']): ?> &middot; Terlambat<?php endif; ?>
            </span>
          </div>
          <span class="whitespace-nowrap <?= $r['dibayar'] ? 'text-green-600' : 'text-gray-400' ?>"><?= $r['catatan'] ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </details>
<?php endif; ?>

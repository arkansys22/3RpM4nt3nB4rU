<?php
// Bagian form "Bukti / Gambar Transaksi" (dipakai create.php & edit.php). Form induk harus enctype="multipart/form-data".
// Opsional: $bukti_lama (array objek) = gambar yang sudah tersimpan untuk transaksi ini (hanya di edit).
$bukti_lama = isset($bukti_lama) ? $bukti_lama : [];
?>
<label class="block mb-2 font-semibold">Bukti / Gambar Transaksi <span class="text-sm font-normal text-gray-500">(opsional, JPG/PNG/WEBP, maks. 10 gambar per transaksi)</span></label>
<?php if (!empty($bukti_lama)): ?>
<div class="mb-3 flex flex-wrap gap-3">
  <?php foreach ($bukti_lama as $b): $url = base_url('assets/uploads/bukti_finance/' . $b->file_name); ?>
  <div class="w-28 rounded border p-1 text-center text-xs">
    <a href="<?= html_escape($url) ?>" target="_blank" rel="noopener"><img src="<?= html_escape($url) ?>" alt="Bukti" class="h-24 w-full rounded object-cover"></a>
    <label class="mt-1 flex items-center justify-center gap-1 text-red-600"><input type="checkbox" name="hapus_bukti[]" value="<?= (int) $b->id ?>"> Hapus</label>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<input type="file" name="bukti[]" id="buktiInput" accept="image/jpeg,image/png,image/webp" multiple class="w-full px-4 py-2 border rounded mb-2">
<div id="buktiPreview" class="mb-4 flex flex-wrap gap-3"></div>
<script>
// Gambar diperkecil di browser (sisi terpanjang 1600px, JPEG) sebelum dikirim supaya cepat & tidak kena batas ukuran upload.
(function () {
    var input = document.getElementById('buktiInput');
    var prev = document.getElementById('buktiPreview');
    if (!input) { return; }
    function kecilkan(file) {
        return new Promise(function (resolve) {
            if (!/^image\/(jpeg|png|webp)$/.test(file.type)) { resolve(file); return; }
            var img = new Image(), url = URL.createObjectURL(file);
            img.onload = function () {
                var s = Math.min(1, 1600 / Math.max(img.width, img.height));
                if (s === 1 && file.size < 1500000) { URL.revokeObjectURL(url); resolve(file); return; }
                var c = document.createElement('canvas');
                c.width = Math.round(img.width * s); c.height = Math.round(img.height * s);
                var ctx = c.getContext('2d');
                ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, c.width, c.height);
                ctx.drawImage(img, 0, 0, c.width, c.height);
                URL.revokeObjectURL(url);
                c.toBlob(function (blob) {
                    if (!blob || blob.size >= file.size) { resolve(file); return; }
                    resolve(new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' }));
                }, 'image/jpeg', 0.82);
            };
            img.onerror = function () { URL.revokeObjectURL(url); resolve(file); };
            img.src = url;
        });
    }
    input.addEventListener('change', function () {
        var files = Array.prototype.slice.call(input.files || []);
        prev.innerHTML = '';
        Promise.all(files.map(kecilkan)).then(function (hasil) {
            try {
                var dt = new DataTransfer();
                hasil.forEach(function (f) { dt.items.add(f); });
                input.files = dt.files;
            } catch (e) { hasil = files; }
            hasil.forEach(function (f) {
                var im = document.createElement('img');
                im.className = 'h-24 w-24 rounded border object-cover';
                im.src = URL.createObjectURL(f);
                prev.appendChild(im);
            });
        });
    });
})();
</script>


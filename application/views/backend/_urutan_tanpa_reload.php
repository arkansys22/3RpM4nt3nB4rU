<script>
// Tombol naik/turun tanpa reload: jalankan lewat fetch, lalu ganti isi daftar (.js-urutan) saja,
// supaya posisi scroll dan isian form tambah yang belum disimpan tetap ada.
(function () {
  var sibuk = false;
  document.addEventListener('click', function (e) {
    var link = e.target.closest('.js-urutan a[href*="/move-"]');
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey) { return; }
    e.preventDefault();
    if (sibuk) { return; }
    sibuk = true;
    var lama = document.querySelectorAll('.js-urutan');
    var daftar = link.closest('.js-urutan');
    daftar.style.opacity = '0.6';
    fetch(link.href, { credentials: 'same-origin' })
      .then(function (res) {
        if (!res.ok) { throw new Error(res.status); }
        return res.text();
      })
      .then(function (html) {
        var baru = new DOMParser().parseFromString(html, 'text/html').querySelectorAll('.js-urutan');
        if (baru.length !== lama.length) { throw new Error('daftar tidak cocok'); }
        var i = Array.prototype.indexOf.call(lama, daftar);
        daftar.innerHTML = baru[i].innerHTML;
        daftar.style.opacity = '';
        sibuk = false;
      })
      .catch(function () {
        // Muat ulang halaman (bukan mengulang link) supaya urutan tidak bergeser dua kali
        location.reload();
      });
  });
})();
</script>

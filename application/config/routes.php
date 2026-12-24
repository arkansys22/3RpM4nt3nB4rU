<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';

$route['pricelist'] = 'welcome/pricelist';
$route['api/daftar-harga'] = 'api_daftar_harga'; // JSON daftar harga Public untuk calon.mantenbaru.com
$route['404_override'] = 'ErrorController';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = "User/login";
$route['panel'] = "aspanel/home";
$route['panel/staff'] = "aspanel/home/staff";
$route['panel/partner'] = "aspanel/home/partner";
$route['logout'] = "aspanel/logout";

$route['client/login'] = "Client/login";
$route['client/logout'] = "Client/logout";
$route['client/lebih_lengkap'] = 'Aspanel/client_lebih_lengkap';
$route['client/lebih_lengkap/detail/(:num)/(:num)'] = 'Aspanel/client_lebih_lengkap_detail/$1/$2';

$route['user'] = 'crud_user/index'; // Menampilkan daftar user
$route['user/lihat/(:any)'] = 'crud_user/lihat/$1'; // Menampilkan detail user
$route['user/create'] = 'crud_user/create'; // Menampilkan form tambah user
$route['user/store'] = 'crud_user/store'; // Menyimpan data user baru
$route['user/edit/(:any)'] = 'crud_user/edit/$1'; // Form edit user (level TIDAK bisa diubah)
$route['user/editother/(:any)'] = 'crud_user/editother/$1'; // Form edit user LAIN (level bisa diubah sesuai role)
$route['user/edit_staff/(:any)'] = 'crud_user/edit/$1'; // Menampilkan form edit user
$route['user/update/(:any)'] = 'crud_user/update/$1'; // Mengupdate user
$route['user/update2/(:any)'] = 'crud_user/update2/$1'; // Mengupdate user
$route['user/delete/(:any)'] = 'crud_user/delete/$1'; // Menghapus user
$route['user/recycle_bin'] = 'crud_user/recycle_bin'; // Halaman recycle bin
$route['user/restore/(:any)'] = 'crud_user/restore/$1'; // Restore user
$route['user/permanent_delete/(:any)'] = 'crud_user/permanent_delete/$1'; // Hapus permanen user

// Komisi Sales (Sales & Marketing): rute literal dulu, periode di segmen ke-3
$route['sales-komisi'] = 'crud_komisi/rekap';
$route['sales-komisi/periode/(:any)'] = 'crud_komisi/rekap/$1';
$route['sales-komisi/pdf/(:any)/(:any)'] = 'crud_komisi/pdf/$1/$2';   // PDF rincian komisi satu project
$route['sales-komisi/setting'] = 'crud_komisi/setting';
$route['sales-komisi/jenis_simpan'] = 'crud_komisi/jenis_simpan';           // POST
$route['sales-komisi/jenis_hapus/(:any)'] = 'crud_komisi/jenis_hapus/$1';   // POST
$route['sales-komisi/produk_simpan'] = 'crud_komisi/produk_simpan';         // POST

$route['sales-setting-target'] = 'crud_sales_marketing/index'; // Menampilkan daftar user
$route['sales-setting-target/periode/(:any)'] = 'crud_sales_marketing/periode/$1'; // Menampilkan detail user
$route['sales-setting-target/lihat/(:any)'] = 'crud_sales_marketing/lihat/$1'; // Menampilkan detail user
$route['sales-setting-target/create'] = 'crud_sales_marketing/create'; // Menampilkan form tambah user
$route['sales-setting-target/store'] = 'crud_sales_marketing/store'; // Menyimpan data user baru
$route['sales-setting-target/edit/(:any)'] = 'crud_sales_marketing/edit/$1'; // Menampilkan form edit user
$route['sales-setting-target/update/(:any)'] = 'crud_sales_marketing/update/$1'; // Mengupdate user
$route['sales-setting-target/permanent_delete/(:any)'] = 'crud_sales_marketing/permanent_delete/$1'; // Hapus permanen user


// Hutang (Fin & Acc): semua rute literal, tidak ada wildcard di segmen pertama
$route['hutang'] = 'crud_hutang/index';
$route['hutang/store'] = 'crud_hutang/store';
$route['hutang/lihat/(:any)'] = 'crud_hutang/lihat/$1';
$route['hutang/update/(:any)'] = 'crud_hutang/update/$1';
$route['hutang/delete/(:any)'] = 'crud_hutang/delete/$1';
$route['hutang/bayar/(:any)'] = 'crud_hutang/bayar/$1';
$route['hutang/bayar_hapus/(:any)'] = 'crud_hutang/bayar_hapus/$1';

// Laporan Keuangan (Fin & Acc): rute literal
$route['laporan-keuangan/detail/(:any)'] = 'crud_laporan_keuangan/detail/$1';   // rincian asal angka (AJAX)
$route['laporan-keuangan/transaksi'] = 'crud_laporan_keuangan/transaksi';           // daftar transaksi (AJAX)
$route['laporan-keuangan/export'] = 'crud_laporan_keuangan/export';
$route['laporan-keuangan'] = 'crud_laporan_keuangan/index';

// Modal (Fin & Acc): semua rute literal
$route['modal'] = 'crud_modal/index';
$route['modal/store'] = 'crud_modal/store';
$route['modal/edit/(:any)'] = 'crud_modal/edit/$1';
$route['modal/update/(:any)'] = 'crud_modal/update/$1';
$route['modal/delete/(:any)'] = 'crud_modal/delete/$1';

$route['finance-operational'] = 'crud_finance_operational/index'; // Menampilkan daftar user
$route['finance-operational/periode/(:any)'] = 'crud_finance_operational/periode/$1'; // Menampilkan detail user
$route['finance-operational/lihat/(:any)'] = 'crud_finance_operational/lihat/$1'; // Menampilkan detail user
$route['finance-operational/create'] = 'crud_finance_operational/create'; // Menampilkan form tambah user
$route['finance-operational/store'] = 'crud_finance_operational/store'; // Menyimpan data user baru
$route['finance-operational/edit/(:any)'] = 'crud_finance_operational/edit/$1'; // Menampilkan form edit user
$route['finance-operational/edit2/(:any)'] = 'crud_finance_operational/edit2/$1'; // Menampilkan form edit user
$route['finance-operational/update/(:any)'] = 'crud_finance_operational/update/$1'; // Mengupdate user
$route['finance-operational/update2/(:any)'] = 'crud_finance_operational/update2/$1'; // Mengupdate user
$route['finance-operational/permanent_delete/(:any)'] = 'crud_finance_operational/permanent_delete/$1'; // Hapus permanen user
$route['finance-operational/rename_kelompok/(:any)'] = 'crud_finance_operational/rename_kelompok/$1'; // Ubah nama+tanggal transaksi (semua item ikut)
$route['finance-operational/delete_kelompok/(:any)'] = 'crud_finance_operational/delete_kelompok/$1'; // Hapus transaksi beserta semua itemnya


$route['rekap-gaji/assign/(:any)'] = 'Crud_kategori_gaji/assign/$1'; // Assign kategori gaji ke satu user
$route['rekap-gaji/kategori/edit/(:any)'] = 'Crud_kategori_gaji/kategori_edit/$1';
$route['rekap-gaji/kategori/update/(:any)'] = 'Crud_kategori_gaji/kategori_update/$1';
$route['rekap-gaji/kategori/delete/(:any)'] = 'Crud_kategori_gaji/kategori_delete/$1';
$route['rekap-gaji/kategori/store'] = 'Crud_kategori_gaji/kategori_store';
$route['rekap-gaji/kategori'] = 'Crud_kategori_gaji/kategori';
$route['rekap-gaji/(:any)/(:any)'] = 'Crud_kategori_gaji/rekap/$1/$2'; // Rekap 1 user + periode bulan (harus di taruh sebelum route 1 segmen karena :any greedy)
$route['rekap-gaji/(:any)'] = 'Crud_kategori_gaji/rekap/$1'; // Rekap 1 user terpilih (harus di taruh setelah route rekap-gaji/* yang lebih spesifik)
$route['rekap-gaji'] = 'Crud_kategori_gaji/rekap';



$route['project'] = 'crud_project/index'; // Menampilkan daftar project
$route['project/create'] = 'crud_project/create'; // Menampilkan form tambah project
$route['project/store'] = 'crud_project/store'; // Menyimpan data project baru
$route['project/edit/(:any)'] = 'crud_project/edit/$1'; // Menampilkan form edit project
$route['project/update/(:any)'] = 'crud_project/update/$1'; // Mengupdate project
$route['project/delete/(:any)'] = 'crud_project/delete/$1'; // Menghapus project
$route['project/recycle_bin'] = 'crud_project/recycle_bin'; // Halaman recycle bin
$route['project/restore/(:any)'] = 'crud_project/restore/$1'; // Restore project
$route['project/permanent_delete/(:any)'] = 'crud_project/permanent_delete/$1'; // Hapus permanen project
$route['project/lihat/(:any)'] = 'crud_project/lihat/$1'; // Menampilkan lihat project
$route['project/crew_lihat/(:any)'] = 'crud_project/crew_lihat/$1'; // Menampilkan lihat project
$route['project/partner_lihat/(:any)'] = 'crud_project/partner_lihat/$1'; // Menampilkan lihat project

$route['finance-project'] = 'crud_finance_project/index'; // Menampilkan daftar project
$route['finance-project/delete/(:any)'] = 'crud_finance_project/delete/$1'; // Menghapus project
$route['finance-project/delete_utang/(:any)'] = 'crud_finance_project/delete_utang/$1'; // Menghapus project
$route['finance-project/recycle_bin'] = 'crud_finance_project/recycle_bin'; // Halaman recycle bin
$route['finance-project/restore/(:any)'] = 'crud_finance_project/restore/$1'; // Restore project
$route['finance-project/permanent_delete/(:any)'] = 'crud_finance_project/permanent_delete/$1'; // Hapus permanen project
$route['finance-project/lihat/(:any)'] = 'crud_finance_project/lihat/$1'; // Menampilkan lihat project
$route['finance-project/create/(:any)'] = 'crud_finance_project/create/$1'; // Redirect to create.php
$route['finance-project/create2/(:any)'] = 'crud_finance_project/create2/$1'; // Redirect to create_crew.php
$route['finance-project/create_utang/(:any)'] = 'crud_finance_project/create3/$1'; // Redirect to create_crew.php
$route['finance-project/store/(:any)'] = 'crud_finance_project/store/$1'; // Store data from create.php
$route['finance-project/store2/(:any)'] = 'crud_finance_project/store2/$1'; // Store data from create_crew.php
$route['finance-project/store3/(:any)'] = 'crud_finance_project/store3/$1'; // Store data from create_crew.php
$route['finance-project/edit/(:any)/(:any)'] = 'crud_finance_project/edit/$1/$2'; // Edit data from create.php
$route['finance-project/edit2/(:any)/(:any)'] = 'crud_finance_project/edit2/$1/$2'; // Edit data from create_crew.php
$route['finance-project/edit3/(:any)/(:any)'] = 'crud_finance_project/edit3/$1/$2'; // Edit data from create_crew.php
$route['finance-project/update/(:any)/(:any)'] = 'crud_finance_project/update/$1/$2'; // Update data from create.php
$route['finance-project/update2/(:any)/(:any)'] = 'crud_finance_project/update2/$1/$2'; // Update data from create_crew.php
$route['finance-project/update3/(:any)/(:any)'] = 'crud_finance_project/update3/$1/$2'; // Update data from create_crew.php
$route['finance-project/delete_kelompok/(:any)/(:any)'] = 'crud_finance_project/delete_kelompok/$1/$2'; // Hapus satu transaksi beserta semua itemnya
$route['finance-project/rename_kelompok/(:any)/(:any)'] = 'crud_finance_project/rename_kelompok/$1/$2'; // Ubah nama+tanggal transaksi (semua item ikut)
$route['payment/create/(:num)/(:num)'] = 'Crud_payment/create/$1/$2';  // Routing untuk menambah pembayaran (Add Payment)
$route['payment/store/(:num)/(:num)'] = 'Crud_payment/store/$1/$2';  // Routing untuk menambah pembayaran (Add Payment)
$route['payment/edit/(:num)/(:num)'] = 'Crud_payment/edit/$1/$2';      // Routing untuk mengedit pembayaran (Edit Payment)
$route['payment/update/(:num)/(:num)'] = 'Crud_payment/update/$1/$2';    // Routing untuk menyimpan perubahan (Update Payment)
$route['payment/delete/(:num)/(:num)'] = 'Crud_payment/delete/$1/$2';    // Routing untuk menghapus pembayaran (Delete Payment)
$route['payment/view_invoice/(:any)/(:num)'] = 'Crud_payment/view_invoice/$1/$2';
$route['payment/view_kwitansi/(:any)/(:num)'] = 'Crud_payment/view_kwitansi/$1/$2';

$route['payment/createinv/(:any)'] = 'crud_payment/create/$1'; // Route for creating an invoice
$route['payment/createkwt/(:any)'] = 'crud_payment/create2/$1'; // Route for creating a kwitansi
$route['payment/edit/(:any)/(:any)'] = 'crud_payment/edit/$1/$2';
$route['payment/edit2/(:any)/(:any)'] = 'crud_payment/edit2/$1/$2';
$route['payment/delete/(:any)/(:any)'] = 'crud_payment/delete/$1/$2';
$route['payment/delete2/(:any)/(:any)'] = 'crud_payment/delete2/$1/$2';
$route['payment/view_invoice/(:any)/(:any)'] = 'crud_payment/view_invoice/$1/$2';
$route['payment/view_kwitansi/(:any)/(:any)'] = 'crud_payment/view_kwitansi/$1/$2';
$route['payment/store'] = 'crud_payment/store'; // Route for storing invoice
$route['payment/store2'] = 'crud_payment/store2'; // Route for storing kwitansi
$route['payment/update/(:any)/(:any)'] = 'crud_payment/update/$1/$2';
$route['payment/update2/(:any)/(:any)'] = 'crud_payment/update2/$1/$2';

// $route['clients'] = 'crud_clients/index'; // Menampilkan daftar clients
// $route['clients/create'] = 'crud_clients/create'; // Halaman tambah clients
$route['clients/store'] = 'crud_clients/store'; // Menyimpan data clients baru
$route['clients/edit/(:any)'] = 'crud_clients/edit/$1'; // Halaman edit clients berdasarkan id_session
$route['clients/update/(:any)'] = 'crud_clients/update/$1'; // Proses update data clients
$route['clients/delete/(:any)'] = 'crud_clients/delete/$1'; // Hapus clients berdasarkan id_session
$route['clients/recycle_bin'] = 'crud_clients/recycle_bin'; // Halaman recycle bin
$route['clients/restore/(:any)'] = 'crud_clients/restore/$1'; // Restore clients
$route['clients/permanent_delete/(:any)'] = 'crud_clients/permanent_delete/$1'; // Hapus permanen clients
$route['clients/lihat/(:any)'] = 'crud_clients/lihat/$1'; // Menampilkan lihat clients
$route['clients/buku-tamu/(:any)'] = 'crud_clients/buku_tamu/$1'; // Menampilkan desain layout buku tamu (depan/isi/belakang)
$route['clients/nama-janur/(:any)'] = 'crud_clients/nama_janur/$1'; // Menampilkan desain layout nama janur
// List tamu per klien -- rute literal (store/pdf/delete) HARUS di atas wildcard clients/tamu/(:any)
$route['clients/tamu/store'] = 'Crud_client_tamu/store';
$route['clients/c_tamu_pdf/(:any)'] = 'Crud_client_tamu/pdf_klien/$1'; // PDF list tamu untuk klien (tanpa login, seperti c_lihat)
$route['clients/tamu/pdf/(:any)'] = 'Crud_client_tamu/pdf/$1';
$route['clients/tamu/delete/(:num)'] = 'Crud_client_tamu/delete/$1';
$route['clients/tamu/(:any)'] = 'Crud_client_tamu/index/$1'; // Halaman list tamu satu klien


// Susunan Acara per klien -- datanya awalnya di-copy dari fitur Susunan Acara umum
// (lihat blok $route['susunan-acara...'] di bawah), lalu diedit terpisah di sini.
// Satu klien bisa punya sampai 2 acara (Kategori Acara 1 & 2 di clients/edit) -- makanya
// tiap aksi punya varian "/acara2/" yang HARUS diletakkan di atas varian polos (acara 1)-nya,
// dan rute literal (create/store/edit/dst) HARUS di atas rute wildcard clients/susunan-acara/(:any)
// paling akhir -- kalau tidak, rute yang lebih pendek/wildcard akan menelan duluan.
$route['clients/susunan-acara/create/acara2/(:any)'] = 'Crud_client_susunan_acara/create/$1/2';
$route['clients/susunan-acara/create/(:any)'] = 'Crud_client_susunan_acara/create/$1';
$route['clients/susunan-acara/store'] = 'Crud_client_susunan_acara/store';
$route['clients/susunan-acara/edit/(:any)'] = 'Crud_client_susunan_acara/edit/$1';
$route['clients/susunan-acara/update/(:any)'] = 'Crud_client_susunan_acara/update/$1';
$route['clients/susunan-acara/delete/(:any)'] = 'Crud_client_susunan_acara/delete/$1';
$route['clients/susunan-acara/move-up/(:any)'] = 'Crud_client_susunan_acara/move_up/$1';
$route['clients/susunan-acara/move-down/(:any)'] = 'Crud_client_susunan_acara/move_down/$1';
$route['clients/susunan-acara/import/acara2/(:any)'] = 'Crud_client_susunan_acara/import/$1/2';
$route['clients/susunan-acara/import/(:any)'] = 'Crud_client_susunan_acara/import/$1';
$route['clients/susunan-acara/presentasi/acara2/(:any)'] = 'Crud_client_susunan_acara/presentasi/$1/2';
$route['clients/susunan-acara/presentasi/(:any)'] = 'Crud_client_susunan_acara/presentasi/$1';
$route['clients/susunan-acara/pdf-update/acara2/(:any)'] = 'Crud_client_susunan_acara/update_pdf/$1/2'; // Tombol "Update PDF" Acara 2 -- simpan file, tanpa tampilkan
$route['clients/susunan-acara/pdf-update/(:any)'] = 'Crud_client_susunan_acara/update_pdf/$1'; // Tombol "Update PDF" Acara 1 -- simpan file, tanpa tampilkan
$route['clients/susunan-acara/pdf-preview/acara2/(:any)'] = 'Crud_client_susunan_acara/preview_pdf_page/$1/2'; // Tombol "Preview" Acara 2 -- viewer PDF.js
$route['clients/susunan-acara/pdf-preview/(:any)'] = 'Crud_client_susunan_acara/preview_pdf_page/$1'; // Tombol "Preview" Acara 1 -- viewer PDF.js
$route['clients/susunan-acara/pdf/acara2/(:any)'] = 'Crud_client_susunan_acara/preview_pdf/$1/2'; // Preview PDF Acara 2
$route['clients/susunan-acara/pdf/(:any)'] = 'Crud_client_susunan_acara/preview_pdf/$1'; // Preview PDF A4 (tabel, tanpa foto)
$route['clients/susunan-acara/acara2/(:any)'] = 'Crud_client_susunan_acara/index/$1/2'; // Halaman daftar kegiatan Acara 2
$route['clients/susunan-acara/(:any)'] = 'Crud_client_susunan_acara/index/$1'; // Halaman daftar kegiatan milik satu klien (Acara 1)

$route['clients/c_edit/(:any)'] = 'crud_clients/c_edit/$1'; // Halaman edit clients berdasarkan id_session
$route['clients/c_update/(:any)'] = 'crud_clients/c_update/$1'; // Proses update data clients
$route['clients/c_lihat/(:any)'] = 'crud_clients/c_lihat/$1'; // Menampilkan lihat clients
$route['clients/c_concept'] = 'crud_clients/c_concept';

$route['crews'] = 'Crud_crews/index'; // Menampilkan daftar crews yang masih aktif
$route['crews/create'] = 'Crud_crews/create'; // Menampilkan halaman tambah crews
$route['crews/store'] = 'Crud_crews/store'; // Menyimpan data crews yang baru dibuat
$route['crews/edit/(:any)'] = 'Crud_crews/edit/$1'; // Menampilkan halaman edit crews berdasarkan id_session
$route['crews/update/(:any)'] = 'Crud_crews/update/$1'; // Mengupdate data crews berdasarkan id_session
$route['crews/non-aktif'] = 'Crud_crews/non_aktif'; // Menampilkan daftar crews yang keaktifannya "Non Aktif" (bukan soft-delete)
$route['crews/recycle_bin'] = 'Crud_crews/recycle_bin'; // Menampilkan daftar crews yang telah dihapus (soft delete)
$route['crews/soft_delete/(:any)'] = 'Crud_crews/soft_delete/$1'; // Menghapus data crews (soft delete, ubah status jadi 'delete')
$route['crews/restore/(:any)'] = 'Crud_crews/restore/$1'; // Mengembalikan data crews dari Recycle Bin ke daftar aktif
$route['crews/delete_permanent/(:any)'] = 'Crud_crews/delete_permanent/$1'; // Menghapus permanen data crews dari Recycle Bin
$route['crews/lihat/(:any)'] = 'Crud_crews/lihat/$1'; // Menampilkan lihat Crew


$route['susunan-acara'] = 'Crud_susunan_acara/index'; // Daftar kategori acara pernikahan (Akad Nikah, Resepsi, dst)
$route['susunan-acara/lihat/(:any)'] = 'Crud_susunan_acara/lihat/$1'; // Detail kegiatan di satu kategori
$route['susunan-acara/presentasi/(:any)'] = 'Crud_susunan_acara/presentasi/$1'; // Mode presentasi (slide) untuk satu kategori
$route['susunan-acara/kategori'] = 'Crud_susunan_acara/kategori'; // Kelola kategori acara (Akad Nikah, Resepsi, dst)
$route['susunan-acara/kategori/store'] = 'Crud_susunan_acara/kategori_store';
$route['susunan-acara/kategori/update/(:any)'] = 'Crud_susunan_acara/kategori_update/$1';
$route['susunan-acara/kategori/delete/(:any)'] = 'Crud_susunan_acara/kategori_delete/$1';
$route['susunan-acara/kategori/duplicate/(:any)'] = 'Crud_susunan_acara/kategori_duplicate/$1'; // Duplikat kategori + semua kegiatan di dalamnya
$route['susunan-acara/kategori/move-up/(:any)'] = 'Crud_susunan_acara/kategori_move_up/$1';
$route['susunan-acara/kategori/move-down/(:any)'] = 'Crud_susunan_acara/kategori_move_down/$1';
$route['susunan-acara/create/(:any)'] = 'Crud_susunan_acara/create/$1'; // Tambah kegiatan langsung di kategori tertentu
$route['susunan-acara/create'] = 'Crud_susunan_acara/create';
$route['susunan-acara/store'] = 'Crud_susunan_acara/store';
$route['susunan-acara/edit/(:any)'] = 'Crud_susunan_acara/edit/$1';
$route['susunan-acara/update/(:any)'] = 'Crud_susunan_acara/update/$1';
$route['susunan-acara/delete/(:any)'] = 'Crud_susunan_acara/delete/$1';
$route['susunan-acara/move-up/(:any)'] = 'Crud_susunan_acara/move_up/$1';
$route['susunan-acara/move-down/(:any)'] = 'Crud_susunan_acara/move_down/$1';

$route['coa'] = 'Crud_coa/index'; // Menampilkan daftar crews yang masih aktif
$route['coa/create'] = 'Crud_coa/create'; // Menampilkan halaman tambah crews
$route['coa/store'] = 'Crud_coa/store'; // Menyimpan data crews yang baru dibuat
$route['coa/edit/(:any)'] = 'Crud_coa/edit/$1'; // Menampilkan halaman edit crews berdasarkan id_session
$route['coa/update/(:any)'] = 'Crud_coa/update/$1'; // Mengupdate data crews berdasarkan id_session
$route['coa/recycle_bin'] = 'Crud_coa/recycle_bin'; // Menampilkan daftar crews yang telah dihapus (soft delete)
$route['coa/soft_delete/(:any)'] = 'Crud_coa/soft_delete/$1'; // Menghapus data crews (soft delete, ubah status jadi 'delete')
$route['coa/restore/(:any)'] = 'Crud_coa/restore/$1'; // Mengembalikan data crews dari Recycle Bin ke daftar aktif
$route['coa/delete_permanent/(:any)'] = 'Crud_coa/delete_permanent/$1'; // Menghapus permanen data crews dari Recycle Bin
$route['coa/lihat/(:any)'] = 'Crud_coa/lihat/$1'; // Menampilkan lihat Crew
$route['coa/detail/(:any)'] = 'Crud_coa/detail/$1'; // Menampilkan halaman edit crews berdasarkan id_session



$route['potensial-clients'] = 'crud_potensial_clients/index'; // Menampilkan daftar Potensial Clients
$route['potensial-clients-hot'] = 'crud_potensial_clients/index_hot'; // Menampilkan daftar Potensial Clients Hot
$route['potensial-clients-konsul'] = 'crud_potensial_clients/index_konsul'; // Menampilkan daftar Potensial Clients konsul
$route['potensial-clients-bayar'] = 'crud_potensial_clients/index_deal'; // Menampilkan daftar Potensial Clients bayar
$route['potensial-clients-batal'] = 'crud_potensial_clients/index_batal'; // Menampilkan daftar Potensial Clients batal
$route['potensial-clients-ghosting'] = 'crud_potensial_clients/index_ghosting'; // Menampilkan daftar Potensial Clients Ghosting

$route['potensial-clients/create'] = 'crud_potensial_clients/create'; // Menampilkan form tambah Potensial Clients
$route['potensial-clients/store'] = 'crud_potensial_clients/store'; // Menyimpan data Potensial Clients baru
$route['potensial-clients/lihat/(:any)'] = 'crud_potensial_clients/lihat/$1'; // Menampilkan lihat Potensial Clients
$route['potensial-clients/edit/(:any)'] = 'crud_potensial_clients/edit/$1'; // Menampilkan form edit Potensial Clients
$route['potensial-clients/update/(:any)'] = 'crud_potensial_clients/update/$1'; // Mengupdate Potensial Clients
$route['potensial-clients/delete/(:any)'] = 'crud_potensial_clients/delete/$1'; // Menghapus Potensial Clients
$route['potensial-clients/recycle_bin'] = 'crud_potensial_clients/recycle_bin'; // Halaman recycle bin
$route['potensial-clients/restore/(:any)'] = 'crud_potensial_clients/restore/$1'; // Restore Potensial Clients
$route['potensial-clients/permanent_delete/(:any)'] = 'crud_potensial_clients/permanent_delete/$1'; // Hapus permanen Potensial Clients

$route['potensial-clients/update_penawaran/(:any)'] = 'crud_potensial_clients/update_penawaran/$1'; // Mengupdate Potensial Clients
$route['potensial-clients/permanent_delete_penawaran/(:any)/(:any)'] = 'crud_potensial_clients/permanent_delete_penawaran/$1/$2'; // Hapus permanen

$route['potensial-clients/view_penawaran/(:any)'] = 'crud_potensial_clients/view_penawaran/$1';
$route['potensial-clients/download_proposal/(:any)'] = 'crud_potensial_clients/download_proposal/$1';

$route['potensial-clients/update_promo/(:any)'] = 'crud_potensial_clients/update_promo/$1'; // Mengupdate Potensial Clients


$route['potensial-clients-pricelist'] = 'crud_potensial_clients/index_pricelist'; // Menampilkan daftar pricelist
$route['potensial-clients-pricelist/create'] = 'crud_potensial_clients/create_pricelist'; // Menampilkan daftar create pricelist
$route['potensial-clients-pricelist/edit/(:any)'] = 'crud_potensial_clients/edit_pricelist/$1';
$route['potensial-clients-pricelist/lihat/(:any)'] = 'crud_potensial_clients/lihat_pricelist/$1'; // Menampilkan lihat Potensial Clients
$route['potensial-clients-pricelist/update/(:any)'] = 'crud_potensial_clients/update_pricelist/$1'; // Mengupdate Potensial Clients
$route['potensial-clients-pricelist/store'] = 'crud_potensial_clients/store_pricelist'; // Menampilkan daftar create pricelist
$route['potensial-clients-pricelist/delete/(:any)'] = 'crud_potensial_clients/delete_pricelist/$1'; // Menghapus Pricelist Clients
$route['potensial-clients-pricelist/recycle_bin'] = 'crud_potensial_clients/recycle_bin_pricelist'; // Halaman recycle bin
$route['potensial-clients-pricelist/permanent_delete/(:any)'] = 'crud_potensial_clients/permanent_delete_pricelist/$1'; // Hapus permanen Potensial Clients
$route['potensial-clients-pricelist/restore/(:any)'] = 'crud_potensial_clients/restore_pricelist/$1'; // Restore Potensial Clients
$route['potensial-clients-pricelist/upload_gambar'] = 'crud_potensial_clients/upload_gambar'; // Menambahkan gambar di pricelist
$route['potensial-clients-pricelist/permanent_delete_gambar/(:any)/(:any)'] = 'crud_potensial_clients/permanent_delete_gambar/$1/$2'; // Hapus permanen Potensial Clients

$route['potensial-clients-penawaran/edit/(:any)'] = 'crud_potensial_clients/edit_penawaran/$1';





$route['naskah/jubir_cpp/(:any)'] = 'Jubir_cpp/view/$1';
$route['naskah/jubir_cpp/pdf/(:any)'] = 'Jubir_cpp/generate_pdf/$1';
$route['naskah/jubir_cpw/(:any)'] = 'Jubir_cpw/view/$1';
$route['naskah/jubir_cpw/pdf/(:any)'] = 'Jubir_cpw/generate_pdf/$1';
$route['naskah/izin_menikah/(:any)'] = 'Izin_menikah/view/$1';
$route['naskah/izin_menikah/pdf/(:any)'] = 'Izin_menikah/generate_pdf/$1';
$route['naskah/terima_kasih/(:any)'] = 'Terima_kasih/view/$1';
$route['naskah/terima_kasih/pdf/(:any)'] = 'Terima_kasih/generate_pdf/$1';
$route['naskah/terima_kasih2/(:any)'] = 'Terima_kasih2/view/$1';
$route['naskah/terima_kasih2/pdf/(:any)'] = 'Terima_kasih2/generate_pdf/$1';
$route['naskah/data_pengantin/(:any)'] = 'Data_pengantin/view/$1';
$route['naskah/data_pengantin/pdf/(:any)'] = 'Data_pengantin/generate_pdf/$1';
$route['naskah/list_vendor/(:any)'] = 'crud_vendor/view/$1';
$route['naskah/list_vendor/pdf/(:any)'] = 'crud_vendor/generate_pdf/$1';

$route['vendor/create/(:any)'] = 'crud_vendor/create/$1'; // Create vendor form based on session_id
$route['vendor/store'] = 'crud_vendor/store'; // Store vendor data based on session_id
$route['vendor/lihat/(:any)/(:any)'] = 'crud_vendor/lihat/$1/$2'; // Detail satu vendor (dari tombol "Lihat Detail" di project/lihat)
$route['vendor/delete-photo/(:any)/(:any)/(:any)'] = 'crud_vendor/delete_photo/$1/$2/$3'; // Hapus satu foto galeri (dari vendor/edit)

// ===== Ceklist & Tanda Tangan serah terima vendor Dekorasi/Catering =====
$route['vendor-checklist/buka/(:any)/(:any)'] = 'Crud_vendor_checklist/buka/$1/$2'; // Router: ke lihat kalau sudah ada, ke create kalau belum
$route['vendor-checklist/create/(:any)/(:any)'] = 'Crud_vendor_checklist/create/$1/$2';
$route['vendor-checklist/store'] = 'Crud_vendor_checklist/store';
$route['vendor-checklist/edit/(:any)'] = 'Crud_vendor_checklist/edit/$1';
$route['vendor-checklist/update/(:any)'] = 'Crud_vendor_checklist/update/$1';
$route['vendor-checklist/lihat/(:any)'] = 'Crud_vendor_checklist/lihat/$1';

// ===== Template global "List Peralatan Event" =====
// PENTING: rute literal kategori/* HARUS di atas peralatan-event/(:any)
// KALAU ada wildcard generik ditambahkan nanti -- saat ini belum ada,
// tapi urutan berikut sudah aman buat itu.
$route['peralatan-event/kategori'] = 'Crud_peralatan_event/kategori';
$route['peralatan-event/kategori/store'] = 'Crud_peralatan_event/kategori_store';
$route['peralatan-event/kategori/update/(:any)'] = 'Crud_peralatan_event/kategori_update/$1';
$route['peralatan-event/kategori/delete/(:any)'] = 'Crud_peralatan_event/kategori_delete/$1';
$route['peralatan-event/kategori/move-up/(:any)'] = 'Crud_peralatan_event/kategori_move_up/$1';
$route['peralatan-event/kategori/move-down/(:any)'] = 'Crud_peralatan_event/kategori_move_down/$1';
$route['peralatan-event'] = 'Crud_peralatan_event/index';
$route['peralatan-event/store'] = 'Crud_peralatan_event/store';
$route['peralatan-event/update/(:any)'] = 'Crud_peralatan_event/update/$1';
$route['peralatan-event/delete/(:any)'] = 'Crud_peralatan_event/delete/$1';
$route['peralatan-event/move-up/(:any)'] = 'Crud_peralatan_event/move_up/$1';
$route['peralatan-event/move-down/(:any)'] = 'Crud_peralatan_event/move_down/$1';

// ===== List Peralatan Event per project =====
// PENTING: rute literal (salin/store/update/dst) HARUS di atas
// peralatan-event-project/(:any) -- itu wildcard generik yang bisa
// "nyaplok" nama aksi literal kalau ditaruh duluan (lihat catatan :any di
// CLAUDE.md).
// Salin WAJIB pakai kategori (lihat Crud_client_peralatan_event::salin())
// -- tidak ada lagi versi tanpa kategori, karena "salin semua kategori
// sekaligus" sudah tidak didukung (diminta cuma tarik sesuai kategori aktif).
$route['peralatan-event-project/salin/(:any)/(:any)'] = 'Crud_client_peralatan_event/salin/$1/$2';
$route['peralatan-event-project/store'] = 'Crud_client_peralatan_event/store';
$route['peralatan-event-project/update/(:any)'] = 'Crud_client_peralatan_event/update/$1';
$route['peralatan-event-project/delete/(:any)'] = 'Crud_client_peralatan_event/delete/$1';
$route['peralatan-event-project/move-up/(:any)'] = 'Crud_client_peralatan_event/move_up/$1';
$route['peralatan-event-project/move-down/(:any)'] = 'Crud_client_peralatan_event/move_down/$1';
$route['peralatan-event-project/cetak/(:any)/(:any)'] = 'Crud_client_peralatan_event/cetak/$1/$2'; // Cetak difilter satu kategori (WO/Fotobooth) -- HARUS sebelum cetak/(:any) & (:any)/(:any) di bawah
$route['peralatan-event-project/cetak/(:any)'] = 'Crud_client_peralatan_event/cetak/$1';
$route['peralatan-event-project/(:any)/(:any)'] = 'Crud_client_peralatan_event/index/$1/$2'; // Halaman daftar, difilter satu kategori -- HARUS sebelum (:any) polos di bawah
$route['peralatan-event-project/(:any)'] = 'Crud_client_peralatan_event/index/$1'; // Halaman daftar item milik satu project (semua kategori)
$route['vendor/edit/(:any)/(:any)'] = 'crud_vendor/edit/$1/$2';
$route['vendor/update/(:any)/(:any)'] = 'crud_vendor/update/$1/$2';
$route['vendor/delete/(:any)/(:any)'] = 'crud_vendor/delete/$1/$2';

$route['agenda'] = 'crud_agenda/index'; // Menampilkan daftar crews yang masih aktif
$route['agenda/create/(:any)'] = 'crud_agenda/create/$1'; // Create vendor form based on session_id
$route['agenda/store'] = 'crud_agenda/store'; // Store vendor data based on session_id
$route['agenda/edit/(:any)'] = 'crud_agenda/edit/$1'; // Edit vendor data based on session_id
$route['agenda/update/(:any)'] = 'crud_agenda/update/$1'; // Update vendor data based on session_id
$route['agenda/delete_permanent/(:any)'] = 'Crud_agenda/delete_permanent/$1'; // Menghapus permanen data crews dari Recycle Bin

// Stock Barang (menu Stock). Semua rute literal; yang berparameter hanya di segmen ke-3.
$route['supplies'] = 'crud_supplies/index';                          // daftar stok
$route['supplies/create'] = 'crud_supplies/create';                  // form barang baru
$route['supplies/store'] = 'crud_supplies/store';
$route['supplies/ubah/(:any)'] = 'crud_supplies/ubah/$1';            // form ubah barang
$route['supplies/update/(:any)'] = 'crud_supplies/update/$1';
$route['supplies/delete/(:any)'] = 'crud_supplies/delete/$1';        // POST: pindah ke recycle bin
$route['supplies/recycle_bin'] = 'crud_supplies/recycle_bin';
$route['supplies/restore/(:any)'] = 'crud_supplies/restore/$1';      // POST
$route['supplies/permanent_delete/(:any)'] = 'crud_supplies/permanent_delete/$1'; // POST
$route['supplies/kategorikan'] = 'crud_supplies/kategorikan';        // POST: ubah kategori banyak barang
$route['supplies/masuk'] = 'crud_supplies/masuk';                    // form barang masuk
$route['supplies/keluar'] = 'crud_supplies/keluar';                  // form barang keluar
$route['supplies/opname'] = 'crud_supplies/opname';                  // form koreksi stok
$route['supplies/store2'] = 'crud_supplies/store2';                  // POST barang masuk
$route['supplies/store3'] = 'crud_supplies/store3';                  // POST barang keluar
$route['supplies/opname_store'] = 'crud_supplies/opname_store';      // POST koreksi stok
$route['supplies/lihat/(:any)'] = 'crud_supplies/lihat/$1';          // riwayat per barang
$route['supplies/gerakan/(:any)'] = 'crud_supplies/gerakan/$1';      // form edit pergerakan
$route['supplies/gerakan_update/(:any)'] = 'crud_supplies/gerakan_update/$1'; // POST
$route['supplies/gerakan_batal/(:any)'] = 'crud_supplies/gerakan_batal/$1';   // POST
$route['supplies/kategori'] = 'crud_supplies/kategori';
$route['supplies/kategori_store'] = 'crud_supplies/kategori_store'; // POST
$route['supplies/kategori_update/(:any)'] = 'crud_supplies/kategori_update/$1'; // POST
$route['supplies/kategori_delete/(:any)'] = 'crud_supplies/kategori_delete/$1'; // POST
$route['supplies/restock'] = 'crud_supplies/restock';                // stok menipis / habis
$route['supplies/export'] = 'crud_supplies/export';                  // Excel

$route['crewproject/createlist/(:any)'] = 'Crud_crewprojects/createlist/$1'; // Route for creating a crew list for a project
$route['crewproject/storelist'] = 'Crud_crewprojects/storelist'; // Route for storing a crew list for a project
$route['crewproject/delete/(:any)'] = 'Crud_crewprojects/delete/$1'; // Route for deleting a single crew
$route['crewproject/editlist/(:any)/(:any)'] = 'Crud_crewprojects/editlist/$1/$2'; // Route for editing a crew using project_id and crew_id
$route['crewproject/updatelist/(:any)/(:any)'] = 'Crud_crewprojects/updatelist/$1/$2'; // Route for updating a crew using id_session and crew_id
$route['crewproject/updatelist'] = 'Crud_crewprojects/updatelist';

$route['revenue/lebih_lengkap'] = 'Aspanel/revenue_lebih_lengkap';
$route['revenue/lebih_lengkap/detail/(:num)/(:num)'] = 'Aspanel/revenue_lebih_lengkap_detail/$1/$2';

$route['expense/lebih_lengkap'] = 'Aspanel/expense_lebih_lengkap';
$route['expense/lebih_lengkap/detail/(:num)/(:num)'] = 'Aspanel/expense_lebih_lengkap_detail/$1/$2';

$route['sales-achievement/(:any)/detail/(:any)'] = 'Aspanel/sales_achievement_detail/$1/$2';
$route['sales-achievement/(:any)'] = 'Aspanel/sales_achievement/$1';

$route['sales-ranking/(:any)'] = 'Aspanel/sales_ranking/$1';
$route['sales-ranking'] = 'Aspanel/sales_ranking';

$route['absensi/masuk'] = 'Aspanel/absensi_masuk';
$route['absensi/keluar'] = 'Aspanel/absensi_keluar';
$route['absensi/izin'] = 'Aspanel/absensi_izin';
$route['absensi/(:any)'] = 'Aspanel/absensi/$1';
$route['absensi'] = 'Aspanel/absensi';

$route['absensi-pengaturan/update'] = 'Aspanel/absensi_pengaturan_update';
$route['absensi-pengaturan'] = 'Aspanel/absensi_pengaturan';

$route['absensi-rekap/(:any)/detail/(:any)'] = 'Aspanel/absensi_rekap_detail/$1/$2';
$route['absensi-rekap/(:any)'] = 'Aspanel/absensi_rekap/$1';
$route['absensi-rekap'] = 'Aspanel/absensi_rekap';

$route['gaji-saya/(:any)'] = 'Aspanel/gaji_saya/$1';
$route['gaji-saya'] = 'Aspanel/gaji_saya';

$route['crew-role'] = 'Crud_crewrole/index'; // Menampilkan daftar role
$route['crew-role/create'] = 'Crud_crewrole/create'; // Menampilkan form tambah role
$route['crew-role/store'] = 'Crud_crewrole/store'; // Menyimpan data role baru
$route['crew-role/edit/(:any)'] = 'Crud_crewrole/edit/$1'; // Menampilkan form edit role
$route['crew-role/update/(:any)'] = 'Crud_crewrole/update/$1'; // Mengupdate role
$route['crew-role/delete/(:any)'] = 'Crud_crewrole/delete/$1'; // Menghapus role
$route['crew-role/view/(:any)'] = 'Crud_crewrole/view/$1'; // Menampilkan detail role

$route['partner'] = 'Crud_partner/index';
$route['partner/create'] = 'Crud_partner/create';
$route['partner/store'] = 'Crud_partner/store'; // Menyimpan data partner baru
$route['partner/jenis/store'] = 'Crud_partner/jenis_store'; // Tambah jenis partner
$route['partner/jenis/update/(:num)'] = 'Crud_partner/jenis_update/$1'; // Ubah nama jenis partner
$route['partner/jenis/delete/(:num)'] = 'Crud_partner/jenis_delete/$1'; // Hapus jenis partner (jika tidak terpakai)
$route['partner/edit/(:any)'] = 'Crud_partner/edit/$1';
$route['partner/update/(:any)'] = 'Crud_partner/update/$1'; // Mengupdate data partner
$route['partner/delete/(:any)'] = 'Crud_partner/soft_delete/$1'; // Menghapus data partner
$route['partner/delete_permanent/(:any)'] = 'Crud_partner/delete_permanent/$1'; // Menghapus data partner
$route['partner/lihat/(:any)'] = 'Crud_partner/lihat/$1';
$route['partner/restore/(:any)'] = 'Crud_partner/restore/$1';
$route['partner/recycle_bin'] = 'Crud_partner/recycle_bin';

// Pengaturan umum website (nama, logo, favicon, WhatsApp, alamat website)
$route['pengaturan-website'] = 'Crud_pengaturan_website/index';
$route['pengaturan-website/update'] = 'Crud_pengaturan_website/update';
$route['pengaturan-website/rekening/simpan'] = 'Crud_pengaturan_website/rekening_simpan';
$route['pengaturan-website/rekening/hapus/(:num)'] = 'Crud_pengaturan_website/rekening_hapus/$1';

// Hak Akses per level user (halaman mana saja yang tampil / boleh dibuka tiap level)
$route['hak-akses'] = 'Crud_hak_akses/index';
$route['hak-akses/level/(:num)'] = 'Crud_hak_akses/level/$1';
$route['hak-akses/simpan'] = 'Crud_hak_akses/simpan';
$route['hak-akses/reset/(:num)'] = 'Crud_hak_akses/reset/$1';
$route['hak-akses/level-baru'] = 'Crud_hak_akses/level_baru';
$route['hak-akses/level-hapus/(:num)'] = 'Crud_hak_akses/level_hapus/$1';

$route['petacrawl\.xml'] = "petacrawl";

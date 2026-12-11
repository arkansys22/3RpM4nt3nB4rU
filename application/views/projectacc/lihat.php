<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Project</title>
    <link rel="icon" href="<?= favicon_url() ?>" type="image/x-icon">
    <link href="<?php echo base_url()?>assets/backend/style.css" rel="stylesheet" type="text/css"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
                <div class="flex justify-between items-center mb-4">
                  <h1 class="text-2xl font-bold">Finance Project</h1>
                  <div
                    x-data="{openDropDown: false}"
                    class="relative inline-block"
                  >
                    <a
                      href="#"
                      @click.prevent="openDropDown = !openDropDown"
                      class="inline-flex items-center gap-2.5 rounded-md bg-primary px-5.5 py-3 font-medium text-white hover:bg-opacity-95"
                    >
                      Tambah Transaksi
                      <svg
                        class="fill-current duration-200 ease-linear"
                        :class="openDropDown && 'rotate-180'"
                        width="12"
                        height="7"
                        viewBox="0 0 12 7"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M0.564864 0.879232C0.564864 0.808624 0.600168 0.720364 0.653125 0.667408C0.776689 0.543843 0.970861 0.543844 1.09443 0.649756L5.82517 5.09807C5.91343 5.18633 6.07229 5.18633 6.17821 5.09807L10.9089 0.649756C11.0325 0.526192 11.2267 0.543844 11.3502 0.667408C11.4738 0.790972 11.4562 0.985145 11.3326 1.10871L6.60185 5.55702C6.26647 5.85711 5.73691 5.85711 5.41917 5.55702L0.670776 1.10871C0.600168 1.0381 0.564864 0.967492 0.564864 0.879232Z"
                          fill=""
                        />
                        <path
                          fill-rule="evenodd"
                          clip-rule="evenodd"
                          d="M1.4719 0.229332L6.00169 4.48868L10.5171 0.24288C10.9015 -0.133119 11.4504 -0.0312785 11.7497 0.267983C12.1344 0.652758 12.0332 1.2069 11.732 1.50812L11.7197 1.52041L6.97862 5.9781C6.43509 6.46442 5.57339 6.47872 5.03222 5.96853C5.03192 5.96825 5.03252 5.96881 5.03222 5.96853L0.271144 1.50833C0.123314 1.3605 -5.04223e-08 1.15353 -3.84322e-08 0.879226C-2.88721e-08 0.660517 0.0936127 0.428074 0.253705 0.267982C0.593641 -0.0719548 1.12269 -0.0699964 1.46204 0.220873L1.4719 0.229332ZM5.41917 5.55702C5.73691 5.85711 6.26647 5.85711 6.60185 5.55702L11.3326 1.10871C11.4562 0.985145 11.4738 0.790972 11.3502 0.667408C11.2267 0.543844 11.0325 0.526192 10.9089 0.649756L6.17821 5.09807C6.07229 5.18633 5.91343 5.18633 5.82517 5.09807L1.09443 0.649756C0.970861 0.543844 0.776689 0.543843 0.653125 0.667408C0.600168 0.720364 0.564864 0.808624 0.564864 0.879232C0.564864 0.967492 0.600168 1.0381 0.670776 1.10871L5.41917 5.55702Z"
                          fill=""
                        />
                      </svg>
                    </a>
                    <div
                      x-show="openDropDown"
                      @click.outside="openDropDown = false"
                      class="absolute left-0 top-full z-40 mt-2 w-full rounded-md border border-stroke bg-white py-3 shadow-card dark:border-strokedark dark:bg-boxdark"
                    >
                      <ul class="flex flex-col">
                        <li>
                          <a
                            href="<?= site_url('finance-project/create_utang/' . $project->id_session) ?>"
                            class="flex px-5 py-2 font-medium hover:bg-whiter hover:text-primary dark:hover:bg-meta-4"
                          >
                            Utang
                          </a>
                        </li>
                        <li>
                          <a
                            href="<?= site_url('finance-project/create/' . $project->id_session) ?>"
                            class="flex px-5 py-2 font-medium hover:bg-whiter hover:text-primary dark:hover:bg-meta-4"
                          >
                            Operasional
                          </a>
                        </li>
                        <li>
                          <a
                            href="<?= site_url('finance-project/create2/' . $project->id_session) ?>"
                            class="flex px-5 py-2 font-medium hover:bg-whiter hover:text-primary dark:hover:bg-meta-4"
                          >
                            Fee Crew
                          </a>
                        </li>
                        <li>
                          <a
                            href="<?= site_url('finance-project') ?>"
                            class="flex px-5 py-2 font-medium hover:bg-whiter hover:text-primary dark:hover:bg-meta-4"
                          >
                            Kembali
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              <form action="<?= site_url('project/update/'.$project->id_session) ?>" method="post" class="bg-white dark:bg-boxdark p-6 shadow-md rounded">
              <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <br>
                <div class="mb-4.5 flex flex-col md:flex-row">
                  <h1 class="text-xl font-bold">Informasi Project</h1>
                </div>
                <div class="mb-4.5 flex flex-col md:flex-row">
                  <label class="block mb-2">Nama Project <p><h1 class="text-lg font-bold"><?= $project->project_name ?></h1></p></label>  
                </div>
                <div class="mb-4.5 flex flex-col md:flex-row">
                  <div class="w-full md:w-1/2">
                  <label class="block mb-2">
                  Lokasi <p><h1 class="text-lg font-bold"><?= $project->location ?></h1></p>
                  </label> 
                  </div>
                  <div class="w-full md:w-1/2">
                  <label class="block mb-2">
                  Tanggal <p><h1 class="text-lg font-bold"><?= hari($project->event_date) ?>, <?= tgl_indo($project->event_date) ?></h1></p>
                  </label>
                  </div>                  
                </div>
                <div class="mb-4.5 flex flex-col md:flex-row">
                  <label class="block mb-2">
                  Detail Project <p><h1 class="text-lg font-bold"><?= $project->detail ?></h1></p>
                  </label>
                </div>
                <hr>
                <br>
                <div class="mb-4.5 flex flex-col md:flex-row">
                  <h1 class="text-xl font-bold">Valuasi Project</h1>
                </div>
                <div class="mb-4.5 grid grid-cols-1 md:grid-cols-3 gap-4">

                  <div>
                    <label class="block mb-2">
                      Nilai Project
                      <p><h1 class="text-lg font-bold"><?= "Rp " . number_format($project->value, 0, ',', '.'); ?></h1></p>
                    </label>
                  </div>

                  <div>
                    <label class="block mb-2">
                      Sudah Dibayar Klien
                      <p><h1 class="text-lg font-bold"><?= "Rp " . number_format($terbayar_ops->total_dibayarkan, 0, ',', '.'); ?></h1></p>
                    </label>
                  </div>

                  <div>
                    <label class="block mb-2">
                      Belum Dibayar Klien
                      <?php $kurang = $project->value - $terbayar_ops->total_dibayarkan ?>
                      <p><h1 class="text-lg font-bold"><?= "Rp " . number_format($kurang, 0, ',', '.'); ?></h1></p>
                    </label>
                  </div>

                  <div>
                    <label class="block mb-2">
                      Utang Ke Vendor
                      <p><h1 class="text-lg font-bold"><?= "Rp " . number_format($bayar_vendor->total_hutang_vendor, 0, ',', '.'); ?></h1></p>
                    </label>
                  </div>

                  <div>
                    <label class="block mb-2">
                      Biaya Operasional (Faktual)
                      <p><h1 class="text-lg font-bold"><?= "Rp " . number_format($modal_ops->total_finance_out, 0, ',', '.'); ?></h1></p>
                    </label>
                  </div>

                  <?php $sisa = $bayar_vendor->total_hutang_vendor - $modal_ops->total_finance_out?>
                  <div>
                    <label class="block mb-2">
                      Sisa Utang Ke Vendor
                      <p><h1 class="text-lg font-bold"><?= "Rp " . number_format($sisa, 0, ',', '.'); ?></h1></p>
                    </label>
                  </div>

                </div>               
                
                <hr>
                <br>
                <div class="mb-4.5 flex flex-col md:flex-row">
                  <h1 class="text-xl font-bold">Profit / Loss</h1>
                </div>
                <div class="mb-4.5 grid grid-cols-1 md:grid-cols-3 gap-4">
                  <label class="block mb-2">Estimasi (Nilai Project - Utang ke Vendor)
                  <?php $estimasi = $project->value - $bayar_vendor->total_hutang_vendor ?>
                  <p><h1 class="text-lg font-bold"><?= "Rp " . number_format($estimasi, 0, ',', '.'); ?> 
                  <?php $presentase2 = ($estimasi / $project->value) * '100' ?>                
                  (<?= round($presentase2) ?> %)</h1></p>
                  </label>

                  <label class="block mb-2">Faktual (Nilai Project - Biaya Operasional)
                  <?php $profit = $project->value - $modal_ops->total_finance_out ?>
                  <p><h1 class="text-lg font-bold"><?= "Rp " . number_format($profit, 0, ',', '.'); ?> 
                  <?php $presentase = ($profit / $project->value) * '100' ?>                
                  (<?= round($presentase) ?> %)</h1></p>
                  </label>
                </div>


                <?php
                $roles = [
                  'koor_acara'      => 'Koordinator Acara',
                  'koor_lapangan'   => 'Koordinator Lapangan',
                  'koor_catering'   => 'Koordinator Catering',
                  'koor_pengantin'  => 'Koordinator Pengantin',
                  'koor_tamu'       => 'Koordinator Tamu',
                  'koor_tambahan1'  => 'Koordinator Tambahan1',
                  'koor_tambahan2'  => 'Koordinator Tambahan2'
                ];

                $hasCrew = false;
                foreach ($roles as $field => $label) {
                  if (!empty($crew_project->$field)) {
                  $hasCrew = true;
                  break;
                  }
                }

                if ($hasCrew): ?>
                  <h4 class="text-lg font-semibold mt-4 mb-2">List Crew</h4>
                  <?php foreach ($roles as $field => $label):
                  if (!empty($crew_project->$field)):
                    $crew = $this->Crud_m->view_where('crews', array('id_session' => $crew_project->$field))->row();
                  ?>
                  <label class="block mb-2"><strong><?= $label ?> : </strong><?= $crew->crew_name ?></label>
                  <?php 
                  endif;
                  endforeach; 
                endif; 
                ?>

   


                <!-- <div class="flex flex-wrap gap-2 mt-4">
                  <a href="<?= site_url('finance-project/edit/' . $project->id_session) ?>" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-center">Tambah Transaksi</a>
                  <a href="<?= site_url('finance-project/edit2/' . $project->id_session) ?>" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-center">Tambah Crew</a>
                  <a href="javascript:history.back()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 text-center">Kembali</a>
                </div> -->
              </form>
              <br><br>
              <!-- TAB BUTTON -->
              <div class="mb-4 flex gap-2">
                <button onclick="showTab('hutang')" id="tab-hutang"
                  class="px-4 py-2 bg-blue-500 text-white rounded">
                  Hutang
                </button>

                <button onclick="showTab('aktual')" id="tab-aktual"
                  class="px-4 py-2 bg-gray-300 text-black rounded">
                  Faktual
                </button>
              </div>

              <!-- ================= TAB HUTANG ================= -->
              <div id="content-hutang" class="tab-content">
                <div class="rounded-sm border border-stroke bg-white px-5 pb-2.5 pt-6 shadow-default">
                  <div class="max-w-full overflow-x-auto">
                    <table class="w-full table-auto">
                      <thead>
                        <tr class="bg-gray-2 text-left">
                          <th class="px-4 py-4"></th>
                          <th class="px-4 py-4">No</th>
                          <th class="px-4 py-4">Jatuh Tempo</th>
                          <th class="px-4 py-4">Nama Transaksi</th>
                          <th class="px-4 py-4">Kategori</th>
                          <th class="px-4 py-4">Nominal</th>                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php $no = 1; foreach ($financeaccutang as $p): ?>
                        <tr class="hover:bg-gray-100 hover:border-l-4 hover:border-blue-500 transition duration-150">
                          <td class="px-4 py-5 items-center">  
                            <a href="<?= site_url('crud_finance_project/delete_utang/' . $p->project_id_session . '/' . $p->id_session) ?>"
                               onclick="return confirm('Yakin ingin menghapus transaksi <?= $p->nama_transaksi ?> ?')"
                               class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">                               
                               <i class="fa fa-trash"></i>
                            </a>                            
                          </td>
                          <td class="px-4 py-5 items-center">  
                            <?= $no++ ?>
                          </td>                          
                          <td class="px-4 py-5"><?= tgl_indo($p->tanggal_jatuh_tempo) ?></td>

                          <td class="px-4 py-5">
                            <a href="<?= site_url('finance-project/edit3/' . $p->project_id_session . '/' . $p->id_session) ?>" 
                               class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200"
                               title="Klik untuk edit">
                               
                               <i class="fa fa-pen text-sm"></i>
                               <?= $p->nama_transaksi ?>
                            </a>
                          </td>
                          <td class="px-4 py-5">
                            <?php 
                              $kat = $this->Crud_m
                                ->view_where('operational_kategori', ['nomer_kategori' => $p->kategori])
                                ->row(); 
                            ?>
                            <?= !empty($kat->nama_kategori) ? $kat->nama_kategori : 'Belum di input' ?>
                          </td>
                          <td class="px-4 py-5 text-right">
                            Rp <?= number_format($p->nominal_transaksi, 0, ',', '.') ?>
                          </td>
                        </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <!-- ================= TAB AKTUAL ================= -->
              <div id="content-aktual" class="tab-content hidden">
                <div class="rounded-sm border border-stroke bg-white px-5 pb-2.5 pt-6 shadow-default">
                  <div class="max-w-full overflow-x-auto">
                    <table class="w-full table-auto">
                      <thead>
                        <tr class="bg-gray-2 text-left">
                          <th class="px-4 py-4"></th>
                          <th class="px-4 py-4">No</th>
                          <th class="px-4 py-4">Date</th>
                          <th class="px-4 py-4">Nama Transaksi</th>
                          <th class="px-4 py-4">Kategori</th>
                          <th class="px-4 py-4">Nominal</th>
                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        // Gambar bukti per transaksi (kunci = kelompok_id, atau id_session untuk transaksi lama)
                        $bukti_map = $this->finance_project_model->bukti_by_project($project->id_session);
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
                        <?php
                        // Satu simpan form = satu judul dengan beberapa item (kolom kelompok_id sama). Baris tanpa kelompok_id tampil sendiri-sendiri.
                        $no = 1; $grup = [];
                        foreach ($financeacc as $row) {
                            $k = !empty($row->kelompok_id) ? $row->kelompok_id : 's_' . $row->id_session;
                            $grup[$k][] = $row;
                        }
                        foreach ($grup as $kelompok_id => $items):
                            $p = $items[0];
                            if (count($items) > 1):
                                $total_grup = 0;
                                foreach ($items as $it) { $total_grup += (int) $it->nominal_transaksi; }
                        ?>
                        <tr class="bg-blue-50 border-t">
                          <td class="px-4 py-4 items-center">
                            <a href="<?= site_url('finance-project/delete_kelompok/' . $p->project_id_session . '/' . $kelompok_id) ?>"
                               onclick="return confirm('Yakin ingin menghapus transaksi <?= html_escape($p->nama_transaksi) ?> beserta <?= count($items) ?> itemnya?')"
                               class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">
                               <i class="fa fa-trash"></i>
                            </a>
                          </td>
                          <td class="px-4 py-4"><?= $no++ ?></td>
                          <td class="px-4 py-4"><?= tgl_indo($p->tanggal_transaksi) ?></td>
                          <td class="px-4 py-4 font-semibold">
                            <form method="post" action="<?= site_url('finance-project/rename_kelompok/' . $p->project_id_session . '/' . $kelompok_id) ?>" class="flex flex-wrap items-center gap-2" x-data="{ ubah: false }">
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
                            $kat_it = $this->Crud_m->view_where('operational_kategori', ['nomer_kategori' => $it->kategori])->row(); ?>
                        <tr class="hover:bg-gray-100 text-sm">
                          <td class="px-4 py-2"></td>
                          <td class="px-4 py-2"></td>
                          <td class="px-4 py-2"></td>
                          <td class="px-4 py-2 pl-8">
                            <a href="<?= site_url('finance-project/edit/' . $it->project_id_session . '/' . $it->id_session) ?>" class="text-blue-700 hover:underline" title="Klik untuk edit item ini">
                              <i class="fa fa-pen text-xs"></i> <?= html_escape($it->detail) ?>
                            </a>
                          </td>
                          <td class="px-4 py-2"><?= !empty($kat_it->nama_kategori) ? html_escape($kat_it->nama_kategori) : 'Belum di input' ?></td>
                          <td class="px-4 py-2 text-right">Rp <?= number_format($it->nominal_transaksi, 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr class="hover:bg-gray-100 hover:border-l-4 hover:border-blue-500 transition duration-150">
                          <td class="px-4 py-5 items-center">
                            <a href="<?= site_url('crud_finance_project/delete/' . $p->project_id_session . '/' . $p->id_session) ?>"
                               onclick="return confirm('Yakin ingin menghapus transaksi <?= $p->nama_transaksi ?> ?')"
                               class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">                               
                               <i class="fa fa-trash"></i>
                            </a>
                          </td>  
                          <td class="px-4 py-5 items-center">                            
                            <?= $no++ ?>
                          </td>                          
                          <td class="px-4 py-5"><?= tgl_indo($p->tanggal_transaksi) ?></td>

                          <?php
                          // Transaksi crew: detail berisi id_session crew (dari form Tambah Crew) -> edit lewat edit2.
                          // Nama berisi "crew" tetap dianggap crew (data lama).
                          $adalah_crew = stripos($p->nama_transaksi, 'crew') !== false
                              || (!in_array(trim((string) $p->detail), ['', '-'], true)
                                  && $this->Crud_m->view_where('crews', ['id_session' => $p->detail])->num_rows() > 0);
                          ?>
                          <?php if ($adalah_crew): ?>
                          <td class="px-4 py-5">
                            <a href="<?= site_url('finance-project/edit2/' . $p->project_id_session . '/' . $p->id_session) ?>" 
                               class="inline-flex items-center gap-1 bg-purple-100 text-purple-700 px-2 py-1 rounded hover:bg-purple-200"
                               title="Fee crew - klik untuk edit">
                               
                               <i class="fa fa-pen text-sm"></i>
                               <?= $p->nama_transaksi ?>
                            </a>
                            <?= $tampil_bukti(!empty($p->kelompok_id) ? $p->kelompok_id : $p->id_session) ?>
                          </td>

                          <?php else: ?>
                          <td class="px-4 py-5">
                            <a href="<?= site_url('finance-project/edit/' . $p->project_id_session . '/' . $p->id_session) ?>" 
                               class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200"
                               title="Klik untuk edit">
                               
                               <i class="fa fa-pen text-sm"></i>
                               <?= $p->nama_transaksi ?>
                            </a>
                            <?= $tampil_bukti(!empty($p->kelompok_id) ? $p->kelompok_id : $p->id_session) ?>
                          </td>
                          <?php endif; ?>

                          <td class="px-4 py-5">
                            <?php 
                              $kat = $this->Crud_m
                                ->view_where('operational_kategori', ['nomer_kategori' => $p->kategori])
                                ->row(); 
                            ?>
                            <?= !empty($kat->nama_kategori) ? $kat->nama_kategori : 'Belum di input' ?>
                          </td>
                          <td class="px-4 py-5 text-right">
                            Rp <?= number_format($p->nominal_transaksi, 0, ',', '.') ?>
                          </td>
                        </tr>
                        <?php endif; ?>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <!-- JS TAB -->
              <script>
                function showTab(tab) {
                  document.getElementById('content-hutang').classList.add('hidden');
                  document.getElementById('content-aktual').classList.add('hidden');

                  document.getElementById('tab-hutang').classList.remove('bg-blue-500','text-white');
                  document.getElementById('tab-aktual').classList.remove('bg-blue-500','text-white');

                  if(tab === 'hutang'){
                    document.getElementById('content-hutang').classList.remove('hidden');
                    document.getElementById('tab-hutang').classList.add('bg-blue-500','text-white');
                  } else {
                    document.getElementById('content-aktual').classList.remove('hidden');
                    document.getElementById('tab-aktual').classList.add('bg-blue-500','text-white');
                  }
                }
                if (window.location.hash === '#aktual') { showTab('aktual'); }
              </script>
            </div>
          </div>
        </div>
      </main>
      <!-- ===== Main Content End ===== -->
    </div>
    <!-- ===== Content Area End ===== -->
  </div>
  <script defer src="<?php echo base_url()?>assets/backend/bundle.js"></script>
</body>
</html>

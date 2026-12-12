<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crud_finance_project extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('project_model');
        $this->load->model('finance_project_model');
       
        $this->load->helper('url');
    }

    public function index() {

        if ($this->session->level=='1'){
            cek_session_akses_developer('project-acc',$this->session->id_session);
            $data['project'] = $this->project_model->get_all_project(); // Ubah pemanggilan model
            $this->load->view('projectacc/index', $data);

        }else if($this->session->level=='2'){
            cek_session_akses_administrator('project-acc',$this->session->id_session);
            $data['project'] = $this->project_model->get_all_project(); // Ubah pemanggilan model
            $this->load->view('projectacc/index', $data);

        }else if($this->session->level=='3'){
            cek_session_akses_staff_accounting('project-acc',$this->session->id_session);
            $data['project'] = $this->project_model->get_all_project(); // Ubah pemanggilan model
            $this->load->view('projectacc/index', $data);

        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('project-acc',$this->session->id_session);
            $data['project'] = $this->project_model->get_all_project(); // Ubah pemanggilan model
            $this->load->view('projectacc/index', $data);

        }else if($this->session->level=='5'){
            cek_session_akses_client('project-acc',$this->session->id_session);
            $data['aaa'] = '';
            $this->load->view('backend/v_home', $data);
            
        }else{
            redirect(base_url());
            }
    }

    public function create($id_session) {
        if ($this->session->level == '1') {
            cek_session_akses_developer('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering('operational_kategori','nomer_kategori','asc');
            $this->load->view('projectacc/create', $data);

        } else if ($this->session->level == '2') {
            cek_session_akses_administrator('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering('operational_kategori','nomer_kategori','asc');
            $this->load->view('projectacc/create', $data);

        } else if ($this->session->level == '3') {
            cek_session_akses_staff_accounting('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering('operational_kategori','nomer_kategori','asc');
            $this->load->view('projectacc/create', $data);

        } else if ($this->session->level == '4') {
            cek_session_akses_staff_admin('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $this->load->view('projectacc/create', $data);

        } else if ($this->session->level == '5') {
            cek_session_akses_client('project-acc', $this->session->id_session);
            $data['aaa'] = '';
            $this->load->view('backend/v_home', $data);

        } else {
            redirect(base_url());
        }
    }

    // Daftar crew untuk form transaksi crew: hanya yang BELUM punya transaksi crew di project ini
    // (transaksi crew menyimpan id_session crew di kolom detail). $kecuali = crew milik transaksi yang sedang diedit, tetap ditampilkan.
    private function _crew_belum_ada($crews, $project_id_session, $kecuali = null) {
        $sudah = [];
        foreach ($this->finance_project_model->get_all_projectacc($project_id_session) as $t) {
            $d = trim((string) $t->detail);
            if ($d !== '' && $d !== '-') { $sudah[$d] = true; }
        }
        return array_values(array_filter((array) $crews, function ($c) use ($sudah, $kecuali) {
            return !isset($sudah[$c['id_session']]) || ($kecuali !== null && (string) $kecuali === (string) $c['id_session']);
        }));
    }

    public function create2($id_session) {
        if ($this->session->level == '1') {
            cek_session_akses_developer('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['crews'] = $this->_crew_belum_ada($this->finance_project_model->view_join_where('crew_projects', $id_session, 'crews', 'crew_id', 'id_session'), $id_session);
            $this->load->view('projectacc/create_crew', $data);

        } else if ($this->session->level == '2') {
            cek_session_akses_administrator('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['crews'] = $this->_crew_belum_ada($this->finance_project_model->view_join_where('crew_projects', $id_session, 'crews', 'crew_id', 'id_session'), $id_session);
            $this->load->view('projectacc/create_crew', $data);

        } else if ($this->session->level == '3') {
            cek_session_akses_staff_accounting('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['crews'] = $this->_crew_belum_ada($this->finance_project_model->view_join_where('crew_projects', $id_session, 'crews', 'crew_id', 'id_session'), $id_session);
            $this->load->view('projectacc/create_crew', $data);

        } else if ($this->session->level == '4') {
            cek_session_akses_staff_admin('project-acc', $this->session->id_session);
            redirect(base_url());

        } else if ($this->session->level == '5') {
            cek_session_akses_client('project-acc', $this->session->id_session);
            redirect(base_url());

        } else {
            redirect(base_url());
        }
    }

    public function create3($id_session) {
        if ($this->session->level == '1') {
            cek_session_akses_developer('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering_payable('operational_kategori','nomer_kategori','asc','210102');
            $this->load->view('projectacc/create_utang', $data);

        } else if ($this->session->level == '2') {
            cek_session_akses_administrator('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering_payable('operational_kategori','nomer_kategori','asc','210102');
            $this->load->view('projectacc/create_utang', $data);

        } else if ($this->session->level == '3') {
            cek_session_akses_staff_accounting('project-acc', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['kategori'] = $this->project_model->view_ordering_payable('operational_kategori','nomer_kategori','asc','210102');
            $this->load->view('projectacc/create_utang', $data);

        } else if ($this->session->level == '4') {
            cek_session_akses_staff_admin('project-acc', $this->session->id_session);
            $data['aaa'] = '';
            $this->load->view('backend/v_home', $data);
        } else if ($this->session->level == '5') {
            cek_session_akses_client('project-acc', $this->session->id_session);
            $data['aaa'] = '';
            $this->load->view('backend/v_home', $data);

        } else {
            redirect(base_url());
        }
    }

    // ===== Bukti / gambar transaksi =====
    private function _bukti_dir() {
        return FCPATH . 'assets/uploads/bukti_finance/';
    }

    private function _bukti_boleh() {
        return in_array($this->session->level, ['1', '2', '3'], true) && $this->finance_project_model->bukti_aktif();
    }

    private function _hapus_file_bukti($files) {
        foreach ((array) $files as $nama) {
            if (preg_match('/^[A-Za-z0-9_]+\.(jpg|png|webp)$/', $nama)) {
                @unlink($this->_bukti_dir() . $nama);
            }
        }
    }

    // Simpan gambar dari input bukti[] ke transaksi ber-kunci $acc_key. Kembalikan daftar pesan masalah (kosong = semua beres).
    private function _simpan_bukti($project_id_session, $acc_key) {
        $masalah = [];
        if (!$this->_bukti_boleh() || empty($_FILES['bukti']) || !is_array($_FILES['bukti']['name'])) {
            return $masalah;
        }
        $maks_file = 5 * 1024 * 1024;
        $maks_total = 10;
        $sudah = count($this->finance_project_model->bukti_by_key($project_id_session, $acc_key));
        $dir = $this->_bukti_dir();
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            return ['Folder penyimpanan gambar tidak bisa dibuat.'];
        }
        if (!file_exists($dir . '.htaccess')) {
            // Folder khusus gambar: skrip tidak boleh dijalankan dan isi folder tidak ditampilkan
            @file_put_contents($dir . '.htaccess', "Options -Indexes\n<FilesMatch \"\\.(php|phtml|php[0-9]|phar|pl|py|cgi|sh)\$\">\n  Require all denied\n</FilesMatch>\n");
            @file_put_contents($dir . 'index.html', '');
        }
        $tipe_ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

        foreach ($_FILES['bukti']['name'] as $i => $nama_asli) {
            $err = $_FILES['bukti']['error'][$i];
            if ($err === UPLOAD_ERR_NO_FILE) { continue; }
            $nama_asli = mb_substr(basename((string) $nama_asli), 0, 200);
            if ($err !== UPLOAD_ERR_OK) {
                $masalah[] = $nama_asli . ': gagal diunggah' . (($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) ? ' (ukuran melebihi batas server)' : '') . '.';
                continue;
            }
            if ($sudah >= $maks_total) {
                $masalah[] = $nama_asli . ': dilewati, satu transaksi maksimal ' . $maks_total . ' gambar.';
                continue;
            }
            $tmp = $_FILES['bukti']['tmp_name'][$i];
            $ukuran = (int) $_FILES['bukti']['size'][$i];
            if (!is_uploaded_file($tmp) || $ukuran <= 0 || $ukuran > $maks_file) {
                $masalah[] = $nama_asli . ': ukuran harus di bawah 5 MB.';
                continue;
            }
            $info = @getimagesize($tmp);
            if (!$info || !isset($tipe_ext[$info[2]])) {
                $masalah[] = $nama_asli . ': bukan gambar JPG/PNG/WEBP.';
                continue;
            }
            $nama_file = 'bukti_' . bin2hex(random_bytes(12)) . '.' . $tipe_ext[$info[2]];
            if (!move_uploaded_file($tmp, $dir . $nama_file)) {
                $masalah[] = $nama_asli . ': gagal menyimpan file.';
                continue;
            }
            $this->finance_project_model->bukti_tambah([
                'project_id_session' => $project_id_session,
                'acc_key' => $acc_key,
                'file_name' => $nama_file,
                'nama_asli' => $nama_asli,
                'ukuran' => $ukuran,
                'created_by' => (string) $this->session->id_session,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $sudah++;
        }
        return $masalah;
    }
    // Baca input item_* dari form, kembalikan baris yang lengkap saja
    private function _item_rows($detail_umum) {
        $item_kategori = (array) $this->input->post('item_kategori');
        $item_nama     = (array) $this->input->post('item_nama');
        $item_harga    = (array) $this->input->post('item_harga');
        $item_qty      = (array) $this->input->post('item_qty');

        $rows = [];
        foreach ($item_nama as $i => $nama_item) {
            $nama_item = trim((string) $nama_item);
            $harga = (int) str_replace('.', '', isset($item_harga[$i]) ? $item_harga[$i] : '0');
            $qty   = (float) str_replace(',', '.', isset($item_qty[$i]) ? $item_qty[$i] : '0');
            $kat   = isset($item_kategori[$i]) ? $item_kategori[$i] : '';
            if ($nama_item === '' || $harga <= 0 || $qty <= 0 || $kat === '' || $kat === '-') {
                continue;
            }
            $rows[] = [
                'kategori' => $kat,
                'nominal'  => (int) round($harga * $qty),
                'detail'   => mb_substr($nama_item . ' (' . $qty . ' x ' . number_format($harga, 0, ',', '.') . ')'
                              . ($detail_umum !== '' ? ' - ' . $detail_umum : ''), 0, 255),
            ];
        }
        return $rows;
    }
    public function store($id_session) {

        $id_session = hash('sha256', bin2hex(random_bytes(16)));

        if ($this->agent->is_browser()) // Agent untuk fitur di log activity
        {
            $agent = 'Desktop ' .$this->agent->browser().' '.$this->agent->version();
        }
        elseif ($this->agent->is_robot())
        {
            $agent = $this->agent->robot();
        }
        elseif ($this->agent->is_mobile())
        {
            $agent = 'Mobile' .$this->agent->mobile().''.$this->agent->version();
        }
        else
        {
            $agent = 'Unidentified User Agent';
        }

        $nama_transaksi =  $this->input->post('nama_transaksi');
        $tanggal = $this->input->post('event_date');
        $detail_umum = trim((string) $this->input->post('detail'));
        $project_id_session = $this->input->post('project_id_session');

        $rows = $this->_item_rows($detail_umum);

        if (empty($rows)) {
            $this->session->set_flashdata('Error', 'Minimal isi satu item transaksi dengan lengkap');
            redirect('finance-project/create/' . $project_id_session);
            return;
        }

        // Satu simpan = satu kelompok (judul) berisi beberapa item; dipakai untuk menampilkannya jadi satu judul.
        $kelompok_id = hash('sha256', bin2hex(random_bytes(16)));
        $punya_kelompok = $this->db->field_exists('kelompok_id', 'project_acc'); // migrasi db belum dijalankan -> tetap bisa simpan

        $id_pertama = null;
        foreach ($rows as $r) {
            $id_item = hash('sha256', bin2hex(random_bytes(16)));
            if ($id_pertama === null) { $id_pertama = $id_item; }

            $this->db->insert('project_acc', ($punya_kelompok ? ['kelompok_id' => $kelompok_id] : []) + [
                'id_session'  => $id_item,
                'project_id_session'  => $project_id_session,
                'nama_transaksi' => $nama_transaksi,
                'tanggal_transaksi' => $tanggal,
                'nominal_transaksi' => $r['nominal'],
                'metode_transaksi' => $this->input->post('metode'),
                'kategori'    => $r['kategori'],
                'detail' => $r['detail'],
                'create_by' => $this->session->id_session,
            ]);

            $this->project_model->insert_accounting($id_item, [
                'accounting_id_session' => $id_item,
                'accounting_nomer_kategori' => $r['kategori'],
                'accounting_nominal' => $r['nominal'],
                'accounting_tanggal' => $tanggal,
                'accounting_nama_transaksi'=> $nama_transaksi
            ]);
        }
        $id_session = $id_pertama;

        $status = 'Tambah Transaksi' ;
        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'finance-project/create',
            'log_activity_document_no' => $id_session,
            'log_activity_status' => $status,
            'log_activity_platform'=> $agent,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->project_model->insert_log_activity($data_log);



        $masalah_bukti = $this->_simpan_bukti($project_id_session, $punya_kelompok ? $kelompok_id : $id_pertama);
        $this->session->set_flashdata('Success', 'Finance Project berhasil diupdate' . ($masalah_bukti ? '. Catatan gambar: ' . implode(' ', $masalah_bukti) : ''));
        redirect('finance-project/lihat/' . $project_id_session . '#aktual');
    }

    public function store3($id_session) {

        $id_session = hash('sha256', bin2hex(random_bytes(16)));

        if ($this->agent->is_browser()) // Agent untuk fitur di log activity
        {
            $agent = 'Desktop ' .$this->agent->browser().' '.$this->agent->version();
        }
        elseif ($this->agent->is_robot())
        {
            $agent = $this->agent->robot();
        }
        elseif ($this->agent->is_mobile())
        {
            $agent = 'Mobile' .$this->agent->mobile().''.$this->agent->version();
        }
        else
        {
            $agent = 'Unidentified User Agent';
        }

        $nominal = str_replace('.', '', $this->input->post('value'));
        $kategori = $this->input->post('kategori');
        $nama_transaksi =  $this->input->post('nama_transaksi');
        $tanggal = $this->input->post('event_date');

        $data = [
            'id_session'  => $id_session,
            'project_id_session'  => $this->input->post('project_id_session'),
            'nama_transaksi' => $nama_transaksi,
            'tanggal_jatuh_tempo' => $tanggal,
            'nominal_transaksi' => $nominal,
            'metode_transaksi' => $this->input->post('metode'),
            'kategori'    => $kategori,    
            'detail' => $this->input->post('detail'),
            'create_by' => $this->session->id_session,
        ];
        $this->db->insert('project_acc_utang', $data);

        $project_id_session = $this->input->post('project_id_session');

        $status = 'Tambah Transaksi Utang Project' ;
        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'finance-project/create3/'.$project_id_session,
            'log_activity_document_no' => $id_session,
            'log_activity_status' => $status,
            'log_activity_platform'=> $agent,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->project_model->insert_log_activity($data_log);



         $data_accounting = array(

            'accounting_id_session' => $id_session,
            'accounting_nomer_kategori' => $kategori,
            'accounting_nominal' => $nominal,
            'accounting_tanggal' => $tanggal,
            'accounting_nama_transaksi'=> $nama_transaksi
            
        );

        $this->project_model->insert_accounting($id_session,$data_accounting);

        $this->session->set_flashdata('Success', 'Finance Project Utang berhasil diupdate');
        redirect('finance-project/lihat/' . $project_id_session);
    }

    public function store2($id_session) {

        $id_session = hash('sha256', bin2hex(random_bytes(16)));

        if ($this->agent->is_browser()) // Agent untuk fitur di log activity
        {
            $agent = 'Desktop ' .$this->agent->browser().' '.$this->agent->version();
        }
        elseif ($this->agent->is_robot())
        {
            $agent = $this->agent->robot();
        }
        elseif ($this->agent->is_mobile())
        {
            $agent = 'Mobile' .$this->agent->mobile().''.$this->agent->version();
        }
        else
        {
            $agent = 'Unidentified User Agent';
        }

        $nominal = str_replace('.', '', $this->input->post('value'));
        $kategori = $this->input->post('kategori');
        $nama_transaksi =  $this->input->post('nama_transaksi');
        $tanggal = $this->input->post('event_date');

        $data = [
            'id_session'  => $id_session,
            'project_id_session'  => $this->input->post('project_id_session'),
            'nama_transaksi' =>$nama_transaksi,
            'tanggal_transaksi' => $tanggal,
            'kategori'    => $kategori, 
            'nominal_transaksi' =>$nominal,
            'metode_transaksi' => $this->input->post('metode'),
            'detail' => $this->input->post('detail'),
            'create_by' => $this->session->id_session,
        ];
        $this->db->insert('project_acc', $data);

        $project_id_session = $this->input->post('project_id_session');

        $status = 'Tambah Crew' ;
        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'finance-project/create2',
            'log_activity_document_no' => $id_session,
            'log_activity_status' => $status,
            'log_activity_platform'=> $agent,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->project_model->insert_log_activity($data_log);

        $data_accounting = array(

            'accounting_id_session' => $id_session,
            'accounting_nomer_kategori' => $kategori,
            'accounting_nominal' => $nominal,
            'accounting_tanggal' => $tanggal,
            'accounting_nama_transaksi'=> $nama_transaksi
            
        );

        $this->project_model->insert_accounting($id_session,$data_accounting);

        $masalah_bukti = $this->_simpan_bukti($project_id_session, $id_session);
        $this->session->set_flashdata('Success', 'Finance Project berhasil diupdate' . ($masalah_bukti ? '. Catatan gambar: ' . implode(' ', $masalah_bukti) : ''));
        redirect('finance-project/lihat/' . $project_id_session);
    }

    public function edit($project_id_session, $id_session) {
        if ($this->session->level=='1'){
            cek_session_akses_developer('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids($project_id_session, $id_session);
            $this->load->view('projectacc/edit', $data);

        }else if($this->session->level=='2'){
            cek_session_akses_administrator('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids($project_id_session, $id_session);
            $this->load->view('projectacc/edit', $data);

        }else if($this->session->level=='3'){
            cek_session_akses_staff_accounting('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids($project_id_session, $id_session);
            $this->load->view('projectacc/edit', $data);

        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids($project_id_session, $id_session);
            $this->load->view('projectacc/edit', $data);

        }else if($this->session->level=='5'){
            cek_session_akses_client('finance-project', $this->session->id_session);
            redirect(base_url());

        }else{
            redirect(base_url());
        }
    }


    public function edit3($project_id_session, $id_session) {
        if ($this->session->level=='1'){
            cek_session_akses_developer('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->project_model->view_ordering_payable('operational_kategori','nomer_kategori','asc','210102');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids_utang($project_id_session, $id_session);
            $this->load->view('projectacc/edit_utang', $data);

        }else if($this->session->level=='2'){
            cek_session_akses_administrator('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->project_model->view_ordering_payable('operational_kategori','nomer_kategori','asc','210102');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids_utang($project_id_session, $id_session);
            $this->load->view('projectacc/edit_utang', $data);

        }else if($this->session->level=='3'){
            cek_session_akses_staff_accounting('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->project_model->view_ordering_payable('operational_kategori','nomer_kategori','asc','210102');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids_utang($project_id_session, $id_session);
            $this->load->view('projectacc/edit_utang', $data);

        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('finance-project', $this->session->id_session);
            redirect(base_url());

        }else if($this->session->level=='5'){
            cek_session_akses_client('finance-project', $this->session->id_session);
            redirect(base_url());

        }else{
            redirect(base_url());
        }
    }
    
    public function edit2($project_id_session, $id_session) {
        if ($this->session->level == '1') {
            cek_session_akses_developer('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids($project_id_session, $id_session);
            $data['crews'] = $this->_crew_belum_ada($this->finance_project_model->view_join_where('crew_projects', $project_id_session, 'crews', 'crew_id', 'id_session'), $project_id_session, $data['transaction']->detail ?? null);
            $this->load->view('projectacc/edit_crew', $data);

        } else if ($this->session->level == '2') {
            cek_session_akses_administrator('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids($project_id_session, $id_session);
            $data['crews'] = $this->_crew_belum_ada($this->finance_project_model->view_join_where('crew_projects', $project_id_session, 'crews', 'crew_id', 'id_session'), $project_id_session, $data['transaction']->detail ?? null);
            $this->load->view('projectacc/edit_crew', $data);

        } else if ($this->session->level == '3') {
            cek_session_akses_staff_accounting('finance-project', $this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($project_id_session);
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['transaction'] = $this->finance_project_model->get_transaction_by_ids($project_id_session, $id_session);
            $data['crews'] = $this->_crew_belum_ada($this->finance_project_model->view_join_where('crew_projects', $project_id_session, 'crews', 'crew_id', 'id_session'), $project_id_session, $data['transaction']->detail ?? null);
            $this->load->view('projectacc/edit_crew', $data);

        } else if ($this->session->level == '4') {
            cek_session_akses_staff_admin('finance-project', $this->session->id_session);
            redirect(base_url());

        } else if ($this->session->level == '5') {
            cek_session_akses_client('finance-project', $this->session->id_session);
            redirect(base_url());

        } else {
            redirect(base_url());
        }
    }

    public function update($project_id_session, $id_session) {

        if ($this->agent->is_browser()) // Agent untuk fitur di log activity
        {
            $agent = 'Desktop ' .$this->agent->browser().' '.$this->agent->version();
        }
        elseif ($this->agent->is_robot())
        {
            $agent = $this->agent->robot();
        }
        elseif ($this->agent->is_mobile())
        {
            $agent = 'Mobile' .$this->agent->mobile().''.$this->agent->version();
        }
        else
        {
            $agent = 'Unidentified User Agent';
        }

        $nama_transaksi =  $this->input->post('nama_transaksi');
        $tanggal = $this->input->post('event_date');
        $metode = $this->input->post('metode');
        $detail_umum = trim((string) $this->input->post('detail'));
        $project_id_session = $this->input->post('project_id_session');

        $rows = $this->_item_rows($detail_umum);
        if (empty($rows)) {
            $this->session->set_flashdata('Error', 'Minimal isi satu item transaksi dengan lengkap');
            redirect('finance-project/edit/' . $project_id_session . '/' . $id_session);
            return;
        }

        // Kelompok (judul) tempat item ini berada: item tambahan ikut kelompok yang sama, dan perubahan nama menyebar ke semua item
        $kelompok_id = null;
        if ($this->db->field_exists('kelompok_id', 'project_acc')) {
            $baris_lama = $this->db->get_where('project_acc', ['id_session' => $id_session, 'project_id_session' => $project_id_session])->row();
            $kelompok_id = ($baris_lama && !empty($baris_lama->kelompok_id)) ? $baris_lama->kelompok_id : null;
        }

        // Item pertama memperbarui transaksi ini, item tambahan disimpan sebagai transaksi baru
        foreach ($rows as $n => $r) {
            if ($n === 0) {
                $id_item = $id_session;
                $this->db->where('id_session', $id_session);
                $this->db->update('project_acc', [
                    'nama_transaksi' => $nama_transaksi,
                    'tanggal_transaksi' => $tanggal,
                    'nominal_transaksi' => $r['nominal'],
                    'kategori' => $r['kategori'],
                    'metode_transaksi' => $metode,
                    'detail' => $r['detail'],
                ]);
            } else {
                $id_item = hash('sha256', bin2hex(random_bytes(16)));
                $this->db->insert('project_acc', ($kelompok_id !== null ? ['kelompok_id' => $kelompok_id] : []) + [
                    'id_session' => $id_item,
                    'project_id_session' => $project_id_session,
                    'nama_transaksi' => $nama_transaksi,
                    'tanggal_transaksi' => $tanggal,
                    'nominal_transaksi' => $r['nominal'],
                    'metode_transaksi' => $metode,
                    'kategori' => $r['kategori'],
                    'detail' => $r['detail'],
                    'create_by' => $this->session->id_session,
                ]);
            }
            $this->project_model->insert_accounting($id_item, [
                'accounting_id_session' => $id_item,
                'accounting_nomer_kategori' => $r['kategori'],
                'accounting_nominal' => $r['nominal'],
                'accounting_tanggal' => $tanggal,
                'accounting_nama_transaksi'=> $nama_transaksi
            ]);
        }
        if ($kelompok_id !== null) {
            // Nama, tanggal, dan metode pembayaran milik seluruh transaksi -> berlaku ke semua item dalam kelompok
            $this->_sync_nama_kelompok($project_id_session, $kelompok_id, $nama_transaksi, $tanggal ?: null, $metode);
        }
        $status = 'Update Transaksi' ;
        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'finance-project/edit',
            'log_activity_document_no' => $id_session,
            'log_activity_status' => $status,
            'log_activity_platform'=> $agent,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->project_model->insert_log_activity($data_log);


        // Gambar: hapus yang dicentang, lalu simpan unggahan baru (kunci = kelompok transaksi, atau id transaksi lama tanpa kelompok)
        $masalah_bukti = [];
        if ($this->_bukti_boleh()) {
            $acc_key = $kelompok_id !== null ? $kelompok_id : $id_session;
            $hapus = array_values(array_filter(array_map('intval', (array) $this->input->post('hapus_bukti'))));
            if ($hapus) {
                $this->_hapus_file_bukti($this->finance_project_model->bukti_hapus($project_id_session, $acc_key, $hapus));
            }
            $masalah_bukti = $this->_simpan_bukti($project_id_session, $acc_key);
        }

        $this->session->set_flashdata('Success', 'Finance Project berhasil diupdate' . ($masalah_bukti ? '. Catatan gambar: ' . implode(' ', $masalah_bukti) : ''));
        redirect('finance-project/lihat/' . $project_id_session . '#aktual');
    }

    public function update3($project_id_session, $id_session) {

        if ($this->agent->is_browser()) // Agent untuk fitur di log activity
        {
            $agent = 'Desktop ' .$this->agent->browser().' '.$this->agent->version();
        }
        elseif ($this->agent->is_robot())
        {
            $agent = $this->agent->robot();
        }
        elseif ($this->agent->is_mobile())
        {
            $agent = 'Mobile' .$this->agent->mobile().''.$this->agent->version();
        }
        else
        {
            $agent = 'Unidentified User Agent';
        }

        $nominal = str_replace('.', '', $this->input->post('value'));
        $kategori = $this->input->post('kategori');
        $nama_transaksi =  $this->input->post('nama_transaksi');
        $tanggal = $this->input->post('event_date');

        $data = [
            'nama_transaksi' => $nama_transaksi,
            'tanggal_jatuh_tempo' => $tanggal,
            'nominal_transaksi' => $nominal,
            'kategori' => $kategori,
            'metode_transaksi' => $this->input->post('metode'),
            'detail' => $this->input->post('detail'),
        ];
        $this->db->where('id_session', $id_session);
        $this->db->update('project_acc_utang', $data);

        $project_id_session = $this->input->post('project_id_session');

        $status = 'Update Utang' ;
        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'finance-project/edit/'.$project_id_session,
            'log_activity_document_no' => $id_session,
            'log_activity_status' => $status,
            'log_activity_platform'=> $agent,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->project_model->insert_log_activity($data_log);


        $data_accounting = array(

            'accounting_id_session' => $id_session,
            'accounting_nomer_kategori' => $kategori,
            'accounting_nominal' => $nominal,
            'accounting_tanggal' => $tanggal,
            'accounting_nama_transaksi'=> $nama_transaksi
            
        );

        $this->project_model->insert_accounting($id_session, $data_accounting);

        $this->session->set_flashdata('Success', 'Utang Project berhasil diupdate');
        redirect('finance-project/lihat/' . $project_id_session);
    }

    public function update2($project_id_session, $id_session) {

        if ($this->agent->is_browser()) // Agent untuk fitur di log activity
        {
            $agent = 'Desktop ' .$this->agent->browser().' '.$this->agent->version();
        }
        elseif ($this->agent->is_robot())
        {
            $agent = $this->agent->robot();
        }
        elseif ($this->agent->is_mobile())
        {
            $agent = 'Mobile' .$this->agent->mobile().''.$this->agent->version();
        }
        else
        {
            $agent = 'Unidentified User Agent';
        }

        $nominal = str_replace('.', '', $this->input->post('value'));
        $kategori = $this->input->post('kategori');
        $nama_transaksi =  $this->input->post('nama_transaksi');
        $tanggal = $this->input->post('event_date');

        $data = [
            'nama_transaksi' => $nama_transaksi,
            'tanggal_transaksi' => $tanggal,
            'kategori' => $kategori,
            'nominal_transaksi' => $nominal,
            'metode_transaksi' => $this->input->post('metode'),
            'detail' => $this->input->post('detail'),
        ];
        $this->db->where('id_session', $id_session);
        $this->db->update('project_acc', $data);

        $project_id_session = $this->input->post('project_id_session');

        $status = 'Update Transaksi' ;
        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'finance-project/edit2',
            'log_activity_document_no' => $id_session,
            'log_activity_status' => $status,
            'log_activity_platform'=> $agent,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->project_model->insert_log_activity($data_log);

        $data_accounting = array(

            'accounting_id_session' => $id_session,
            'accounting_nomer_kategori' => $kategori,
            'accounting_nominal' => $nominal,
            'accounting_tanggal' => $tanggal,
            'accounting_nama_transaksi'=> $nama_transaksi
            
        );

        $this->project_model->insert_accounting($id_session, $data_accounting);

        // Gambar: kunci = kelompok transaksi bila ada, jika tidak id transaksi
        $masalah_bukti = [];
        if ($this->_bukti_boleh()) {
            $trx = $this->db->select('kelompok_id')->get_where('project_acc', ['id_session' => $id_session])->row();
            $acc_key = (!empty($trx->kelompok_id)) ? $trx->kelompok_id : $id_session;
            $hapus = array_values(array_filter(array_map('intval', (array) $this->input->post('hapus_bukti'))));
            if ($hapus) {
                $this->_hapus_file_bukti($this->finance_project_model->bukti_hapus($project_id_session, $acc_key, $hapus));
            }
            $masalah_bukti = $this->_simpan_bukti($project_id_session, $acc_key);
        }

        $this->session->set_flashdata('Success', 'Finance Project berhasil diupdate' . ($masalah_bukti ? '. Catatan gambar: ' . implode(' ', $masalah_bukti) : ''));
        redirect('finance-project/lihat/' . $project_id_session);
    }


    public function lihat($id_session) {

        if ($this->session->level=='1'){
            cek_session_akses_developer('project',$this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);         
            $data['financeacc'] = $this->finance_project_model->get_all_projectacc($id_session);
            $data['financeaccutang'] = $this->finance_project_model->get_all_projectacc_utang($id_session);
            $data['modal_ops'] = $this->finance_project_model->get_finance_out($id_session);
            $data['bayar_vendor'] = $this->finance_project_model->get_finance_utang($id_session);
            $data['terbayar_ops'] = $this->finance_project_model->get_finance_dibayarklien($id_session);
            $this->load->view('projectacc/lihat', $data);

        }else if($this->session->level=='2'){
            cek_session_akses_administrator('project',$this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);
            $data['financeacc'] = $this->finance_project_model->get_all_projectacc($id_session);
            $data['financeaccutang'] = $this->finance_project_model->get_all_projectacc_utang($id_session);
            $data['modal_ops'] = $this->finance_project_model->get_finance_out($id_session);
            $data['bayar_vendor'] = $this->finance_project_model->get_finance_utang($id_session);
            $data['terbayar_ops'] = $this->finance_project_model->get_finance_dibayarklien($id_session);
            $this->load->view('projectacc/lihat', $data);

        }else if($this->session->level=='3'){
            cek_session_akses_staff_accounting('project',$this->session->id_session);
            $data['project'] = $this->project_model->get_project_by_session($id_session);         
            $data['financeacc'] = $this->finance_project_model->get_all_projectacc($id_session);
            $data['financeaccutang'] = $this->finance_project_model->get_all_projectacc_utang($id_session);
            $data['modal_ops'] = $this->finance_project_model->get_finance_out($id_session);
            $data['bayar_vendor'] = $this->finance_project_model->get_finance_utang($id_session);
            $data['terbayar_ops'] = $this->finance_project_model->get_finance_dibayarklien($id_session);
            $this->load->view('projectacc/lihat', $data);

        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('project',$this->session->id_session);
            redirect(base_url());

        }else if($this->session->level=='5'){
            cek_session_akses_client('project',$this->session->id_session);
            redirect(base_url());
            
        }else{
            redirect(base_url());
            }
    }

    public function recycle_bin() {

        if ($this->session->level=='1'){
            cek_session_akses_developer('project',$this->session->id_session);
            $data['project'] = $this->project_model->get_deleted_project();  // Get projects with status 'delete'
            $this->load->view('project/recycle_bin', $data);

        }else if($this->session->level=='2'){
            cek_session_akses_administrator('project',$this->session->id_session);
            $data['project'] = $this->project_model->get_deleted_project();  // Get projects with status 'delete'
            $this->load->view('project/recycle_bin', $data);

        }else if($this->session->level=='3'){
            cek_session_akses_staff_accounting('project',$this->session->id_session);
            redirect(base_url());

        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('project',$this->session->id_session);
            $data['project'] = $this->project_model->get_deleted_project();  // Get projects with status 'delete'
            $this->load->view('project/recycle_bin', $data);

        }else if($this->session->level=='5'){
            cek_session_akses_client('project',$this->session->id_session);
            redirect(base_url());
            
        }else{
            redirect(base_url());
            }
    }

    public function restore($id_session) {

        if ($this->agent->is_browser()) // Agent untuk fitur di log activity
                {
                      $agent = 'Desktop ' .$this->agent->browser().' '.$this->agent->version();
                }
                elseif ($this->agent->is_robot())
                {
                      $agent = $this->agent->robot();
                }
                elseif ($this->agent->is_mobile())
                {
                      $agent = 'Mobile' .$this->agent->mobile().''.$this->agent->version();
                }
                else
                {
                      $agent = 'Unidentified User Agent';
                }

        $data = ['status' => 'create'];
        $this->project_model->update_project($id_session, $data);
    
        // Update juga di tabel clients
        $this->db->where('id_session', $id_session);
        $this->db->update('clients', $data);

        // Update juga di tabel crew_projects
        $this->db->where('project_id', $id_session);
        $this->db->update('crew_projects', $data);

        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'project/restore',
            'log_activity_document_no' => $id_session,
            'log_activity_status' => 'Restore',
            'log_activity_platform'=> $agent,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->project_model->insert_log_activity($data_log);      
    
        $this->session->set_flashdata('Success', 'Project berhasil dipulihkan');
        redirect('project/recycle_bin');
    }


    public function delete($project_id_session, $id_session) {

        // Cek apakah data ada
        $project_acc = $this->db->get_where('project_acc', [
            'id_session' => $id_session, 
            'project_id_session' => $project_id_session
        ])->row();

        if (!$project_acc) {
            $this->session->set_flashdata('error', 'Project ID tidak ditemukan.');
            redirect('finance-project/lihat/' . $project_id_session . '#aktual');
            return;
        }

        // Jalankan delete
        $delete_project = $this->finance_project_model->delete_permanent($project_id_session, $id_session);
        $delete_accounting = $this->finance_project_model->delete_accounting($id_session);

        if ($delete_project && $delete_accounting) {
            $this->session->set_flashdata('success', 'Project Finance berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data.');
        }

        redirect('finance-project/lihat/' . $project_id_session . '#aktual');
    }


    // Samakan nama transaksi semua item dalam satu kelompok (project_acc + jurnal accounting).
    // $tanggal (Y-m-d) opsional: kalau diisi, tanggal transaksi semua item ikut disamakan.
    private function _sync_nama_kelompok($project_id_session, $kelompok_id, $nama, $tanggal = null, $metode = null) {
        $where = ['kelompok_id' => $kelompok_id, 'project_id_session' => $project_id_session];
        $ids = array_column($this->db->select('id_session')->get_where('project_acc', $where)->result_array(), 'id_session');
        if (empty($ids)) {
            return;
        }
        $acc = ['accounting_nama_transaksi' => $nama];
        $pa  = ['nama_transaksi' => $nama];
        if ($tanggal !== null) {
            $pa['tanggal_transaksi'] = $tanggal;
            $acc['accounting_tanggal'] = $tanggal;
        }
        if ($metode !== null && $metode !== '') {
            $pa['metode_transaksi'] = $metode;
        }
        $this->db->where($where)->update('project_acc', $pa);
        $this->db->where_in('accounting_id_session', $ids)->update('accounting', $acc);
    }

    // Ubah nama transaksi (judul) -> otomatis berlaku ke semua item di dalamnya.
    public function rename_kelompok($project_id_session, $kelompok_id) {
        $kembali = 'finance-project/lihat/' . $project_id_session . '#aktual';
        $nama = trim((string) $this->input->post('nama_transaksi'));

        if (!in_array($this->session->level, ['1', '2', '3'], true) || !$this->db->field_exists('kelompok_id', 'project_acc')
            || $this->input->method() !== 'post') {
            redirect($kembali);
            return;
        }
        if ($nama === '') {
            $this->session->set_flashdata('error', 'Nama transaksi tidak boleh kosong.');
            redirect($kembali);
            return;
        }

        $tanggal = trim((string) $this->input->post('tanggal_transaksi'));
        $d = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$d || $d->format('Y-m-d') !== $tanggal) {
            $tanggal = null; // kosong/tidak valid -> tanggal tidak diubah
        }

        $this->_sync_nama_kelompok($project_id_session, $kelompok_id, mb_substr($nama, 0, 255), $tanggal);
        $this->session->set_flashdata('success', 'Nama dan tanggal transaksi berhasil diubah.');
        redirect($kembali);
    }

    // Hapus satu transaksi beserta semua itemnya (baris project_acc dengan kelompok_id yang sama).
    public function delete_kelompok($project_id_session, $kelompok_id) {
        if (!in_array($this->session->level, ['1', '2', '3'], true) || !$this->db->field_exists('kelompok_id', 'project_acc')) {
            redirect('finance-project/lihat/' . $project_id_session . '#aktual');
            return;
        }

        $rows = $this->db->get_where('project_acc', [
            'kelompok_id' => $kelompok_id,
            'project_id_session' => $project_id_session
        ])->result();

        if (empty($rows)) {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan.');
            redirect('finance-project/lihat/' . $project_id_session . '#aktual');
            return;
        }

        foreach ($rows as $r) {
            $this->finance_project_model->delete_permanent($project_id_session, $r->id_session);
            $this->finance_project_model->delete_accounting($r->id_session);
        }
        if ($this->finance_project_model->bukti_aktif()) {
            $this->_hapus_file_bukti($this->finance_project_model->bukti_hapus($project_id_session, $kelompok_id));
        }

        $this->session->set_flashdata('success', 'Transaksi beserta ' . count($rows) . ' itemnya berhasil dihapus.');
        redirect('finance-project/lihat/' . $project_id_session . '#aktual');
    }

    public function delete_utang($project_id_session, $id_session) {

        // Cek apakah data ada
        $project_acc_utang = $this->db->get_where('project_acc_utang', [
            'id_session' => $id_session, 
            'project_id_session' => $project_id_session
        ])->row();

        if (!$project_acc_utang) {
            $this->session->set_flashdata('error', 'Project Utang ID tidak ditemukan.');
            redirect($_SERVER['HTTP_REFERER']);
            return;
        }

        // Jalankan delete
        $delete_project_utang = $this->finance_project_model->delete_permanent_utang($project_id_session, $id_session);
        $delete_accounting = $this->finance_project_model->delete_accounting($id_session);

        if ($delete_project_utang && $delete_accounting) {
            $this->session->set_flashdata('success', 'Project Utang berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data.');
        }

        redirect('finance-project/lihat/' . $project_id_session);
    }


     public function delete_accounting($id_session) {
        $this->db->where('accounting_id_session ', $id_session);
        return $this->db->delete('accounting');
    }




    public function detail_project($id_session) {
        $this->load->model('Projects_model'); 
        $this->load->model('Payment_model');  
    
        $data['project'] = $this->Projects_model->get_by_session($id_session);
        $data['payments'] = $this->Payment_model->get_by_project($id_session); 
    
        if (!$data['project']) show_404();
    
        $this->load->view('projects/detail', $data);
    }
    
}

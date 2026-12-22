<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class crud_finance_operational extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Operational_model');
        $this->load->model('Users2_model');
        $this->load->helper('url');
        $this->load->library('bukti_finance');
    }

    private function _bukti_boleh() {
        return in_array($this->session->level, ['1', '2', '3', '4'], true) && $this->bukti_finance->aktif();
    }

    public function index() {
        if ($this->session->level=='1'){
        cek_session_akses_developer('finance-operational',$this->session->id_session);
        $data['ops'] = $this->Operational_model->get_all_operational_acc(); // Ubah pemanggilan model
        $this->load->view('operational/index', $data);

        }else if ($this->session->level=='3'){
        cek_session_akses_staff_accounting('finance-operational',$this->session->id_session);
        $data['ops'] = $this->Operational_model->get_all_operational_acc(); // Ubah pemanggilan model
        $this->load->view('operational/index', $data);

        }else{
                redirect(base_url());
                }
    }


    // Alamat daftar pada bulan transaksi, supaya data yang baru disimpan langsung terlihat
    private function _url_bulan($tanggal) {
        return preg_match('/^(\d{4}-(0[1-9]|1[0-2]))-\d{2}$/', (string) $tanggal, $m)
            ? 'finance-operational?periode=' . $m[1]
            : 'finance-operational';
    }

    // Baca input item_* dari form (tambah & edit), kembalikan baris yang lengkap saja.
    private function _item_rows_op($detail_umum) {
        $item_kategori = (array) $this->input->post('item_kategori');
        $item_nama     = (array) $this->input->post('item_nama');
        $item_harga    = (array) $this->input->post('item_harga');
        $item_qty      = (array) $this->input->post('item_qty');
        $item_staff    = (array) $this->input->post('item_staff');
        $item_komisi   = (array) $this->input->post('item_komisi');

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
                // Kategori 6201.01 (Biaya Gaji, Lembur & THR) dikaitkan ke staff, 6100.02 (komisi) ke penerima komisi
                'staff'    => staff_id_transaksi_operasional($kat, isset($item_staff[$i]) ? $item_staff[$i] : '', isset($item_komisi[$i]) ? $item_komisi[$i] : ''),
            ];
        }
        return $rows;
    }

    // Periode (operational_acc_periode) dipilih satu kali di form dan berlaku ke semua item; hanya angka id yang diterima
    private function _periode_post() {
        $p = trim((string) $this->input->post('periode'));
        return preg_match('/^\d{1,10}$/', $p) ? $p : '';
    }

    // Ubah nama + tanggal satu transaksi (kelompok) -> berlaku ke semua item di dalamnya (operational_acc + accounting).
    public function rename_kelompok($kelompok_id) {
        $kembali = 'finance-operational';
        if (!in_array($this->session->level, ['1', '2', '3', '4'], true) || !$this->db->field_exists('kelompok_id', 'operational_acc')
            || $this->input->method() !== 'post') {
            redirect($kembali);
            return;
        }

        $nama = trim((string) $this->input->post('nama_transaksi'));
        if ($nama === '') {
            $this->session->set_flashdata('Error', 'Nama transaksi tidak boleh kosong.');
            redirect($kembali);
            return;
        }
        $nama = mb_substr($nama, 0, 255);

        $tanggal = trim((string) $this->input->post('tanggal_transaksi'));
        $d = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$d || $d->format('Y-m-d') !== $tanggal) {
            $tanggal = null; // kosong/tidak valid -> tanggal tidak diubah
        }

        $ids = array_column($this->db->select('id_session')->get_where('operational_acc', ['kelompok_id' => $kelompok_id])->result_array(), 'id_session');
        if (!empty($ids)) {
            $op  = ['nama_transaksi' => $nama];
            $acc = ['accounting_nama_transaksi' => $nama];
            if ($tanggal !== null) {
                $op['tanggal_transaksi'] = $tanggal;
                $acc['accounting_tanggal'] = $tanggal;
            }
            $this->db->where('kelompok_id', $kelompok_id)->update('operational_acc', $op);
            $this->db->where_in('accounting_id_session', $ids)->update('accounting', $acc);
            $this->session->set_flashdata('Success', 'Nama dan tanggal transaksi berhasil diubah.');
        }
        redirect($this->_url_bulan($tanggal));
    }

    // Hapus satu transaksi beserta semua itemnya.
    public function delete_kelompok($kelompok_id) {
        if (!in_array($this->session->level, ['1', '2', '3', '4'], true) || !$this->db->field_exists('kelompok_id', 'operational_acc')) {
            redirect('finance-operational');
            return;
        }

        $rows = $this->db->get_where('operational_acc', ['kelompok_id' => $kelompok_id])->result();
        foreach ($rows as $r) {
            $this->Operational_model->delete_permanent($r->id_session);
            $this->Operational_model->delete_accounting($r->id_session);
        }
        if (!empty($rows)) {
            $this->bukti_finance->hapus(Bukti_finance::OWNER_OPERASIONAL, $kelompok_id);
        }

        $this->session->set_flashdata('Success', empty($rows) ? 'Transaksi tidak ditemukan.' : 'Transaksi beserta ' . count($rows) . ' itemnya berhasil dihapus.');
        redirect('finance-operational');
    }

    public function get_data() {
        $list = $this->Operational_model->get_datatables();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $p) {
            $no++;
            $row = array();
            $row[] = $p->tanggal_transaksi;
            $row[] = $p->kategori;
            $row[] = $p->nama_transaksi;
            $row[] = $p->nominal_transaksi;
            $row[] = $p->nominal_transaksi;

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Operational_model->count_all(),
            "recordsFiltered" => $this->Operational_model->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }


    public function periode($id_session) {
        if ($this->session->level=='1' OR $this->session->level=='2'){
            cek_session_akses_developer('finance-operational',$this->session->id_session);
            $data['periode'] = $this->Operational_model->get_periode_by_session($id_session);
            $this->load->view('operational/index_periode', $data);


        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('finance-operational',$this->session->id_session);
            $data['pc'] = $this->Users2_model->get_users_by_session($id_session);
            $data['logactivity'] = $this->Users2_model->get_logactivity_by_session($id_session);
            $this->load->view('user/lihat', $data);

        }else{
                    redirect(base_url());
                }
    }




    public function create() {
        if ($this->session->level=='1' OR $this->session->level=='2' OR $this->session->level=='3' OR $this->session->level=='5'){
            $data['kategori'] = $this->Operational_model->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['periode'] = $this->Operational_model->view_ordering('operational_acc_periode','operational_acc_periode_id','asc');
            $data['crew_list'] = $this->Users2_model->get_all_staff_gaji_user();
            $data['komisi_list'] = $this->Users2_model->get_all_user_aktif();
            $this->load->view('operational/create', $data);

        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('user',$this->session->id_session);
            $data['kategori'] = $this->Operational_model->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['periode'] = $this->Operational_model->view_ordering('operational_acc_periode','operational_acc_periode_id','asc');
            $data['crew_list'] = $this->Users2_model->get_all_staff_gaji_user();
            $data['komisi_list'] = $this->Users2_model->get_all_user_aktif();
            $this->load->view('operational/create', $data);

        }else{
                redirect(base_url());
                }
    }

    public function store() {
        $id_session2 = hash('sha256', bin2hex(random_bytes(16)));
        $date_create = date('Y-m-d H:i:s');      
        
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

        $tanggal = $this->input->post('tgl_transaksi');
        $nama_transaksi = trim((string) $this->input->post('nama_transaksi'));
        $detail_umum = trim((string) $this->input->post('detail'));

        // Form berisi banyak item (kategori, nama item, harga, qty). Tiap item jadi satu baris operational_acc
        // (jurnal accounting per kategori), semuanya berbagi judul + tanggal + kelompok_id yang sama.
        $rows = $this->_item_rows_op($detail_umum);

        if ($nama_transaksi === '' || empty($rows)) {
            $this->session->set_flashdata('Error', 'Isi nama transaksi dan minimal satu item dengan lengkap');
            redirect('finance-operational/create');
            return;
        }

        // Kolom detail & kelompok_id berasal dari migrasi; kalau belum dijalankan di database, tetap bisa menyimpan
        $punya_detail   = $this->db->field_exists('detail', 'operational_acc');
        $punya_kelompok = $this->db->field_exists('kelompok_id', 'operational_acc');
        $kelompok_id = hash('sha256', bin2hex(random_bytes(16)));

        $id_session2 = null;
        $data_accounting_list = [];
        foreach ($rows as $r) {
            $id_item = hash('sha256', bin2hex(random_bytes(16)));
            if ($id_session2 === null) { $id_session2 = $id_item; }

            $data = array(
                'id_session'    => $id_item,
                'nama_transaksi'  => $nama_transaksi,
                'tanggal_transaksi'  => $tanggal,
                'nominal_transaksi'        => $r['nominal'],
                'kategori'    => $r['kategori'],
                'staff_id_session' => $r['staff'],
                'periode'    => $this->_periode_post(),
                'create_by'     => $this->session->id_session,
                'create_date'   => $date_create
            );
            if ($punya_detail)   { $data['detail'] = $r['detail']; }
            if ($punya_kelompok) { $data['kelompok_id'] = $kelompok_id; }

            $this->Operational_model->insert($data);

            $data_accounting_list[$id_item] = array(
                'accounting_id_session' => $id_item,
                'accounting_nomer_kategori' => $r['kategori'],
                'accounting_nominal' => $r['nominal'],
                'accounting_tanggal' => $tanggal,
                'accounting_nama_transaksi'=> $nama_transaksi
            );
        }

        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(
            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'finance-operational/create',
            'log_activity_document_no' => $id_session2,
            'log_activity_status' => 'Tambah Transaksi Operational',
            'log_activity_platform'=> $agent,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_ip'=> $ip_with_location            
        );
        $this->Users2_model->insert_log_activity($data_log);   


        foreach ($data_accounting_list as $id_item => $data_accounting) {
            $this->Operational_model->insert_accounting($id_item, $data_accounting);
        }

        $masalah_bukti = $this->_bukti_boleh() ? $this->bukti_finance->simpan(Bukti_finance::OWNER_OPERASIONAL, $punya_kelompok ? $kelompok_id : $id_session2) : [];
        $this->session->set_flashdata('Success', 'Berhasil dibuat' . ($masalah_bukti ? '. Catatan gambar: ' . implode(' ', $masalah_bukti) : ''));
        redirect($this->_url_bulan($tanggal));
    }

    public function lihat($id_session) {
        if ($this->session->level=='1' OR $this->session->level=='2' OR $this->session->level=='3' OR $this->session->level=='5'){
            cek_session_akses_developer('user',$this->session->id_session);
            $data['pc'] = $this->Users2_model->get_users_by_session($id_session);
            $data['logactivity'] = $this->Users2_model->get_logactivity_by_session($id_session);
            $this->load->view('user/lihat', $data);


        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('user',$this->session->id_session);
            $data['pc'] = $this->Users2_model->get_users_by_session($id_session);
            $data['logactivity'] = $this->Users2_model->get_logactivity_by_session($id_session);
            $this->load->view('user/lihat', $data);

        }else{
                    redirect(base_url());
                }
    }

    public function edit($id_session) {
        if ($this->session->level=='1' OR $this->session->level=='2' OR $this->session->level=='3' OR $this->session->level=='5'){
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['periode'] = $this->Crud_m->view_ordering('operational_acc_periode','operational_acc_periode_id','asc');
            $data['pc'] = $this->Operational_model->get_operational_by_session($id_session);
            $data['crew_list'] = $this->Users2_model->get_all_staff_gaji_user();
            $data['komisi_list'] = $this->Users2_model->get_all_user_aktif();
            $this->load->view('operational/edit', $data);

        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('user',$this->session->id_session);
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['periode'] = $this->Crud_m->view_ordering('operational_acc_periode','operational_acc_periode_id','asc');
            $data['pc'] = $this->Operational_model->get_operational_by_session($id_session);
            $data['crew_list'] = $this->Users2_model->get_all_staff_gaji_user();
            $data['komisi_list'] = $this->Users2_model->get_all_user_aktif();
            $this->load->view('operational/edit', $data);

        }else{
                redirect(base_url());
            }
    }


    public function edit2($id_session) {
        if ($this->session->level=='1' OR $this->session->level=='2' OR $this->session->level=='3' OR $this->session->level=='5'){
            cek_session_akses_developer('user',$this->session->id_session);
            $data['kategori'] = $this->Crud_m->view_ordering('operational_kategori','nomer_kategori','asc');
            $data['periode'] = $this->Crud_m->view_ordering('operational_acc_periode','operational_acc_periode_id','asc');
            $data['pc'] = $this->Operational_model->get_operational_by_session($id_session);
            $data['crew_list'] = $this->Users2_model->get_all_staff_gaji_user();
            $data['komisi_list'] = $this->Users2_model->get_all_user_aktif();
            $this->load->view('operational/edit2', $data);

        }else if($this->session->level=='4'){
            cek_session_akses_staff_admin('user',$this->session->id_session);
            $data['level'] = $this->Crud_m->view_ordering('user_level','user_level_id','asc');
            $data['crews'] = $this->Crud_m->view_ordering('crews','id','asc');
            $data['clients'] = $this->Crud_m->view_ordering('clients','id','asc');
            $data['pc'] = $this->Users2_model->get_users_by_session($id_session);
            $data['crew_list'] = $this->Users2_model->get_all_staff_gaji_user();
            $data['komisi_list'] = $this->Users2_model->get_all_user_aktif();
            $this->load->view('operational/edit2', $data);

        }else{
                redirect(base_url());
            }
    }

    public function update2($id_session) {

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

        $nominal = str_replace('.', '', $this->input->post('nominal_transaksi'));
        $kategori = $this->input->post('kategori');
        $nama_transaksi =  $this->input->post('nama_transaksi');
        $tanggal = $this->input->post('tanggal_transaksi');
        $staff_id_session = $this->input->post('staff_id_session');

        $data = array(
            'nama_transaksi'  => $nama_transaksi,
            'tanggal_transaksi'  => $tanggal,
            'nominal_transaksi'        =>  $nominal,
            'kategori'    => $kategori,
            'staff_id_session' => staff_id_transaksi_operasional($kategori, $staff_id_session, $this->input->post('komisi_id_session')),
            'periode'    => $this->input->post('periode')
            );

        $this->Operational_model->update_operational($id_session, $data);

        $status = 'Edit Finance Operational';
        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'finance-operational/edit2/'.$id_session,
            'log_activity_document_no' => $id_session,
            'log_activity_status' => $status,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_platform'=> $agent,
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->Operational_model->insert_log_activity($data_log);

        $data_accounting = array(

            'accounting_id_session' => $id_session,
            'accounting_nomer_kategori' => $kategori,
            'accounting_nominal' => $nominal,
            'accounting_tanggal' => $tanggal,
            'accounting_nama_transaksi'=> $nama_transaksi
            
        );

        $this->Operational_model->insert_accounting($id_session, $data_accounting);

        $url_back = $this->input->post('url_back');
        $this->session->set_flashdata('Success', 'Operational berhasil diupdate');
        redirect($url_back);
       
    }


    // Simpan edit satu item transaksi. Item pertama di form memperbarui baris ini; item tambahan disimpan
    // sebagai baris baru di kelompok (judul) yang sama. Nama & tanggal menyebar ke semua item kelompok.
    public function update($id_session) {
        if (!in_array($this->session->level, ['1', '2', '3', '4'], true)) {
            redirect(base_url());
            return;
        }

        $lama = $this->Operational_model->get_operational_by_session($id_session);
        if (!$lama) {
            show_error('Transaksi tidak ditemukan.', 404);
            return;
        }

        $nama_transaksi = trim((string) $this->input->post('nama_transaksi'));
        $tanggal = $this->input->post('tgl_transaksi');
        $detail_umum = trim((string) $this->input->post('detail'));
        $rows = $this->_item_rows_op($detail_umum);

        if ($nama_transaksi === '' || empty($rows)) {
            $this->session->set_flashdata('Error', 'Isi nama transaksi dan minimal satu item dengan lengkap');
            redirect('finance-operational/edit/' . $id_session);
            return;
        }

        if ($this->agent->is_browser()) {
            $agent = 'Desktop ' . $this->agent->browser() . ' ' . $this->agent->version();
        } elseif ($this->agent->is_robot()) {
            $agent = $this->agent->robot();
        } elseif ($this->agent->is_mobile()) {
            $agent = 'Mobile' . $this->agent->mobile() . '' . $this->agent->version();
        } else {
            $agent = 'Unidentified User Agent';
        }

        $punya_detail   = $this->db->field_exists('detail', 'operational_acc');
        $punya_kelompok = $this->db->field_exists('kelompok_id', 'operational_acc');

        // Kelompok item ini; kalau transaksi lama belum punya dan ada item tambahan, buat kelompok baru supaya mereka menyatu
        $kelompok_id = $punya_kelompok && !empty($lama->kelompok_id) ? $lama->kelompok_id : null;
        if ($kelompok_id === null && $punya_kelompok && count($rows) > 1) {
            $kelompok_id = hash('sha256', bin2hex(random_bytes(16)));
        }

        $date_create = date('Y-m-d H:i:s');
        foreach ($rows as $n => $r) {
            if ($n === 0) {
                $id_item = $id_session;
                $ubah = [
                    'nama_transaksi'    => $nama_transaksi,
                    'tanggal_transaksi' => $tanggal,
                    'nominal_transaksi' => $r['nominal'],
                    'kategori'          => $r['kategori'],
                    'staff_id_session'  => $r['staff'],
                    'periode'           => $this->_periode_post(),
                ];
                if ($punya_detail) { $ubah['detail'] = $r['detail']; }
                if ($kelompok_id !== null && empty($lama->kelompok_id)) { $ubah['kelompok_id'] = $kelompok_id; }
                $this->Operational_model->update_operational($id_session, $ubah);
            } else {
                $id_item = hash('sha256', bin2hex(random_bytes(16)));
                $baru = [
                    'id_session'        => $id_item,
                    'nama_transaksi'    => $nama_transaksi,
                    'tanggal_transaksi' => $tanggal,
                    'nominal_transaksi' => $r['nominal'],
                    'kategori'          => $r['kategori'],
                    'staff_id_session'  => $r['staff'],
                    'periode'           => $this->_periode_post(),
                    'create_by'         => $this->session->id_session,
                    'create_date'       => $date_create,
                ];
                if ($punya_detail) { $baru['detail'] = $r['detail']; }
                if ($kelompok_id !== null) { $baru['kelompok_id'] = $kelompok_id; }
                $this->Operational_model->insert($baru);
            }

            $this->Operational_model->insert_accounting($id_item, [
                'accounting_id_session' => $id_item,
                'accounting_nomer_kategori' => $r['kategori'],
                'accounting_nominal' => $r['nominal'],
                'accounting_tanggal' => $tanggal,
                'accounting_nama_transaksi' => $nama_transaksi,
            ]);
        }

        // Nama & tanggal berlaku ke semua item dalam kelompok (operational_acc + accounting)
        if ($kelompok_id !== null) {
            $ids = array_column($this->db->select('id_session')->get_where('operational_acc', ['kelompok_id' => $kelompok_id])->result_array(), 'id_session');
            if (!empty($ids)) {
                $this->db->where('kelompok_id', $kelompok_id)->update('operational_acc', ['nama_transaksi' => $nama_transaksi, 'tanggal_transaksi' => $tanggal]);
                $this->db->where_in('accounting_id_session', $ids)->update('accounting', ['accounting_nama_transaksi' => $nama_transaksi, 'accounting_tanggal' => $tanggal]);
            }
        }

        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $this->Operational_model->insert_log_activity([
            'log_activity_user_id' => $this->session->id_session,
            'log_activity_modul' => 'Operational/edit',
            'log_activity_document_no' => $id_session,
            'log_activity_status' => 'Edit Operational',
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_platform' => $agent,
            'log_activity_ip' => $ip . "<br>(" . $location . ")",
        ]);

        // Gambar bukti: kunci = kelompok transaksi, atau id item untuk transaksi tunggal
        $masalah_bukti = [];
        if ($this->_bukti_boleh()) {
            $owner = Bukti_finance::OWNER_OPERASIONAL;
            $acc_key = $kelompok_id !== null ? $kelompok_id : $id_session;
            if ($kelompok_id !== null && empty($lama->kelompok_id)) {
                $this->bukti_finance->pindah($owner, $id_session, $kelompok_id);
            }
            $hapus = array_values(array_filter(array_map('intval', (array) $this->input->post('hapus_bukti'))));
            if ($hapus) {
                $this->bukti_finance->hapus($owner, $acc_key, $hapus);
            }
            $masalah_bukti = $this->bukti_finance->simpan($owner, $acc_key);
        }

        $this->session->set_flashdata('Success', 'Operational berhasil diupdate' . ($masalah_bukti ? '. Catatan gambar: ' . implode(' ', $masalah_bukti) : ''));
        redirect($this->_url_bulan($tanggal));
    }

    public function delete($id_session) {
        if ($this->session->level=='1' OR $this->session->level=='2' OR $this->session->level=='3' OR $this->session->level=='4' OR $this->session->level=='5'){
            cek_session_akses_developer('user',$this->session->id_session);
        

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

        $data = ['user_stat' => 'Delete'];
        $this->Users2_model->update_users($id_session, $data);

        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'user/delete',
            'log_activity_document_no' => $id_session,
            'log_activity_status' => 'Hapus',
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_platform'=> $agent,
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->Users2_model->insert_log_activity($data_log);


        $this->session->set_flashdata('Success', 'Pengguna berhasil dihapus');
        redirect('user');
         }else{
                redirect(base_url());
            }
    }

    public function recycle_bin() {
        $data['users'] = $this->Users2_model->get_deleted_user();  // Get projects with status 'delete'
        $this->load->view('user/recycle_bin', $data);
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
        $data = ['user_stat' => 'Publish'];
        $this->Users2_model->update_Users($id_session, $data);

        $ip = $this->input->ip_address();
        $location = get_location_from_ip($ip);
        $ip_with_location = $ip . "<br>(" . $location . ")";

        $data_log = array(

            'log_activity_user_id'=>$this->session->id_session,
            'log_activity_modul' => 'user/restore',
            'log_activity_document_no' => $id_session,
            'log_activity_status' => 'Restore',
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_platform'=> $agent,
            'log_activity_ip'=> $ip_with_location
            
        );

        $this->Users2_model->insert_log_activity($data_log);      
    
        $this->session->set_flashdata('Success', 'Pengguna berhasil dipulihkan');
        redirect('user');
    }

    public function permanent_delete($id_session) {

        if ($this->session->level=='1' OR $this->session->level=='2' OR $this->session->level=='3' OR $this->session->level=='4' OR $this->session->level=='5'){
            cek_session_akses_developer('user',$this->session->id_session);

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


            $baris_hapus = $this->Operational_model->get_operational_by_session($id_session);
            $this->Operational_model->delete_permanent($id_session);
            if ($baris_hapus) {
                if (empty($baris_hapus->kelompok_id)) {
                    $this->bukti_finance->hapus(Bukti_finance::OWNER_OPERASIONAL, $id_session);
                } elseif ($this->db->where('kelompok_id', $baris_hapus->kelompok_id)->count_all_results('operational_acc') === 0) {
                    $this->bukti_finance->hapus(Bukti_finance::OWNER_OPERASIONAL, $baris_hapus->kelompok_id);
                }
            }

            $ip = $this->input->ip_address();
            $location = get_location_from_ip($ip);
            $ip_with_location = $ip . "<br>(" . $location . ")";

            $data_log = array(

                'log_activity_user_id'=>$this->session->id_session,
                'log_activity_modul' => 'finance-operational/permanent',
                'log_activity_document_no' => $id_session,
                'log_activity_status' => 'Hapus Permanent',
                'log_activity_waktu' => date('Y-m-d H:i:s'),
                'log_activity_platform'=> $agent,
                'log_activity_ip'=> $ip_with_location
                
            );

            $this->Users2_model->insert_log_activity($data_log);

            $this->Operational_model->delete_accounting($id_session);

        
        $this->session->set_flashdata('Success', 'Berhasil dihapus permanen');
        redirect('finance-operational');
        }
    }
    
}

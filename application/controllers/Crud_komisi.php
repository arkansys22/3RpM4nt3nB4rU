<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Komisi Sales (menu Sales & Marketing): setting jenis komisi + pemetaan produk Daftar Harga, dan rekap komisi bulanan per sales.
// Akses sama dengan Setting Target Sales: Developer, Administrator, Staff Accounting. Aturan hitung: lihat Komisi_model.
class Crud_komisi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Komisi_model');
        $this->load->helper('laporan'); // lk_h, lk_tgl, lk_rp_penuh (pemformat bersama)
    }

    private function cek_akses()
    {
        if (!in_array($this->session->level, ['1', '2', '3'], true)) {
            redirect(base_url('panel'));
            exit;
        }
    }

    private function wajib_post()
    {
        if ($this->input->method() !== 'post') {
            redirect(base_url('sales-komisi/setting'));
            exit;
        }
    }

    // ================================================================= rekap bulanan

    public function rekap($periode = null)
    {
        $this->cek_akses();
        if ($periode === null || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $periode) || (int) substr($periode, 0, 4) < 2000 || (int) substr($periode, 0, 4) > 2100) {
            $periode = date('Y-m');
        }
        $this->load->view('backend/komisi/v_komisi_rekap', [
            'periode' => $periode,
            'sebelumnya' => date('Y-m', strtotime($periode . '-01 -1 month')),
            'berikutnya' => date('Y-m', strtotime($periode . '-01 +1 month')),
            'rekap' => $this->Komisi_model->rekap($periode),
        ]);
    }

    // Unduh PDF rincian komisi satu project pada periode tsb
    public function pdf($periode = null, $project_id_session = null)
    {
        $this->cek_akses();
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $periode)) {
            show_404();
        }
        foreach ($this->Komisi_model->rekap($periode)['sales'] as $s) {
            foreach ($s['proyek'] as $pr) {
                if ($pr['project']->id_session !== $project_id_session) {
                    continue;
                }
                $html = $this->load->view('backend/komisi/v_komisi_pdf', ['periode' => $periode, 'nama_sales' => $s['nama'], 'pr' => $pr], true);
                $nama_file = trim(preg_replace('/[^A-Za-z0-9]+/', '-', 'Komisi ' . $pr['project']->project_name . ' ' . $periode), '-');
                $this->load->library('pdf');
                $this->pdf->createPDF_P($html, $nama_file);
                return;
            }
        }
        show_404();
    }

    // ================================================================= setting

    public function setting()
    {
        $this->cek_akses();
        $tipe = $this->input->get('tipe');
        $q = $this->input->get('q');
        $st = $this->input->get('status');
        $tipe = is_string($tipe) ? $tipe : '';
        $q = is_string($q) ? trim($q) : '';
        $st = in_array($st, ['ada', 'tidak'], true) ? $st : '';
        $edit = $this->input->get('ubah');
        $this->load->view('backend/komisi/v_komisi_setting', [
            'jenis_list' => $this->Komisi_model->jenis_semua(),
            'produk' => $this->Komisi_model->produk_daftar($tipe, $q, $st),
            'tipe_list' => $this->Komisi_model->tipe_produk(),
            'tipe' => $tipe, 'q' => $q, 'st' => $st,
            'edit' => is_string($edit) ? $this->Komisi_model->jenis_by_id($edit) : null,
            'old' => $this->session->flashdata('old'),
        ]);
    }

    public function jenis_simpan()
    {
        $this->cek_akses();
        $this->wajib_post();

        $id = (int) $this->input->post('id');
        $nama = mb_substr(trim((string) $this->input->post('nama')), 0, 100, 'UTF-8');
        $ket = mb_substr(trim((string) $this->input->post('keterangan')), 0, 255, 'UTF-8');
        $persen_mentah = str_replace(',', '.', trim((string) $this->input->post('persen')));
        $aktif = $this->input->post('aktif') === '1';

        $error = null;
        if ($id && !$this->Komisi_model->jenis_by_id($id)) {
            $error = 'Jenis komisi tidak ditemukan.';
        } elseif ($nama === '') {
            $error = 'Nama jenis komisi wajib diisi.';
        } elseif (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $persen_mentah) || (float) $persen_mentah > 100) {
            $error = 'Persen komisi harus angka 0 sampai 100 (maksimal 2 desimal, mis. 2,5).';
        } elseif ($this->Komisi_model->jenis_nama_ada($nama, $id)) {
            $error = 'Jenis komisi "' . $nama . '" sudah ada.';
        }
        if ($error) {
            $this->session->set_flashdata('error', $error);
            $this->session->set_flashdata('old', ['nama' => (string) $this->input->post('nama'), 'persen' => (string) $this->input->post('persen'), 'keterangan' => (string) $this->input->post('keterangan')]);
            redirect(base_url('sales-komisi/setting' . ($id ? '?ubah=' . $id : '')));
            return;
        }

        $this->Komisi_model->jenis_simpan($id, $nama, (float) $persen_mentah, $ket, $id ? $aktif : true);
        $this->catat_log('sales-komisi/jenis', '-', ($id ? 'Edit' : 'Tambah') . ' jenis komisi ' . $nama . ' ' . $persen_mentah . '%');
        $this->session->set_flashdata('success', 'Jenis komisi "' . $nama . '" disimpan.' . ($id ? ' Rekap komisi mengikuti persen terbaru.' : ''));
        redirect(base_url('sales-komisi/setting'));
    }

    public function jenis_hapus($id = null)
    {
        $this->cek_akses();
        $this->wajib_post();
        $j = $this->Komisi_model->jenis_by_id($id);
        if ($j) {
            $this->Komisi_model->jenis_hapus($id);
            $this->catat_log('sales-komisi/jenis', '-', 'Hapus jenis komisi ' . $j->nama);
            $this->session->set_flashdata('success', 'Jenis komisi "' . $j->nama . '" dihapus; produk yang memakainya menjadi tanpa komisi.');
        }
        redirect(base_url('sales-komisi/setting'));
    }

    // Simpan pemetaan produk -> jenis komisi untuk produk yang sedang ditampilkan: jenis[<id_session produk>] = <id jenis> | ''
    public function produk_simpan()
    {
        $this->cek_akses();
        $this->wajib_post();
        $jenis = $this->input->post('jenis');
        $peta = [];
        if (is_array($jenis)) {
            foreach ($jenis as $sid => $j) {
                if (is_string($sid) && preg_match('/^[A-Za-z0-9]{1,100}$/', $sid) && (is_string($j) || $j === null) && ($j === '' || ctype_digit((string) $j))) {
                    $peta[$sid] = (string) $j;
                }
            }
        }
        $hasil = $this->Komisi_model->produk_simpan($peta, $this->session->id_session);
        $balik = $this->bersihkan_balik($this->input->post('balik'));
        if ($hasil === false) {
            $this->session->set_flashdata('error', 'Gagal menyimpan. Coba lagi.');
        } else {
            $this->catat_log('sales-komisi/produk', '-', 'Atur komisi ' . $hasil . ' produk');
            $this->session->set_flashdata('success', 'Pengaturan komisi ' . $hasil . ' produk disimpan.');
        }
        redirect(base_url('sales-komisi/setting' . ($balik !== '' ? '?' . $balik : '')));
    }

    // hanya query string sederhana dari filter yang diizinkan (bukan URL penuh) agar tidak jadi open redirect
    private function bersihkan_balik($qs)
    {
        parse_str((string) $qs, $arr);
        $ok = [];
        foreach (['tipe', 'q', 'status'] as $k) {
            if (isset($arr[$k]) && is_string($arr[$k]) && $arr[$k] !== '') {
                $ok[$k] = $arr[$k];
            }
        }
        return http_build_query($ok);
    }

    private function catat_log($modul, $dokumen, $status)
    {
        if ($this->agent->is_browser()) {
            $agent = 'Desktop ' . $this->agent->browser() . ' ' . $this->agent->version();
        } elseif ($this->agent->is_robot()) {
            $agent = $this->agent->robot();
        } elseif ($this->agent->is_mobile()) {
            $agent = 'Mobile ' . $this->agent->mobile() . ' ' . $this->agent->version();
        } else {
            $agent = 'Unidentified User Agent';
        }
        $ip = $this->input->ip_address();
        $this->Komisi_model->insert_log_activity([
            'log_activity_user_id' => $this->session->id_session,
            'log_activity_modul' => $modul,
            'log_activity_document_no' => $dokumen,
            'log_activity_status' => $status,
            'log_activity_waktu' => date('Y-m-d H:i:s'),
            'log_activity_platform' => $agent,
            'log_activity_ip' => $ip . '<br>(' . get_location_from_ip($ip) . ')',
        ]);
    }
}

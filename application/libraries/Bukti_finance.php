<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Simpan / hapus gambar bukti transaksi (tabel project_acc_bukti, folder assets/uploads/bukti_finance/).
// Dipakai Finance Operational; kunci pemilik = konstanta OWNER_OPERASIONAL supaya tidak bentrok dengan id project.
class Bukti_finance {

    const OWNER_OPERASIONAL = 'OPERASIONAL';

    private $CI;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->model('finance_project_model');
    }

    public function dir() {
        return FCPATH . 'assets/uploads/bukti_finance/';
    }

    public function aktif() {
        return $this->CI->finance_project_model->bukti_aktif();
    }

    public function daftar($owner, $acc_key) {
        return $this->CI->finance_project_model->bukti_by_key($owner, $acc_key);
    }

    public function peta($owner) {
        return $this->CI->finance_project_model->bukti_by_project($owner);
    }

    public function hapus_file($files) {
        foreach ((array) $files as $nama) {
            if (preg_match('/^[A-Za-z0-9_]+\.(jpg|png|webp)$/', $nama)) {
                @unlink($this->dir() . $nama);
            }
        }
    }

    // Hapus bukti ($ids = null: semua milik kunci ini), file di disk ikut dihapus
    public function hapus($owner, $acc_key, $ids = null) {
        if (!$this->aktif()) { return; }
        $this->hapus_file($this->CI->finance_project_model->bukti_hapus($owner, $acc_key, $ids));
    }

    // Pindahkan bukti dari kunci lama ke kunci baru (mis. transaksi tunggal jadi berkelompok)
    public function pindah($owner, $dari, $ke) {
        if (!$this->aktif() || $dari === $ke) { return; }
        $this->CI->db->where(['project_id_session' => $owner, 'acc_key' => $dari])->update('project_acc_bukti', ['acc_key' => $ke]);
    }

    // Simpan input bukti[] ke kunci $acc_key. Kembalikan daftar pesan masalah (kosong = beres).
    public function simpan($owner, $acc_key) {
        $masalah = [];
        if (!$this->aktif() || empty($_FILES['bukti']) || !is_array($_FILES['bukti']['name'])) {
            return $masalah;
        }
        $maks_file = 5 * 1024 * 1024;
        $maks_total = 10;
        $sudah = count($this->daftar($owner, $acc_key));
        $dir = $this->dir();
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            return ['Folder penyimpanan gambar tidak bisa dibuat.'];
        }
        if (!file_exists($dir . '.htaccess')) {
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
            $this->CI->finance_project_model->bukti_tambah([
                'project_id_session' => $owner,
                'acc_key' => $acc_key,
                'file_name' => $nama_file,
                'nama_asli' => $nama_asli,
                'ukuran' => $ukuran,
                'created_by' => (string) $this->CI->session->id_session,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $sudah++;
        }
        return $masalah;
    }
}

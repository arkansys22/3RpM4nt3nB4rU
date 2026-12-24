<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Komisi Sales (menu Sales & Marketing).
|
| Setting: komisi_jenis (nama + persen) dan komisi_produk (produk Daftar Harga -> satu jenis komisi; tanpa baris = produk tanpa komisi).
|
| Rekap bulanan (rekap()): komisi dihitung dari baris penawaran (penawaran_klien) project yang TERCAPAI pada bulan itu, dengan aturan yang
| sama persis dengan pencapaian sales (Aspanel::getEstimasiRevenue): Pembayaran Kesatu berstatus Paid (tanggal berapa pun) DAN Pembayaran
| Kedua berstatus Paid pada bulan tersebut. Sales = project.closing_user_idsession.
|   nilai dasar baris = harga promo x qty - diskon sesuai mode promo penawaran (default: diskon baris; custom: potongan global dibagi sebanding; tidak: 0)   (baris berdeskripsi "cancel..." diabaikan)
|   komisi baris     = nilai dasar x persen jenis komisi produknya / 100   (dibulatkan ke rupiah)
| Rekap memakai setting SAAT INI (mengubah persen/produk ikut mengubah rekap bulan lampau).
| Komisi yang sudah dibayar diambil dari Finance Operational (operational_acc kategori 6100.02, staff_id_session = sales) pada bulan itu.
*/
class Komisi_model extends CI_Model
{
    const KATEGORI_KOMISI = '6100.02';

    // ------------------------------------------------------------------ jenis komisi

    public function jenis_semua()
    {
        return $this->db->query(
            "SELECT j.*, (SELECT COUNT(*) FROM komisi_produk p WHERE p.jenis_id = j.id) AS jumlah_produk
             FROM komisi_jenis j ORDER BY j.nama ASC"
        )->result();
    }

    public function jenis_by_id($id)
    {
        return $this->db->get_where('komisi_jenis', ['id' => (int) $id])->row();
    }

    public function jenis_nama_ada($nama, $kecuali_id = 0)
    {
        $r = $this->db->query('SELECT COUNT(*) AS n FROM komisi_jenis WHERE nama = ? AND id <> ?', [$nama, (int) $kecuali_id])->row();
        return (int) $r->n > 0;
    }

    public function jenis_simpan($id, $nama, $persen, $keterangan, $aktif)
    {
        $data = ['nama' => $nama, 'persen' => $persen, 'keterangan' => $keterangan, 'aktif' => $aktif ? 1 : 0];
        if ($id) {
            return $this->db->where('id', (int) $id)->update('komisi_jenis', $data);
        }
        return $this->db->insert('komisi_jenis', $data);
    }

    // Hapus jenis: produk yang memakainya menjadi "tanpa komisi"
    public function jenis_hapus($id)
    {
        $this->db->trans_start();
        $this->db->where('jenis_id', (int) $id)->delete('komisi_produk');
        $this->db->where('id', (int) $id)->delete('komisi_jenis');
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // ------------------------------------------------------------------ produk

    public function tipe_produk()
    {
        return array_column($this->db->query("SELECT DISTINCT data_pricelist_type AS t FROM data_pricelist WHERE data_pricelist_type <> '' ORDER BY t")->result_array(), 't');
    }

    // Produk Daftar Harga beserta jenis komisinya. $tipe / $q / $status_komisi ('ada'|'tidak'|'' ) opsional
    public function produk_daftar($tipe = '', $q = '', $status_komisi = '', $hanya_aktif = true)
    {
        $sql = "SELECT d.data_pricelist_idsession AS id_session, d.data_pricelist_judul AS judul, d.data_pricelist_type AS tipe,
                       d.data_pricelist_harga AS harga, d.data_pricelist_hargapromo AS harga_promo, d.data_pricelist_status AS status,
                       kp.jenis_id
                FROM data_pricelist d
                LEFT JOIN komisi_produk kp ON kp.pricelist_idsession COLLATE utf8mb4_unicode_ci = d.data_pricelist_idsession COLLATE utf8mb4_unicode_ci
                WHERE 1 = 1";
        $bind = [];
        if ($hanya_aktif) {
            $sql .= " AND d.data_pricelist_status = 'Aktif'";
        }
        if ($tipe !== '') {
            $sql .= ' AND d.data_pricelist_type = ?';
            $bind[] = $tipe;
        }
        if ($q !== '') {
            $sql .= ' AND d.data_pricelist_judul LIKE ?';
            $bind[] = '%' . $this->db->escape_like_str($q) . '%';
        }
        if ($status_komisi === 'ada') {
            $sql .= ' AND kp.jenis_id IS NOT NULL';
        } elseif ($status_komisi === 'tidak') {
            $sql .= ' AND kp.jenis_id IS NULL';
        }
        $sql .= ' ORDER BY d.data_pricelist_type ASC, d.data_pricelist_judul ASC';
        return $this->db->query($sql, $bind)->result();
    }

    // Simpan pemetaan beberapa produk sekaligus: [id_session produk => jenis_id | '' (tanpa komisi)]. return jumlah produk berubah / false
    public function produk_simpan($peta, $user)
    {
        if (!$peta) {
            return 0;
        }
        $ada = array_column($this->db->select('data_pricelist_idsession AS s')->where_in('data_pricelist_idsession', array_keys($peta))->get('data_pricelist')->result_array(), 's');
        $jenis_ok = array_column($this->db->select('id')->get('komisi_jenis')->result_array(), 'id');
        $n = 0;
        $this->db->trans_begin();
        foreach ($peta as $sid => $jenis) {
            if (!in_array($sid, $ada, true)) {
                continue;
            }
            if ($jenis === '' || $jenis === null) {
                $this->db->where('pricelist_idsession', $sid)->delete('komisi_produk');
            } elseif (in_array((string) $jenis, array_map('strval', $jenis_ok), true)) {
                $this->db->query(
                    'INSERT INTO komisi_produk (pricelist_idsession, jenis_id, updated_by) VALUES (?, ?, ?)
                     ON DUPLICATE KEY UPDATE jenis_id = VALUES(jenis_id), updated_by = VALUES(updated_by)',
                    [$sid, (int) $jenis, $user]
                );
            } else {
                continue;
            }
            $n++;
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return $n;
    }

    // ------------------------------------------------------------------ rekap bulanan

    // Project yang tercapai pada $periode (YYYY-MM): Kesatu Paid + Kedua Paid di bulan itu (lihat header)
    private function proyek_tercapai($periode)
    {
        $per = $this->db->escape($periode);
        return $this->db->query(
            "SELECT p.id, p.id_session, p.project_name, p.client_name, p.value, p.event_date, p.closing_user_idsession, p.potensial_clients_id_session
             FROM project p
             WHERE (p.status = 'create' OR p.status IS NULL)
               AND EXISTS (SELECT 1 FROM payment p1 WHERE p1.id_session = p.id_session AND p1.metodep LIKE 'Pembayaran Kesatu%' AND p1.status = 'Paid')
               AND EXISTS (SELECT 1 FROM payment p2 WHERE p2.id_session = p.id_session AND p2.metodep LIKE 'Pembayaran Kedua%' AND p2.status = 'Paid'
                           AND DATE_FORMAT(p2.date, '%Y-%m') = {$per})
             ORDER BY p.event_date ASC, p.id ASC"
        )->result();
    }

    // return ['sales' => [user_id => [...]], 'total_komisi', 'total_basis', 'total_proyek', 'proyek_tanpa_rincian']
    public function rekap($periode)
    {
        $proyek = $this->proyek_tercapai($periode);

        // peta pemetaan produk -> jenis (hanya jenis aktif), nama produk
        $jenis = [];
        foreach ($this->db->get('komisi_jenis')->result() as $j) {
            $jenis[(int) $j->id] = $j;
        }
        $peta = [];
        foreach ($this->db->get('komisi_produk')->result() as $kp) {
            if (isset($jenis[(int) $kp->jenis_id]) && (int) $jenis[(int) $kp->jenis_id]->aktif === 1) {
                $peta[$kp->pricelist_idsession] = $jenis[(int) $kp->jenis_id];
            }
        }
        $nama_produk = [];
        foreach ($this->db->select('data_pricelist_idsession AS s, data_pricelist_judul AS j, data_pricelist_type AS t')->get('data_pricelist')->result() as $d) {
            $nama_produk[$d->s] = ['judul' => $d->j, 'tipe' => $d->t];
        }

        // baris penawaran semua project tercapai sekaligus
        $baris_per_pc = [];
        $pc_ids = array_values(array_unique(array_filter(array_map(function ($p) { return $p->potensial_clients_id_session; }, $proyek))));
        if ($pc_ids) {
            foreach ($this->db->where_in('penawaran_klien_potensial_idsession', $pc_ids)->order_by('penawaran_klien_id', 'ASC')->get('penawaran_klien')->result() as $b) {
                $baris_per_pc[$b->penawaran_klien_potensial_idsession][] = $b;
            }
        }

        // mode promo tiap penawaran (sama dengan invoice): default = diskon per baris, custom = potongan global, selain itu tanpa diskon
        $promo_pc = [];
        if ($pc_ids) {
            foreach ($this->db->select('id_session, promo, promo_value')->where_in('id_session', $pc_ids)->get('potensial_clients')->result() as $pc) {
                $promo_pc[$pc->id_session] = $pc;
            }
        }

        $sales = [];
        $tanpa_rincian = 0;
        $total_komisi = 0;
        $total_basis = 0;
        foreach ($proyek as $p) {
            $uid = (string) $p->closing_user_idsession;
            $baris_out = [];
            $basis_proyek = 0;
            $komisi_proyek = 0;
            $pcx = $promo_pc[$p->potensial_clients_id_session] ?? null;
            $mode = $pcx ? (string) $pcx->promo : '';
            $aktif = [];
            $kotor_total = 0;
            foreach ($baris_per_pc[$p->potensial_clients_id_session] ?? [] as $b) {
                if (!preg_match('/^\s*cancel/i', (string) $b->penawaran_klien_deskripsi)) {
                    $aktif[] = $b;
                    $kotor_total += (int) $b->penawaran_klien_hargapromo * (int) $b->penawaran_klien_qty;
                }
            }
            $potongan_global = ($mode === 'custom' && $pcx) ? (int) str_replace('.', '', (string) $pcx->promo_value) : 0;
            $kotor_jalan = 0;
            $potong_jalan = 0;
            foreach ($aktif as $b) {
                $kotor = (int) $b->penawaran_klien_hargapromo * (int) $b->penawaran_klien_qty;
                if ($mode === 'default') {
                    $potong = (int) $b->penawaran_klien_diskon;
                } elseif ($potongan_global > 0 && $kotor_total > 0) {
                    // Potongan global dibagi sebanding nilai baris. Dibulatkan secara kumulatif supaya jumlah
                    // potongan semua baris persis sama dengan potongan global (tidak selisih Rp 1).
                    $kotor_jalan += $kotor;
                    $potong = (int) round($potongan_global * $kotor_jalan / $kotor_total) - $potong_jalan;
                    $potong_jalan += $potong;
                } else {
                    $potong = 0;
                }
                $dasar = max(0, $kotor - $potong);
                $j = $peta[$b->penawaran_klien_idpricelist] ?? null;
                $komisi = $j ? (int) round($dasar * (float) $j->persen / 100) : 0;
                $np = $nama_produk[$b->penawaran_klien_idpricelist] ?? ['judul' => '(produk tidak ditemukan)', 'tipe' => $b->penawaran_klien_pricelist_kategori];
                $baris_out[] = [
                    'produk' => $np['judul'], 'tipe' => $np['tipe'] ?: $b->penawaran_klien_pricelist_kategori, 'qty' => (int) $b->penawaran_klien_qty,
                    'dasar' => $dasar, 'jenis' => $j ? $j->nama : null, 'persen' => $j ? (float) $j->persen : null, 'komisi' => $komisi,
                ];
                $basis_proyek += $j ? $dasar : 0;
                $komisi_proyek += $komisi;
            }
            if (!$baris_out) {
                $tanpa_rincian++;
            }
            if (!isset($sales[$uid])) {
                $sales[$uid] = ['id_session' => $uid, 'nama' => '', 'proyek' => [], 'n_proyek' => 0, 'basis' => 0, 'komisi' => 0, 'dibayar' => 0];
            }
            $sales[$uid]['proyek'][] = ['project' => $p, 'baris' => $baris_out, 'basis' => $basis_proyek, 'komisi' => $komisi_proyek];
            $sales[$uid]['n_proyek']++;
            $sales[$uid]['basis'] += $basis_proyek;
            $sales[$uid]['komisi'] += $komisi_proyek;
            $total_komisi += $komisi_proyek;
            $total_basis += $basis_proyek;
        }

        // komisi yang sudah dicatat dibayar (Finance Operational) pada bulan itu
        $dibayar = $this->db->query(
            "SELECT staff_id_session AS uid, COALESCE(SUM(nominal_transaksi), 0) AS total FROM operational_acc
             WHERE kategori = ? AND DATE_FORMAT(tanggal_transaksi, '%Y-%m') = ? AND staff_id_session IS NOT NULL AND staff_id_session <> ''
             GROUP BY staff_id_session",
            [self::KATEGORI_KOMISI, $periode]
        )->result();
        foreach ($dibayar as $d) {
            if (!isset($sales[$d->uid])) {
                $sales[$d->uid] = ['id_session' => $d->uid, 'nama' => '', 'proyek' => [], 'n_proyek' => 0, 'basis' => 0, 'komisi' => 0, 'dibayar' => 0];
            }
            $sales[$d->uid]['dibayar'] = (float) $d->total;
        }

        // nama sales
        $nama = [];
        $ids = array_filter(array_keys($sales), function ($x) { return $x !== ''; });
        if ($ids) {
            foreach ($this->db->select('id_session, nama')->where_in('id_session', $ids)->get('user')->result() as $u) {
                $nama[$u->id_session] = $u->nama;
            }
        }
        foreach ($sales as $uid => $s) {
            $sales[$uid]['nama'] = $nama[$uid] ?? ($uid === '' ? '(tanpa sales / closing)' : '(user tidak ditemukan)');
        }
        uasort($sales, function ($a, $b) { return $b['komisi'] <=> $a['komisi'] ?: strcasecmp($a['nama'], $b['nama']); });

        return [
            'sales' => $sales, 'total_komisi' => $total_komisi, 'total_basis' => $total_basis,
            'total_proyek' => count($proyek), 'proyek_tanpa_rincian' => $tanpa_rincian,
            'jenis_aktif' => count($peta),
        ];
    }

    public function insert_log_activity($data_log)
    {
        return $this->db->insert('log_activity', $data_log);
    }
}

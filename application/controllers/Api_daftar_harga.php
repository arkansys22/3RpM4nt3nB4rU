<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Daftar Harga (JSON, hanya baca) untuk ditarik website calon.mantenbaru.com.
 *
 *   GET api/daftar-harga                 -> semua produk
 *   GET api/daftar-harga?kategori=MC     -> satu kategori
 *
 * Endpoint ini tanpa login, jadi HANYA produk berstatus Aktif + visibilitas Public (sama seperti halaman /pricelist)
 * dan hanya kolom yang memang boleh dilihat calon klien (maks. diskon & komisi tidak ikut).
 */
class Api_daftar_harga extends CI_Controller {

    // Origin yang diizinkan membaca lewat JavaScript di browser (CORS). Panggilan dari server (PHP/cURL) tidak terpengaruh.
    private $origin_boleh = ['https://calon.mantenbaru.com'];

    public function index()
    {
        $origin = (string) $this->input->server('HTTP_ORIGIN');
        if (in_array($origin, $this->origin_boleh, true)) {
            $this->output->set_header('Access-Control-Allow-Origin: ' . $origin);
            $this->output->set_header('Access-Control-Allow-Methods: GET, OPTIONS');
        }
        $this->output->set_header('Vary: Origin');

        $method = $this->input->method();
        if ($method === 'options') {
            return $this->output->set_status_header(204);
        }
        if ($method !== 'get' && $method !== 'head') {
            return $this->_json(['status' => false, 'message' => 'Hanya GET'], 405);
        }

        $this->db->from('data_pricelist')
            ->where('data_pricelist_status', 'Aktif')
            ->where('data_pricelist_visibilitas', 'Public');
        $kategori = $this->input->get('kategori');
        if (is_string($kategori) && $kategori !== '') {
            $this->db->where('data_pricelist_type', $kategori);
        }
        $rows = $this->db->order_by('data_pricelist_type', 'ASC')
            ->order_by('data_pricelist_judul', 'ASC')
            ->get()->result();

        // Ambil semua gambar sekaligus supaya tidak satu query per produk
        $gambar = [];
        if ($rows) {
            $ids = array_column($rows, 'data_pricelist_idsession');
            foreach ($this->db->where_in('data_pricelist_idsession', $ids)
                        ->order_by('data_pricelist_gambar_id', 'ASC')
                        ->get('data_pricelist_gambar')->result() as $g) {
                $gambar[$g->data_pricelist_idsession][] = base_url('assets/uploads/pricelist/' . rawurlencode($g->data_pricelist_gambar_nama));
            }
        }

        $data = [];
        foreach ($rows as $r) {
            $data[] = [
                'id'          => $r->data_pricelist_idsession,
                'judul'       => $r->data_pricelist_judul,
                'kategori'    => $r->data_pricelist_type,
                'harga'       => (int) $r->data_pricelist_harga,
                'harga_promo' => (int) $r->data_pricelist_hargapromo,
                'deskripsi'   => $r->data_pricelist_deskripsi,
                'url'         => $r->data_pricelist_url,
                'gambar'      => isset($gambar[$r->data_pricelist_idsession]) ? $gambar[$r->data_pricelist_idsession] : [],
                'diupdate'    => $r->data_pricelist_lastupdate,
            ];
        }

        $this->_json(['status' => true, 'total' => count($data), 'data' => $data]);
    }

    private function _json($isi, $kode = 200)
    {
        $this->output->set_status_header($kode)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($isi, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR));
    }
}

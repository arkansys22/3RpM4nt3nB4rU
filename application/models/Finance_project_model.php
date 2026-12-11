<?php
class Finance_project_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all_projectacc($id_session) {
        $this->db->order_by('tanggal_transaksi', 'ASC');
        return $this->db->get_where('project_acc',['project_id_session' => $id_session])->result();
    }

    public function get_all_projectacc_utang($id_session) {
        $this->db->order_by('tanggal_jatuh_tempo', 'ASC');
        return $this->db->get_where('project_acc_utang',['project_id_session' => $id_session])->result();
    }


    public function view_join_where($table,$id_session,$table2,$field1,$field2)
  {
      $this->db->select('*');
      $this->db->from($table);
      $this->db->where('project_id', $id_session);
      $this->db->join($table2, $table.'.'.$field1.'='.$table2.'.'.$field2);
      
      return $this->db->get()->result_array();
  }



    public function get_deleted_project() {
        return $this->db->get_where('project', ['status' => 'delete'])->result();
    }


    public function delete_permanent($project_id_session,$id_session) {
        $this->db->where('id_session', $id_session);
        $this->db->where('project_id_session', $project_id_session);
        return $this->db->delete('project_acc');
    }

    public function delete_permanent_utang($project_id_session,$id_session) {
        $this->db->where('id_session', $id_session);
        $this->db->where('project_id_session', $project_id_session);
        return $this->db->delete('project_acc_utang');
    }


    public function get_finance_out($project_id_session)
    {
        $this->db->select('SUM(nominal_transaksi) as total_finance_out');
        $this->db->from('project_acc');
        $this->db->where('project_id_session', $project_id_session);  // Tahun
        $query = $this->db->get();
        return $query->row();
    }


    public function get_finance_utang($project_id_session)
    {
        $this->db->select('SUM(nominal_transaksi) as total_hutang_vendor');
        $this->db->from('project_acc_utang');
        $this->db->where('project_id_session', $project_id_session);  // Tahun
        $query = $this->db->get();
        return $query->row();
    }

    public function get_finance_dibayarklien($project_id_session)
    {
        $this->db->select('SUM(total_paid) as total_dibayarkan');
        $this->db->from('payment');
        $this->db->where('id_session', $project_id_session);  // Tahun
        $this->db->where('status', 'Paid');
        $query = $this->db->get();
        return $query->row();
    }


 
    public function delete_accounting($id_session) {
        $this->db->where('accounting_id_session ', $id_session);
        return $this->db->delete('accounting');
    }


    public function get_expense_project_bulan_ini()
    {

        $date_now = date('Y-m');
        $date_start_of_month = date('Y-m-01');
     
        $this->db->select('SUM(nominal_transaksi) as total_expense_project_bulan_ini');
        $this->db->from('project_acc');
        $this->db->where('DATE(tanggal_transaksi) >=', $date_start_of_month);
        $this->db->where('DATE(tanggal_transaksi) >=', $date_now);
        $query = $this->db->get();
        return $query->row();
    }

    public function get_expense_operasional_bulan_ini()
    {

        $date_now = date('Y-m');
        $date_start_of_month = date('Y-m-01');
     
        $this->db->select('SUM(nominal_transaksi) as total_expense_operasional_bulan_ini');
        $this->db->from('operational_acc');
        $this->db->where('DATE(tanggal_transaksi) >=', $date_start_of_month);
        $this->db->where('DATE(tanggal_transaksi) >=', $date_now);
        $query = $this->db->get();
        return $query->row();
    }


    public function get_expense_project_bulan_lalu()
    {

        $date_start_of_last_month = date('Y-m-01', strtotime('first day of last month')); // Start of last month
        $date_end_of_last_month = date('Y-m-t', strtotime('last month')); // End of last month
     
        $this->db->select('SUM(nominal_transaksi) as total_expense_project_bulan_lalu');
        $this->db->from('project_acc');
        $this->db->where('DATE(tanggal_transaksi) >=', $date_start_of_last_month);
        $this->db->where('DATE(tanggal_transaksi) >=', $date_end_of_last_month);
        $query = $this->db->get();
        return $query->row();
    }

    public function get_expense_operasional_bulan_lalu()
    {

        $date_start_of_last_month = date('Y-m-01', strtotime('first day of last month')); // Start of last month
        $date_end_of_last_month = date('Y-m-t', strtotime('last month')); // End of last month
     
        $this->db->select('SUM(nominal_transaksi) as total_expense_operasional_bulan_lalu');
        $this->db->from('operational_acc');
        $this->db->where('DATE(tanggal_transaksi) >=', $date_start_of_last_month);
        $this->db->where('DATE(tanggal_transaksi) >=', $date_end_of_last_month);
        $query = $this->db->get();
        return $query->row();
    }


    public function getTotalNilaiBulanLalu() {
        $bulanLalu = date('Y-m-01', strtotime('-1 month'));
        $this->db->select('SUM(nominal_transaksi)');
        $this->db->where('DATE(tanggal_transaksi) >=', $bulanLalu);
        $this->db->where('DATE(tanggal_transaksi) <', date('Y-m-01', strtotime('+1 month', strtotime($bulanLalu))));
        $query = $this->db->get('operational_acc');
        return $query->row()->select('sum(nominal_transaksi)');
    }

    public function get_transaction_by_session($id_session) {
        return $this->db->get_where('project_acc', ['id_session' => $id_session])->row();
    }

    public function get_transaction_by_ids($project_id_session, $id_session) {
        return $this->db->get_where('project_acc', [
            'project_id_session' => $project_id_session,
            'id_session' => $id_session
        ])->row();
    }

     public function get_transaction_by_ids_utang($project_id_session, $id_session) {
        return $this->db->get_where('project_acc_utang', [
            'project_id_session' => $project_id_session,
            'id_session' => $id_session
        ])->row();
    }



    // ===== Bukti / gambar transaksi (tabel project_acc_bukti; tanpa migrasi fitur ini diam-diam nonaktif) =====
    public function bukti_aktif() {
        return $this->db->table_exists('project_acc_bukti');
    }

    // Semua bukti satu project, dikelompokkan menurut acc_key (kelompok_id atau id_session transaksi)
    public function bukti_by_project($project_id_session) {
        $peta = [];
        if (!$this->bukti_aktif()) {
            return $peta;
        }
        $rows = $this->db->order_by('id', 'ASC')->get_where('project_acc_bukti', ['project_id_session' => $project_id_session])->result();
        foreach ($rows as $r) {
            $peta[$r->acc_key][] = $r;
        }
        return $peta;
    }

    public function bukti_by_key($project_id_session, $acc_key) {
        if (!$this->bukti_aktif() || $acc_key === '') {
            return [];
        }
        return $this->db->order_by('id', 'ASC')->get_where('project_acc_bukti', ['project_id_session' => $project_id_session, 'acc_key' => $acc_key])->result();
    }

    public function bukti_tambah($data) {
        return $this->db->insert('project_acc_bukti', $data);
    }

    // Hapus baris bukti (dibatasi project + acc_key); kembalikan nama file yang harus dihapus dari disk
    public function bukti_hapus($project_id_session, $acc_key, $ids = null) {
        $this->db->where(['project_id_session' => $project_id_session, 'acc_key' => $acc_key]);
        if ($ids !== null) {
            if (empty($ids)) { return []; }
            $this->db->where_in('id', $ids);
        }
        $rows = $this->db->get('project_acc_bukti')->result();
        if (empty($rows)) {
            return [];
        }
        $this->db->where_in('id', array_map(function ($r) { return (int) $r->id; }, $rows))->delete('project_acc_bukti');
        return array_map(function ($r) { return $r->file_name; }, $rows);
    }
}

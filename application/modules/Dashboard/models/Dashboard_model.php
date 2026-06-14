<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    private $table = 'pelaporan';

    public function get_stats($user_id)
    {
        return [
            'total' => $this->db->where('user_id', $user_id)->count_all_results($this->table),
            'ringan' => $this->db->where(['user_id' => $user_id, 'tingkat_pelanggaran' => 'Ringan'])->count_all_results($this->table),
            'sedang' => $this->db->where(['user_id' => $user_id, 'tingkat_pelanggaran' => 'Sedang'])->count_all_results($this->table),
            'berat' => $this->db->where(['user_id' => $user_id, 'tingkat_pelanggaran' => 'Berat'])->count_all_results($this->table),
        ];
    }

    public function get_recent($user_id, $limit = 5)
    {
        return $this->db->where('user_id', $user_id)
                        ->order_by('waktu', 'DESC')
                        ->limit($limit)
                        ->get($this->table)
                        ->result_array();
    }
}

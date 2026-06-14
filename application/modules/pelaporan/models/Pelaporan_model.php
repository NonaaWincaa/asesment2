<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelaporan_model extends CI_Model {

    private $table = 'pelaporan';

    public function get_all($user_id)
    {
        return $this->db->where('user_id', $user_id)
                        ->order_by('waktu', 'DESC')
                        ->get($this->table)
                        ->result_array();
    }

    public function get_by_id($id, $user_id)
    {
        return $this->db->get_where($this->table, ['id' => $id, 'user_id' => $user_id])->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $user_id, $data)
    {
        return $this->db->where(['id' => $id, 'user_id' => $user_id])->update($this->table, $data);
    }

    public function delete($id, $user_id)
    {
        return $this->db->where(['id' => $id, 'user_id' => $user_id])->delete($this->table);
    }
}

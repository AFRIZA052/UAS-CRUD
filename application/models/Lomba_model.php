<?php
class Lomba_model extends CI_Model {
    public function get_all() {
        return $this->db->get('lomba')->result_array();
    }
    public function insert($data) {
        return $this->db->insert('lomba', $data);
    }
    public function get_by_id($id) {
        return $this->db->get_where('lomba', ['id' => $id])->row_array();
    }
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('lomba', $data);
    }
    public function delete($id) {
        return $this->db->delete('lomba', ['id' => $id]);
    }
}
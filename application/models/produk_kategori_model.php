<?php
defined('BASEPATH') or exit('No direct script access allowed');

class produk_kategori_model extends CI_Model {

    private $_table = "kategori";

    public function get_all() {
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    public function has_products($id)
    {
        return $this->db->where('kategori_id', (int) $id)->count_all_results('produk') > 0;
    }

    public function tambah($data) {
        $this->db->insert($this->_table, $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    public function get_by_id($id) {
        $this->db->where('id_kategori', $id);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    public function ubah($id, $data) {
        $this->db->where('id_kategori', (int) $id);
        return $this->db->update($this->_table, $data);
    }

    public function hapus($id) {
        return $this->db->delete($this->_table, array('id_kategori' => (int) $id));
    }
}
?>
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class produk_model extends CI_Model {

    private $_table = "produk";

    public function get_all() {
        $this->db->select('produk.id_produk, produk.nama as pd_nama, produk.stok, produk.deskripsi, produk.harga, kategori.nama as kt_nama');
        $this->db->from($this->_table);
        $this->db->join('kategori', 'kategori.id_kategori = produk.kategori_id', 'left');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_catalog($keyword = '', $kategori_id = 0)
    {
        $this->db->select('produk.id_produk, produk.nama as pd_nama, produk.stok, produk.deskripsi, produk.harga, produk.kategori_id, kategori.nama as kt_nama');
        $this->db->from($this->_table);
        $this->db->join('kategori', 'kategori.id_kategori = produk.kategori_id', 'left');
        if ($keyword !== '') {
            $this->db->group_start();
            $this->db->like('produk.nama', $keyword);
            $this->db->or_like('produk.deskripsi', $keyword);
            $this->db->or_like('kategori.nama', $keyword);
            $this->db->group_end();
        }
        if ((int) $kategori_id > 0) {
            $this->db->where('produk.kategori_id', (int) $kategori_id);
        }
        $this->db->order_by('produk.id_produk', 'DESC');
        return $this->db->get()->result_array();
    }


    /**
     * Do not delete catalog rows that already appear in completed/past orders.
     * The SQL foreign key is ON DELETE CASCADE, so blocking deletion preserves order history.
     */
    public function has_order_history($id)
    {
        return $this->db
            ->where('produk_id', (int) $id)
            ->count_all_results('pesanan_produk') > 0;
    }

    public function has_category_products($kategori_id)
    {
        return $this->db
            ->where('kategori_id', (int) $kategori_id)
            ->count_all_results($this->_table) > 0;
    }

    public function tambah($data) {
        $this->db->insert($this->_table, $data);
        # untuk check apakah berhasil atau tidak input data
        return $this->db->insert_id();
    }

    public function get_by_id($id) {
        $this->db->where('id_produk', $id);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    public function ubah($data, $id) {
        $this->db->where('id_produk', (int) $id);
        return $this->db->update($this->_table, $data);
    }

    public function hapus($id) {
        return $this->db->delete($this->_table, array('id_produk' => (int) $id));
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keranjang_produk_model extends CI_Model
{

    private $_table = "keranjang_produk";

    // Ambil semua data keranjang_produk
    public function get_all()
    {
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    public function get_by_produk_keranjang($keranjang_id, $produk_id)
    {
        return $this->db->get_where('keranjang_produk', [
            'keranjang_id' => $keranjang_id,
            'produk_id' => $produk_id
        ])->row_array();
    }

    // Tambah data keranjang_produk
    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    // Pastikan item benar-benar berada di keranjang milik pelanggan yang sedang login.
    public function get_by_id_for_pelanggan($id_keranjang_produk, $pelanggan_id)
    {
        return $this->db
            ->select('keranjang_produk.*')
            ->from($this->_table)
            ->join('keranjang', 'keranjang.id_keranjang = keranjang_produk.keranjang_id')
            ->where('keranjang_produk.id_keranjang_produk', (int) $id_keranjang_produk)
            ->where('keranjang.pelanggan_id', (int) $pelanggan_id)
            ->get()
            ->row_array();
    }

    // Ambil data berdasarkan id_keranjang_produk
    public function get_by_id($id)
    {
        $this->db->where('id_keranjang_produk', $id);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    // Ambil data berdasarkan keranjang_id
    public function get_by_keranjang($keranjang_id)
    {
        $this->db->where('keranjang_id', $keranjang_id);
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    // Update data keranjang_produk
    public function ubah($data, $id_keranjang_produk)
    {
        $this->db->where('id_keranjang_produk', $id_keranjang_produk);
        $this->db->update($this->_table, $data);

        return ($this->db->affected_rows() != 1) ? false : true;
    }

    // Hapus seluruh item dari satu keranjang (berbeda dengan hapus berdasarkan id item).
    public function hapus_by_keranjang($keranjang_id)
    {
        return $this->db->delete($this->_table, array('keranjang_id' => (int) $keranjang_id));
    }

    // Hapus data keranjang_produk
    public function hapus($id)
    {
        $this->db->delete($this->_table, array('id_keranjang_produk' => $id));
        return ($this->db->affected_rows() != 1) ? false : true;
    }
}
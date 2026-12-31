<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_produk_model extends CI_Model
{
    private $_table = 'pesanan_produk';

    private function has_price_snapshot_column()
    {
        $fields = $this->db->list_fields($this->_table);
        return is_array($fields) && in_array('harga_satuan', $fields, TRUE);
    }

    // Menambah item pesanan. Kompatibel dengan database lama yang belum memiliki harga_satuan.
    public function tambah($data)
    {
        if (!$this->has_price_snapshot_column()) {
            unset($data['harga_satuan']);
        }

        $this->db->insert($this->_table, $data);
        return ($this->db->affected_rows() === 1) ? $this->db->insert_id() : false;
    }

    public function get_by_id_pesanan($id_pesanan)
    {
        $this->db->where('pesanan_id', (int) $id_pesanan);
        return $this->db->get($this->_table)->result_array();
    }

    // Ambil harga snapshot bila tersedia; database lama memakai harga produk saat ini.
    public function get_detailpesanan($id_pesanan)
    {
        if ($this->has_price_snapshot_column()) {
            $harga_select = 'COALESCE(pesanan_produk.harga_satuan, produk.harga) AS harga';
        } else {
            $harga_select = 'produk.harga AS harga';
        }

        $this->db->select('pesanan_produk.*, produk.nama AS nama_produk, ' . $harga_select, false);
        $this->db->from($this->_table);
        $this->db->join('produk', 'produk.id_produk = pesanan_produk.produk_id', 'left');
        $this->db->where('pesanan_produk.pesanan_id', (int) $id_pesanan);
        return $this->db->get()->result_array();
    }
}

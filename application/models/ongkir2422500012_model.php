<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ongkir2422500012_model extends CI_Model
{
    private $table = 'ongkir2422500012';

    public function get_all()
    {
        return $this->db
            ->order_by('nama_ekspedisi012', 'ASC')
            ->order_by('jenis_layanan012', 'ASC')
            ->get($this->table)
            ->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where($this->table, array('id_ongkir012' => (int) $id))
            ->row_array();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function ubah($id, $data)
    {
        $this->db->where('id_ongkir012', (int) $id);
        return $this->db->update($this->table, $data);
    }

    public function hapus($id)
    {
        return $this->db->delete($this->table, array('id_ongkir012' => (int) $id));
    }
}

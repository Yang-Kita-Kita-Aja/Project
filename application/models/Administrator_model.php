<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Administrator_model extends CI_Model
{
    private $_table = 'administrator';

    public function check_login($username)
    {
        return $this->db->get_where($this->_table, array('username' => $username))->row_array();
    }

    public function update_password($id, $password_hash)
    {
        return $this->db
            ->where('id_admin', (int) $id)
            ->update($this->_table, array('password' => $password_hash));
    }
}

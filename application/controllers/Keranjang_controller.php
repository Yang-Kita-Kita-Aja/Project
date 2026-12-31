<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');

        if (!$this->session->userdata('pelanggan_login')) {
            redirect('login');
            exit;
        }
    }

    public function index()
    {
        $pelanggan_id = (int) $this->session->userdata('id');
        $keranjang_list = $this->keranjang_model->get_by_pelanggan($pelanggan_id);
        $keranjang = !empty($keranjang_list) ? $keranjang_list[0] : null;
        $produk = array();
        $total = 0;

        if ($keranjang) {
            $items = $this->keranjang_produk_model->get_by_keranjang((int) $keranjang['id_keranjang']);
            foreach ($items as $item) {
                $produk_data = $this->produk_model->get_by_id((int) $item['produk_id']);
                if (!$produk_data) {
                    // Item orphan tidak ditampilkan sebagai produk valid; hapus hanya dari cart pemilik.
                    $this->keranjang_produk_model->hapus($item['id_keranjang_produk']);
                    continue;
                }

                $gambar = $this->produk_gambar_model->get_by_produk_id((int) $item['produk_id']);
                $produk_data['id_keranjang_produk'] = (int) $item['id_keranjang_produk'];
                $produk_data['jumlah'] = (int) $item['jumlah'];
                $produk_data['gambar'] = is_array($gambar) ? $gambar : array();
                $produk[] = $produk_data;
                $total += (int) $produk_data['harga'] * (int) $item['jumlah'];
            }

            if (empty($produk)) {
                $this->keranjang_model->hapus((int) $keranjang['id_keranjang']);
                $keranjang = null;
            }
        }

        $data['produk'] = $produk;
        $data['total'] = $total;
        $data['keranjang_id'] = $keranjang ? (int) $keranjang['id_keranjang'] : null;

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/keranjang', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah()
    {
        $pelanggan_id = (int) $this->session->userdata('id');
        $id_produk = (int) $this->input->post('id_produk');
        $jumlah = (int) $this->input->post('jumlah');

        if ($id_produk < 1 || $jumlah < 1) {
            $this->flash_error('Produk atau jumlah pembelian tidak valid.');
            redirect('produk');
            return;
        }

        $produk = $this->produk_model->get_by_id($id_produk);
        if (!$produk) {
            $this->flash_error('Produk tidak ditemukan.');
            redirect('produk');
            return;
        }

        $keranjang_list = $this->keranjang_model->get_by_pelanggan($pelanggan_id);
        $keranjang = !empty($keranjang_list) ? $keranjang_list[0] : null;
        $keranjang_id = $keranjang ? (int) $keranjang['id_keranjang'] : 0;
        $item_lama = $keranjang_id
            ? $this->keranjang_produk_model->get_by_produk_keranjang($keranjang_id, $id_produk)
            : null;
        $jumlah_baru = $jumlah + ($item_lama ? (int) $item_lama['jumlah'] : 0);

        if ($jumlah_baru > (int) $produk['stok']) {
            $this->flash_error('Jumlah melebihi stok yang tersedia.');
            redirect('produk/' . $id_produk);
            return;
        }

        $this->db->trans_begin();
        if (!$keranjang) {
            $this->db->insert('keranjang', array('pelanggan_id' => $pelanggan_id, 'total' => 0));
            $keranjang_id = (int) $this->db->insert_id();
        }

        if ($item_lama) {
            $this->keranjang_produk_model->ubah(
                array('jumlah' => $jumlah_baru),
                (int) $item_lama['id_keranjang_produk']
            );
        } else {
            $this->keranjang_produk_model->tambah(array(
                'keranjang_id' => $keranjang_id,
                'produk_id' => $id_produk,
                'jumlah' => $jumlah
            ));
        }

        $this->update_cart_total($keranjang_id);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->flash_error('Produk gagal ditambahkan ke keranjang. Silakan coba lagi.');
            redirect('produk/' . $id_produk);
            return;
        }

        $this->db->trans_commit();
        $this->session->set_flashdata('message', '<div class="alert alert-success">Produk berhasil ditambahkan ke keranjang.</div>');
        redirect('keranjang');
    }

    public function ubah_keranjang()
    {
        $pelanggan_id = (int) $this->session->userdata('id');
        $id_item = (int) $this->input->post('id_keranjang_produk');
        $id_produk = (int) $this->input->post('id_produk');
        $jumlah = (int) $this->input->post('jumlah');

        $item = $this->keranjang_produk_model->get_by_id_for_pelanggan($id_item, $pelanggan_id);
        if (!$item || (int) $item['produk_id'] !== $id_produk) {
            $this->flash_error('Item keranjang tidak ditemukan atau bukan milik akun ini.');
            redirect('keranjang');
            return;
        }
        if ($jumlah < 1) {
            $this->flash_error('Jumlah minimal pembelian adalah 1. Gunakan tombol hapus untuk menghapus produk.');
            redirect('keranjang');
            return;
        }

        $produk = $this->produk_model->get_by_id($id_produk);
        if (!$produk || $jumlah > (int) $produk['stok']) {
            $this->flash_error('Jumlah melebihi stok yang tersedia.');
            redirect('keranjang');
            return;
        }

        $this->db->trans_begin();
        $this->keranjang_produk_model->ubah(array('jumlah' => $jumlah), $id_item);
        $this->update_cart_total((int) $item['keranjang_id']);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->flash_error('Jumlah produk gagal diperbarui.');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('message', '<div class="alert alert-success">Jumlah produk berhasil diperbarui.</div>');
        }
        redirect('keranjang');
    }

    public function hapus_produk_keranjang()
    {
        $pelanggan_id = (int) $this->session->userdata('id');
        $id_item = (int) $this->input->post('id_keranjang_produk');
        $item = $this->keranjang_produk_model->get_by_id_for_pelanggan($id_item, $pelanggan_id);

        if (!$item) {
            $this->flash_error('Item keranjang tidak ditemukan atau bukan milik akun ini.');
            redirect('keranjang');
            return;
        }

        $this->db->trans_begin();
        $this->keranjang_produk_model->hapus($id_item);
        $items_left = $this->keranjang_produk_model->get_by_keranjang((int) $item['keranjang_id']);

        if (empty($items_left)) {
            $this->keranjang_model->hapus((int) $item['keranjang_id']);
        } else {
            $this->update_cart_total((int) $item['keranjang_id']);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->flash_error('Produk gagal dihapus dari keranjang.');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('message', '<div class="alert alert-success">Produk berhasil dihapus dari keranjang.</div>');
        }
        redirect('keranjang');
    }

    private function update_cart_total($keranjang_id)
    {
        $items = $this->keranjang_produk_model->get_by_keranjang((int) $keranjang_id);
        $total = 0;
        foreach ($items as $item) {
            $produk = $this->produk_model->get_by_id((int) $item['produk_id']);
            if ($produk) {
                $total += (int) $produk['harga'] * (int) $item['jumlah'];
            }
        }
        return $this->keranjang_model->ubah(array('total' => $total), (int) $keranjang_id);
    }

    private function flash_error($message)
    {
        $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($message) . '</div>');
    }
}

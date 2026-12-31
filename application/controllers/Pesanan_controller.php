<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('pembayaran_model');
        $this->load->model('pengiriman_model');
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            return;
        }
    }

    public function index()
    {
        $pelanggan_id = (int) $this->session->userdata('id');
        $pesanan = $this->pesanan_model->get_by_pelanggan($pelanggan_id);
        $data['pesanan'] = array();
        foreach ($pesanan as $item) {
            $id_pesanan = (int) $item['id_pesanan'];
            $produk_data = array();
            foreach ($this->pesanan_produk_model->get_by_id_pesanan($id_pesanan) as $produk_item) {
                $produk = $this->produk_model->get_by_id($produk_item['produk_id']);
                $gambar_produk = $produk
                    ? $this->produk_gambar_model->get_by_produk_id($produk_item['produk_id'])
                    : array();

                $produk_item['harga'] = isset($produk_item['harga_satuan']) && $produk_item['harga_satuan'] !== null
                    ? (int) $produk_item['harga_satuan']
                    : (int) ($produk['harga'] ?? 0);
                $produk_item['nama_produk'] = $produk ? $produk['nama'] : 'Produk tidak tersedia';
                $produk_item['gambar'] = null;

                if (is_array($gambar_produk)) {
                    foreach ($gambar_produk as $gambar_item) {
                        $nama_file = isset($gambar_item['nama_gambar']) ? basename($gambar_item['nama_gambar']) : '';
                        if ($nama_file !== '' && is_file(FCPATH . 'uploads/produk/' . $nama_file)) {
                            $produk_item['gambar'] = base_url('uploads/produk/' . rawurlencode($nama_file));
                            break;
                        }
                    }
                }
                $produk_data[] = $produk_item;
            }
            $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
            $item['status_pembayaran'] = $pembayaran ? $pembayaran['status'] : 'Menunggu Pembayaran';
            $item['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);
            $item['produk'] = $produk_data;
            $item['pembayaran'] = $pembayaran;
            $data['pesanan'][] = $item;
        }
        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah_pesanan()
    {
        $pelanggan_id = (int) $this->session->userdata('id');
        $id_keranjang = (int) $this->input->post('keranjang_id');

        if ($pelanggan_id < 1 || $id_keranjang < 1) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Permintaan checkout tidak valid.</div>');
            redirect('keranjang');
            return;
        }

        // Lock the customer's cart first. A second checkout request will see the
        // cart already removed after the first transaction commits.
        $this->db->trans_begin();
        $keranjang = $this->db->query(
            'SELECT * FROM keranjang WHERE id_keranjang = ? AND pelanggan_id = ? FOR UPDATE',
            array($id_keranjang, $pelanggan_id)
        )->row_array();

        if (!$keranjang) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Keranjang tidak ditemukan atau sudah diproses.</div>');
            redirect('keranjang');
            return;
        }

        $items = $this->keranjang_produk_model->get_by_keranjang($id_keranjang);
        if (empty($items)) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Keranjang masih kosong.</div>');
            redirect('keranjang');
            return;
        }

        $total = 0;
        $snapshot = array();

        foreach ($items as $item) {
            $jumlah = (int) $item['jumlah'];
            if ($jumlah < 1) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Jumlah produk dalam keranjang tidak valid.</div>');
                redirect('keranjang');
                return;
            }

            $produk = $this->db->query(
                'SELECT * FROM produk WHERE id_produk = ? FOR UPDATE',
                array((int) $item['produk_id'])
            )->row_array();

            if (!$produk || (int) $produk['stok'] < $jumlah) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Stok salah satu produk tidak cukup. Keranjang belum diproses.</div>');
                redirect('keranjang');
                return;
            }

            $harga = (int) $produk['harga'];
            $total += $harga * $jumlah;
            $snapshot[] = array(
                'produk_id' => (int) $produk['id_produk'],
                'jumlah' => $jumlah,
                'harga_satuan' => $harga
            );

            $this->db->where('id_produk', (int) $produk['id_produk']);
            $this->db->update('produk', array('stok' => (int) $produk['stok'] - $jumlah));
        }

        $id_pesanan = $this->pesanan_model->tambah(array(
            'pelanggan_id' => $pelanggan_id,
            'tanggal_pesanan' => date('Y-m-d H:i:s'),
            'total_pesanan' => $total
        ));

        if (!$id_pesanan) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Pesanan gagal dibuat.</div>');
            redirect('keranjang');
            return;
        }

        foreach ($snapshot as $detail) {
            $detail['pesanan_id'] = (int) $id_pesanan;
            if (!$this->pesanan_produk_model->tambah($detail)) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Detail pesanan gagal disimpan. Stok telah dikembalikan oleh rollback.</div>');
                redirect('keranjang');
                return;
            }
        }

        // Remove the cart only after all order lines have been inserted.
        $this->keranjang_produk_model->hapus_by_keranjang($id_keranjang);
        $this->keranjang_model->hapus($id_keranjang);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Transaksi gagal disimpan.</div>');
            redirect('keranjang');
            return;
        }

        $this->db->trans_commit();
        $this->session->set_flashdata('message', '<div class="alert alert-success">Pesanan #' . (int) $id_pesanan . ' berhasil dibuat.</div>');
        redirect('pesanan');
    }
}


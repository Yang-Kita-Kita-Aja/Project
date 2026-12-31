<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Produk_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
        $this->load->model('produk_kategori_model');
        $this->load->model('produk_gambar_model');
    }
    public function index()
    {
        $keyword = trim((string) $this->input->get('q', TRUE));
        $kategori_id = (int) $this->input->get('kategori', TRUE);
        $data['keyword'] = $keyword;
        $data['kategori_terpilih'] = $kategori_id;
        $data['kategori_list'] = $this->produk_kategori_model->get_all();
        $data['list_produk'] = $this->produk_model->get_catalog($keyword, $kategori_id);
        $data['gambar_model'] = $this->produk_gambar_model;
        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/produk_list', $data);
        $this->load->view('ecom/template/footer');
    }
    public function detail($id = 0)
    {
        if ((int) $id < 1) {
            redirect('produk');
            return;
        }
        $produk = $this->produk_model->get_by_id((int) $id);
        if (!$produk) {
            show_404();
            return;
        }
        $data['produk'] = $produk;
        $gambar = $this->produk_gambar_model->get_by_produk_id((int) $id);
        $data['list_gambar'] = array();
        if (is_array($gambar)) {
            foreach ($gambar as $gambar_item) {
                $nama_file = isset($gambar_item['nama_gambar']) ? basename($gambar_item['nama_gambar']) : '';
                if ($nama_file !== '' && is_file(FCPATH . 'uploads/produk/' . $nama_file)) {
                    $gambar_item['nama_gambar'] = $nama_file;
                    $data['list_gambar'][] = $gambar_item;
                }
            }
        }

        // Data kategori pada database lama bisa belum lengkap untuk semua produk.
        $kategori = $this->produk_kategori_model->get_by_id($produk['kategori_id']);
        $data['kategori'] = is_array($kategori) ? $kategori : array(
            'id_kategori' => (int) $produk['kategori_id'],
            'nama' => 'Kategori belum diatur'
        );
        $this->load->view('ecom/template/header');
        $this->load->view('ecom/produk_detail', $data);
        $this->load->view('ecom/template/footer');
    }
}

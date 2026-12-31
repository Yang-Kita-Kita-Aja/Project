<?php
defined('BASEPATH') or exit('No direct script access allowed');

class produk_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        // Load model
        $this->load->model('produk_model');
        $this->load->model('produk_kategori_model');
        $this->load->model('produk_gambar_model');
    }

    public function index()
    {
        $data['title'] = 'Daftar Produk';
        $data['list_produk'] = $this->produk_model->get_all();
        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/produk/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah_produk()
    {
        $data['title'] = 'Tambah Produk';
        $this->form_validation->set_rules('nama_produk', 'Nama produk', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kategori_produk', 'Kategori', 'required|integer');
        $this->form_validation->set_rules('harga_produk', 'Harga', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('stok_produk', 'Stok', 'required|integer|greater_than_equal_to[0]');
        if ($this->form_validation->run() !== FALSE) {
            $this->__simpan_produk();
        } else {
            $data['list_kategori'] = $this->produk_kategori_model->get_all();
            $this->load->view('administrator/templates/header', $data);
            $this->load->view('administrator/templates/sidebar');
            $this->load->view('administrator/produk/tambah_produk', $data);
            $this->load->view('administrator/templates/footer');
        }
    }

    private function __simpan_produk()
    {
        $data = [
            'nama' => ($this->input->post('nama_produk')),
            'kategori_id' => $this->input->post('kategori_produk'),
            'harga' => $this->input->post('harga_produk'),
            'stok' => $this->input->post('stok_produk'),
            'deskripsi' => ($this->input->post('deskripsi_produk'))
        ];

        # simpan dan return id_produk yang disimpan
        $id_produk = $this->produk_model->tambah($data);
        if (!$id_produk) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Produk gagal disimpan ke database.</div>');
            redirect('admin/produk/tambah');
            return;
        }

        $count = isset($_FILES['gambar_produk']['name']) && is_array($_FILES['gambar_produk']['name'])
            ? count($_FILES['gambar_produk']['name']) : 0;
        if ($count > 0 && $_FILES['gambar_produk']['error'][0] !== 4) {
            // jika ada gambar upload
            $this->__produk_gambar_upload($count, $id_produk);
        }

        $this->session->set_flashdata('message', '
            <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                <div>Berhasil Tambah Produk-!</div>
            </div>
        ');
        redirect('admin/produk');
    }

    private function __produk_gambar_upload($count, $id_produk)
    {
        for ($i = 0; $i < $count; $i++) {
            if (!empty($_FILES['gambar_produk']['name'][$i])) {
                $_FILES['file']['name'] = $_FILES['gambar_produk']['name'][$i];
                $_FILES['file']['type'] = $_FILES['gambar_produk']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['gambar_produk']['tmp_name'][$i];
                $_FILES['file']['error'] = $_FILES['gambar_produk']['error'][$i];
                $_FILES['file']['size'] = $_FILES['gambar_produk']['size'][$i];

                $config['upload_path'] = FCPATH . 'uploads/produk/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = '5000';
                $config['file_name'] = "produk-" . $id_produk . "-" . time() . "-" . $i;

                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {
                    $uploadData = $this->upload->data();
                    $filename = $uploadData['file_name'];
                    $data = [
                        'nama_gambar' => $filename,
                        'produk_id' => $id_produk
                    ];
                    $this->produk_gambar_model->tambah($data);
                }
            }
        }
    }

    public function ubah_produk($id)
    {
        $produk = $this->produk_model->get_by_id($id);
        if ($produk) {
            $this->form_validation->set_rules('nama_produk', 'Nama produk', 'required|trim|max_length[100]');
            $this->form_validation->set_rules('kategori_produk', 'Kategori', 'required|integer');
            $this->form_validation->set_rules('harga_produk', 'Harga', 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('stok_produk', 'Stok', 'required|integer|greater_than_equal_to[0]');

            if ($this->form_validation->run() !== FALSE) {
                $this->__ubah_produk($id);
            } else {
                $data['title'] = 'Ubah produk';
                $data['produk'] = $produk;
                $data['list_kategori'] = $this->produk_kategori_model->get_all();
                $data['gambar_model'] = $this->produk_gambar_model;
                $this->load->view('administrator/templates/header', $data);
                $this->load->view('administrator/templates/sidebar');
                $this->load->view('administrator/produk/ubah_produk', $data);
                $this->load->view('administrator/templates/footer');
            }
        } else {
            $this->session->set_flashdata('message', '
            <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                <div>Produk Tidak Ditemukan-!</div>
            </div>
            ');
            redirect('admin/produk');
        }
    }

    private function __ubah_produk($id)
    {
        $data = [
            'nama' => $this->input->post('nama_produk'),
            'kategori_id' => $this->input->post('kategori_produk'),
            'harga' => $this->input->post('harga_produk'),
            'stok' => $this->input->post('stok_produk'),
            'deskripsi' => $this->input->post('deskripsi_produk')
        ];

        // Lakukan update data produk utama
        $ubah = $this->produk_model->ubah($data, $id);
        $upload_berhasil = false;

        // Cek jika user menambah gambar baru melalui form utama (multiple)
        if (!empty($_FILES['gambar_produk']['name'][0]) && $_FILES['gambar_produk']['error'][0] !== 4) {
            $count = count($_FILES['gambar_produk']['name']);
            if ($count > 0) {
                $this->__produk_gambar_upload($count, $id);
                $upload_berhasil = true;
            }
        }

        if ($ubah || $upload_berhasil) {
            $this->session->set_flashdata('message', '
            <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                <div>Berhasil Ubah Produk-!</div>
            </div>
            ');
        } else {
            $this->session->set_flashdata('message', '
            <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                <div>Tidak Ada Perubahan Data Utama!</div>
            </div>
            ');
        }

        redirect('admin/produk');
    }

    public function hapus_produk($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $produk = $this->produk_model->get_by_id($id);
        if (!$produk) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Produk tidak ditemukan.</div>');
            redirect('admin/produk');
            return;
        }

        // pesanan_produk has ON DELETE CASCADE to produk; prevent deleting sold products
        // because doing so would erase historical order detail rows.
        if ($this->produk_model->has_order_history($id)) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Produk sudah tercatat dalam histori pesanan dan tidak dapat dihapus. Ubah stok menjadi 0 agar tidak dijual lagi.</div>');
            redirect('admin/produk');
            return;
        }

        if (!$this->produk_model->hapus($id)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Produk gagal dihapus. Periksa relasi database.</div>');
            redirect('admin/produk');
            return;
        }

        // Only remove image rows/files after the product row was successfully deleted.
        $list_gambar = $this->produk_gambar_model->get_by_produk_id($id);
        foreach ($list_gambar as $gambar) {
            $nama_gambar = isset($gambar['nama_gambar']) ? basename($gambar['nama_gambar']) : '';
            $this->produk_gambar_model->hapus($gambar['id_gambar']);
            $path = FCPATH . 'uploads/produk/' . $nama_gambar;
            if ($nama_gambar !== '' && is_file($path)) {
                @unlink($path);
            }
        }

        $this->session->set_flashdata('message', '<div class="alert alert-success">Produk berhasil dihapus.</div>');
        redirect('admin/produk');
    }

    public function hapus_gambar($id_gambar)
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $gambar = $this->produk_gambar_model->get_by_id($id_gambar);
        if (!$gambar) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gambar tidak ditemukan.</div>');
            redirect('admin/produk');
            return;
        }

        $produk_id = (int) $gambar['produk_id'];
        $nama_gambar = isset($gambar['nama_gambar']) ? $gambar['nama_gambar'] : '';
        $deleted = $this->produk_gambar_model->hapus($id_gambar);
        if ($deleted) {
            $path = FCPATH . 'uploads/produk/' . $nama_gambar;
            if ($nama_gambar !== '' && is_file($path)) {
                @unlink($path);
            }
            $this->session->set_flashdata('message', '<div class="alert alert-success">Gambar produk berhasil dihapus.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gambar gagal dihapus dari database.</div>');
        }
        redirect('admin/produk/ubah/' . $produk_id);
    }

    // --- FUNGSI BARU: Untuk mengubah satu gambar spesifik ---
    public function ubah_satu_gambar($id_gambar)
    {
        $gambar_lama = $this->produk_gambar_model->get_by_id($id_gambar);
        if (!$gambar_lama) {
            show_404();
            return;
        }
        $produk_id = (int) $gambar_lama['produk_id'];

        if (!empty($_FILES['gambar_baru']['name']) && $_FILES['gambar_baru']['error'] !== 4) {
            $config['upload_path'] = FCPATH . 'uploads/produk/';
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = '5000';
            $config['file_name'] = "produk-" . $produk_id . "-" . time();

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar_baru')) {
                $uploadData = $this->upload->data();
                $this->db->where('id_gambar', (int) $id_gambar);
                $saved = $this->db->update('produk_gambar', array('nama_gambar' => $uploadData['file_name']));

                if ($saved) {
                    $path_lama = FCPATH . 'uploads/produk/' . basename($gambar_lama['nama_gambar']);
                    if (is_file($path_lama)) {
                        @unlink($path_lama);
                    }
                    $this->session->set_flashdata('message', '<div class="alert alert-success">Berhasil mengubah gambar.</div>');
                } else {
                    $path_baru = FCPATH . 'uploads/produk/' . basename($uploadData['file_name']);
                    if (is_file($path_baru)) {
                        @unlink($path_baru);
                    }
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">Database gagal diperbarui; gambar lama tetap dipertahankan.</div>');
                }
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal upload: ' . $this->upload->display_errors() . '</div>');
            }
        }

        // PENTING: Redirect kembali menggunakan rute /ubah/
        redirect('admin/produk/ubah/' . $produk_id);
    }
}
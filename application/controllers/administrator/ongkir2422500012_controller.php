<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ongkir2422500012_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('ongkir2422500012_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['list_ongkir2422500012'] = $this->ongkir2422500012_model->get_all();

        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/ongkir2422500012/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah_ongkir2422500012()
    {
        $this->set_ongkir_rules();

        if ($this->form_validation->run() === TRUE) {
            $data = $this->ambil_data_form();
            if ($this->ongkir2422500012_model->tambah($data)) {
                $this->session->set_flashdata('message', '<div class="alert alert-success">Data ongkir berhasil ditambahkan.</div>');
                redirect('admin/ongkir2422500012');
                return;
            }

            $this->session->set_flashdata('message', '<div class="alert alert-danger">Data ongkir gagal ditambahkan. Periksa database.</div>');
        }

        $data['title'] = 'Tambah Ongkir';
        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/ongkir2422500012/tambah_ongkir2422500012');
        $this->load->view('administrator/templates/footer');
    }

    public function ubah_ongkir2422500012($id = 0)
    {
        $ongkir = $this->ongkir2422500012_model->get_by_id($id);
        if (!$ongkir) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Data ongkir tidak ditemukan.</div>');
            redirect('admin/ongkir2422500012');
            return;
        }

        $this->set_ongkir_rules();

        if ($this->form_validation->run() === TRUE) {
            $data = $this->ambil_data_form();
            if ($this->ongkir2422500012_model->ubah($id, $data)) {
                $this->session->set_flashdata('message', '<div class="alert alert-success">Data ongkir berhasil diperbarui.</div>');
                redirect('admin/ongkir2422500012');
                return;
            }
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Data ongkir gagal diperbarui.</div>');
        }

        $data['title'] = 'Ubah Ongkir';
        $data['ongkir2422500012'] = $ongkir;
        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/ongkir2422500012/ubah_ongkir2422500012', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function hapus_ongkir2422500012($id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $ongkir = $this->ongkir2422500012_model->get_by_id($id);
        if (!$ongkir) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Data ongkir tidak ditemukan.</div>');
        } elseif ($this->ongkir2422500012_model->hapus($id)) {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data ongkir berhasil dihapus.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Data ongkir gagal dihapus.</div>');
        }

        redirect('admin/ongkir2422500012');
    }

    private function set_ongkir_rules()
    {
        $this->form_validation->set_rules('nama_ekspedisi012', 'Nama Ekspedisi', 'required|trim');
        $this->form_validation->set_rules('jenis_layanan012', 'Jenis Layanan', 'required|trim');
        $this->form_validation->set_rules('tarif_per_kg012', 'Tarif per Kg', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('status012', 'Status', 'required|in_list[Aktif,Tidak Aktif]');
    }

    private function ambil_data_form()
    {
        return array(
            'nama_ekspedisi012' => $this->input->post('nama_ekspedisi012', TRUE),
            'jenis_layanan012'  => $this->input->post('jenis_layanan012', TRUE),
            'tarif_per_kg012'   => $this->input->post('tarif_per_kg012', TRUE),
            'status012'         => $this->input->post('status012', TRUE)
        );
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Pembayaran_model', 'pembayaran_model');
        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
    }

    public function index($pesanan_id = null)
    {
        $pelanggan_id = $this->session->userdata('id');

        if (!$pelanggan_id) {
            redirect('login');
            return;
        }

        if (!$pesanan_id || !ctype_digit((string) $pesanan_id)) {
            show_404();
            return;
        }

        // Ambil pesanan dan validasi kepemilikan
        $pesanan = $this->pesanan_model->get_by_id($pesanan_id);

        if (!$pesanan || $pesanan['pelanggan_id'] != $pelanggan_id) {
            show_404();
            return;
        }

        // Ambil pembayaran yang sudah ada
        $pembayaran = $this->pembayaran_model->get_by_pesanan($pesanan_id);
        // Tagihan dikunci saat checkout; perubahan harga katalog tidak mengubah pesanan lama.
        $total = (int) $pesanan['total_pesanan'];

        if ($this->input->method() === 'post') {
            if ($pembayaran && $pembayaran['status'] === 'Bayar') {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-info">
                        Pesanan ini sudah dibayar.
                    </div>'
                );

                redirect('pembayaran/' . $pesanan_id);
                return;
            }

            $config['upload_path']   = FCPATH . 'uploads/pembayaran/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size']      = 2048;
            $config['file_name']     = "bayar-" . $pesanan_id;
            $config['encrypt_name']  = FALSE;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('bukti_bayar')) {
                $data['error_upload'] = $this->upload->display_errors(
                    '<div class="alert alert-danger">',
                    '</div>'
                );
            } else {
                $upload = $this->upload->data();

                $data_pembayaran = [
                    'pesanan_id'  => $pesanan_id,
                    'total_bayar' => $total,
                    'bukti_bayar' => $upload['file_name'],
                    'status'      => 'Menunggu Pembayaran'
                ];

                if ($pembayaran) {
                    // Replace the pending proof only after the database update succeeds.
                    $saved = $this->pembayaran_model->update($pembayaran['id_pembayaran'], $data_pembayaran);
                } else {
                    $saved = $this->pembayaran_model->insert($data_pembayaran);
                }

                if ($saved) {
                    if ($pembayaran && !empty($pembayaran['bukti_bayar']) && $pembayaran['bukti_bayar'] !== $upload['file_name']) {
                        $old_path = FCPATH . 'uploads/pembayaran/' . basename($pembayaran['bukti_bayar']);
                        if (is_file($old_path)) {
                            @unlink($old_path);
                        }
                    }
                    $this->session->set_flashdata(
                        'message',
                        '<div class="alert alert-success">Bukti pembayaran berhasil diunggah. Silakan menunggu verifikasi admin.</div>'
                    );
                } else {
                    $new_path = FCPATH . 'uploads/pembayaran/' . basename($upload['file_name']);
                    if (is_file($new_path)) {
                        @unlink($new_path);
                    }
                    $data['error_upload'] = '<div class="alert alert-danger">File berhasil diunggah, tetapi data pembayaran gagal disimpan. Silakan coba lagi.</div>';
                    $data['pesanan'] = $pesanan;
                    $data['pembayaran'] = $pembayaran;
                    $data['total'] = $total;
                    $this->load->view('ecom/template/header');
                    $this->load->view('ecom/pembayaran', $data);
                    $this->load->view('ecom/template/footer');
                    return;
                }

                redirect('pembayaran/' . $pesanan_id);
                return;
            }
        }

        $data['pesanan'] = $pesanan;
        $data['pembayaran'] = $pembayaran;
        $data['total'] = $total;

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pembayaran', $data);
        $this->load->view('ecom/template/footer');
    }
}
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property LayananServis_model $LayananServis_model
 * @property Kategori_layanan_model $Kategori_layanan_model
 */
class Layanan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('LayananServis_model');
        $this->load->model('Kategori_layanan_model');
        $this->load->library('session');
    }

    public function index()
    {
        $data['layanan'] = $this->LayananServis_model->getAllWithKategori();
        $this->load->view('owner/layanan/layanan_index', $data);
    }

    public function tambah()
    {
        $data['kategori'] = $this->Kategori_layanan_model->getAll();
        $this->load->view('owner/layanan/layanan_tambah', $data);
    }

    public function simpan()
    {
        $data = [
            'nama_layanan' => $this->input->post('nama_layanan'),
            'kategori_id'  => $this->input->post('kategori_id'),
            'biaya'        => $this->input->post('biaya'),
            'durasi_menit' => $this->input->post('durasi_menit')
        ];

        $this->LayananServis_model->insert($data);
        $this->session->set_flashdata('success', 'Data layanan berhasil ditambahkan.');
        redirect('data-master/layanan');
    }

    public function edit($id)
    {
        $data['layanan'] = $this->LayananServis_model->find($id);
        $data['kategori'] = $this->Kategori_layanan_model->getAll();

        if (!$data['layanan']) {
            show_404("Layanan dengan ID $id tidak ditemukan");
        }

        $this->load->view('owner/layanan/layanan_edit', $data);
    }

    public function update($id)
    {
        $data = [
            'nama_layanan' => $this->input->post('nama_layanan'),
            'kategori_id'  => $this->input->post('kategori_id'),
            'biaya'        => $this->input->post('biaya'),
            'durasi_menit' => $this->input->post('durasi_menit')
        ];

        $this->LayananServis_model->updateData($id, $data);
        $this->session->set_flashdata('success', 'Data layanan berhasil diperbarui.');
        redirect('data-master/layanan');
    }

    public function hapus($id)
    {
        $this->LayananServis_model->deleteData($id);
        $this->session->set_flashdata('success', 'Data layanan berhasil dihapus.');
        redirect('data-master/layanan');
    }
}

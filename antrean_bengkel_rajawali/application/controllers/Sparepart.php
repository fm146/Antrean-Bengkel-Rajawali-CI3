<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Sparepart_model $Sparepart_model
 * @property KategoriSparepart_model $Kategori_sparepart_model
 * @property CI_Session $session
 * @property CI_Input $input
 */
class Sparepart extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sparepart_model');
        $this->load->model('Kategori_sparepart_model');
        $this->load->library('session');
    }

    public function index()
    {
        $data['sparepart'] = $this->Sparepart_model->getWithKategori();
        $this->load->view('owner/sparepart/sparepart_index', $data);
    }

    public function tambah()
    {
        $data['kategori'] = $this->Kategori_sparepart_model->getAll();
        $this->load->view('owner/sparepart/sparepart_tambah', $data);
    }

    public function simpan()
    {
        $data = [
            'nama_sparepart' => $this->input->post('nama_sparepart'),
            'harga'          => $this->input->post('harga'),
            'kategori_id'    => $this->input->post('kategori_id')
        ];

        $this->Sparepart_model->insert($data);
        $this->session->set_flashdata('success', 'Data sparepart berhasil ditambahkan.');
        redirect('data-master/sparepart');
    }

    public function edit($id)
    {
        $data['sparepart'] = $this->Sparepart_model->find($id);
        $data['kategori'] = $this->Kategori_sparepart_model->getAll();

        if (!$data['sparepart']) {
            show_404("Sparepart dengan ID $id tidak ditemukan");
        }

        $this->load->view('owner/sparepart/sparepart_edit', $data);
    }

    public function update($id)
    {
        $data = [
            'nama_sparepart' => $this->input->post('nama_sparepart'),
            'harga'          => $this->input->post('harga'),
            'kategori_id'    => $this->input->post('kategori_id')
        ];

        $this->Sparepart_model->updateData($id, $data);
        $this->session->set_flashdata('success', 'Data sparepart berhasil diperbarui.');
        redirect('data-master/sparepart');
    }

    public function hapus($id)
    {
        $this->Sparepart_model->deleteData($id);
        $this->session->set_flashdata('success', 'Data sparepart berhasil dihapus.');
        redirect('data-master/sparepart');
    }
}

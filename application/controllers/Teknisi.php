<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Teknisi_model $Teknisi_model
 * @property CI_Session $session
 * @property CI_Input $input
 */
class Teknisi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Teknisi_model');
        $this->load->library('session');
    }

    public function index()
    {
        $data['teknisi'] = $this->Teknisi_model->getAll();
        $this->load->view('owner/teknisi/teknisi_index', $data);
    }

    public function tambah()
    {
        $this->load->view('owner/teknisi/teknisi_tambah');
    }

    public function simpan()
    {
        $data = array(
            'nama_teknisi' => htmlspecialchars($this->input->post('nama_teknisi')),
            'status'       => htmlspecialchars($this->input->post('status')),
            'jenis'        => htmlspecialchars($this->input->post('jenis'))
        );

        $this->Teknisi_model->insert($data);
        $this->session->set_flashdata('success', 'Data teknisi berhasil ditambahkan.');
        redirect('data-master/teknisi');
    }

    public function edit($id)
    {
        $data['teknisi'] = $this->Teknisi_model->find($id);

        if (!$data['teknisi']) {
            show_404("Data teknisi dengan ID $id tidak ditemukan");
        }

        $this->load->view('owner/teknisi/teknisi_edit', $data);
    }

    public function update($id)
    {
        $data = array(
            'nama_teknisi' => htmlspecialchars($this->input->post('nama_teknisi')),
            'status'       => htmlspecialchars($this->input->post('status')),
            'jenis'        => htmlspecialchars($this->input->post('jenis'))
        );

        $this->Teknisi_model->updateData($id, $data);
        $this->session->set_flashdata('success', 'Data teknisi berhasil diperbarui.');
        redirect('data-master/teknisi');
    }

    public function hapus($id)
    {
        $this->Teknisi_model->deleteData($id);
        $this->session->set_flashdata('success', 'Data teknisi berhasil dihapus.');
        redirect('data-master/teknisi');
    }
}

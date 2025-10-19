<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property JenisMotor_model $JenisMotor_model
 */
class JenisMotor extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('JenisMotor_model');
        $this->load->library('session');
    }

    public function index()
    {
        $data['jenis_motor'] = $this->JenisMotor_model->getAll();
        $this->load->view('owner/jenis_motor/jenis_motor_index', $data);
    }

    public function tambah()
    {
        $this->load->view('owner/jenis_motor/jenis_motor_tambah');
    }

    public function simpan()
    {
        $data = [
            'nama'          => $this->input->post('nama'),
            'deskripsi'     => $this->input->post('deskripsi'),
            'servis_ringan' => $this->input->post('servis_ringan') ? 1 : 0,
            'servis_sedang' => $this->input->post('servis_sedang') ? 1 : 0,
            'servis_berat'  => $this->input->post('servis_berat') ? 1 : 0,
            'status'        => $this->input->post('status')
        ];

        $this->JenisMotor_model->insert($data);
        $this->session->set_flashdata('success', 'Data jenis motor berhasil disimpan.');
        redirect('JenisMotor');
    }

    public function edit($id)
    {
        $data['motor'] = $this->JenisMotor_model->getById($id);
        if (!$data['motor']) show_404();
        $this->load->view('owner/jenis_motor/jenis_motor_edit', $data);
    }

    public function update($id)
    {
        $data = [
            'nama'          => $this->input->post('nama'),
            'deskripsi'     => $this->input->post('deskripsi'),
            'servis_ringan' => $this->input->post('servis_ringan') ? 1 : 0,
            'servis_sedang' => $this->input->post('servis_sedang') ? 1 : 0,
            'servis_berat'  => $this->input->post('servis_berat') ? 1 : 0,
            'status'        => $this->input->post('status')
        ];

        $this->JenisMotor_model->update($id, $data);
        $this->session->set_flashdata('success', 'Data jenis motor berhasil diperbarui.');
        redirect('JenisMotor');
    }

    public function hapus($id)
    {
        $this->JenisMotor_model->delete($id);
        $this->session->set_flashdata('success', 'Data jenis motor berhasil dihapus.');
        redirect('JenisMotor');
    }
}

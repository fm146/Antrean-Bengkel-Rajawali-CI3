<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property User_model $User_model
 * @property CI_Session $session
 * @property CI_Input $input
 */
class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
    }

    // Tampilkan semua data user
    public function index()
    {
        $data['user'] = $this->db->get('user')->result();
        $this->load->view('owner/user/user_index', $data);
    }

    // Tampilkan form tambah user
    public function tambah()
    {
        $this->load->view('owner/user/user_tambah');
    }

    // Simpan user baru
    public function simpan()
    {
        $data = [
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'),
            'nama'     => $this->input->post('nama'),
            'role'     => $this->input->post('role')
        ];

        $this->User_model->insert($data);
        $this->session->set_flashdata('success', 'Data user berhasil ditambahkan.');
        redirect('data-master/user');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $data['user'] = $this->db->get_where('user', ['id' => $id])->row();
        if (!$data['user']) {
            show_404("User dengan ID $id tidak ditemukan");
        }
        $this->load->view('owner/user/user_edit', $data);
    }

    // Update user
    public function update($id)
    {
        $data = [
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'),
            'nama'     => $this->input->post('nama'),
            'role'     => $this->input->post('role')
        ];

        $this->User_model->updateById($id, $data);
        $this->session->set_flashdata('success', 'Data user berhasil diperbarui.');
        redirect('data-master/user');
    }

    // Hapus user
    public function hapus($id)
    {
        $this->User_model->deleteById($id);
        $this->session->set_flashdata('success', 'Data user berhasil dihapus.');
        redirect('data-master/user');
    }
}

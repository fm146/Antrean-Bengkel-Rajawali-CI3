<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property User_model $User_model
 * @property CI_Session $session
 * @property CI_Input $input
 */
class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('Login_form');
    }

    public function auth()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->getByUsername($username);

        if ($user) {
            // ini untuk plain password, untuk hash nanti ganti pakai password_verify
            if ($user->password === $password) {
                $this->session->set_userdata([
                    'user_id'   => $user->id,
                    'username'  => $user->username,
                    'nama'      => $user->nama,
                    'role'      => $user->role,
                    'logged_in' => true
                ]);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Password salah.');
                redirect('login');
            }
        } else {
            $this->session->set_flashdata('error', 'Username tidak ditemukan.');
            redirect('login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('message', 'Berhasil logout.');
        redirect('login');
    }
}

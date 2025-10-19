<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Antrean extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Antrean_model');
    }

    public function index()
    {
        $data['antrean'] = $this->Antrean_model->getAllForOwner();
        $this->load->view('owner/antrean/antrean_index', $data);
    }
}

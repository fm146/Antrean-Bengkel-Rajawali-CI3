<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Transaksi_model $transaksi
 */
class Riwayat extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Transaksi_model', 'transaksi');
    }

    public function index()
    {
        $data['riwayat'] = $this->transaksi->getSudahBayar();

        // Loop untuk ambil layanan per transaksi
        foreach ($data['riwayat'] as &$row) {
            $layanan = $this->transaksi->getLayananByTransaksi($row['transaksi_id']);
            $row['layanan'] = array_map(function ($l) {
                return $l['nama_layanan'];
            }, $layanan);
        }

        $this->load->view('owner/riwayat/riwayat_index', $data);
    }

    public function detail($id)
    {
        $data = $this->transaksi->getDetail($id);

        if (!$data || !$data['transaksi']) {
            show_404("Data transaksi dengan ID $id tidak ditemukan.");
        }

        $this->load->view('owner/riwayat/riwayat_detail', $data);
    }

    public function cetak($id)
    {
        $data = $this->transaksi->getDetail($id);
        if (!$data['transaksi']) {
            show_404();
        }
        $this->load->view('owner/riwayat/riwayat_cetak', $data);
    }
}

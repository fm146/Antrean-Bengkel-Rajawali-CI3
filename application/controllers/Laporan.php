<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{
    public function index()
    {
        $this->load->view('laporan'); // view ada di application/views/laporan.php
    }

    public function penggunaan_sparepart()
    {
        $this->load->model('Transaksi_sparepart_model');
        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');
        $data['laporan'] = $this->Transaksi_sparepart_model->getLaporanPenggunaanSparepart($dari, $sampai);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $this->load->view('owner/laporan/laporan_penggunaan_sparepart_index', $data);
    }

    public function penggunaan_sparepart_pdf()
    {
        $this->load->model('Transaksi_sparepart_model');
        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');
        $data['laporan'] = $this->Transaksi_sparepart_model->getLaporanPenggunaanSparepart($dari, $sampai);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        require_once FCPATH . 'vendor/autoload.php';
        $html = $this->load->view('owner/laporan/laporan_penggunaan_sparepart_pdf', $data, true);
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('Laporan_Penggunaan_Sparepart.pdf', array('Attachment' => false));
    }

    public function penggunaan_sparepart_excel()
    {
        $this->load->model('Transaksi_sparepart_model');
        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');
        $data['laporan'] = $this->Transaksi_sparepart_model->getLaporanPenggunaanSparepart($dari, $sampai);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=laporan_penggunaan_sparepart.xls");
        $this->load->view('owner/laporan/laporan_penggunaan_sparepart_excel', $data);
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Transaksi_model');
    }

    public function index()
    {
        $data['laporan'] = $this->Transaksi_model->getLaporanOwner();
        $data['total_omzet'] = $this->Transaksi_model->sumAll();
        $this->load->view('owner/transaksi/laporan_transaksi_index', $data);
    }

    public function cetak_pdf()
    {
        // Use Composer's autoloader and modern dompdf
        require_once FCPATH . 'vendor/autoload.php';

        $data['laporan'] = $this->Transaksi_model->getLaporanOwner();
        $data['total_omzet'] = $this->Transaksi_model->sumAll();

        $html = $this->load->view('owner/transaksi/laporan_transaksi_pdf', $data, true);

        // Use the modern Dompdf class from Composer
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("laporan-transaksi.pdf", array("Attachment" => 0));
    }

    public function export_excel()
    {
        header("Content-Type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=laporan_transaksi.xls");

        $data['laporan'] = $this->Transaksi_model->getLaporanOwner();
        $data['total_omzet'] = $this->Transaksi_model->sumAll();
        $this->load->view('owner/transaksi/laporan_transaksi_excel', $data);
    }

    public function laporan_teknisi()
    {
        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');

        $data['laporan'] = $this->Transaksi_model->getLaporanPerTeknisi($dari, $sampai);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;

        // sesuaikan path view
        $this->load->view('owner/laporan/laporan_teknisi_index', $data);
    }

    public function laporan_teknisi_pdf()
    {
        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');
        $data['laporan'] = $this->Transaksi_model->getLaporanPerTeknisi($dari, $sampai);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;

        // Load Dompdf via Composer
        require_once FCPATH . 'vendor/autoload.php';
        $dompdf = new \Dompdf\Dompdf();

        // Load view khusus PDF
        $html = $this->load->view('owner/laporan/laporan_teknisi_pdf', $data, true);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('Laporan_Teknisi.pdf', array('Attachment' => false));
    }

    public function laporan_teknisi_excel()
    {
        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');
        $data['laporan'] = $this->Transaksi_model->getLaporanPerTeknisi($dari, $sampai);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=laporan_teknisi.xls");
        $this->load->view('owner/laporan/laporan_teknisi_excel', $data);
    }
}

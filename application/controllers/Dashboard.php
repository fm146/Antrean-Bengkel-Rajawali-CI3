<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Antrean_model $Antrean_model
 * @property Transaksi_model $Transaksi_model
 * @property JenisMotor_model $JenisMotor_model
 * @property CI_Session $session
 */
class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta'); // <-- tambahkan ini
        $this->load->model('Antrean_model');
        $this->load->model('Transaksi_model');
        $this->load->model('JenisMotor_model');
        $this->load->library('session');
    }

    public function index()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $today = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
        $startWeekFull = $startOfWeek . ' 00:00:00';
        $endWeekFull = $endOfWeek . ' 23:59:59';
        $startMonth = date('Y-m-01 00:00:00');
        $endMonth = date('Y-m-t 23:59:59');

        $statistik = [
            'jumlah_antrean'  => $this->Antrean_model->countByDate($today),
            'total_transaksi' => $this->Transaksi_model->sumByDate($today),
            'belum_ditangani' => $this->Antrean_model->countByStatus('Menunggu')
        ];

        if ($this->session->userdata('role') === 'owner') {
            $statistik['jumlah_layanan_selesai'] = $this->Antrean_model->countByStatus('Selesai');
            $statistik['total_transaksi_minggu_ini'] = $this->Transaksi_model->sumBetween($startWeekFull, $endWeekFull);
            $statistik['pendapatan_bulan_ini'] = $this->Transaksi_model->sumBetween($startMonth, $endMonth);
            $statistik['total_pendapatan'] = $this->Transaksi_model->sumAll();
        }

        $data = [
            'title' => 'Dashboard',
            'halaman' => 'dashboard',
            'statistik' => $statistik
        ];

        $this->load->view('layout/dashboard', $data);
    }

    public function tambah_antrean()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $nomor_antrian = $this->Antrean_model->getNextNomorAntrean();
        $data = [
            'title' => 'Tambah Antrean',
            'halaman' => 'form_antrean',
            'nomor_antrian' => $nomor_antrian,
            'layanan_ringan' => $this->Antrean_model->getLayananByKategori(1),
            'layanan_sedang' => $this->Antrean_model->getLayananByKategori(2),
            'layanan_berat' => $this->Antrean_model->getLayananByKategori(3),
            'teknisi' => $this->Antrean_model->getTeknisiTersedia(),
            'jenis_motor' => $this->JenisMotor_model->getAll()
        ];

        // deteksi jika semua teknisi sibuk
        $data['semuaSibuk'] = $this->Antrean_model->semuaTeknisiSibuk();

        $this->load->view('layout/dashboard', $data);
    }

    public function daftar_antrean()
    {
        $data['halaman'] = 'daftar_antrean';
        $data['title'] = 'Daftar Antrean';
        $data['antrean'] = $this->Antrean_model->getWithJoin();

        $this->load->view('layout/dashboard', $data);
    }

    public function cetak($id)
    {
        $data['antrean'] = $this->Antrean_model->getFullDetail($id);
        if (!$data['antrean']) {
            show_404();
        }
        $this->load->view('layout/dashboard', $data);
    }

    public function proses($id)
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $antrean = $this->Antrean_model->find($id);
        if (!$antrean) {
            show_404();
        }

        // estimasi sementara 30 menit
        $estimasiSelesai = date('Y-m-d H:i:s', strtotime('+30 minutes'));

        $this->Antrean_model->update($id, [
            'status' => 'Diproses',
            'waktu_mulai_proses' => date('Y-m-d H:i:s'),
            'estimasi_selesai' => $estimasiSelesai
        ]);

        // update teknisi
        if (!empty($antrean->teknisi_id)) {
            $this->db->where('id', $antrean->teknisi_id)
                ->update('teknisi', ['status' => 'Sibuk']);
        }

        $this->session->set_flashdata('success', 'Antrean sudah mulai diproses.');
        redirect('dashboard/daftar_antrean');
    }

    public function selesai($id)
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $antrean = $this->Antrean_model->find($id);
        if (!$antrean) {
            show_404();
        }

        // update status menjadi Selesai
        $this->Antrean_model->update($id, [
            'status' => 'Selesai',
            'waktu_selesai' => date('Y-m-d H:i:s')
        ]);

        // update teknisi jadi siap
        if (!empty($antrean->teknisi_id)) {
            $this->db->where('id', $antrean->teknisi_id)
                ->update('teknisi', ['status' => 'Siap']);
        }

        $this->session->set_flashdata('success', 'Antrean telah selesai.');
        redirect('dashboard/daftar_antrean');
    }

    public function detail_antrean($id)
    {
        $data['antrean'] = $this->Antrean_model->getFullDetail($id);
        if (!$data['antrean']) show_404();

        $data['layanan'] = $this->Antrean_model->getLayananByAntrean($id);
        $total = 0;
        foreach ($data['layanan'] as $l) {
            $total += isset($l->biaya) ? $l->biaya : 0;
        }
        $data['total'] = $total;

        $data['sudahBayar'] = $this->Transaksi_model->sudahBayarAntrean($id);
        $data['from'] = ($this->input->get('from') !== null) ? $this->input->get('from') : 'antrean';
        $data['halaman'] = 'detail_antrean';

        $this->load->view('layout/dashboard', $data);
    }

    public function form_transaksi($id)
    {
        $data['antrean'] = $this->Antrean_model->getFullDetail($id);
        if (!$data['antrean']) show_404();

        $data['layanan'] = $this->Antrean_model->getLayananByAntrean($id);
        $total = 0;
        foreach ($data['layanan'] as $l) {
            $total += isset($l->biaya) ? $l->biaya : 0;
        }

        $data['spareparts'] = $this->Transaksi_model->getAvailableSpareparts(); // pastikan punya fungsi ini di model
        $data['total'] = $total;
        $data['halaman'] = 'form_transaksi';
        $data['title'] = 'Form Transaksi';

        $this->load->view('layout/dashboard', $data);
    }

    public function riwayat_servis()
    {
        $data['title'] = 'Riwayat Servis';
        $data['halaman'] = 'riwayat_servis';
        $data['antrean'] = $this->Antrean_model->getRiwayat();

        $this->load->view('layout/dashboard', $data);
    }

    public function detail_riwayat_servis($id)
    {
        $data['antrean'] = $this->Antrean_model->getFullDetail($id);
        if (!$data['antrean']) show_404();

        $data['layanan'] = $this->Antrean_model->getLayananByAntrean($id);
        $data['spareparts'] = $this->Transaksi_model->getSparepartByAntrean($id);

        // hitung total layanan
        $totalLayanan = 0;
        foreach ($data['layanan'] as $l) {
            if (is_object($l)) {
                $totalLayanan += isset($l->biaya) ? $l->biaya : 0;
            } elseif (is_array($l)) {
                $totalLayanan += isset($l['biaya']) ? $l['biaya'] : 0;
            }
        }

        // hitung total sparepart
        $totalSparepart = 0;
        foreach ($data['spareparts'] as $s) {
            if (is_object($s)) {
                $totalSparepart += (isset($s->harga) && isset($s->qty)) ? ($s->harga * $s->qty) : 0;
            } elseif (is_array($s)) {
                $totalSparepart += (isset($s['harga']) && isset($s['qty'])) ? ($s['harga'] * $s['qty']) : 0;
            }
        }

        $data['totalLayanan'] = $totalLayanan;
        $data['totalSparepart'] = $totalSparepart;
        $data['total'] = $totalLayanan + $totalSparepart;

        $data['sudahBayar'] = $this->Transaksi_model->sudahBayarAntrean($id);
        $data['halaman'] = 'detail_riwayat_servis'; // <<< tambahkan ini
        $data['title'] = 'Detail Riwayat Servis';   // <<< dan ini

        $this->load->view('layout/dashboard', $data);
    }

    public function belum_bayar()
    {
        $data['title'] = 'Belum Bayar';
        $data['halaman'] = 'transaksi_belum_bayar';
        $data['antrean'] = $this->Antrean_model->getBelumBayar();
        $this->load->view('layout/dashboard', $data);
    }

    public function sudah_bayar()
    {
        $data['title'] = 'Sudah Bayar';
        $data['halaman'] = 'transaksi_sudah_bayar';
        $data['transaksi'] = $this->Transaksi_model->getSudahBayar();
        $this->load->view('layout/dashboard', $data);
    }
}

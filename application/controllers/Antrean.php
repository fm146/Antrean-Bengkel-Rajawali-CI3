<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Antrean_model $Antrean_model
 * @property JenisMotor_model $JenisMotor_model
 * @property Transaksi_model $Transaksi_model
 */
class Antrean extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Antrean_model');
        $this->load->model('JenisMotor_model');
        $this->load->model('Transaksi_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
        date_default_timezone_set('Asia/Jakarta');
    }

    // Menampilkan daftar antrean, bisa difilter status
    public function index($status = null)
    {
        if ($this->input->get('status')) {
            $status = $this->input->get('status');
        }

        $data['antrean'] = $this->Antrean_model->getWithJoin($status);
        $data['status'] = $status;
        $this->load->view('kasir/daftar_antrean', $data);
    }

    // Menampilkan form input antrean baru
    public function form_antrean()
    {
        $data['jenis_motor'] = $this->JenisMotor_model->getAll();
        $data['layanan_ringan'] = $this->Antrean_model->getLayananByKategori(1);
        $data['layanan_sedang'] = $this->Antrean_model->getLayananByKategori(2);
        $data['layanan_berat'] = $this->Antrean_model->getLayananByKategori(3);
        $data['teknisi'] = $this->Antrean_model->getTeknisi();
        $data['nomor_antrian'] = $this->Antrean_model->getNomorAntrean();
        $data['semuaSibuk'] = $this->Antrean_model->cekSemuaTeknisiSibuk();
        $this->load->view('kasir/form_antrean', $data);
    }

    public function simpan()
    {
        $post = $this->input->post();
        if (!$post) {
            $this->session->set_flashdata('error', 'Data tidak valid.');
            redirect('antrean/form_antrean');
            return;
        }

        // Hitung total durasi layanan
        $total_durasi = 0;
        if (!empty($post['layanan'])) {
            foreach ($post['layanan'] as $id_layanan) {
                $layanan = $this->Antrean_model->getLayananById($id_layanan);
                $total_durasi += isset($layanan->durasi_menit) ? (int)$layanan->durasi_menit : 0;
            }
        }

        // Buat estimasi awal
        $waktu_masuk = date('Y-m-d H:i:s');
        $estimasi_awal = ($total_durasi > 0)
            ? date('Y-m-d H:i:s', strtotime("+$total_durasi minutes"))
            : null;

        $data = [
            'nomor_antrian' => $this->Antrean_model->getNomorAntrean(),
            'nama_pelanggan' => $this->input->post('nama_pelanggan', TRUE),
            'plat_nomor' => $this->input->post('plat_nomor', TRUE),
            'jenis_motor' => $this->input->post('jenis_motor', TRUE),
            'teknisi_id' => $this->input->post('teknisi_id', TRUE),
            'status' => 'Menunggu',
            'waktu_masuk' => $waktu_masuk,
            'estimasi_awal' => $estimasi_awal
        ];

        // Simpan antrean
        $id_antrean = $this->Antrean_model->insert($data);

        // Simpan layanan terkait
        if (!empty($post['layanan'])) {
            foreach ($post['layanan'] as $id_layanan) {
                $this->Antrean_model->insertLayananAntrean([
                    'antrian_id' => $id_antrean,
                    'layanan_id' => $id_layanan
                ]);
            }
        }

        $this->session->set_flashdata('success', 'Antrean berhasil ditambahkan.');

        // Redirect ke halaman cetak antrean langsung
        redirect('antrean/cetak/' . $id_antrean);
    }


    // Memproses antrean
    public function proses($id)
    {
        $antrean = $this->Antrean_model->find($id);
        if (!$antrean) show_404();

        $layanan = $this->Antrean_model->getLayananByAntrean($id);
        $total_durasi = 0;
        foreach ($layanan as $l) {
            $total_durasi += isset($l->durasi_menit) ? (int)$l->durasi_menit : 0;
        }

        if ($total_durasi == 0) $total_durasi = 15; // fallback default

        $waktu_mulai_proses = date('Y-m-d H:i:s');
        $estimasi_selesai = date('Y-m-d H:i:s', strtotime("+$total_durasi minutes", strtotime($waktu_mulai_proses)));

        $this->Antrean_model->update($id, [
            'status'             => 'Diproses',
            'waktu_mulai_proses' => $waktu_mulai_proses,
            'estimasi_selesai'   => $estimasi_selesai
        ]);

        if ($antrean->teknisi_id) {
            $this->db->update('teknisi', ['status' => 'Sibuk'], ['id' => $antrean->teknisi_id]);
        }

        $this->session->set_flashdata('success', 'Antrean mulai diproses.');
        redirect('antrean');
    }

    // Tandai antrean selesai
    public function selesai($id)
    {
        $antrean = $this->Antrean_model->find($id);
        if (!$antrean) show_404();

        $this->Antrean_model->update($id, [
            'status' => 'Selesai',
            'waktu_selesai' => date('Y-m-d H:i:s')
        ]);

        // Update teknisi menjadi Siap
        if ($antrean->teknisi_id) {
            $this->db->update('teknisi', ['status' => 'Siap'], ['id' => $antrean->teknisi_id]);
        }

        $this->session->set_flashdata('success', 'Antrean selesai.');
        redirect('antrean');
    }

    // Batalkan antrean
    public function batal($id)
    {
        $antrean = $this->Antrean_model->find($id);
        if (!$antrean) show_404();

        $this->Antrean_model->update($id, [
            'status' => 'Dibatalkan'
        ]);

        $this->session->set_flashdata('success', 'Antrean dibatalkan.');
        redirect('antrean');
    }

    // Detail antrean
    public function detail($id)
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
        $data['from'] = $this->input->get('from') ? $this->input->get('from') : 'antrean';

        $this->load->view('kasir/detail_antrean', $data);
    }

    // Riwayat servis
    public function riwayat_servis()
    {
        $data['antrean'] = $this->Antrean_model->getRiwayat();
        $this->load->view('kasir/riwayat_servis', $data);
    }


    // Cetak struk
    public function struk($id)
    {
        $data['antrean'] = $this->Antrean_model->getFullDetail($id);
        if (!$data['antrean']) show_404();

        $this->load->view('kasir/struk_servis', $data);
    }

    // Cetak antrean
    public function cetak($id)
    {
        $data['antrean'] = $this->Antrean_model->getFullDetail($id);
        if (!$data['antrean']) {
            show_404();
        }
        $this->load->view('kasir/cetak_antrean', $data);
    }

    // detail riwayat servis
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
        $this->load->view('kasir/detail_riwayat_servis', $data);
    }
}

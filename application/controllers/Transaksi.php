<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Transaksi_model $Transaksi_model
 * @property Transaksi_sparepart_model $Transaksi_sparepart_model
 * @property Antrean_model $Antrean_model
 */
class Transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Antrean_model');
        $this->load->model('Transaksi_model');
        $this->load->model('Transaksi_sparepart_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        $data['transaksi'] = $this->Transaksi_model->getSudahBayar();
        $this->load->view('owner/transaksi/transaksi_index', $data);
    }

    public function detail($id)
    {
        $data = $this->Transaksi_model->getDetail($id);
        if (!$data['transaksi']) {
            show_404('Transaksi tidak ditemukan');
        }
        $this->load->view('owner/transaksi/transaksi_detail', $data);
    }

    public function cetak_struk($id)
    {
        // ambil data transaksi utama (sudah include JOIN ke jenis_motor & kasir)
        $transaksi = $this->Transaksi_model->getTransaksiDetail($id);

        if (!$transaksi) {
            show_404('Transaksi tidak ditemukan');
        }

        // ambil data layanan
        $layanan = $this->Transaksi_model->getLayananByTransaksi($id);
        $total_layanan = 0;
        foreach ($layanan as $l) {
            $total_layanan += $l['biaya'];
        }

        // ambil data sparepart
        $sparepart = $this->Transaksi_model->getSparepartByTransaksi($id);
        $total_sparepart = 0;
        foreach ($sparepart as $sp) {
            $total_sparepart += ($sp['qty'] * $sp['harga']);
        }

        $data = [
            'transaksi' => $transaksi,
            'layanan' => $layanan,
            'sparepart' => $sparepart,
            'total_layanan' => $total_layanan,
            'total_sparepart' => $total_sparepart,
        ];

        $this->load->view('kasir/struk', $data);
    }

    public function hapus($id)
    {
        $this->db->trans_start();
        $this->db->where('transaksi_id', $id)->delete('transaksi_sparepart');
        $this->db->where('id', $id)->delete('transaksi');
        $this->db->trans_complete();

        $this->session->set_flashdata('success', 'Transaksi berhasil dihapus.');
        redirect('transaksi');
    }

    public function laporan()
    {
        $tanggal = $this->input->get('tanggal');
        $minggu_awal = $this->input->get('minggu_awal');
        $minggu_akhir = $this->input->get('minggu_akhir');

        $data['tanggal'] = $tanggal;
        $data['total_harian'] = $this->Transaksi_model->sumByDate($tanggal);
        $data['total_mingguan'] = $this->Transaksi_model->sumBetween($minggu_awal, $minggu_akhir);
        $data['total_semua'] = $this->Transaksi_model->sumAll();

        $this->load->view('owner/transaksi/transaksi_laporan', $data);
    }

    public function bayar($id)
    {
        // ambil data antrean sebagai array
        $antrean = $this->Antrean_model->getById($id);
        if (!$antrean) {
            show_404('Antrean tidak ditemukan');
        }

        // ambil layanan & sparepart untuk dropdown
        $layanan = $this->Antrean_model->getLayananByAntrean($id);
        $spareparts = $this->Transaksi_sparepart_model->getSparepartList();

        $data = [
            'antrean' => $antrean,
            'layanan' => $layanan,
            'spareparts' => $spareparts,
        ];

        $this->load->view('kasir/form_transaksi', $data);
    }

    public function simpan()
    {
        $antrian_id = $this->input->post('antrian_id');
        $uang_diterima = preg_replace('/\D/', '', $this->input->post('uang_diterima'));
        $total_biaya = $this->input->post('total_biaya');
        $user_id = $this->session->userdata('user_id');

        // validasi wajib
        if (!$antrian_id || !$uang_diterima || !$total_biaya) {
            $this->session->set_flashdata('error', 'Data pembayaran tidak lengkap.');
            redirect('transaksi/bayar/' . $antrian_id);
            return;
        }

        if (intval($uang_diterima) < intval($total_biaya)) {
            $this->session->set_flashdata('error', 'Uang diterima kurang dari total biaya.');
            redirect('transaksi/bayar/' . $antrian_id);
            return;
        }

        $this->db->trans_start();

        $kembalian = intval($uang_diterima) - intval($total_biaya);

        // simpan transaksi pakai model, dapat insert id
        $transaksi_id = $this->Transaksi_model->insertTransaksi([
            'antrian_id' => $antrian_id,
            'kasir_id' => $user_id,
            'total_biaya' => $total_biaya,
            'uang_diterima' => $uang_diterima,
            'kembalian' => $kembalian,
            'waktu_transaksi' => date('Y-m-d H:i:s'),
        ]);

        // simpan sparepart jika ada
        $sparepart_ids = $this->input->post('sparepart_id');
        $qtys = $this->input->post('qty');

        if (is_array($sparepart_ids)) {
            foreach ($sparepart_ids as $key => $sparepart_id) {
                $qty = isset($qtys[$key]) ? intval($qtys[$key]) : 0;
                if ($sparepart_id && $qty > 0) {
                    $this->db->insert('transaksi_sparepart', [
                        'transaksi_id' => $transaksi_id,
                        'sparepart_id' => $sparepart_id,
                        'qty' => $qty,
                    ]);
                }
            }
        }

        // update antrean
        $this->db->where('id', $antrian_id)->update('antrean', [
            'status' => 'Selesai',
            'sudah_bayar' => 1,
        ]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menyimpan transaksi.');
            redirect('transaksi/bayar/' . $antrian_id);
        } else {
            $this->session->set_flashdata('success', 'Transaksi berhasil disimpan.');
            redirect('transaksi/cetak_struk/' . $transaksi_id);
        }
    }

    public function belum_bayar()
    {
        // ambil antrean yang sudah selesai tapi belum bayar
        $data['antrean'] = $this->Antrean_model->getBelumBayar();
        $this->load->view('kasir/transaksi_belum_bayar', $data);
    }

    public function sudah_bayar()
    {
        $data['transaksi'] = $this->Transaksi_model->getSudahBayar();
        $this->load->view('kasir/transaksi_sudah_bayar', $data);
    }
}

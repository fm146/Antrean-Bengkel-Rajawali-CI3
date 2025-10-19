<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi_model extends CI_Model
{
    protected $table = 'transaksi';

    public function __construct()
    {
        parent::__construct();
    }

    public function getDetail($id)
    {
        // Ambil data transaksi + info antrean + kasir + jenis motor + teknisi
        $transaksi = $this->db->select('
    t.*, 
    a.nomor_antrian, 
    a.nama_pelanggan, 
    a.plat_nomor, 
    a.waktu_masuk AS tanggal_masuk, 
    a.estimasi_awal, 
    a.waktu_selesai AS tanggal_selesai, 
    jm.nama AS nama_jenis_motor, 
    u.nama AS nama_kasir,
    tk.nama_teknisi
')
            ->from("$this->table t")
            ->join('antrean a', 'a.id = t.antrian_id', 'left')
            ->join('user u', 'u.id = t.kasir_id', 'left')
            ->join('jenis_motor_dilayani jm', 'jm.id = a.jenis_motor', 'left')
            ->join('teknisi tk', 'tk.id = a.teknisi_id', 'left') // ini penting
            ->where('t.id', $id)
            ->get()
            ->row_array();

        if (!$transaksi) {
            return null;
        }

        // Ambil layanan
        $layanan = $this->db->select('ls.nama_layanan, ls.biaya')
            ->from('antrian_layanan al')
            ->join('layanan_servis ls', 'ls.id = al.layanan_id', 'left')
            ->where('al.antrian_id', $transaksi['antrian_id'])
            ->get()
            ->result_array();

        // Ambil sparepart
        $sparepart = $this->db->select('s.nama_sparepart, ts.qty, s.harga, (s.harga * ts.qty) AS subtotal')
            ->from('transaksi_sparepart ts')
            ->join('sparepart s', 's.id = ts.sparepart_id', 'left')
            ->where('ts.transaksi_id', $id)
            ->get()
            ->result_array();

        return [
            'transaksi' => $transaksi,
            'layanan' => $layanan,
            'sparepart' => $sparepart
        ];
    }

    public function getDetailStruk($id)
    {
        return $this->getDetail($id);
    }

    public function getSudahBayar()
    {
        $this->db->select('
        transaksi.id AS transaksi_id,
        antrean.nomor_antrian AS nomor_antrian,
        antrean.nama_pelanggan,
        antrean.plat_nomor,
        jenis_motor_dilayani.nama AS jenis_motor,
        antrean.waktu_masuk AS tanggal_masuk,
        antrean.waktu_selesai AS tanggal_selesai,
        transaksi.total_biaya AS total,
        transaksi.waktu_transaksi AS created_at,
        user.nama AS nama_kasir
    ');
        $this->db->from('transaksi');
        $this->db->join('antrean', 'transaksi.antrian_id = antrean.id', 'left');
        $this->db->join('jenis_motor_dilayani', 'antrean.jenis_motor = jenis_motor_dilayani.id', 'left');
        $this->db->join('user', 'user.id = transaksi.kasir_id', 'left');
        $this->db->order_by('transaksi.waktu_transaksi', 'DESC');
        return $this->db->get()->result_array();
    }


    public function getSparepartByAntrean($id_antrean)
    {
        return $this->db->select('s.nama_sparepart, s.harga, ts.qty, (s.harga * ts.qty) AS subtotal')
            ->from('transaksi_sparepart ts')
            ->join('transaksi t', 't.id = ts.transaksi_id', 'inner')
            ->join('sparepart s', 's.id = ts.sparepart_id', 'inner')
            ->where('t.antrian_id', $id_antrean)
            ->get()
            ->result();
    }

    public function sudahBayarAntrean($antrian_id)
    {
        return $this->db->where('antrian_id', $antrian_id)
            ->from($this->table)
            ->count_all_results() > 0;
    }

    public function sumByDate($date)
    {
        $result = $this->db->select_sum('total_biaya')
            ->where('DATE(waktu_transaksi)', $date)
            ->get($this->table)
            ->row();

        return isset($result->total_biaya) ? $result->total_biaya : 0;
    }

    public function sumBetween($start, $end)
    {
        $result = $this->db->select_sum('total_biaya')
            ->where('waktu_transaksi >=', $start)
            ->where('waktu_transaksi <=', $end)
            ->get($this->table)
            ->row();

        return isset($result->total_biaya) ? $result->total_biaya : 0;
    }

    public function sumAll()
    {
        $result = $this->db->select_sum('total_biaya')
            ->get($this->table)
            ->row();

        return isset($result->total_biaya) ? $result->total_biaya : 0;
    }

    public function insertTransaksi($data)
    {
        $this->db->insert('transaksi', $data);
        return $this->db->insert_id();
    }

    public function getTransaksiDetail($id)
    {
        return $this->db->select('
            transaksi.*, 
            antrean.nomor_antrian, antrean.nama_pelanggan, antrean.plat_nomor, 
            jenis_motor_dilayani.nama AS nama_jenis_motor, 
            user.nama AS nama_kasir
        ')
            ->from('transaksi')
            ->join('antrean', 'antrean.id = transaksi.antrian_id')
            ->join('jenis_motor_dilayani', 'jenis_motor_dilayani.id = antrean.jenis_motor', 'left')
            ->join('user', 'user.id = transaksi.kasir_id', 'left')
            ->where('transaksi.id', $id)
            ->get()
            ->row_array(); // array karena view pakai $transaksi['nama_jenis_motor']
    }

    public function getLayananByTransaksi($transaksi_id)
    {
        return $this->db->select('layanan_servis.nama_layanan, layanan_servis.biaya')
            ->from('layanan_servis')
            ->join('antrian_layanan', 'antrian_layanan.layanan_id = layanan_servis.id')
            ->join('transaksi', 'transaksi.antrian_id = antrian_layanan.antrian_id')
            ->where('transaksi.id', $transaksi_id)
            ->get()
            ->result_array();
    }

    public function getSparepartByTransaksi($transaksi_id)
    {
        return $this->db->select('sparepart.nama_sparepart, sparepart.harga, transaksi_sparepart.qty')
            ->from('transaksi_sparepart')
            ->join('sparepart', 'sparepart.id = transaksi_sparepart.sparepart_id')
            ->where('transaksi_sparepart.transaksi_id', $transaksi_id)
            ->get()
            ->result_array();
    }

    public function getAvailableSpareparts()
    {
        return $this->db->select('id, nama_sparepart, harga')
            ->from('sparepart')
            ->order_by('nama_sparepart', 'ASC')
            ->get()
            ->result_array();
    }

    public function getLaporanOwner()
    {
        return $this->db->select('
        t.id AS transaksi_id,
        t.waktu_transaksi,
        t.total_biaya,
        t.uang_diterima,
        t.kembalian,
        t.antrian_id,
        a.nomor_antrian,
        a.nama_pelanggan,
        a.plat_nomor,
        jm.nama AS nama_jenis_motor,
        u.nama AS nama_kasir
    ')
            ->from('transaksi t')
            ->join('antrean a', 'a.id = t.antrian_id', 'left')
            ->join('jenis_motor_dilayani jm', 'jm.id = a.jenis_motor', 'left')
            ->join('user u', 'u.id = t.kasir_id', 'left')
            ->order_by('t.waktu_transaksi', 'DESC')
            ->get()
            ->result_array();
    }

    public function getLaporanTransaksi()
    {
        return $this->db->select('
            t.id AS transaksi_id,
            t.waktu_transaksi,
            t.total_biaya,
            t.uang_diterima,
            t.kembalian,
            a.nomor_antrian,
            a.nama_pelanggan,
            a.plat_nomor,
            jm.nama AS nama_jenis_motor,
            u.nama AS nama_kasir
        ')
            ->from('transaksi t')
            ->join('antrean a', 'a.id = t.antrian_id', 'left')
            ->join('jenis_motor_dilayani jm', 'jm.id = a.jenis_motor', 'left')
            ->join('user u', 'u.id = t.kasir_id', 'left')
            ->order_by('t.waktu_transaksi', 'DESC')
            ->get()
            ->result_array();
    }

    public function getLaporanByDateRange($start, $end)
    {
        return $this->db->select('
        t.id AS transaksi_id,
        t.waktu_transaksi,
        t.total_biaya,
        t.uang_diterima,
        t.kembalian,
        a.nomor_antrian,
        a.nama_pelanggan,
        a.plat_nomor,
        jm.nama AS nama_jenis_motor,
        u.nama AS nama_kasir
    ')
            ->from('transaksi t')
            ->join('antrean a', 'a.id = t.antrian_id', 'left')
            ->join('jenis_motor_dilayani jm', 'jm.id = a.jenis_motor', 'left')
            ->join('user u', 'u.id = t.kasir_id', 'left')
            ->where('t.waktu_transaksi >=', $start . ' 00:00:00')
            ->where('t.waktu_transaksi <=', $end . ' 23:59:59')
            ->order_by('t.waktu_transaksi', 'DESC')
            ->get()
            ->result_array();
    }

    public function getLaporanPerTeknisi($dari = null, $sampai = null)
    {
        $this->db->select('t.nama_teknisi, COUNT(a.id) as total_servis, COALESCE(SUM(tr.total_biaya),0) as total_omzet');
        $this->db->from('teknisi t');
        $this->db->join('antrean a', 'a.teknisi_id = t.id AND a.status = "Selesai"', 'left');
        $this->db->join('transaksi tr', 'tr.antrian_id = a.id', 'left');
        if ($dari && $sampai) {
            $this->db->where('DATE(tr.waktu_transaksi) >=', $dari);
            $this->db->where('DATE(tr.waktu_transaksi) <=', $sampai);
        }
        $this->db->group_by('t.id');
        return $this->db->get()->result_array();
    }

    public function getOmzetPerTeknisi()
    {
        return $this->db->query("
            SELECT t.nama_teknisi,
                   COUNT(tr.id) AS total_servis,
                   IFNULL(SUM(tr.total_biaya), 0) AS total_omzet
            FROM teknisi t
            LEFT JOIN antrean a ON a.teknisi_id = t.id
            LEFT JOIN transaksi tr ON tr.antrian_id = a.id
            GROUP BY t.nama_teknisi
        ")->result_array();
    }
}

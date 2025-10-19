<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Antrean_model extends CI_Model
{
    protected $table = 'antrean';

    public function countByDate($date)
    {
        return $this->db->where('DATE(waktu_masuk)', $date)
            ->from($this->table)
            ->count_all_results();
    }

    public function countWhere($field, $value)
    {
        return $this->db->where($field, $value)
            ->from($this->table)
            ->count_all_results();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    public function find($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function getById($id)
    {
        return $this->db
            ->select('
                antrean.*, 
                jenis_motor_dilayani.nama AS nama_jenis_motor,
                teknisi.nama_teknisi AS nama_teknisi
            ')
            ->from('antrean')
            ->join('jenis_motor_dilayani', 'jenis_motor_dilayani.id = antrean.jenis_motor', 'left')
            ->join('teknisi', 'teknisi.id = antrean.teknisi_id', 'left')
            ->where('antrean.id', $id)
            ->get()
            ->row_array();
    }

    public function getWithJoin($status = null)
    {
        $this->db->select('antrean.*, teknisi.nama_teknisi, jenis_motor_dilayani.nama AS nama_jenis_motor');
        $this->db->from($this->table);
        $this->db->join('teknisi', 'teknisi.id = antrean.teknisi_id', 'left');
        $this->db->join('jenis_motor_dilayani', 'jenis_motor_dilayani.id = antrean.jenis_motor', 'left');

        if ($status) {
            $this->db->where('antrean.status', $status);
        } else {
            $this->db->where_in('antrean.status', ['Menunggu', 'Diproses']);
        }

        return $this->db->get()->result();
    }

    public function getDetail($id)
    {
        return $this->db->select('antrean.*, teknisi.nama_teknisi, jenis_motor_dilayani.nama AS nama_jenis_motor')
            ->from($this->table)
            ->join('teknisi', 'teknisi.id = antrean.teknisi_id', 'left')
            ->join('jenis_motor_dilayani', 'jenis_motor_dilayani.id = antrean.jenis_motor', 'left')
            ->where('antrean.id', $id)
            ->get()
            ->row();
    }

    public function getFullDetail($id)
    {
        return $this->getDetail($id);
    }

    public function countAktifByTeknisi($teknisi_id)
    {
        return $this->db->where('teknisi_id', $teknisi_id)
            ->where_in('status', ['Menunggu', 'Diproses'])
            ->from($this->table)
            ->count_all_results();
    }

    public function getRiwayat()
    {
        return $this->db->select('antrean.*, teknisi.nama_teknisi, jenis_motor_dilayani.nama AS nama_jenis_motor')
            ->from($this->table)
            ->join('teknisi', 'teknisi.id = antrean.teknisi_id', 'left')
            ->join('jenis_motor_dilayani', 'jenis_motor_dilayani.id = antrean.jenis_motor', 'left')
            ->where('antrean.status', 'Selesai')
            ->order_by('waktu_selesai', 'desc')
            ->get()
            ->result();
    }

    public function countByStatus($status)
    {
        return $this->db->where('status', $status)
            ->from($this->table)
            ->count_all_results();
    }

    public function getJenisMotor()
    {
        return $this->db->get('jenis_motor_dilayani')->result_array();
    }

    public function getTeknisi()
    {
        return $this->db->get('teknisi')->result_array();
    }

    public function insertLayananAntrean($data)
    {
        return $this->db->insert('antrian_layanan', $data);
    }

    public function getLayananByKategori($kategoriId)
    {
        return $this->db->get_where('layanan_servis', ['kategori_id' => $kategoriId])->result_array();
    }

    public function getNomorAntrean()
    {
        $today = date('Y-m-d');
        $count = $this->db->where('DATE(waktu_masuk)', $today)
            ->from($this->table)
            ->count_all_results();

        return sprintf("A%03d", $count + 1);
    }

    public function cekSemuaTeknisiSibuk()
    {
        return $this->db->where('status', 'Siap')
            ->count_all_results('teknisi') === 0;
    }

    public function getLayananByAntrean($antrian_id)
    {
        return $this->db->select('l.nama_layanan, l.biaya')
            ->from('antrian_layanan al')
            ->join('layanan_servis l', 'l.id = al.layanan_id')
            ->where('al.antrian_id', $antrian_id)
            ->get()
            ->result();
    }

    public function getLayananById($id)
    {
        return $this->db->get_where('layanan_servis', ['id' => $id])->row();
    }

    public function getSparepartByAntrean($id_antrean)
    {
        return $this->db
            ->select('s.nama_sparepart, s.harga, ts.qty, (s.harga * ts.qty) as subtotal')
            ->from('transaksi_sparepart ts')
            ->join('transaksi t', 't.id = ts.transaksi_id', 'inner')
            ->join('sparepart s', 's.id = ts.sparepart_id', 'inner')
            ->where('t.antrian_id', $id_antrean)
            ->get()
            ->result();
    }

    public function getBelumBayar()
    {
        return $this->db->select('antrean.*, jenis_motor_dilayani.nama AS nama_jenis_motor')
            ->from('antrean')
            ->join('jenis_motor_dilayani', 'jenis_motor_dilayani.id = antrean.jenis_motor', 'left')
            ->where('antrean.status', 'Selesai')
            ->where('antrean.sudah_bayar', 0)
            ->get()
            ->result_array();
    }

    public function getNextNomorAntrean()
    {
        $today = date('Y-m-d');
        $this->db->select_max('nomor_antrian');
        $this->db->where('DATE(waktu_masuk)', $today);
        $query = $this->db->get('antrean')->row();

        $lastNumber = 0;
        if ($query && $query->nomor_antrian) {
            $angka = (int) substr($query->nomor_antrian, 1);
            $lastNumber = $angka;
        }

        return sprintf("A%03d", $lastNumber + 1);
    }

    public function getTeknisiTersedia()
    {
        return $this->db->get('teknisi')->result_array();
    }

    public function semuaTeknisiSibuk()
    {
        $this->db->where('status !=', 'Siap');
        $total = $this->db->count_all_results('teknisi');
        $totalTeknisi = $this->db->count_all('teknisi');
        return $totalTeknisi > 0 && $total == $totalTeknisi;
    }

    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }

    public function getAllForOwner()
    {
        return $this->db
            ->select("
            a.id,
            a.nomor_antrian,
            a.nama_pelanggan,
            a.plat_nomor,
            jm.nama AS nama_jenis_motor,
            GROUP_CONCAT(DISTINCT l.nama_layanan SEPARATOR '<br>') AS layanan,
            MAX(tk.nama_teknisi) AS nama_teknisi,
            MAX(t.total_biaya) AS total_biaya,
            MAX(u.nama) AS nama_kasir,
            a.status,
            a.waktu_masuk,
            a.estimasi_awal,
            a.waktu_selesai
        ")
            ->from('antrean a')
            ->join('jenis_motor_dilayani jm', 'jm.id = a.jenis_motor', 'left')
            ->join('antrian_layanan al', 'al.antrian_id = a.id', 'left')
            ->join('layanan_servis l', 'l.id = al.layanan_id', 'left')
            ->join('teknisi tk', 'tk.id = a.teknisi_id', 'left')
            ->join('transaksi t', 't.antrian_id = a.id', 'left')
            ->join('user u', 'u.id = t.kasir_id', 'left')
            ->group_by('a.id')
            ->order_by('a.waktu_masuk', 'DESC')
            ->get()
            ->result_array();
    }
}

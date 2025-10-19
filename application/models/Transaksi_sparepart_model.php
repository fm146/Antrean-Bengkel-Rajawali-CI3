<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi_sparepart_model extends CI_Model
{
    protected $table = 'transaksi_sparepart';

    /**
     * Insert data sparepart transaksi
     *
     * @param array $data
     * @return bool
     */
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update data sparepart transaksi berdasarkan ID
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateById($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    /**
     * Hapus data sparepart transaksi berdasarkan ID
     *
     * @param int $id
     * @return bool
     */
    public function deleteById($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }

    /**
     * Ambil daftar sparepart berdasarkan transaksi_id
     *
     * @param int $transaksi_id
     * @return array
     */
    public function getByTransaksiId($transaksi_id)
    {
        return $this->db->where('transaksi_id', $transaksi_id)
            ->get($this->table)
            ->result_array();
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
            ->result_array();
    }

    public function getSparepartList()
    {
        return $this->db->select('id, nama_sparepart, harga')->from('sparepart')->get()->result_array();
    }

    /**
     * Ambil laporan penggunaan sparepart dalam rentang tanggal
     * @param string|null $dari (format: YYYY-MM-DD)
     * @param string|null $sampai (format: YYYY-MM-DD)
     * @return array
     */
    public function getLaporanPenggunaanSparepart($dari = null, $sampai = null)
    {
        $this->db->select('s.nama_sparepart, SUM(ts.qty) as total_qty, s.harga, SUM(ts.qty * s.harga) as subtotal');
        $this->db->from('transaksi_sparepart ts');
        $this->db->join('sparepart s', 's.id = ts.sparepart_id', 'inner');
        if ($dari && $sampai) {
            $this->db->join('transaksi t', 't.id = ts.transaksi_id', 'inner');
            $this->db->where('DATE(t.waktu_transaksi) >=', $dari);
            $this->db->where('DATE(t.waktu_transaksi) <=', $sampai);
        }
        $this->db->group_by('s.id');
        return $this->db->get()->result_array();
    }
}

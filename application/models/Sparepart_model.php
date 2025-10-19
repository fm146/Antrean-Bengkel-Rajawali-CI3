<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sparepart_model extends CI_Model
{
    protected $table = 'sparepart';

    public function getWithKategori()
    {
        return $this->db->select('sparepart.*, kategori_sparepart.nama_kategori AS nama_kategori')
            ->from($this->table)
            ->join('kategori_sparepart', 'kategori_sparepart.id = sparepart.kategori_id', 'left')
            ->get()->result();
    }

    public function getByKategori($kategori_id)
    {
        return $this->db->get_where($this->table, ['kategori_id' => $kategori_id])->result();
    }

    public function find($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updateData($id, $data)
    {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    public function deleteData($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Antrean_sparepart_model extends CI_Model
{
    protected $table = 'antrean_sparepart';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Ambil semua data
     */
    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }

    /**
     * Ambil data berdasarkan ID
     */
    public function getById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    /**
     * Insert data
     */
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update data
     */
    public function update($id, $data)
    {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    /**
     * Hapus data
     */
    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    /**
     * Ambil data berdasarkan antrian_id (karena sering pakai join)
     */
    public function getByAntrianId($antrian_id)
    {
        return $this->db->get_where($this->table, ['antrian_id' => $antrian_id])->result();
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori_layanan_model extends CI_Model
{
    protected $table = 'kategori_layanan';

    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Teknisi_model extends CI_Model
{
    protected $table = 'teknisi';

    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }

    public function find($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updateData($id, $data)
    {
        return $this->db->update($this->table, $data, array('id' => $id));
    }

    public function deleteData($id)
    {
        return $this->db->delete($this->table, array('id' => $id));
    }

    public function updateStatus($id, $status)
    {
        return $this->db->update($this->table, array('status' => $status), array('id' => $id));
    }
}

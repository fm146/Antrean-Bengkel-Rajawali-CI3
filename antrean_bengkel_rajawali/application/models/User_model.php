<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    protected $table = 'user';

    public function getByUsername($username)
    {
        return $this->db->where('username', $username)
            ->get($this->table)
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updateById($id, $data)
    {
        return $this->db->where('id', $id)
            ->update($this->table, $data);
    }

    public function deleteById($id)
    {
        return $this->db->where('id', $id)
            ->delete($this->table);
    }
}

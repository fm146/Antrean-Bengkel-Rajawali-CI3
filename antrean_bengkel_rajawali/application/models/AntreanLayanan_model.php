<?php
defined('BASEPATH') or exit('No direct script access allowed');

class JenisMotor_model extends CI_Model
{
    protected $table = 'jenis_motor_dilayani';

    public function getDilayani()
    {
        return $this->db->where('status', 1)->get($this->table)->result();
    }
}

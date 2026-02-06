<?php

class Dashboard_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function countGuru()
    {
        $this->db->query("SELECT COUNT(*) as total FROM users WHERE role = 'guru' AND status = 'aktif'");
        return $this->db->single()['total'];
    }

    public function countSiswa()
    {
        $this->db->query("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
        return $this->db->single()['total'];
    }

    public function countKelas()
    {
        $this->db->query("SELECT COUNT(*) as total FROM kelas WHERE status = 'aktif'");
        return $this->db->single()['total'];
    }

    public function countMapel()
    {
        $this->db->query("SELECT COUNT(*) as total FROM mata_pelajaran WHERE status = 'aktif'");
        return $this->db->single()['total'];
    }
}

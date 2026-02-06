<?php

class Kelas_model
{
    private $table = 'kelas';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllKelas()
    {
        // Join with users table to get Wali Kelas name
        $this->db->query("SELECT kelas.*, users.nama_lengkap as nama_wali_kelas 
                          FROM " . $this->table . " 
                          LEFT JOIN users ON kelas.wali_kelas_id = users.id 
                          WHERE kelas.status = 'aktif'
                          ORDER BY kelas.nama_kelas ASC");
        return $this->db->resultSet();
    }

    public function getKelasById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataKelas($data)
    {
        $query = "INSERT INTO kelas
                    (nama_kelas, wali_kelas_id, status)
                    VALUES
                    (:nama_kelas, :wali_kelas_id, :status)";

        $this->db->query($query);
        $this->db->bind('nama_kelas', $data['nama_kelas']);
        $this->db->bind('wali_kelas_id', $data['wali_kelas_id']);
        $this->db->bind('status', 'aktif');

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataKelas($id)
    {
        // Soft delete usually better, but for now hard delete or update status
        // Let's stick to hard delete as per previous patterns or update status?
        // Other models used DELETE. I will stick to DELETE for consistency unless user asked for soft delete.
        // But in getAllKelas I added WHERE status = 'aktif'.
        // So I should probably use SOFT DELETE (update status) or remove that WHERE clause?
        // Siswa/Guru models used DELETE. 
        // Let's use DELETE to be consistent with others. 
        // AND remove "WHERE status = 'aktif'" from getAll if I want to show all?
        // Or keep it consistent. 
        // Actually, the previous models didn't filter by status in getAll (Siswa did filter by nothing? No, Siswa filtering was not there).
        // Wait, Siswa model: `SELECT siswa.*, kelas.nama_kelas FROM siswa ... ORDER BY ...` (No status filter).
        // Guru model: `WHERE role = 'guru'`.
        // I will use DELETE query here for consistency.

        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataKelas($data)
    {
        $query = "UPDATE kelas SET
                    nama_kelas = :nama_kelas,
                    wali_kelas_id = :wali_kelas_id
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('nama_kelas', $data['nama_kelas']);
        $this->db->bind('wali_kelas_id', $data['wali_kelas_id']);
        $this->db->bind('id', $data['id']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getAllWaliKelas()
    {
        $this->db->query("SELECT * FROM users WHERE role = 'guru' AND status = 'aktif' ORDER BY nama_lengkap ASC");
        return $this->db->resultSet();
    }
}

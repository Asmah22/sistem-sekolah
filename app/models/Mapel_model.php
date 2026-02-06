<?php

class Mapel_model
{
    private $table = 'mata_pelajaran';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllMapel()
    {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getMapelById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataMapel($data)
    {
        $query = "INSERT INTO mata_pelajaran
                    (kode_mapel, nama_mapel, tingkat, kategori, status)
                    VALUES
                    (:kode_mapel, :nama_mapel, :tingkat, :kategori, :status)";

        $this->db->query($query);
        $this->db->bind('kode_mapel', $data['kode_mapel']);
        $this->db->bind('nama_mapel', $data['nama_mapel']);
        $this->db->bind('tingkat', $data['tingkat']);
        $this->db->bind('kategori', $data['kategori']);
        $this->db->bind('status', 'aktif');

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataMapel($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataMapel($data)
    {
        $query = "UPDATE mata_pelajaran SET
                    kode_mapel = :kode_mapel,
                    nama_mapel = :nama_mapel,
                    tingkat = :tingkat,
                    kategori = :kategori
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('kode_mapel', $data['kode_mapel']);
        $this->db->bind('nama_mapel', $data['nama_mapel']);
        $this->db->bind('tingkat', $data['tingkat']);
        $this->db->bind('kategori', $data['kategori']);
        $this->db->bind('id', $data['id']);

        $this->db->execute();
        return $this->db->rowCount();
    }
}

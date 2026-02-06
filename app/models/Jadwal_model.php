<?php

class Jadwal_model
{
    private $table = 'jadwal_kelas';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllJadwal()
    {
        $this->db->query("SELECT jadwal_kelas.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, jam_pelajaran.jam_mulai, jam_pelajaran.jam_selesai
                          FROM " . $this->table . " 
                          LEFT JOIN kelas ON jadwal_kelas.kelas_id = kelas.id
                          LEFT JOIN mata_pelajaran ON jadwal_kelas.mapel_id = mata_pelajaran.id
                          LEFT JOIN jam_pelajaran ON jadwal_kelas.sesi = jam_pelajaran.sesi
                          ORDER BY FIELD(jadwal_kelas.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jadwal_kelas.sesi ASC");
        return $this->db->resultSet();
    }

    public function getJadwalById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataJadwal($data)
    {
        $query = "INSERT INTO jadwal_kelas
                    (kelas_id, mapel_id, hari, sesi)
                    VALUES
                    (:kelas_id, :mapel_id, :hari, :sesi)";

        $this->db->query($query);
        $this->db->bind('kelas_id', $data['kelas_id']);
        $this->db->bind('mapel_id', $data['mapel_id']);
        $this->db->bind('hari', $data['hari']);
        $this->db->bind('sesi', $data['sesi']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataJadwal($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataJadwal($data)
    {
        $query = "UPDATE jadwal_kelas SET
                    kelas_id = :kelas_id,
                    mapel_id = :mapel_id,
                    hari = :hari,
                    sesi = :sesi
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('kelas_id', $data['kelas_id']);
        $this->db->bind('mapel_id', $data['mapel_id']);
        $this->db->bind('hari', $data['hari']);
        $this->db->bind('sesi', $data['sesi']);
        $this->db->bind('id', $data['id']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getAllSesi()
    {
        $this->db->query("SELECT * FROM jam_pelajaran ORDER BY sesi ASC");
        return $this->db->resultSet();
    }
}

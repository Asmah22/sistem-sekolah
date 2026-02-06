<?php

class Prestasi_model
{
    private $table = 'poin_prestasi';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllPrestasi()
    {
        $this->db->query("SELECT poin_prestasi.*, siswa.nama_lengkap, siswa.nis 
                          FROM " . $this->table . " 
                          LEFT JOIN siswa ON poin_prestasi.siswa_id = siswa.id 
                          ORDER BY poin_prestasi.tanggal DESC");
        return $this->db->resultSet();
    }

    public function getPrestasiById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataPrestasi($data)
    {
        $query = "INSERT INTO poin_prestasi
                    (siswa_id, jenis_prestasi, nama_prestasi, tingkat, poin, tanggal)
                    VALUES
                    (:siswa_id, :jenis_prestasi, :nama_prestasi, :tingkat, :poin, :tanggal)";

        $this->db->query($query);
        $this->db->bind('siswa_id', $data['siswa_id']);
        $this->db->bind('jenis_prestasi', $data['jenis_prestasi']);
        $this->db->bind('nama_prestasi', $data['nama_prestasi']);
        $this->db->bind('tingkat', $data['tingkat']);
        $this->db->bind('poin', $data['poin']);
        $this->db->bind('tanggal', $data['tanggal']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataPrestasi($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataPrestasi($data)
    {
        $query = "UPDATE poin_prestasi SET
                    siswa_id = :siswa_id,
                    jenis_prestasi = :jenis_prestasi,
                    nama_prestasi = :nama_prestasi,
                    tingkat = :tingkat,
                    poin = :poin,
                    tanggal = :tanggal
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('siswa_id', $data['siswa_id']);
        $this->db->bind('jenis_prestasi', $data['jenis_prestasi']);
        $this->db->bind('nama_prestasi', $data['nama_prestasi']);
        $this->db->bind('tingkat', $data['tingkat']);
        $this->db->bind('poin', $data['poin']);
        $this->db->bind('tanggal', $data['tanggal']);
        $this->db->bind('id', $data['id']);

        $this->db->execute();
        return $this->db->rowCount();
    }
}

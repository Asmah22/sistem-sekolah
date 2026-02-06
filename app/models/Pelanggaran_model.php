<?php

class Pelanggaran_model
{
    private $table = 'poin_pelanggaran';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllPelanggaran()
    {
        $this->db->query("SELECT poin_pelanggaran.*, siswa.nama_lengkap, siswa.nis 
                          FROM " . $this->table . " 
                          LEFT JOIN siswa ON poin_pelanggaran.siswa_id = siswa.id 
                          ORDER BY poin_pelanggaran.tanggal DESC");
        return $this->db->resultSet();
    }

    public function getPelanggaranById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataPelanggaran($data)
    {
        $query = "INSERT INTO poin_pelanggaran
                    (siswa_id, jenis_pelanggaran, deskripsi, poin, tanggal)
                    VALUES
                    (:siswa_id, :jenis_pelanggaran, :deskripsi, :poin, :tanggal)";

        $this->db->query($query);
        $this->db->bind('siswa_id', $data['siswa_id']);
        $this->db->bind('jenis_pelanggaran', $data['jenis_pelanggaran']);
        $this->db->bind('deskripsi', $data['deskripsi']);
        $this->db->bind('poin', $data['poin']);
        $this->db->bind('tanggal', $data['tanggal']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataPelanggaran($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataPelanggaran($data)
    {
        $query = "UPDATE poin_pelanggaran SET
                    siswa_id = :siswa_id,
                    jenis_pelanggaran = :jenis_pelanggaran,
                    deskripsi = :deskripsi,
                    poin = :poin,
                    tanggal = :tanggal
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('siswa_id', $data['siswa_id']);
        $this->db->bind('jenis_pelanggaran', $data['jenis_pelanggaran']);
        $this->db->bind('deskripsi', $data['deskripsi']);
        $this->db->bind('poin', $data['poin']);
        $this->db->bind('tanggal', $data['tanggal']);
        $this->db->bind('id', $data['id']);

        $this->db->execute();
        return $this->db->rowCount();
    }
}

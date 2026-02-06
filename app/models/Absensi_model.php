<?php

class Absensi_model
{
    private $table = 'absensi';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllAbsensi()
    {
        $this->db->query("SELECT absensi.*, siswa.nama_lengkap, siswa.nis 
                          FROM " . $this->table . " 
                          LEFT JOIN siswa ON absensi.siswa_id = siswa.id 
                          ORDER BY absensi.tanggal DESC");
        return $this->db->resultSet();
    }

    public function getAbsensiById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataAbsensi($data)
    {
        $query = "INSERT INTO absensi
                    (siswa_id, tanggal, status, keterangan)
                    VALUES
                    (:siswa_id, :tanggal, :status, :keterangan)";

        $this->db->query($query);
        $this->db->bind('siswa_id', $data['siswa_id']);
        $this->db->bind('tanggal', $data['tanggal']);
        $this->db->bind('status', $data['status']);
        $this->db->bind('keterangan', $data['keterangan']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataAbsensi($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataAbsensi($data)
    {
        $query = "UPDATE absensi SET
                    siswa_id = :siswa_id,
                    tanggal = :tanggal,
                    status = :status,
                    keterangan = :keterangan
                  WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('siswa_id', $data['siswa_id']);
        $this->db->bind('tanggal', $data['tanggal']);
        $this->db->bind('status', $data['status']);
        $this->db->bind('keterangan', $data['keterangan']);
        $this->db->bind('id', $data['id']);

        $this->db->execute();
        return $this->db->rowCount();
    }
}

<?php

class Siswa_model
{
    private $table = 'siswa';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllActiveKelas()
    {
        $this->db->query("SELECT * FROM kelas WHERE status = 'aktif'");
        return $this->db->resultSet();
    }

    public function getAllSiswa()
    {
        $this->db->query('SELECT siswa.*, kelas.nama_kelas FROM ' . $this->table . ' LEFT JOIN kelas ON siswa.kelas_id = kelas.id ORDER BY siswa.id DESC');
        return $this->db->resultSet();
    }

    public function getSiswaById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataSiswa($data)
    {
        // Default photo
        $foto = 'default.jpg';

        // Check if photo is uploaded
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== 4) {
            $uploadedFoto = $this->uploadFoto();
            if ($uploadedFoto) {
                $foto = $uploadedFoto;
            } else {
                return 0; // Upload failed
            }
        }

        $query = "INSERT INTO siswa
                    (nis, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_telepon, email, kelas_id, foto, status)
                    VALUES
                    (:nis, :nama_lengkap, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :no_telepon, :email, :kelas_id, :foto, :status)";

        $this->db->query($query);
        $this->db->bind('nis', $data['nis']);
        $this->db->bind('nama_lengkap', $data['nama_lengkap']);
        $this->db->bind('tempat_lahir', $data['tempat_lahir']);
        $this->db->bind('tanggal_lahir', $data['tanggal_lahir']);
        $this->db->bind('jenis_kelamin', $data['jenis_kelamin']);
        $this->db->bind('alamat', $data['alamat']);
        $this->db->bind('no_telepon', $data['no_telp']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('kelas_id', $data['kelas_id']);
        $this->db->bind('foto', $foto);
        $this->db->bind('status', 'aktif');

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataSiswa($id)
    {
        // Get existing photo to delete
        $siswa = $this->getSiswaById($id);
        if ($siswa['foto'] != 'default.jpg') {
            if (file_exists('img/siswa/' . $siswa['foto'])) {
                unlink('img/siswa/' . $siswa['foto']);
            }
        }

        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataSiswa($data)
    {
        $query = "UPDATE siswa SET
                    nis = :nis,
                    nama_lengkap = :nama_lengkap,
                    tempat_lahir = :tempat_lahir,
                    tanggal_lahir = :tanggal_lahir,
                    jenis_kelamin = :jenis_kelamin,
                    alamat = :alamat,
                    no_telepon = :no_telepon,
                    email = :email,
                    kelas_id = :kelas_id";

        // Handle Photo Update
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== 4) {
            $uploadedFoto = $this->uploadFoto();
            if ($uploadedFoto) {
                $query .= ", foto = :foto";

                // Delete old photo
                $siswa = $this->getSiswaById($data['id']);
                if ($siswa['foto'] != 'default.jpg') {
                    if (file_exists('img/siswa/' . $siswa['foto'])) {
                        unlink('img/siswa/' . $siswa['foto']);
                    }
                }
            }
        }

        $query .= " WHERE id = :id";

        $this->db->query($query);
        $this->db->bind('nis', $data['nis']);
        $this->db->bind('nama_lengkap', $data['nama_lengkap']);
        $this->db->bind('tempat_lahir', $data['tempat_lahir']);
        $this->db->bind('tanggal_lahir', $data['tanggal_lahir']);
        $this->db->bind('jenis_kelamin', $data['jenis_kelamin']);
        $this->db->bind('alamat', $data['alamat']);
        $this->db->bind('no_telepon', $data['no_telp']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('kelas_id', $data['kelas_id']);
        $this->db->bind('id', $data['id']);

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== 4 && $uploadedFoto) {
            $this->db->bind('foto', $uploadedFoto);
        }

        $this->db->execute();
        return $this->db->rowCount();
    }

    private function uploadFoto()
    {
        $namaFile = $_FILES['foto']['name'];
        $ukuranFile = $_FILES['foto']['size'];
        $error = $_FILES['foto']['error'];
        $tmpName = $_FILES['foto']['tmp_name'];

        // Check if image
        $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
        $ekstensiGambar = explode('.', $namaFile);
        $ekstensiGambar = strtolower(end($ekstensiGambar));

        if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
            // Flasher can be handled in controller, but here returning false works too
            return false;
        }

        // Check size (max 2MB)
        if ($ukuranFile > 2000000) {
            return false;
        }

        // Generate new filename
        $namaFileBaru = uniqid();
        $namaFileBaru .= '.';
        $namaFileBaru .= $ekstensiGambar;

        move_uploaded_file($tmpName, 'img/siswa/' . $namaFileBaru);

        return $namaFileBaru;
    }

    public function getAllSiswaSimple()
    {
        $this->db->query("SELECT id, nis, nama_lengkap FROM " . $this->table . " WHERE status = 'aktif' ORDER BY nama_lengkap ASC");
        return $this->db->resultSet();
    }
}

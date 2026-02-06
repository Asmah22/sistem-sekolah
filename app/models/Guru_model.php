<?php

class Guru_model
{
    private $table = 'users'; // Guru data is in users table
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllGuru()
    {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE role = 'guru' ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getGuruById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataGuru($data)
    {
        $query = "INSERT INTO users
                    (username, password, nama_lengkap, jenis_kelamin, role, status)
                    VALUES
                    (:username, :password, :nama_lengkap, :jenis_kelamin, 'guru', :status)";

        $this->db->query($query);
        $this->db->bind('username', $data['username']);
        // Default password if not provided or set specific one
        $password = !empty($data['password']) ? $data['password'] : 'guru123';
        $this->db->bind('password', password_hash($password, PASSWORD_DEFAULT));
        $this->db->bind('nama_lengkap', $data['nama_lengkap']);
        $this->db->bind('jenis_kelamin', $data['jenis_kelamin']);
        $this->db->bind('status', 'aktif'); // Default status

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataGuru($id)
    {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataGuru($data)
    {
        // Check if password is being updated
        if (!empty($data['password'])) {
            $query = "UPDATE users SET
                    username = :username,
                    password = :password,
                    nama_lengkap = :nama_lengkap,
                    jenis_kelamin = :jenis_kelamin
                  WHERE id = :id";
        } else {
            $query = "UPDATE users SET
                    username = :username,
                    nama_lengkap = :nama_lengkap,
                    jenis_kelamin = :jenis_kelamin
                  WHERE id = :id";
        }

        $this->db->query($query);
        $this->db->bind('username', $data['username']);
        $this->db->bind('nama_lengkap', $data['nama_lengkap']);
        $this->db->bind('jenis_kelamin', $data['jenis_kelamin']);
        $this->db->bind('id', $data['id']);

        if (!empty($data['password'])) {
            $this->db->bind('password', password_hash($data['password'], PASSWORD_DEFAULT));
        }

        $this->db->execute();
        return $this->db->rowCount();
    }
}

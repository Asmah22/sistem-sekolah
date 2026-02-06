<?php

class Laporan_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllKelas()
    {
        $this->db->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
        return $this->db->resultSet();
    }

    public function getAllSiswaSimple()
    {
        $this->db->query("SELECT id, nis, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");
        return $this->db->resultSet();
    }

    public function getSiswaLaporan($kelas_id = null)
    {
        if ($kelas_id) {
            $query = "SELECT siswa.*, kelas.nama_kelas 
                      FROM siswa 
                      LEFT JOIN kelas ON siswa.kelas_id = kelas.id 
                      WHERE siswa.kelas_id = :kelas_id 
                      ORDER BY siswa.nama_lengkap ASC";
            $this->db->query($query);
            $this->db->bind('kelas_id', $kelas_id);
        } else {
            $query = "SELECT siswa.*, kelas.nama_kelas 
                      FROM siswa 
                      LEFT JOIN kelas ON siswa.kelas_id = kelas.id 
                      ORDER BY kelas.nama_kelas ASC, siswa.nama_lengkap ASC";
            $this->db->query($query);
        }

        return $this->db->resultSet();
    }

    public function getAbsensiLaporan($kelas_id = null, $tgl_awal = null, $tgl_akhir = null)
    {
        $query = "SELECT absensi.*, siswa.nis, siswa.nama_lengkap, kelas.nama_kelas 
                  FROM absensi 
                  JOIN siswa ON absensi.siswa_id = siswa.id 
                  JOIN kelas ON siswa.kelas_id = kelas.id";

        $conditions = [];

        if ($kelas_id) {
            $conditions[] = "siswa.kelas_id = :kelas_id";
        }
        if ($tgl_awal) {
            $conditions[] = "absensi.tanggal >= :tgl_awal";
        }
        if ($tgl_akhir) {
            $conditions[] = "absensi.tanggal <= :tgl_akhir";
        }

        if (count($conditions) > 0) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY absensi.tanggal DESC, siswa.nama_lengkap ASC";

        $this->db->query($query);

        if ($kelas_id) {
            $this->db->bind("kelas_id", $kelas_id);
        }
        if ($tgl_awal) {
            $this->db->bind("tgl_awal", $tgl_awal);
        }
        if ($tgl_akhir) {
            $this->db->bind("tgl_akhir", $tgl_akhir);
        }

        return $this->db->resultSet();
    }

    public function getPelanggaranLaporan($siswa_id = null, $tgl_awal = null, $tgl_akhir = null)
    {
        $query = "SELECT poin_pelanggaran.*, siswa.nis, siswa.nama_lengkap, kelas.nama_kelas 
                  FROM poin_pelanggaran 
                  JOIN siswa ON poin_pelanggaran.siswa_id = siswa.id 
                  JOIN kelas ON siswa.kelas_id = kelas.id";

        $conditions = [];

        if ($siswa_id) {
            $conditions[] = "poin_pelanggaran.siswa_id = :siswa_id";
        }
        if ($tgl_awal) {
            $conditions[] = "poin_pelanggaran.tanggal >= :tgl_awal";
        }
        if ($tgl_akhir) {
            $conditions[] = "poin_pelanggaran.tanggal <= :tgl_akhir";
        }

        if (count($conditions) > 0) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY poin_pelanggaran.tanggal DESC, siswa.nama_lengkap ASC";

        $this->db->query($query);

        if ($siswa_id) {
            $this->db->bind("siswa_id", $siswa_id);
        }
        if ($tgl_awal) {
            $this->db->bind("tgl_awal", $tgl_awal);
        }
        if ($tgl_akhir) {
            $this->db->bind("tgl_akhir", $tgl_akhir);
        }

        return $this->db->resultSet();
    }

    public function getPrestasiLaporan($siswa_id = null, $tingkat = null)
    {
        $query = "SELECT poin_prestasi.*, siswa.nis, siswa.nama_lengkap, kelas.nama_kelas 
                  FROM poin_prestasi 
                  JOIN siswa ON poin_prestasi.siswa_id = siswa.id 
                  JOIN kelas ON siswa.kelas_id = kelas.id";

        $conditions = [];

        if ($siswa_id) {
            $conditions[] = "poin_prestasi.siswa_id = :siswa_id";
        }
        if ($tingkat) {
            $conditions[] = "poin_prestasi.tingkat = :tingkat";
        }

        if (count($conditions) > 0) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY poin_prestasi.tanggal DESC, siswa.nama_lengkap ASC";

        $this->db->query($query);

        if ($siswa_id) {
            $this->db->bind("siswa_id", $siswa_id);
        }
        if ($tingkat) {
            $this->db->bind("tingkat", $tingkat);
        }

        return $this->db->resultSet();
    }

    public function getGuruLaporan()
    {
        $query = "SELECT users.*, GROUP_CONCAT(mata_pelajaran.nama_mapel SEPARATOR ', ') as mapel_diampu 
                  FROM users 
                  LEFT JOIN mata_pelajaran ON users.id = mata_pelajaran.guru_id 
                  WHERE users.role = 'guru' 
                  GROUP BY users.id 
                  ORDER BY users.nama_lengkap ASC";

        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getRekapAkademik($kelas_id = null, $siswa_id = null)
    {
        $query = "SELECT 
                    siswa.id, siswa.nis, siswa.nama_lengkap, kelas.nama_kelas,
                    (SELECT COUNT(*) FROM absensi WHERE absensi.siswa_id = siswa.id AND absensi.status = 'Hadir') as hadir,
                    (SELECT COUNT(*) FROM absensi WHERE absensi.siswa_id = siswa.id AND absensi.status = 'Sakit') as sakit,
                    (SELECT COUNT(*) FROM absensi WHERE absensi.siswa_id = siswa.id AND absensi.status = 'Izin') as izin,
                    (SELECT COUNT(*) FROM absensi WHERE absensi.siswa_id = siswa.id AND absensi.status = 'Alpa') as alpa,
                    (SELECT COALESCE(SUM(poin), 0) FROM poin_prestasi WHERE poin_prestasi.siswa_id = siswa.id) as total_prestasi,
                    (SELECT COALESCE(SUM(poin), 0) FROM poin_pelanggaran WHERE poin_pelanggaran.siswa_id = siswa.id) as total_pelanggaran
                  FROM siswa
                  LEFT JOIN kelas ON siswa.kelas_id = kelas.id";

        $conditions = [];

        if ($kelas_id) {
            $conditions[] = "siswa.kelas_id = :kelas_id";
        }
        if ($siswa_id) {
            $conditions[] = "siswa.id = :siswa_id";
        }

        if (count($conditions) > 0) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY kelas.nama_kelas ASC, siswa.nama_lengkap ASC";

        $this->db->query($query);

        if ($kelas_id) {
            $this->db->bind("kelas_id", $kelas_id);
        }
        if ($siswa_id) {
            $this->db->bind("siswa_id", $siswa_id);
        }

        return $this->db->resultSet();
    }
}

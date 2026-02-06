<?php

class Laporan extends Controller
{
    public function __construct()
    {
        // Block Siswa from all reports.
        $this->authorize(['admin', 'guru']);
    }

    public function index()
    {
        // Data Siswa Report: Admin & Guru
        $data['judul'] = 'Laporan Data Siswa';
        $data['kelas'] = $this->model('Laporan_model')->getAllKelas();

        if (isset($_POST['filter_kelas']) && !empty($_POST['kelas_id'])) {
            $data['siswa'] = $this->model('Laporan_model')->getSiswaLaporan($_POST['kelas_id']);
            $data['kelas_terpilih'] = $_POST['kelas_id'];
        } else {
            $data['siswa'] = $this->model('Laporan_model')->getSiswaLaporan();
            $data['kelas_terpilih'] = '';
        }

        $this->view('templates/header', $data);
        $this->view('laporan/index', $data);
        $this->view('templates/footer');
    }

    public function cetak()
    {
        $data['judul'] = 'Cetak Laporan Siswa';

        if (isset($_POST['kelas_id']) && !empty($_POST['kelas_id'])) {
            $data['siswa'] = $this->model('Laporan_model')->getSiswaLaporan($_POST['kelas_id']);
            $data['kelas_info'] = 'Kelas ID: ' . $_POST['kelas_id'];
        } else {
            $data['siswa'] = $this->model('Laporan_model')->getSiswaLaporan();
            $data['kelas_info'] = 'Semua Kelas';
        }

        $this->view('laporan/cetak', $data);
    }

    public function presensi()
    {
        // Laporan Presensi: Admin & Guru
        $data['judul'] = 'Laporan Presensi Siswa';
        $data['kelas'] = $this->model('Laporan_model')->getAllKelas();

        $kelas_id = isset($_POST['kelas_id']) ? $_POST['kelas_id'] : null;
        $tgl_awal = isset($_POST['tgl_awal']) ? $_POST['tgl_awal'] : date('Y-m-01');
        $tgl_akhir = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : date('Y-m-d');

        $data['absensi'] = $this->model('Laporan_model')->getAbsensiLaporan($kelas_id, $tgl_awal, $tgl_akhir);

        $data['filter'] = [
            'kelas_id' => $kelas_id,
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir
        ];

        $this->view('templates/header', $data);
        $this->view('laporan/presensi', $data);
        $this->view('templates/footer');
    }

    public function cetak_presensi()
    {
        $data['judul'] = 'Cetak Laporan Presensi';

        $kelas_id = isset($_POST['kelas_id']) ? $_POST['kelas_id'] : null;
        $tgl_awal = isset($_POST['tgl_awal']) ? $_POST['tgl_awal'] : null;
        $tgl_akhir = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : null;

        $data['absensi'] = $this->model('Laporan_model')->getAbsensiLaporan($kelas_id, $tgl_awal, $tgl_akhir);

        $data['filter'] = [
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir
        ];

        $this->view('laporan/cetak_presensi', $data);
    }

    public function pelanggaran()
    {
        // Laporan Pelanggaran: Admin Only
        if ($_SESSION['user']['role'] != 'admin') {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Laporan Pelanggaran Siswa';
        $data['siswa_list'] = $this->model('Laporan_model')->getAllSiswaSimple();

        $siswa_id = isset($_POST['siswa_id']) ? $_POST['siswa_id'] : null;
        $tgl_awal = isset($_POST['tgl_awal']) ? $_POST['tgl_awal'] : date('Y-m-01');
        $tgl_akhir = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : date('Y-m-d');

        $data['pelanggaran'] = $this->model('Laporan_model')->getPelanggaranLaporan($siswa_id, $tgl_awal, $tgl_akhir);

        $total_poin = 0;
        foreach ($data['pelanggaran'] as $p) {
            $total_poin += $p['poin'];
        }
        $data['total_poin'] = $total_poin;

        $data['filter'] = [
            'siswa_id' => $siswa_id,
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir
        ];

        $this->view('templates/header', $data);
        $this->view('laporan/pelanggaran', $data);
        $this->view('templates/footer');
    }

    public function cetak_pelanggaran()
    {
        if ($_SESSION['user']['role'] != 'admin') {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Cetak Laporan Pelanggaran';

        $siswa_id = isset($_POST['siswa_id']) ? $_POST['siswa_id'] : null;
        $tgl_awal = isset($_POST['tgl_awal']) ? $_POST['tgl_awal'] : null;
        $tgl_akhir = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : null;

        $data['pelanggaran'] = $this->model('Laporan_model')->getPelanggaranLaporan($siswa_id, $tgl_awal, $tgl_akhir);

        $total_poin = 0;
        foreach ($data['pelanggaran'] as $p) {
            $total_poin += $p['poin'];
        }
        $data['total_poin'] = $total_poin;

        $data['filter'] = [
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir
        ];

        $this->view('laporan/cetak_pelanggaran', $data);
    }

    public function prestasi()
    {
        // Laporan Prestasi: Admin & Guru
        $data['judul'] = 'Laporan Prestasi Siswa';
        $data['siswa_list'] = $this->model('Laporan_model')->getAllSiswaSimple();

        $siswa_id = isset($_POST['siswa_id']) ? $_POST['siswa_id'] : null;
        $tingkat = isset($_POST['tingkat']) ? $_POST['tingkat'] : null;

        $data['prestasi'] = $this->model('Laporan_model')->getPrestasiLaporan($siswa_id, $tingkat);

        $total_poin = 0;
        foreach ($data['prestasi'] as $p) {
            $total_poin += $p['poin'];
        }
        $data['total_poin'] = $total_poin;

        $data['filter'] = [
            'siswa_id' => $siswa_id,
            'tingkat' => $tingkat
        ];

        $this->view('templates/header', $data);
        $this->view('laporan/prestasi', $data);
        $this->view('templates/footer');
    }

    public function cetak_prestasi()
    {
        $data['judul'] = 'Cetak Laporan Prestasi';

        $siswa_id = isset($_POST['siswa_id']) ? $_POST['siswa_id'] : null;
        $tingkat = isset($_POST['tingkat']) ? $_POST['tingkat'] : null;

        $data['prestasi'] = $this->model('Laporan_model')->getPrestasiLaporan($siswa_id, $tingkat);

        $total_poin = 0;
        foreach ($data['prestasi'] as $p) {
            $total_poin += $p['poin'];
        }
        $data['total_poin'] = $total_poin;

        $data['filter'] = [
            'tingkat' => $tingkat
        ];

        $this->view('laporan/cetak_prestasi', $data);
    }

    public function guru()
    {
        // Laporan Guru: Admin Only
        if ($_SESSION['user']['role'] != 'admin') {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Laporan Data Guru';
        $data['guru'] = $this->model('Laporan_model')->getGuruLaporan();

        $this->view('templates/header', $data);
        $this->view('laporan/guru', $data);
        $this->view('templates/footer');
    }

    public function cetak_guru()
    {
        if ($_SESSION['user']['role'] != 'admin') {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Cetak Laporan Guru';
        $data['guru'] = $this->model('Laporan_model')->getGuruLaporan();

        $this->view('laporan/cetak_guru', $data);
    }

    public function akademik()
    {
        // Laporan Akademik: Admin Only
        if ($_SESSION['user']['role'] != 'admin') {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Laporan Akademik Siswa';
        $data['kelas'] = $this->model('Laporan_model')->getAllKelas();
        $data['siswa_list'] = $this->model('Laporan_model')->getAllSiswaSimple();

        $kelas_id = isset($_POST['kelas_id']) ? $_POST['kelas_id'] : null;
        $siswa_id = isset($_POST['siswa_id']) ? $_POST['siswa_id'] : null;

        $data['rekap'] = $this->model('Laporan_model')->getRekapAkademik($kelas_id, $siswa_id);

        $data['filter'] = [
            'kelas_id' => $kelas_id,
            'siswa_id' => $siswa_id
        ];

        $this->view('templates/header', $data);
        $this->view('laporan/akademik', $data);
        $this->view('templates/footer');
    }

    public function cetak_akademik()
    {
        $data['judul'] = 'Cetak Laporan Akademik';

        $kelas_id = isset($_POST['kelas_id']) ? $_POST['kelas_id'] : null;
        $siswa_id = isset($_POST['siswa_id']) ? $_POST['siswa_id'] : null;

        $data['rekap'] = $this->model('Laporan_model')->getRekapAkademik($kelas_id, $siswa_id);

        $data['filter'] = [
            'kelas_id' => $kelas_id,
            'siswa_id' => $siswa_id
        ];

        $this->view('laporan/cetak_akademik', $data);
    }
}

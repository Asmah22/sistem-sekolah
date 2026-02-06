<?php

class Jadwal extends Controller
{
    public function __construct()
    {
        $this->authorize(['admin', 'guru', 'siswa']);
    }

    public function index()
    {
        $data['judul'] = 'Jadwal Pelajaran';
        $data['jadwal'] = $this->model('Jadwal_model')->getAllJadwal();

        // Fetch Kelas for dropdown
        $data['kelas'] = $this->model('Kelas_model')->getAllKelas();

        // Fetch Sesi for dropdown
        $data['sesi'] = $this->model('Jadwal_model')->getAllSesi();

        // Fetch Mapel for dropdown
        $data['mapel'] = $this->model('Mapel_model')->getAllMapel();

        $this->view('templates/header', $data);
        $this->view('jadwal/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('Jadwal_model')->tambahDataJadwal($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('Jadwal_model')->hapusDataJadwal($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        }
    }

    public function getubah()
    {
        echo json_encode($this->model('Jadwal_model')->getJadwalById($_POST['id']));
    }

    public function ubah()
    {
        if ($this->model('Jadwal_model')->ubahDataJadwal($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/jadwal');
            exit;
        }
    }
}

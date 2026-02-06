<?php

class Presensi extends Controller
{
    public function __construct()
    {
        $this->authorize(['admin', 'guru', 'siswa']);
    }

    public function index()
    {
        $data['judul'] = 'Daftar Presensi';
        $data['absensi'] = $this->model('Absensi_model')->getAllAbsensi();

        // Fetch Siswa for dropdown using Model
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswaSimple();

        $this->view('templates/header', $data);
        $this->view('presensi/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('Absensi_model')->tambahDataAbsensi($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/presensi');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/presensi');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('Absensi_model')->hapusDataAbsensi($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/presensi');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/presensi');
            exit;
        }
    }

    public function getubah()
    {
        echo json_encode($this->model('Absensi_model')->getAbsensiById($_POST['id']));
    }

    public function ubah()
    {
        if ($this->model('Absensi_model')->ubahDataAbsensi($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/presensi');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/presensi');
            exit;
        }
    }
}

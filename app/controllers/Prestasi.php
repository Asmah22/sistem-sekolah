<?php

class Prestasi extends Controller
{
    public function __construct()
    {
        $this->authorize(['admin', 'guru', 'siswa']);
    }

    public function index()
    {
        $data['judul'] = 'Daftar Prestasi';
        $data['prestasi'] = $this->model('Prestasi_model')->getAllPrestasi();

        // Fetch Siswa model
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswaSimple();

        $this->view('templates/header', $data);
        $this->view('prestasi/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('Prestasi_model')->tambahDataPrestasi($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/prestasi');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/prestasi');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('Prestasi_model')->hapusDataPrestasi($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/prestasi');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/prestasi');
            exit;
        }
    }

    public function getubah()
    {
        echo json_encode($this->model('Prestasi_model')->getPrestasiById($_POST['id']));
    }

    public function ubah()
    {
        if ($this->model('Prestasi_model')->ubahDataPrestasi($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/prestasi');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/prestasi');
            exit;
        }
    }
}

<?php

class Pelanggaran extends Controller
{
    public function __construct()
    {
        $this->authorize(['admin']);
    }

    public function index()
    {
        $data['judul'] = 'Daftar Pelanggaran';
        $data['pelanggaran'] = $this->model('Pelanggaran_model')->getAllPelanggaran();

        // Fetch Siswa for dropdown
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswaSimple();

        $this->view('templates/header', $data);
        $this->view('pelanggaran/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('Pelanggaran_model')->tambahDataPelanggaran($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/pelanggaran');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/pelanggaran');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('Pelanggaran_model')->hapusDataPelanggaran($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/pelanggaran');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/pelanggaran');
            exit;
        }
    }

    public function getubah()
    {
        echo json_encode($this->model('Pelanggaran_model')->getPelanggaranById($_POST['id']));
    }

    public function ubah()
    {
        if ($this->model('Pelanggaran_model')->ubahDataPelanggaran($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/pelanggaran');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/pelanggaran');
            exit;
        }
    }
}

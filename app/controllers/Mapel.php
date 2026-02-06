<?php

class Mapel extends Controller
{
    public function __construct()
    {
        $this->authorize(['admin']);
    }

    public function index()
    {
        $data['judul'] = 'Daftar Mata Pelajaran';
        $data['mapel'] = $this->model('Mapel_model')->getAllMapel();

        $this->view('templates/header', $data);
        $this->view('mapel/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('Mapel_model')->tambahDataMapel($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/mapel');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/mapel');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('Mapel_model')->hapusDataMapel($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/mapel');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/mapel');
            exit;
        }
    }

    public function getubah()
    {
        echo json_encode($this->model('Mapel_model')->getMapelById($_POST['id']));
    }

    public function ubah()
    {
        if ($this->model('Mapel_model')->ubahDataMapel($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/mapel');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/mapel');
            exit;
        }
    }
}

<?php

class Users extends Controller
{
    public function __construct()
    {
        $this->authorize(['admin']);
    }

    public function index()
    {
        $data['judul'] = 'Manajemen Users';
        $data['users'] = $this->model('Users_model')->getAllUsers();

        $this->view('templates/header', $data);
        $this->view('users/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('Users_model')->tambahDataUser($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/users');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/users');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('Users_model')->hapusDataUser($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/users');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/users');
            exit;
        }
    }

    public function getubah()
    {
        echo json_encode($this->model('Users_model')->getUserById($_POST['id']));
    }

    public function ubah()
    {
        if ($this->model('Users_model')->ubahDataUser($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/users');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/users');
            exit;
        }
    }
}

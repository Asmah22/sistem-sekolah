<?php

class Siswa extends Controller
{
    public function __construct()
    {
        // Siswa access (Data Pribadi) logic is handled inside methods or distinct controller if strict.
        // Prompt says Role Siswa -> Data Pribadi. 
        // If 'Siswa' controller is for Master Data List, then only Admin/Guru.
        $this->authorize(['admin', 'guru']);
    }

    public function index()
    {
        $data['judul'] = 'Daftar Siswa';
        $data['siswa'] = $this->model('Siswa_model')->getAllSiswa();

        // Fetch kelas for dropdown
        // Assuming Kelas_model exists or we query directly? 
        // Better to create Kelas_model properly later, but for now let's reuse or do a quick query.
        // Wait, I haven't created Kelas_model. I should probably query it here or create a specialized method in Siswa_model?
        // Or just create Kelas_model now.
        // FIX: Direct database access in controller is bad. Use a model.
        // Since Kelas_model doesn't exist yet, we'll temporarily use Siswa_model to fetch kelas.
        // This should ideally be moved to a dedicated Kelas_model later.
        $data['kelas'] = $this->model('Siswa_model')->getAllActiveKelas();

        $this->view('templates/header', $data);
        $this->view('siswa/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('Siswa_model')->tambahDataSiswa($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        }
    }

    public function hapus($id)
    {
        if ($this->model('Siswa_model')->hapusDataSiswa($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        }
    }

    public function getubah()
    {
        echo json_encode($this->model('Siswa_model')->getSiswaById($_POST['id']));
    }

    public function ubah()
    {
        if ($this->model('Siswa_model')->ubahDataSiswa($_POST) > 0) {
            Flasher::setFlash('berhasil', 'diubah', 'success');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        } else {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            header('Location: ' . BASEURL . '/siswa');
            exit;
        }
    }
}

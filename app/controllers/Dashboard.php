<?php

class Dashboard extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        $data['judul'] = 'Dashboard';
        $data['user'] = $_SESSION['user'];

        $dashboardModel = $this->model('Dashboard_model');
        $data['stats'] = [
            'guru' => $dashboardModel->countGuru(),
            'siswa' => $dashboardModel->countSiswa(),
            'kelas' => $dashboardModel->countKelas(),
            'mapel' => $dashboardModel->countMapel()
        ];

        $this->view('templates/header', $data);
        $this->view('dashboard/index', $data);
        $this->view('templates/footer');
    }

    public function guru()
    {
        $this->index();
    }

    public function siswa()
    {
        $this->index();
    }
}

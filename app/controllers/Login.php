<?php

class Login extends Controller
{
    public function index()
    {
        if (isset($_SESSION['user'])) {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Login';
        $this->view('templates/header_public', $data);
        $this->view('login/index', $data);
        $this->view('templates/footer_public');
    }

    public function process()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model('User_model')->getUserByUsername($username);

            if ($user) {
                // Hybrid Check: 1. Hash, 2. Plain Text (as fallback)
                if (password_verify($password, $user['password']) || $password === $user['password']) {
                    $_SESSION['user'] = $user;

                    // Redirect based on role
                    switch ($user['role']) {
                        case 'admin':
                            header('Location: ' . BASEURL . '/dashboard');
                            break;
                        case 'guru':
                            header('Location: ' . BASEURL . '/dashboard/guru');
                            break;
                        case 'siswa':
                            header('Location: ' . BASEURL . '/dashboard/siswa');
                            break;
                        default:
                            header('Location: ' . BASEURL . '/dashboard');
                            break;
                    }
                    exit;
                } else {
                    Flasher::setFlash('gagal', 'Password salah', 'danger');
                    header('Location: ' . BASEURL . '/login');
                    exit;
                }
            } else {
                Flasher::setFlash('gagal', 'Username tidak ditemukan', 'danger');
                header('Location: ' . BASEURL . '/login');
                exit;
            }
        } else {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }
}

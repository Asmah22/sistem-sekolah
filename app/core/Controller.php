<?php

class Controller
{
    public function view($view, $data = [])
    {
        require_once '../app/views/' . $view . '.php';
    }

    public function model($model)
    {
        require_once '../app/models/' . $model . '.php';
        return new $model;
    }

    public function authorize($allowedRoles = [])
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        $userRole = $_SESSION['user']['role'];

        // If 'any' is passed, just check login (which is already done above)
        if (in_array('any', $allowedRoles)) {
            return;
        }

        if (!in_array($userRole, $allowedRoles)) {
            // Redirect based on role if unauthorized
            switch ($userRole) {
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
                    header('Location: ' . BASEURL . '/login');
                    break;
            }
            exit;
        }
    }
}

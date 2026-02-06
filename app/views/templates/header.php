<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman <?= $data['judul']; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASEURL; ?>/assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <?php if (isset($_SESSION['user'])): ?>
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse p-0">
                    <?php require_once 'sidebar.php'; ?>
                </nav>

                <!-- Page Content Wrapper -->
                <div id="mainContentWrapper" class="col-md-9 ms-sm-auto col-lg-10 p-0 transition-width">

                    <!-- Top Navigation Bar -->
                    <nav class="navbar navbar-expand navbar-light bg-white shadow-sm border-bottom px-4 py-2 sticky-top">
                        <div class="d-flex align-items-center w-100">

                            <!-- Left: Hamburger & Links -->
                            <div class="d-flex align-items-center me-auto">
                                <button id="sidebarToggle" class="btn btn-link text-secondary me-3" type="button">
                                    <i class="fas fa-bars fa-lg"></i>
                                </button>
                                <a class="nav-link text-secondary me-3" href="#">Home</a>
                                <a class="nav-link text-secondary" href="#">Contact</a>
                            </div>

                            <!-- Right: Icons & Profile -->
                            <ul class="navbar-nav ms-auto align-items-center flex-row">
                                <!-- Search -->
                                <li class="nav-item me-3">
                                    <a class="nav-link text-secondary" href="#">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </li>

                                <!-- Messages -->
                                <li class="nav-item me-3 position-relative">
                                    <a class="nav-link text-secondary" href="#">
                                        <i class="far fa-comments fa-lg"></i>
                                        <span
                                            class="position-absolute top-10 start-90 translate-middle badge rounded-pill bg-danger"
                                            style="font-size: 0.6rem;">
                                            3
                                        </span>
                                    </a>
                                </li>

                                <!-- Notifications -->
                                <li class="nav-item me-3 position-relative">
                                    <a class="nav-link text-secondary" href="#">
                                        <i class="far fa-bell fa-lg"></i>
                                        <span
                                            class="position-absolute top-10 start-90 translate-middle badge rounded-pill bg-warning text-dark"
                                            style="font-size: 0.6rem;">
                                            15
                                        </span>
                                    </a>
                                </li>

                                <!-- Fullscreen -->
                                <li class="nav-item me-3">
                                    <a class="nav-link text-secondary" href="#"
                                        onclick="document.documentElement.requestFullscreen()">
                                        <i class="fas fa-expand-arrows-alt"></i>
                                    </a>
                                </li>

                                <!-- User Profile -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle text-secondary d-flex align-items-center" href="#"
                                        id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white"
                                            style="width: 30px; height: 30px;">
                                            <i class="fas fa-user small"></i>
                                        </div>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0"
                                        aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item small" href="#">Profile</a></li>
                                        <li><a class="dropdown-item small" href="#">Settings</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item small text-danger" href="<?= BASEURL; ?>/logout">Sign
                                                out</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </nav>

                    <!-- Main Content -->
                    <main class="px-md-4 py-4">
                    <?php else: ?>
                        <!-- Fallback if session is missing but admin header is loaded (Should redirect usually) -->
                        <div class="container text-center mt-5">
                            <p>Access Denied. Please Login.</p>
                            <a href="<?= BASEURL; ?>/login" class="btn btn-primary">Login</a>
                        </div>
                    <?php endif; ?>
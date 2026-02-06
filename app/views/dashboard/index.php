<div class="container mt-4">
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title fw-bold text-primary">Dashboard</h4>
                        <p class="card-text text-muted mb-0">Selamat datang,
                            <strong><?= $data['user']['nama_lengkap']; ?></strong>
                            (<?= ucfirst($data['user']['role']); ?>)</p>
                    </div>
                    <a href="<?= BASEURL; ?>/logout" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4">
        <!-- Guru -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white h-100 shadow border-0 rounded-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-3">
                            <div class="text-white-75 small text-uppercase fw-bold">Guru Aktif</div>
                            <div class="fs-2 fw-bold"><?= $data['stats']['guru']; ?></div>
                        </div>
                        <i class="fas fa-chalkboard-teacher fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Siswa -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white h-100 shadow border-0 rounded-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-3">
                            <div class="text-white-75 small text-uppercase fw-bold">Siswa Aktif</div>
                            <div class="fs-2 fw-bold"><?= $data['stats']['siswa']; ?></div>
                        </div>
                        <i class="fas fa-user-graduate fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kelas -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-dark h-100 shadow border-0 rounded-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-3">
                            <div class="text-dark-75 small text-uppercase fw-bold">Kelas Aktif</div>
                            <div class="fs-2 fw-bold"><?= $data['stats']['kelas']; ?></div>
                        </div>
                        <i class="fas fa-school fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mata Pelajaran -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white h-100 shadow border-0 rounded-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="me-3">
                            <div class="text-white-75 small text-uppercase fw-bold">Mata Pelajaran</div>
                            <div class="fs-2 fw-bold"><?= $data['stats']['mapel']; ?></div>
                        </div>
                        <i class="fas fa-book fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
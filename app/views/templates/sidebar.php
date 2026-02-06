<div class="bg-dark text-white p-3" style="min-height: 100vh;">
    <a href="<?= BASEURL; ?>/dashboard"
        class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fas fa-graduation-cap fa-2x me-2"></i>
        <span class="fs-4">Sistem Sekolah</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <!-- Dashboard (Always visible) -->
        <li class="nav-item">
            <a href="<?= BASEURL; ?>/dashboard"
                class="nav-link text-white <?= ($data['judul'] == 'Dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
        </li>

        <?php
        // Helper to check if a section should be expanded
        $judul = $data['judul'] ?? '';

        $masterTitles = ['Daftar Siswa', 'Daftar Guru', 'Daftar Kelas', 'Daftar Mata Pelajaran', 'Jadwal Pelajaran', 'Daftar Users', 'Daftar Presensi'];
        $isMasterActive = in_array($judul, $masterTitles);

        $transaksiTitles = ['Daftar Prestasi', 'Daftar Pelanggaran'];
        $isTransaksiActive = in_array($judul, $transaksiTitles);

        $isLaporanActive = strpos($judul, 'Laporan') === 0;
        ?>

        <!-- DATA MASTER (Collapsible) -->
        <li class="nav-item mt-2">
            <a href="#dataMasterSubmenu" data-bs-toggle="collapse"
                class="nav-link text-white d-flex justify-content-between align-items-center <?= $isMasterActive ? '' : 'collapsed'; ?>"
                aria-expanded="<?= $isMasterActive ? 'true' : 'false'; ?>">
                <span><i class="fas fa-database me-2"></i> Data Master</span>
                <i class="fas fa-chevron-down small"></i>
            </a>
            <div class="collapse <?= $isMasterActive ? 'show' : ''; ?>" id="dataMasterSubmenu">
                <ul class="nav nav-pills flex-column bg-secondary bg-opacity-25 rounded mt-2 pb-2 ps-3">

                    <!-- Siswa: Admin & Guru -->
                    <?php if ($_SESSION['user']['role'] == 'admin' || $_SESSION['user']['role'] == 'guru'): ?>
                        <li class="nav-item">
                            <a href="<?= BASEURL; ?>/siswa"
                                class="nav-link text-white small <?= ($judul == 'Daftar Siswa') ? 'active' : ''; ?>">
                                <i class="fas fa-user-graduate me-2"></i> Daftar Siswa
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- Guru: Admin Only -->
                    <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a href="<?= BASEURL; ?>/guru"
                                class="nav-link text-white small <?= ($judul == 'Daftar Guru') ? 'active' : ''; ?>">
                                <i class="fas fa-chalkboard-teacher me-2"></i> Daftar Guru
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASEURL; ?>/kelas"
                                class="nav-link text-white small <?= ($judul == 'Daftar Kelas') ? 'active' : ''; ?>">
                                <i class="fas fa-school me-2"></i> Daftar Kelas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASEURL; ?>/mapel"
                                class="nav-link text-white small <?= ($judul == 'Daftar Mata Pelajaran') ? 'active' : ''; ?>">
                                <i class="fas fa-book me-2"></i> Mata Pelajaran
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- Jadwal: All Roles -->
                    <li class="nav-item">
                        <a href="<?= BASEURL; ?>/jadwal"
                            class="nav-link text-white small <?= ($judul == 'Jadwal Pelajaran') ? 'active' : ''; ?>">
                            <i class="fas fa-clock me-2"></i> Jadwal Pelajaran
                        </a>
                    </li>

                    <!-- Users: Admin Only -->
                    <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a href="<?= BASEURL; ?>/users"
                                class="nav-link text-white small <?= ($judul == 'Daftar Users') ? 'active' : ''; ?>">
                                <i class="fas fa-users-cog me-2"></i> Users
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- Presensi: All Roles -->
                    <li class="nav-item">
                        <a href="<?= BASEURL; ?>/presensi"
                            class="nav-link text-white small <?= ($judul == 'Daftar Presensi') ? 'active' : ''; ?>">
                            <i class="fas fa-calendar-check me-2"></i> Presensi
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- TRANSAKSI (Collapsible) -->
        <li class="nav-item mt-2">
            <a href="#transaksiSubmenu" data-bs-toggle="collapse"
                class="nav-link text-white d-flex justify-content-between align-items-center <?= $isTransaksiActive ? '' : 'collapsed'; ?>"
                aria-expanded="<?= $isTransaksiActive ? 'true' : 'false'; ?>">
                <span><i class="fas fa-exchange-alt me-2"></i> Transaksi</span>
                <i class="fas fa-chevron-down small"></i>
            </a>
            <div class="collapse <?= $isTransaksiActive ? 'show' : ''; ?>" id="transaksiSubmenu">
                <ul class="nav nav-pills flex-column bg-secondary bg-opacity-25 rounded mt-2 pb-2 ps-3">
                    <!-- Prestasi: All Roles -->
                    <li class="nav-item">
                        <a href="<?= BASEURL; ?>/prestasi"
                            class="nav-link text-white small <?= ($judul == 'Daftar Prestasi') ? 'active' : ''; ?>">
                            <i class="fas fa-trophy me-2"></i> Prestasi
                        </a>
                    </li>

                    <!-- Pelanggaran: Admin Only -->
                    <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a href="<?= BASEURL; ?>/pelanggaran"
                                class="nav-link text-white small <?= ($judul == 'Daftar Pelanggaran') ? 'active' : ''; ?>">
                                <i class="fas fa-exclamation-triangle me-2"></i> Pelanggaran
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>

        <!-- LAPORAN (Collapsible) -->
        <?php if ($_SESSION['user']['role'] != 'siswa'): ?>
            <li class="nav-item mt-2">
                <a href="#laporanSubmenu" data-bs-toggle="collapse"
                    class="nav-link text-white d-flex justify-content-between align-items-center <?= $isLaporanActive ? '' : 'collapsed'; ?>"
                    aria-expanded="<?= $isLaporanActive ? 'true' : 'false'; ?>">
                    <span><i class="fas fa-file-alt me-2"></i> Laporan</span>
                    <i class="fas fa-chevron-down small"></i>
                </a>
                <div class="collapse <?= $isLaporanActive ? 'show' : ''; ?>" id="laporanSubmenu">
                    <ul class="nav nav-pills flex-column bg-secondary bg-opacity-25 rounded mt-2 pb-2 ps-3">

                        <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                            <li class="nav-item">
                                <a href="<?= BASEURL; ?>/laporan"
                                    class="nav-link text-white small <?= ($judul == 'Laporan Data Siswa') ? 'active' : ''; ?>">
                                    <i class="fas fa-clipboard-list me-2"></i> Data Siswa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= BASEURL; ?>/laporan/guru"
                                    class="nav-link text-white small <?= ($judul == 'Laporan Data Guru') ? 'active' : ''; ?>">
                                    <i class="fas fa-address-book me-2"></i> Data Guru
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Laporan Presensi: Admin & Guru -->
                        <li class="nav-item">
                            <a href="<?= BASEURL; ?>/laporan/presensi"
                                class="nav-link text-white small <?= ($judul == 'Laporan Presensi Siswa') ? 'active' : ''; ?>">
                                <i class="fas fa-clipboard-check me-2"></i> Presensi
                            </a>
                        </li>

                        <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                            <li class="nav-item">
                                <a href="<?= BASEURL; ?>/laporan/akademik"
                                    class="nav-link text-white small <?= ($judul == 'Laporan Akademik Siswa') ? 'active' : ''; ?>">
                                    <i class="fas fa-scroll me-2"></i> Akademik
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= BASEURL; ?>/laporan/pelanggaran"
                                    class="nav-link text-white small <?= ($judul == 'Laporan Pelanggaran Siswa') ? 'active' : ''; ?>">
                                    <i class="fas fa-exclamation-circle me-2"></i> Pelanggaran
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Laporan Prestasi: Admin & Guru -->
                        <li class="nav-item">
                            <a href="<?= BASEURL; ?>/laporan/prestasi"
                                class="nav-link text-white small <?= ($judul == 'Laporan Prestasi Siswa') ? 'active' : ''; ?>">
                                <i class="fas fa-medal me-2"></i> Prestasi
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>
    </ul>

    <hr>

    <!-- User Dropdown (Kept minimal as requested) -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1"
            data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user']['nama_lengkap']); ?>&background=random"
                alt="" width="32" height="32" class="rounded-circle me-2">
            <strong>
                <?= $_SESSION['user']['username']; ?>
            </strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><a class="dropdown-item" href="#">Settings</a></li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="<?= BASEURL; ?>/logout">Sign out</a></li>
        </ul>
    </div>
</div>
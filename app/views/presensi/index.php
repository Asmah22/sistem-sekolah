<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <?php if ($_SESSION['user']['role'] != 'siswa'): ?>
            <div class="col-lg-6">
                <button type="button" class="btn btn-primary tombolTambahDataAbsensi" data-bs-toggle="modal"
                    data-bs-target="#formModalAbsensi">
                    Tambah Data Absensi
                </button>
            </div>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Daftar Absensi Siswa</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa (NIS)</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <?php if ($_SESSION['user']['role'] != 'siswa'): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['absensi'] as $abs): ?>
                            <tr>
                                <td>
                                    <?= $i++; ?>
                                </td>
                                <td>
                                    <?= $abs['tanggal']; ?>
                                </td>
                                <td>
                                    <?= $abs['nama_lengkap']; ?> (
                                    <?= $abs['nis']; ?>)
                                </td>
                                <td>
                                    <?php if ($abs['status'] == 'Hadir'): ?>
                                        <span class="badge bg-success">Hadir</span>
                                    <?php elseif ($abs['status'] == 'Sakit'): ?>
                                        <span class="badge bg-warning text-dark">Sakit</span>
                                    <?php elseif ($abs['status'] == 'Izin'): ?>
                                        <span class="badge bg-info text-dark">Izin</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Alpa</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $abs['keterangan']; ?>
                                </td>
                                <?php if ($_SESSION['user']['role'] != 'siswa'): ?>
                                    <td>
                                        <a href="<?= BASEURL; ?>/absensi/ubah/<?= $abs['id']; ?>"
                                            class="badge bg-success text-decoration-none float-start me-1 tampilModalUbahAbsensi"
                                            data-bs-toggle="modal" data-bs-target="#formModalAbsensi"
                                            data-id="<?= $abs['id']; ?>">ubah</a>
                                        <a href="<?= BASEURL; ?>/absensi/hapus/<?= $abs['id']; ?>"
                                            class="badge bg-danger text-decoration-none float-start"
                                            onclick="return confirm('yakin?');">hapus</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="formModalAbsensi" tabindex="-1" aria-labelledby="formModalLabelAbsensi" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabelAbsensi">Tambah Data Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/absensi/tambah" method="post">
                    <input type="hidden" name="id" id="id_absensi">

                    <div class="mb-3">
                        <label for="siswa_id_absensi" class="form-label">Siswa</label>
                        <select class="form-select" id="siswa_id_absensi" name="siswa_id" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php foreach ($data['siswa'] as $sis): ?>
                                <option value="<?= $sis['id']; ?>">
                                    <?= $sis['nama_lengkap']; ?> (
                                    <?= $sis['nis']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_absensi" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal_absensi" name="tanggal" required
                            value="<?= date('Y-m-d'); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="status_absensi" class="form-label">Status</label>
                        <select class="form-select" id="status_absensi" name="status">
                            <option value="Hadir">Hadir</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Izin">Izin</option>
                            <option value="Alpa">Alpa</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan_absensi" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan_absensi" name="keterangan" rows="3"></textarea>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Tambah Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
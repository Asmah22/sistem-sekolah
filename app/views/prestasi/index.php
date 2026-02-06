<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <?php if ($_SESSION['user']['role'] != 'siswa'): ?>
            <div class="col-lg-6">
                <button type="button" class="btn btn-primary tombolTambahDataPrestasi" data-bs-toggle="modal"
                    data-bs-target="#formModalPrestasi">
                    Tambah Data Prestasi
                </button>
            </div>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Daftar Prestasi Siswa</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa (NIS)</th>
                            <th>Nama Prestasi</th>
                            <th>Jenis</th>
                            <th>Tingkat</th>
                            <th>Poin</th>
                            <?php if ($_SESSION['user']['role'] != 'siswa'): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['prestasi'] as $prs): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $prs['tanggal']; ?></td>
                                <td><?= $prs['nama_lengkap']; ?> (<?= $prs['nis']; ?>)</td>
                                <td><?= $prs['nama_prestasi']; ?></td>
                                <td><?= ucfirst($prs['jenis_prestasi']); ?></td>
                                <td><?= ucfirst($prs['tingkat']); ?></td>
                                <td><span class="badge bg-success">+<?= $prs['poin']; ?></span></td>
                                <?php if ($_SESSION['user']['role'] != 'siswa'): ?>
                                    <td>
                                        <a href="<?= BASEURL; ?>/prestasi/ubah/<?= $prs['id']; ?>"
                                            class="badge bg-success text-decoration-none float-start me-1 tampilModalUbahPrestasi"
                                            data-bs-toggle="modal" data-bs-target="#formModalPrestasi"
                                            data-id="<?= $prs['id']; ?>">ubah</a>
                                        <a href="<?= BASEURL; ?>/prestasi/hapus/<?= $prs['id']; ?>"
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
<div class="modal fade" id="formModalPrestasi" tabindex="-1" aria-labelledby="formModalLabelPrestasi"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabelPrestasi">Tambah Data Prestasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/prestasi/tambah" method="post">
                    <input type="hidden" name="id" id="id_prestasi">

                    <div class="mb-3">
                        <label for="siswa_id_prestasi" class="form-label">Siswa</label>
                        <select class="form-select" id="siswa_id_prestasi" name="siswa_id" required>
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
                        <label for="tanggal_prestasi" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal_prestasi" name="tanggal" required
                            value="<?= date('Y-m-d'); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="jenis_prestasi" class="form-label">Jenis</label>
                        <select class="form-select" id="jenis_prestasi" name="jenis_prestasi">
                            <option value="akademik">Akademik</option>
                            <option value="non-akademik">Non-Akademik</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nama_prestasi" class="form-label">Nama Prestasi</label>
                        <input type="text" class="form-control" id="nama_prestasi" name="nama_prestasi" required
                            placeholder="Contoh: Juara 1 Lomba Matematika">
                    </div>

                    <div class="mb-3">
                        <label for="tingkat" class="form-label">Tingkat</label>
                        <select class="form-select" id="tingkat_prestasi" name="tingkat">
                            <option value="sekolah">Sekolah</option>
                            <option value="kabupaten">Kabupaten</option>
                            <option value="provinsi">Provinsi</option>
                            <option value="nasional">Nasional</option>
                            <option value="internasional">Internasional</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="poin_prestasi" class="form-label">Poin</label>
                        <input type="number" class="form-control" id="poin_prestasi_input" name="poin" required min="0">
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
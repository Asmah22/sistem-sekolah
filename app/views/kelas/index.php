<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-6">
            <button type="button" class="btn btn-primary tombolTambahDataKelas" data-bs-toggle="modal"
                data-bs-target="#formModalKelas">
                Tambah Data Kelas
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Daftar Kelas</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Wali Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['kelas'] as $kls): ?>
                            <tr>
                                <td>
                                    <?= $i++; ?>
                                </td>
                                <td>
                                    <?= $kls['nama_kelas']; ?>
                                </td>
                                <td>
                                    <?= $kls['nama_wali_kelas']; ?>
                                </td>
                                <td>
                                    <a href="<?= BASEURL; ?>/kelas/ubah/<?= $kls['id']; ?>"
                                        class="badge bg-success text-decoration-none float-start me-1 tampilModalUbahKelas"
                                        data-bs-toggle="modal" data-bs-target="#formModalKelas"
                                        data-id="<?= $kls['id']; ?>">ubah</a>
                                    <a href="<?= BASEURL; ?>/kelas/hapus/<?= $kls['id']; ?>"
                                        class="badge bg-danger text-decoration-none float-start"
                                        onclick="return confirm('yakin?');">hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="formModalKelas" tabindex="-1" aria-labelledby="formModalLabelKelas" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabelKelas">Tambah Data Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/kelas/tambah" method="post">
                    <input type="hidden" name="id" id="id_kelas">

                    <div class="mb-3">
                        <label for="nama_kelas" class="form-label">Nama Kelas</label>
                        <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" required
                            placeholder="Contoh: X IPA 1">
                    </div>

                    <div class="mb-3">
                        <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                        <select class="form-select" id="wali_kelas_id" name="wali_kelas_id">
                            <option value="">-- Pilih Wali Kelas --</option>
                            <?php foreach ($data['guru'] as $g): ?>
                                <option value="<?= $g['id']; ?>">
                                    <?= $g['nama_lengkap']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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
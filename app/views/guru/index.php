<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-6">
            <button type="button" class="btn btn-primary tombolTambahDataGuru" data-bs-toggle="modal"
                data-bs-target="#formModalGuru">
                Tambah Data Guru
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Daftar Guru</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>L/P</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['guru'] as $guru): ?>
                            <tr>
                                <td>
                                    <?= $i++; ?>
                                </td>
                                <td>
                                    <?= $guru['nama_lengkap']; ?>
                                </td>
                                <td>
                                    <?= $guru['username']; ?>
                                </td>
                                <td>
                                    <?= $guru['jenis_kelamin']; ?>
                                </td>
                                <td>
                                    <a href="<?= BASEURL; ?>/guru/ubah/<?= $guru['id']; ?>"
                                        class="badge bg-success text-decoration-none float-start me-1 tampilModalUbahGuru"
                                        data-bs-toggle="modal" data-bs-target="#formModalGuru"
                                        data-id="<?= $guru['id']; ?>">ubah</a>
                                    <a href="<?= BASEURL; ?>/guru/hapus/<?= $guru['id']; ?>"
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
<div class="modal fade" id="formModalGuru" tabindex="-1" aria-labelledby="formModalLabelGuru" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabelGuru">Tambah Data Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/guru/tambah" method="post">
                    <input type="hidden" name="id" id="id_guru">

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap_guru" name="nama_lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username_guru" name="username" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password_guru" name="password"
                            placeholder="Kosongkan jika tidak ingin mengubah password / default: guru123">
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-select" id="jenis_kelamin_guru" name="jenis_kelamin">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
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
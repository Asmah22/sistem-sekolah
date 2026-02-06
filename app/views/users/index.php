<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-6">
            <button type="button" class="btn btn-primary tombolTambahDataUser" data-bs-toggle="modal"
                data-bs-target="#formModalUser">
                Tambah Data User
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Manajemen Users</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['users'] as $usr): ?>
                            <tr>
                                <td>
                                    <?= $i++; ?>
                                </td>
                                <td>
                                    <?= $usr['username']; ?>
                                </td>
                                <td>
                                    <?= $usr['nama_lengkap']; ?>
                                </td>
                                <td>
                                    <?= ucfirst($usr['role']); ?>
                                </td>
                                <td>
                                    <?= $usr['status']; ?>
                                </td>
                                <td>
                                    <a href="<?= BASEURL; ?>/users/ubah/<?= $usr['id']; ?>"
                                        class="badge bg-success text-decoration-none float-start me-1 tampilModalUbahUser"
                                        data-bs-toggle="modal" data-bs-target="#formModalUser"
                                        data-id="<?= $usr['id']; ?>">ubah</a>
                                    <a href="<?= BASEURL; ?>/users/hapus/<?= $usr['id']; ?>"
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
<div class="modal fade" id="formModalUser" tabindex="-1" aria-labelledby="formModalLabelUser" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabelUser">Tambah Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/users/tambah" method="post">
                    <input type="hidden" name="id" id="id_user">

                    <div class="mb-3">
                        <label for="username_user" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username_user" name="username" required>
                    </div>

                    <div class="mb-3">
                        <label for="password_user" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password_user" name="password"
                            placeholder="Kosongkan jika tidak ubah password">
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap_user" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap_user" name="nama_lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin_user" class="form-label">Jenis Kelamin</label>
                        <select class="form-select" id="jenis_kelamin_user" name="jenis_kelamin">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="role_user" class="form-label">Role</label>
                        <select class="form-select" id="role_user" name="role">
                            <option value="admin">Admin</option>
                            <option value="guru">Guru</option>
                            <option value="siswa">Siswa</option>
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
<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <?php if ($_SESSION['user']['role'] == 'admin'): ?>
            <div class="col-lg-6">
                <button type="button" class="btn btn-primary tombolTambahData" data-bs-toggle="modal"
                    data-bs-target="#formModal">
                    Tambah Data Siswa
                </button>
            </div>
        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Daftar Siswa</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Alamat</th>
                            <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['siswa'] as $sis): ?>
                            <tr>
                                <td>
                                    <?= $i++; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($sis['foto'] == 'default.jpg' || empty($sis['foto'])): ?>
                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($sis['nama_lengkap']); ?>&background=random"
                                            alt="<?= $sis['nama_lengkap']; ?>" width="40" height="40" class="rounded-circle">
                                    <?php else: ?>
                                        <img src="<?= BASEURL; ?>/img/siswa/<?= $sis['foto']; ?>"
                                            alt="<?= $sis['nama_lengkap']; ?>" width="40" height="40" class="rounded-circle">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $sis['nis']; ?>
                                </td>
                                <td>
                                    <?= $sis['nama_lengkap']; ?>
                                </td>
                                <td>
                                    <?= $sis['nama_kelas']; ?>
                                </td>
                                <td>
                                    <?= $sis['alamat']; ?>
                                </td>
                                <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                                    <td>
                                        <a href="<?= BASEURL; ?>/siswa/ubah/<?= $sis['id']; ?>"
                                            class="badge bg-success text-decoration-none float-start me-1 tampilModalUbah"
                                            data-bs-toggle="modal" data-bs-target="#formModal" data-id="<?= $sis['id']; ?>"
                                            data-nis="<?= htmlspecialchars($sis['nis'] ?? ''); ?>"
                                            data-nama="<?= htmlspecialchars($sis['nama_lengkap'] ?? ''); ?>"
                                            data-tempat="<?= htmlspecialchars($sis['tempat_lahir'] ?? ''); ?>"
                                            data-tanggal="<?= $sis['tanggal_lahir']; ?>"
                                            data-jeniskelamin="<?= $sis['jenis_kelamin']; ?>"
                                            data-alamat="<?= htmlspecialchars($sis['alamat'] ?? ''); ?>"
                                            data-telp="<?= htmlspecialchars($sis['no_telepon'] ?? ''); ?>"
                                            data-email="<?= htmlspecialchars($sis['email'] ?? ''); ?>"
                                            data-kelas="<?= $sis['kelas_id']; ?>" data-foto="<?= $sis['foto']; ?>">ubah</a>
                                        <a href="<?= BASEURL; ?>/siswa/hapus/<?= $sis['id']; ?>"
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
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabel">Tambah Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/siswa/tambah" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id">

                    <div class="mb-3">
                        <label for="nis" class="form-label">NIS</label>
                        <input type="number" class="form-control" id="nis" name="nis" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="no_telepon" class="form-label">No. Telepon</label>
                        <input type="text" class="form-control" id="no_telepon" name="no_telepon">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>

                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">Kelas</label>
                        <select class="form-select" id="kelas_id" name="kelas_id">
                            <?php foreach ($data['kelas'] as $kelas): ?>
                                <option value="<?= $kelas['id']; ?>">
                                    <?= $kelas['nama_kelas']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Siswa</label>
                        <input class="form-control" type="file" id="foto" name="foto" onchange="previewImg()">
                        <div class="mt-2 col-sm-4">
                            <img src="https://ui-avatars.com/api/?name=New+Student&background=random"
                                class="img-thumbnail img-preview" width="100">
                        </div>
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

<script>
    function previewImg() {
        const foto = document.querySelector('#foto');
        const imgPreview = document.querySelector('.img-preview');

        const fileFoto = new FileReader();
        fileFoto.readAsDataURL(foto.files[0]);

        fileFoto.onload = function (e) {
            imgPreview.src = e.target.result;
        }
    }
</script>
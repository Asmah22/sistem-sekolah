<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-6">
            <button type="button" class="btn btn-primary tombolTambahDataMapel" data-bs-toggle="modal"
                data-bs-target="#formModalMapel">
                Tambah Data Mata Pelajaran
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Daftar Mata Pelajaran</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Mapel</th>
                            <th>Tingkat</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['mapel'] as $mpl): ?>
                            <tr>
                                <td>
                                    <?= $i++; ?>
                                </td>
                                <td>
                                    <?= $mpl['kode_mapel']; ?>
                                </td>
                                <td>
                                    <?= $mpl['nama_mapel']; ?>
                                </td>
                                <td>
                                    <?= $mpl['tingkat']; ?>
                                </td>
                                <td>
                                    <?= ucfirst($mpl['kategori']); ?>
                                </td>
                                <td>
                                    <a href="<?= BASEURL; ?>/mapel/ubah/<?= $mpl['id']; ?>"
                                        class="badge bg-success text-decoration-none float-start me-1 tampilModalUbahMapel"
                                        data-bs-toggle="modal" data-bs-target="#formModalMapel"
                                        data-id="<?= $mpl['id']; ?>">ubah</a>
                                    <a href="<?= BASEURL; ?>/mapel/hapus/<?= $mpl['id']; ?>"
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
<div class="modal fade" id="formModalMapel" tabindex="-1" aria-labelledby="formModalLabelMapel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabelMapel">Tambah Data Mapel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/mapel/tambah" method="post">
                    <input type="hidden" name="id" id="id_mapel">

                    <div class="mb-3">
                        <label for="kode_mapel" class="form-label">Kode Mapel</label>
                        <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_mapel" class="form-label">Nama Mapel</label>
                        <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" required>
                    </div>

                    <div class="mb-3">
                        <label for="tingkat" class="form-label">Tingkat</label>
                        <select class="form-select" id="tingkat" name="tingkat">
                            <option value="X">X</option>
                            <option value="XI">XI</option>
                            <option value="XII">XII</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="kategori">
                            <option value="umum">Umum</option>
                            <option value="jurusan">Jurusan</option>
                            <option value="peminatan">Peminatan</option>
                            <option value="ekstrakurikuler">Ekstrakurikuler</option>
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
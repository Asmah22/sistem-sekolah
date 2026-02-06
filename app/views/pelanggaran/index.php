<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-6">
            <button type="button" class="btn btn-primary tombolTambahDataPelanggaran" data-bs-toggle="modal"
                data-bs-target="#formModalPelanggaran">
                Tambah Data Pelanggaran
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Daftar Pelanggaran Siswa</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa (NIS)</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Deskripsi</th>
                            <th>Poin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['pelanggaran'] as $plg): ?>
                            <tr>
                                <td>
                                    <?= $i++; ?>
                                </td>
                                <td>
                                    <?= $plg['tanggal']; ?>
                                </td>
                                <td>
                                    <?= $plg['nama_lengkap']; ?> (
                                    <?= $plg['nis']; ?>)
                                </td>
                                <td>
                                    <?= ucfirst($plg['jenis_pelanggaran']); ?>
                                </td>
                                <td>
                                    <?= $plg['deskripsi']; ?>
                                </td>
                                <td><span class="badge bg-danger">-
                                        <?= $plg['poin']; ?>
                                    </span></td>
                                <td>
                                    <a href="<?= BASEURL; ?>/pelanggaran/ubah/<?= $plg['id']; ?>"
                                        class="badge bg-success text-decoration-none float-start me-1 tampilModalUbahPelanggaran"
                                        data-bs-toggle="modal" data-bs-target="#formModalPelanggaran"
                                        data-id="<?= $plg['id']; ?>">ubah</a>
                                    <a href="<?= BASEURL; ?>/pelanggaran/hapus/<?= $plg['id']; ?>"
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
<div class="modal fade" id="formModalPelanggaran" tabindex="-1" aria-labelledby="formModalLabelPelanggaran"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabelPelanggaran">Tambah Data Pelanggaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/pelanggaran/tambah" method="post">
                    <input type="hidden" name="id" id="id_pelanggaran">

                    <div class="mb-3">
                        <label for="siswa_id_pelanggaran" class="form-label">Siswa</label>
                        <select class="form-select" id="siswa_id_pelanggaran" name="siswa_id" required>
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
                        <label for="tanggal_pelanggaran" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal_pelanggaran" name="tanggal" required
                            value="<?= date('Y-m-d'); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="jenis_pelanggaran" class="form-label">Jenis Pelanggaran</label>
                        <select class="form-select" id="jenis_pelanggaran" name="jenis_pelanggaran">
                            <option value="ringan">Ringan</option>
                            <option value="sedang">Sedang</option>
                            <option value="berat">Berat</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="poin_pelanggaran" class="form-label">Poin</label>
                        <input type="number" class="form-control" id="poin_pelanggaran_input" name="poin" required
                            min="0">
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
<div class="container mt-3">

    <div class="row">
        <div class="col-lg-6">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-6">
            <button type="button" class="btn btn-primary tombolTambahDataJadwal" data-bs-toggle="modal"
                data-bs-target="#formModalJadwal">
                Tambah Jadwal Pelajaran
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h3>Jadwal Pelajaran</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($data['jadwal'] as $jdw): ?>
                            <tr>
                                <td>
                                    <?= $i++; ?>
                                </td>
                                <td>
                                    <?= $jdw['hari']; ?>
                                </td>
                                <td>
                                    <?= $jdw['jam_mulai']; ?> -
                                    <?= $jdw['jam_selesai']; ?>
                                </td>
                                <td>
                                    <?= $jdw['nama_kelas']; ?>
                                </td>
                                <td>
                                    <?= $jdw['nama_mapel']; ?>
                                </td>
                                <td>
                                    <a href="<?= BASEURL; ?>/jadwal/ubah/<?= $jdw['id']; ?>"
                                        class="badge bg-success text-decoration-none float-start me-1 tampilModalUbahJadwal"
                                        data-bs-toggle="modal" data-bs-target="#formModalJadwal"
                                        data-id="<?= $jdw['id']; ?>">ubah</a>
                                    <a href="<?= BASEURL; ?>/jadwal/hapus/<?= $jdw['id']; ?>"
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
<div class="modal fade" id="formModalJadwal" tabindex="-1" aria-labelledby="formModalLabelJadwal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalLabelJadwal">Tambah Jadwal Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASEURL; ?>/jadwal/tambah" method="post">
                    <input type="hidden" name="id" id="id_jadwal">

                    <div class="mb-3">
                        <label for="kelas_id_jadwal" class="form-label">Kelas</label>
                        <select class="form-select" id="kelas_id_jadwal" name="kelas_id" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($data['kelas'] as $kls): ?>
                                <option value="<?= $kls['id']; ?>">
                                    <?= $kls['nama_kelas']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="mapel_id_jadwal" class="form-label">Mata Pelajaran</label>
                        <select class="form-select" id="mapel_id_jadwal" name="mapel_id" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            <?php foreach ($data['mapel'] as $mpl): ?>
                                <option value="<?= $mpl['id']; ?>">
                                    <?= $mpl['nama_mapel']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="hari_jadwal" class="form-label">Hari</label>
                        <select class="form-select" id="hari_jadwal" name="hari">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="sesi_jadwal" class="form-label">Sesi / Jam Ke-</label>
                        <select class="form-select" id="sesi_jadwal" name="sesi" required>
                            <option value="">-- Pilih Sesi --</option>
                            <?php foreach ($data['sesi'] as $s): ?>
                                <option value="<?= $s['sesi']; ?>">
                                    Sesi <?= $s['sesi']; ?> (<?= date('H:i', strtotime($s['jam_mulai'])); ?> -
                                    <?= date('H:i', strtotime($s['jam_selesai'])); ?>)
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
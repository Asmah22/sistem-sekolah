<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-lg-6">
            <h3>Laporan Presensi Siswa</h3>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/laporan/presensi" method="post" class="row g-3">
                        <div class="col-auto">
                            <label for="kelas_id" class="visually-hidden">Kelas</label>
                            <select class="form-select" name="kelas_id">
                                <option value="">-- Semua Kelas --</option>
                                <?php foreach ($data['kelas'] as $kls): ?>
                                    <option value="<?= $kls['id']; ?>" <?= ($data['filter']['kelas_id'] == $kls['id']) ? 'selected' : ''; ?>>
                                        <?= $kls['nama_kelas']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label for="tgl_awal" class="visually-hidden">Tanggal Awal</label>
                            <input type="date" class="form-control" name="tgl_awal"
                                value="<?= $data['filter']['tgl_awal']; ?>">
                        </div>
                        <div class="col-auto">
                            <span class="align-middle">s/d</span>
                        </div>
                        <div class="col-auto">
                            <label for="tgl_akhir" class="visually-hidden">Tanggal Akhir</label>
                            <input type="date" class="form-control" name="tgl_akhir"
                                value="<?= $data['filter']['tgl_akhir']; ?>">
                        </div>
                        <div class="col-auto">
                            <button type="submit" name="filter_presensi" class="btn btn-primary">Filter</button>
                        </div>
                        <div class="col-auto">
                            <button type="submit" formaction="<?= BASEURL; ?>/laporan/cetak_presensi"
                                formtarget="_blank" class="btn btn-success"><i class="fas fa-print"></i> Cetak /
                                PDF</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa (NIS)</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['absensi'])): ?>
                            <tr>
                                <td colspan="6" class="text-center">Data tidak ditemukan pada rentang tanggal tersebut.</td>
                            </tr>
                        <?php else: ?>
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
                                        <?= $abs['nama_kelas']; ?>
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
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
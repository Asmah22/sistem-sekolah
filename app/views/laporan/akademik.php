<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-lg-6">
            <h3>Laporan Akademik Siswa</h3>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/laporan/akademik" method="post" class="row g-3">
                        <div class="col-auto">
                            <label for="kelas_id" class="visually-hidden">Kelas</label>
                            <select class="form-select" name="kelas_id">
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($data['kelas'] as $kls): ?>
                                    <option value="<?= $kls['id']; ?>" <?= ($data['filter']['kelas_id'] == $kls['id']) ? 'selected' : ''; ?>>
                                        <?= $kls['nama_kelas']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <label for="siswa_id" class="visually-hidden">Siswa</label>
                            <select class="form-select" name="siswa_id">
                                <option value="">-- Semua Siswa --</option>
                                <?php foreach ($data['siswa_list'] as $sw): ?>
                                    <option value="<?= $sw['id']; ?>" <?= ($data['filter']['siswa_id'] == $sw['id']) ? 'selected' : ''; ?>>
                                        <?= $sw['nama_lengkap']; ?> (
                                        <?= $sw['nis']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" name="filter_akademik" class="btn btn-primary">Filter</button>
                        </div>
                        <div class="col-auto">
                            <button type="submit" formaction="<?= BASEURL; ?>/laporan/cetak_akademik"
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
                    <thead class="table-dark text-center align-middle">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Nama Siswa (NIS)</th>
                            <th rowspan="2">Kelas</th>
                            <th colspan="4" class="bg-secondary">Absensi</th>
                            <th rowspan="2">Prestasi (Poin)</th>
                            <th rowspan="2">Pelanggaran (Poin)</th>
                        </tr>
                        <tr>
                            <th class="bg-success text-white">H</th>
                            <th class="bg-warning text-dark">S</th>
                            <th class="bg-info text-dark">I</th>
                            <th class="bg-danger text-white">A</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['rekap'])): ?>
                            <tr>
                                <td colspan="9" class="text-center">Data tidak ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; ?>
                            <?php foreach ($data['rekap'] as $r): ?>
                                <tr>
                                    <td>
                                        <?= $i++; ?>
                                    </td>
                                    <td>
                                        <?= $r['nama_lengkap']; ?> (
                                        <?= $r['nis']; ?>)
                                    </td>
                                    <td>
                                        <?= $r['nama_kelas']; ?>
                                    </td>
                                    <td class="text-center">
                                        <?= $r['hadir']; ?>
                                    </td>
                                    <td class="text-center">
                                        <?= $r['sakit']; ?>
                                    </td>
                                    <td class="text-center">
                                        <?= $r['izin']; ?>
                                    </td>
                                    <td class="text-center">
                                        <?= $r['alpa']; ?>
                                    </td>
                                    <td class="text-center fw-bold text-success">
                                        <?= $r['total_prestasi']; ?>
                                    </td>
                                    <td class="text-center fw-bold text-danger">
                                        <?= $r['total_pelanggaran']; ?>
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
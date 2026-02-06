<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-lg-6">
            <h3>Laporan Prestasi Siswa</h3>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/laporan/prestasi" method="post" class="row g-3">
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
                            <label for="tingkat" class="visually-hidden">Tingkat</label>
                            <select class="form-select" name="tingkat">
                                <option value="">-- Semua Tingkat --</option>
                                <option value="sekolah" <?= ($data['filter']['tingkat'] == 'sekolah') ? 'selected' : ''; ?>>Sekolah</option>
                                <option value="kecamatan" <?= ($data['filter']['tingkat'] == 'kecamatan') ? 'selected' : ''; ?>>Kecamatan</option>
                                <option value="kota" <?= ($data['filter']['tingkat'] == 'kota') ? 'selected' : ''; ?>
                                    >Kota/Kabupaten</option>
                                <option value="provinsi" <?= ($data['filter']['tingkat'] == 'provinsi') ? 'selected' : ''; ?>>Provinsi</option>
                                <option value="nasional" <?= ($data['filter']['tingkat'] == 'nasional') ? 'selected' : ''; ?>>Nasional</option>
                                <option value="internasional" <?= ($data['filter']['tingkat'] == 'internasional') ? 'selected' : ''; ?>>Internasional</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" name="filter_prestasi" class="btn btn-primary">Filter</button>
                        </div>
                        <div class="col-auto">
                            <button type="submit" formaction="<?= BASEURL; ?>/laporan/cetak_prestasi"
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
                            <th>Nama Prestasi</th>
                            <th>Jenis</th>
                            <th>Tingkat</th>
                            <th>Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['prestasi'])): ?>
                            <tr>
                                <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; ?>
                            <?php foreach ($data['prestasi'] as $p): ?>
                                <tr>
                                    <td>
                                        <?= $i++; ?>
                                    </td>
                                    <td>
                                        <?= $p['tanggal']; ?>
                                    </td>
                                    <td>
                                        <?= $p['nama_lengkap']; ?> (
                                        <?= $p['nis']; ?>)
                                    </td>
                                    <td>
                                        <?= $p['nama_prestasi']; ?>
                                    </td>
                                    <td>
                                        <?= ucfirst($p['jenis_prestasi']); ?>
                                    </td>
                                    <td>
                                        <?= ucfirst($p['tingkat']); ?>
                                    </td>
                                    <td class="text-end">
                                        <?= $p['poin']; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-secondary fw-bold">
                                <td colspan="6" class="text-end">Total Poin Prestasi</td>
                                <td class="text-end">
                                    <?= $data['total_poin']; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
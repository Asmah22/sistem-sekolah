<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-lg-6">
            <h3>Laporan Pelanggaran Siswa</h3>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/laporan/pelanggaran" method="post" class="row g-3">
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
                            <button type="submit" name="filter_pelanggaran" class="btn btn-primary">Filter</button>
                        </div>
                        <div class="col-auto">
                            <button type="submit" formaction="<?= BASEURL; ?>/laporan/cetak_pelanggaran"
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
                            <th>Jenis Pelanggaran</th>
                            <th>Deskripsi</th>
                            <th>Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['pelanggaran'])): ?>
                            <tr>
                                <td colspan="7" class="text-center">Data tidak ditemukan pada rentang tanggal tersebut.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; ?>
                            <?php foreach ($data['pelanggaran'] as $p): ?>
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
                                        <?= $p['nama_kelas']; ?>
                                    </td>
                                    <td>
                                        <?= ucfirst($p['jenis_pelanggaran']); ?>
                                    </td>
                                    <td>
                                        <?= $p['deskripsi']; ?>
                                    </td>
                                    <td class="text-end">
                                        <?= $p['poin']; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-secondary fw-bold">
                                <td colspan="6" class="text-end">Total Poin Keseluruhan</td>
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
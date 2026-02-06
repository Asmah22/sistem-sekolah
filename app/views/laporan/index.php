<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-lg-6">
            <h3>Laporan Data Siswa</h3>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/laporan" method="post" class="row g-3">
                        <div class="col-auto">
                            <select class="form-select" name="kelas_id">
                                <option value="">-- Semua Kelas --</option>
                                <?php foreach ($data['kelas'] as $kls): ?>
                                    <option value="<?= $kls['id']; ?>" <?= ($data['kelas_terpilih'] == $kls['id']) ? 'selected' : ''; ?>>
                                        <?= $kls['nama_kelas']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" name="filter_kelas" class="btn btn-primary">Filter</button>
                        </div>
                        <div class="col-auto">
                            <!-- Helper form for printing with params -->
                            <button type="submit" formaction="<?= BASEURL; ?>/laporan/cetak" formtarget="_blank"
                                class="btn btn-success"><i class="fas fa-print"></i> Cetak / PDF</button>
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
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th>Alamat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['siswa'])): ?>
                            <tr>
                                <td colspan="7" class="text-center">Data tidak ditemukan</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; ?>
                            <?php foreach ($data['siswa'] as $sw): ?>
                                <tr>
                                    <td>
                                        <?= $i++; ?>
                                    </td>
                                    <td>
                                        <?= $sw['nis']; ?>
                                    </td>
                                    <td>
                                        <?= $sw['nama_lengkap']; ?>
                                    </td>
                                    <td>
                                        <?= ($sw['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?>
                                    </td>
                                    <td>
                                        <?= $sw['nama_kelas']; ?>
                                    </td>
                                    <td>
                                        <?= $sw['alamat']; ?>
                                    </td>
                                    <td>
                                        <?= ucfirst($sw['status']); ?>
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
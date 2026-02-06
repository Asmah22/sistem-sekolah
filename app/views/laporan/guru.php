<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-lg-6">
            <h3>Laporan Data Guru</h3>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/laporan/cetak_guru" method="post" target="_blank">
                        <button type="submit" class="btn btn-success"><i class="fas fa-print"></i> Cetak / PDF</button>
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
                            <th>Username / NIP</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Mata Pelajaran Diampu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['guru'])): ?>
                            <tr>
                                <td colspan="6" class="text-center">Data tidak ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; ?>
                            <?php foreach ($data['guru'] as $g): ?>
                                <tr>
                                    <td>
                                        <?= $i++; ?>
                                    </td>
                                    <td>
                                        <?= $g['username']; ?>
                                    </td>
                                    <td>
                                        <?= $g['nama_lengkap']; ?>
                                    </td>
                                    <td>
                                        <?= ($g['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?>
                                    </td>
                                    <td>
                                        <?= !empty($g['mapel_diampu']) ? $g['mapel_diampu'] : '-'; ?>
                                    </td>
                                    <td>
                                        <?= ucfirst($g['status']); ?>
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
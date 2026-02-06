<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pelanggaran Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-4">
        <div class="text-center mb-5">
            <h2>SISTEM MANAJEMEN SEKOLAH</h2>
            <h4>Laporan Pelanggaran Siswa</h4>
            <p>
                Periode:
                <?= $data['filter']['tgl_awal']; ?> s/d
                <?= $data['filter']['tgl_akhir']; ?>
            </p>
            <hr>
        </div>

        <table class="table table-bordered">
            <thead>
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
                        <td colspan="7" class="text-center">Data tidak ditemukan.</td>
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
                    <tr class="fw-bold">
                        <td colspan="6" class="text-end">Total Poin</td>
                        <td class="text-end">
                            <?= $data['total_poin']; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-5 float-end text-center" style="width: 200px;">
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            <br><br><br>
            <p>___________________</p>
        </div>
    </div>

    <script>
        window.print();
    </script>

</body>

</html>
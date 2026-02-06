<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Akademik Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }

            @page {
                size: landscape;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid mt-4">
        <div class="text-center mb-5">
            <h2>SISTEM MANAJEMEN SEKOLAH</h2>
            <h4>Laporan Rekap Akademik Siswa</h4>
            <hr>
        </div>

        <table class="table table-bordered">
            <thead class="text-center align-middle">
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">Nama Siswa (NIS)</th>
                    <th rowspan="2">Kelas</th>
                    <th colspan="4">Absensi</th>
                    <th rowspan="2">Prestasi (Poin)</th>
                    <th rowspan="2">Pelanggaran (Poin)</th>
                </tr>
                <tr>
                    <th>H</th>
                    <th>S</th>
                    <th>I</th>
                    <th>A</th>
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
                            <td class="text-center">
                                <?= $r['total_prestasi']; ?>
                            </td>
                            <td class="text-center">
                                <?= $r['total_pelanggaran']; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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
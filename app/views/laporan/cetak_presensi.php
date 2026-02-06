<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Presensi Siswa</title>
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
            <h4>Laporan Presensi Siswa</h4>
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
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['absensi'])): ?>
                    <tr>
                        <td colspan="6" class="text-center">Data tidak ditemukan.</td>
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
                                <?= $abs['status']; ?>
                            </td>
                            <td>
                                <?= $abs['keterangan']; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Summary Count could go here -->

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
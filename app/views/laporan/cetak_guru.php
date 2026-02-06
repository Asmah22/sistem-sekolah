<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Data Guru</title>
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
            <h4>Laporan Data Guru</h4>
            <hr>
        </div>

        <table class="table table-bordered">
            <thead>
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
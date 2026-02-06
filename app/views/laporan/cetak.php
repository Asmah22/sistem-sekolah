<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Data Siswa</title>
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
            <h4>Laporan Data Siswa</h4>
            <p>
                <?= $data['kelas_info']; ?>
            </p>
            <hr>
        </div>

        <table class="table table-bordered">
            <thead>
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
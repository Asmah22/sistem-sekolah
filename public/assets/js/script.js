$(function () {
    // Siswa Logic
    $('.tombolTambahData').on('click', function () {
        $('#formModalLabel').html('Tambah Data Siswa');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#formModal .modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/siswa/tambah');

        $('#nis').val('');
        $('#nama_lengkap').val('');
        $('#tempat_lahir').val('');
        $('#tanggal_lahir').val('');
        $('#jenis_kelamin').val('L');
        $('#alamat').val('');
        $('#no_telepon').val('');
        $('#email').val('');
        $('#kelas_id').val('');
        $('#id').val('');
        // Reset photo preview
        $('.img-preview').attr('src', 'http://localhost/sistem-sekolah/public/img/siswa/default.jpg');
    });

    $('.tampilModalUbah').on('click', function () {
        $('#formModalLabel').html('Ubah Data Siswa');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('#formModal .modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/siswa/ubah');

        const id = $(this).data('id');
        const nis = $(this).data('nis');
        const nama = $(this).data('nama');
        const tempat = $(this).data('tempat');
        const tanggal = $(this).data('tanggal');
        const jenisKelamin = $(this).data('jeniskelamin');
        const alamat = $(this).data('alamat');
        const telp = $(this).data('telp');
        const email = $(this).data('email');
        const kelas = $(this).data('kelas');
        const foto = $(this).data('foto');

        $('#id').val(id);
        $('#nis').val(nis);
        $('#nama_lengkap').val(nama);
        $('#tempat_lahir').val(tempat);
        $('#tanggal_lahir').val(tanggal);
        $('#jenis_kelamin').val(jenisKelamin);
        $('#alamat').val(alamat);
        $('#no_telepon').val(telp);
        $('#email').val(email);
        $('#kelas_id').val(kelas);

        // Photo Preview Logic
        if (foto && foto !== 'default.jpg') {
            $('.img-preview').attr('src', 'http://localhost/sistem-sekolah/public/img/siswa/' + foto);
        } else {
            // Use UI Avatars based on the name we just retrieved
            $('.img-preview').attr('src', 'https://ui-avatars.com/api/?name=' + encodeURIComponent(nama) + '&background=random');
        }
    });


    // Guru Logic
    $('.tombolTambahDataGuru').on('click', function () {
        $('#formModalLabelGuru').html('Tambah Data Guru');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#nama_lengkap_guru').val('');
        $('#username_guru').val('');
        $('#password_guru').val('');
        $('#jenis_kelamin_guru').val('L');
        $('#id_guru').val('');
    });

    $('.tampilModalUbahGuru').on('click', function () {
        $('#formModalLabelGuru').html('Ubah Data Guru');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('.modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/guru/ubah');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/sistem-sekolah/public/guru/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nama_lengkap_guru').val(data.nama_lengkap);
                $('#username_guru').val(data.username);
                $('#jenis_kelamin_guru').val(data.jenis_kelamin);
                $('#id_guru').val(data.id);
            }
        });
    });

    // Kelas Logic
    $('.tombolTambahDataKelas').on('click', function () {
        $('#formModalLabelKelas').html('Tambah Data Kelas');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#nama_kelas').val('');
        $('#wali_kelas_id').val('');
        $('#id_kelas').val('');
    });

    $('.tampilModalUbahKelas').on('click', function () {
        $('#formModalLabelKelas').html('Ubah Data Kelas');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('.modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/kelas/ubah');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/sistem-sekolah/public/kelas/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#nama_kelas').val(data.nama_kelas);
                $('#wali_kelas_id').val(data.wali_kelas_id);
                $('#id_kelas').val(data.id);
            }
        });
    });

    // Mapel Logic
    $('.tombolTambahDataMapel').on('click', function () {
        $('#formModalLabelMapel').html('Tambah Data Mapel');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#kode_mapel').val('');
        $('#nama_mapel').val('');
        $('#tingkat').val('X');
        $('#kategori').val('umum');
        $('#id_mapel').val('');
    });

    $('.tampilModalUbahMapel').on('click', function () {
        $('#formModalLabelMapel').html('Ubah Data Mapel');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('.modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/mapel/ubah');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/sistem-sekolah/public/mapel/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#kode_mapel').val(data.kode_mapel);
                $('#nama_mapel').val(data.nama_mapel);
                $('#tingkat').val(data.tingkat);
                $('#kategori').val(data.kategori);
                $('#id_mapel').val(data.id);
            }
        });
    });

    // Prestasi Logic
    $('.tombolTambahDataPrestasi').on('click', function () {
        $('#formModalLabelPrestasi').html('Tambah Data Prestasi');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#siswa_id_prestasi').val('');
        $('#tanggal_prestasi').val('');
        $('#jenis_prestasi').val('akademik');
        $('#nama_prestasi').val('');
        $('#tingkat_prestasi').val('sekolah');
        $('#poin_prestasi_input').val('');
        $('#id_prestasi').val('');
    });

    $('.tampilModalUbahPrestasi').on('click', function () {
        $('#formModalLabelPrestasi').html('Ubah Data Prestasi');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('.modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/prestasi/ubah');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/sistem-sekolah/public/prestasi/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#siswa_id_prestasi').val(data.siswa_id);
                $('#tanggal_prestasi').val(data.tanggal);
                $('#jenis_prestasi').val(data.jenis_prestasi);
                $('#nama_prestasi').val(data.nama_prestasi);
                $('#tingkat_prestasi').val(data.tingkat);
                $('#poin_prestasi_input').val(data.poin);
                $('#id_prestasi').val(data.id);
            }
        });
    });

    // Pelanggaran Logic
    $('.tombolTambahDataPelanggaran').on('click', function () {
        $('#formModalLabelPelanggaran').html('Tambah Data Pelanggaran');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#siswa_id_pelanggaran').val('');
        $('#tanggal_pelanggaran').val('');
        $('#jenis_pelanggaran').val('ringan');
        $('#deskripsi').val('');
        $('#poin_pelanggaran_input').val('');
        $('#id_pelanggaran').val('');
    });

    $('.tampilModalUbahPelanggaran').on('click', function () {
        $('#formModalLabelPelanggaran').html('Ubah Data Pelanggaran');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('.modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/pelanggaran/ubah');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/sistem-sekolah/public/pelanggaran/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#siswa_id_pelanggaran').val(data.siswa_id);
                $('#tanggal_pelanggaran').val(data.tanggal);
                $('#jenis_pelanggaran').val(data.jenis_pelanggaran);
                $('#deskripsi').val(data.deskripsi);
                $('#poin_pelanggaran_input').val(data.poin);
                $('#id_pelanggaran').val(data.id);
            }
        });
    });

    // Absensi Logic
    $('.tombolTambahDataAbsensi').on('click', function () {
        $('#formModalLabelAbsensi').html('Tambah Data Absensi');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#siswa_id_absensi').val('');
        $('#tanggal_absensi').val('');
        $('#status_absensi').val('Hadir');
        $('#keterangan_absensi').val('');
        $('#id_absensi').val('');
    });

    $('.tampilModalUbahAbsensi').on('click', function () {
        $('#formModalLabelAbsensi').html('Ubah Data Absensi');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('.modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/absensi/ubah');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/sistem-sekolah/public/absensi/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#siswa_id_absensi').val(data.siswa_id);
                $('#tanggal_absensi').val(data.tanggal);
                $('#status_absensi').val(data.status);
                $('#keterangan_absensi').val(data.keterangan);
                $('#id_absensi').val(data.id);
            }
        });
    });

    // Jadwal Logic
    $('.tombolTambahDataJadwal').on('click', function () {
        $('#formModalLabelJadwal').html('Tambah Jadwal Pelajaran');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#kelas_id_jadwal').val('');
        $('#mapel_id_jadwal').val('');
        $('#hari_jadwal').val('Senin');
        $('#sesi_jadwal').val('');
        $('#id_jadwal').val('');
    });

    $('.tampilModalUbahJadwal').on('click', function () {
        $('#formModalLabelJadwal').html('Ubah Jadwal Pelajaran');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('.modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/jadwal/ubah');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/sistem-sekolah/public/jadwal/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#kelas_id_jadwal').val(data.kelas_id);
                $('#mapel_id_jadwal').val(data.mapel_id);
                $('#hari_jadwal').val(data.hari);
                $('#sesi_jadwal').val(data.sesi);
                $('#id_jadwal').val(data.id);
            }
        });
    });

    // Users Logic
    $('.tombolTambahDataUser').on('click', function () {
        $('#formModalLabelUser').html('Tambah Data User');
        $('.modal-footer button[type=submit]').html('Tambah Data');
        $('#username_user').val('');
        $('#password_user').attr('required', true);
        $('#password_user').val('');
        $('#nama_lengkap_user').val('');
        $('#jenis_kelamin_user').val('L');
        $('#role_user').val('siswa');
        $('#id_user').val('');
    });

    $('.tampilModalUbahUser').on('click', function () {
        $('#formModalLabelUser').html('Ubah Data User');
        $('.modal-footer button[type=submit]').html('Ubah Data');
        $('.modal-body form').attr('action', 'http://localhost/sistem-sekolah/public/users/ubah');
        $('#password_user').removeAttr('required');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/sistem-sekolah/public/users/getubah',
            data: { id: id },
            method: 'post',
            dataType: 'json',
            success: function (data) {
                $('#username_user').val(data.username);
                $('#password_user').val('');
                $('#nama_lengkap_user').val(data.nama_lengkap);
                $('#jenis_kelamin_user').val(data.jenis_kelamin);
                $('#role_user').val(data.role);
                $('#id_user').val(data.id);
            }
        });
    });
});

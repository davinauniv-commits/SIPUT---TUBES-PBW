<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transaksi Peminjaman | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css?v=3') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #f5f7fb;
            color: #26364a;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px 30px;
        }

        /* TOPBAR */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 28px;
        }

        .staff-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .staff-profile > i {
            font-size: 30px;
            color: #102b50;
        }

        .staff-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .staff-info strong {
            font-size: 14px;
            font-weight: 700;
            color: #102b50;
        }

        .staff-info span {
            font-size: 12px;
            color: #758092;
        }

        /* HEADER */

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            color: #102b50;
            font-size: 25px;
            font-weight: 800;
        }

        .page-header p {
            margin: 0;
            color: #758092;
            font-size: 14px;
        }

        /* CARD */

        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(16, 43, 80, .06);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf0f5;
            color: #102b50;
            font-size: 17px;
            font-weight: 700;
        }

        .card-title i {
            color: #d5ad49;
        }

        /* FORM */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: #26364a;
            font-size: 13px;
            font-weight: 700;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 43px;
            padding: 0 13px;
            border: 1px solid #dce2eb;
            border-radius: 7px;
            background: #fff;
            color: #26364a;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #102b50;
            box-shadow: 0 0 0 3px rgba(16, 43, 80, .08);
        }

        .form-group input[type="file"] {
            padding: 9px;
            height: auto;
            min-height: 43px;
        }

        .form-group small {
            color: #758092;
            font-size: 11px;
        }

        /* SEARCH SELECT */

        .search-select {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .search-select .search-input {
            height: 40px;
            padding-left: 36px;
            background:
                #fff
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='17' height='17' viewBox='0 0 24 24' fill='none' stroke='%23758092' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cpath d='m20 20-4-4'/%3E%3C/svg%3E")
                no-repeat 12px center;
        }

        .search-select select {
            cursor: pointer;
        }

        .search-select select option {
            padding: 8px;
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 23px;
            padding: 12px 21px;
            border: none;
            border-radius: 7px;
            background: #102b50;
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-submit:hover {
            background: #1b416f;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            color: #176b3a;
            background: #e8f7ee;
            border: 1px solid #b9e7ca;
        }

        .alert-error {
            color: #a32929;
            background: #fff0f0;
            border: 1px solid #f3c5c5;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .data-table th {
            padding: 13px 14px;
            background: #f5f7fb;
            color: #102b50;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .data-table td {
            padding: 14px;
            border-bottom: 1px solid #edf0f5;
            color: #4b586a;
            font-size: 12px;
            vertical-align: middle;
        }

        .data-table tbody tr:hover {
            background: #fafbfd;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e8f1ff;
            color: #24538c;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .empty-data {
            padding: 25px !important;
            text-align: center;
            color: #8993a1 !important;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .content-card {
                padding: 18px;
            }

            .page-header h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="staff-profile">
                <i class="fa-solid fa-circle-user"></i>

                <div class="staff-info">
                    <strong>
                        <?= esc(session()->get('nama') ?? 'Petugas') ?>
                    </strong>
                    <span>Petugas</span>
                </div>
            </div>
        </div>

        <!-- HEADER -->
        <div class="page-header">
            <h1>Transaksi Peminjaman</h1>
            <p>Kelola transaksi peminjaman buku dan jaminan KTM mahasiswa.</p>
        </div>

        <!-- ALERT -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <!-- FORM PEMINJAMAN -->
        <section class="content-card">

            <h2 class="card-title">
                <i class="fa-solid fa-book-open"></i>
                Form Peminjaman Buku
            </h2>

            <form
                action="<?= base_url('petugas/peminjaman/simpan') ?>"
                method="post"
                enctype="multipart/form-data"
            >

                <?= csrf_field() ?>

                <div class="form-grid">

                    <!-- MAHASISWA -->
                    <div class="form-group">

                        <label for="cari_mahasiswa">
                            Pilih Mahasiswa
                        </label>

                        <div class="search-select">

                            <input
                                type="text"
                                id="cari_mahasiswa"
                                class="search-input"
                                placeholder="Cari nama, NIM, atau prodi mahasiswa..."
                                autocomplete="off"
                            >

                            <select
                                name="id_mahasiswa"
                                id="id_mahasiswa"
                                required
                            >
                                <option value="">-- Pilih Mahasiswa --</option>

                                <?php foreach ($mahasiswa as $m) : ?>
                                    <option
                                        value="<?= esc($m['id_pengguna']) ?>"
                                        data-search="<?= esc(strtolower(
                                            $m['nama'] . ' ' .
                                            $m['nim'] . ' ' .
                                            $m['prodi']
                                        )) ?>"
                                    >
                                        <?= esc($m['nama']) ?>
                                        - <?= esc($m['nim']) ?>
                                        (<?= esc($m['prodi']) ?>)
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <small>
                            Ketik nama, NIM, atau program studi untuk mencari mahasiswa.
                        </small>
                    </div>

                    <!-- BUKU -->
                    <div class="form-group">

                        <label for="cari_buku">
                            Pilih Buku
                        </label>

                        <div class="search-select">

                            <input
                                type="text"
                                id="cari_buku"
                                class="search-input"
                                placeholder="Cari judul atau pengarang buku..."
                                autocomplete="off"
                            >

                            <select
                                name="id_buku"
                                id="id_buku"
                                required
                            >
                                <option value="">-- Pilih Buku --</option>

                                <?php foreach ($buku as $b) : ?>
                                    <option
                                        value="<?= esc($b['id_buku']) ?>"
                                        data-search="<?= esc(strtolower(
                                            $b['judul'] . ' ' .
                                            $b['pengarang']
                                        )) ?>"
                                    >
                                        <?= esc($b['judul']) ?>
                                        - <?= esc($b['pengarang']) ?>
                                        (Stok: <?= esc($b['jumlah_tersedia']) ?>)
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <small>
                            Hanya buku dengan stok tersedia yang ditampilkan.
                        </small>
                    </div>

                    <!-- TANGGAL -->
                    <div class="form-group">

                        <label for="tgl_pinjam">
                            Tanggal Peminjaman
                        </label>

                        <input
                            type="date"
                            name="tgl_pinjam"
                            id="tgl_pinjam"
                            value="<?= esc(old('tgl_pinjam') ?: date('Y-m-d')) ?>"
                            max="<?= date('Y-m-d') ?>"
                            required
                        >
                    </div>

                    <!-- DURASI -->
                    <div class="form-group">

                        <label for="durasi">
                            Lama Peminjaman
                        </label>

                        <select name="durasi" id="durasi" required>
                            <option value="3" <?= old('durasi') == '3' ? 'selected' : '' ?>>
                                3 Hari
                            </option>
                            <option value="7" <?= old('durasi') == '7' ? 'selected' : '' ?>>
                                7 Hari
                            </option>
                            <option value="14" <?= old('durasi') == '14' ? 'selected' : '' ?>>
                                14 Hari
                            </option>
                            <option value="30" <?= old('durasi') == '30' ? 'selected' : '' ?>>
                                30 Hari
                            </option>
                        </select>

                        <small>
                            Maksimal lama peminjaman adalah 30 hari.
                        </small>
                    </div>

                    <!-- FOTO KTM -->
                    <div class="form-group full">

                        <label for="file_ktm">
                            Foto KTM sebagai Jaminan
                        </label>

                        <input
                            type="file"
                            name="file_ktm"
                            id="file_ktm"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            required
                        >

                        <small>
                            Unggah foto KTM mahasiswa. Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                        </small>
                    </div>

                </div>

                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Peminjaman
                </button>

            </form>

        </section>

        <!-- RIWAYAT PEMINJAMAN -->
        <section class="content-card">

            <h2 class="card-title">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Riwayat Peminjaman
            </h2>

            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Peminjaman</th>
                            <th>Mahasiswa</th>
                            <th>NIM</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($riwayat)) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($riwayat as $r) : ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        #<?= esc($r['id_peminjaman']) ?>
                                    </td>

                                    <td>
                                        <?= esc($r['nama_mahasiswa']) ?>
                                    </td>

                                    <td>
                                        <?= esc($r['nim']) ?>
                                    </td>

                                    <td>
                                        <?= esc($r['daftar_buku'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc(date('d-m-Y', strtotime($r['tgl_pinjam']))) ?>
                                    </td>

                                    <td>
                                        <?= esc(date('d-m-Y', strtotime($r['tgl_jatuh_tempo']))) ?>
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?= esc($r['status']) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="8" class="empty-data">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <br><br>
                                    Belum ada data peminjaman.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

<script>
    // =====================================
    // PENCARIAN MAHASISWA
    // =====================================

    function aktifkanPencarian(inputId, selectId) {
        const input = document.getElementById(inputId);
        const select = document.getElementById(selectId);

        if (!input || !select) return;

        const semuaOption = Array.from(select.options);

        input.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();

            semuaOption.forEach(function (option, index) {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }

                const teks = option.dataset.search || option.textContent.toLowerCase();

                option.hidden = !teks.includes(keyword);
            });

            // Reset pilihan jika pilihan sebelumnya tidak cocok
            const pilihan = select.options[select.selectedIndex];

            if (pilihan && pilihan.hidden) {
                select.value = '';
            }
        });

        // Kosongkan pencarian setelah memilih
        select.addEventListener('change', function () {
            if (this.value !== '') {
                input.value = '';
                semuaOption.forEach(function (option) {
                    option.hidden = false;
                });
            }
        });
    }

    aktifkanPencarian('cari_mahasiswa', 'id_mahasiswa');
    aktifkanPencarian('cari_buku', 'id_buku');

    // =====================================
    // VALIDASI UKURAN DAN FORMAT KTM
    // =====================================

    document.getElementById('file_ktm').addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        const formatDiizinkan = [
            'image/jpeg',
            'image/png'
        ];

        if (!formatDiizinkan.includes(file.type)) {
            alert('Foto KTM harus berformat JPG, JPEG, atau PNG.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto KTM maksimal 2 MB.');
            this.value = '';
        }
    });
</script>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

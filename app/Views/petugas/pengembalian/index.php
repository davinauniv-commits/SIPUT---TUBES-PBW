<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengembalian Buku | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css?v=3') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f6f8;
            color: #26364a;
            overflow-x: hidden;
        }

        .dashboard-wrapper {
            display: flex;
            align-items: stretch;
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            min-width: 245px;
            min-height: 100vh;
            flex-shrink: 0;
        }

        /* KONTEN UTAMA */
        .main-content {
            flex: 1;
            min-width: 0;
            min-height: 100vh;
            padding: 25px 30px 40px;
            overflow-x: hidden;
        }

        /* TOPBAR */
        .topbar {
            width: 100%;
            min-height: 65px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin: 0 0 25px;
            padding: 0;
        }

        .staff-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .staff-profile > i {
            font-size: 27px;
            color: #102b50;
            flex-shrink: 0;
        }

        .staff-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .staff-info strong {
            color: #102b50;
            font-size: 13px;
            font-weight: 700;
        }

        .staff-info span {
            color: #758092;
            font-size: 11px;
        }

        /* HEADER */
        .page-header {
            width: 100%;
            margin: 0 0 25px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            color: #102b50;
            font-size: 24px;
            font-weight: 800;
        }

        .page-header p {
            margin: 0;
            color: #758092;
            font-size: 13px;
        }

        /* KARTU */
        .content-card {
            width: 100%;
            min-width: 0;
            background: #fff;
            border: 1px solid #e8edf3;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #102b50;
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 18px;
        }

        .card-title i {
            color: #d5ad49;
        }

        /* PENCARIAN */
        .search-box {
            width: 100%;
            max-width: 420px;
            height: 42px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #dce2e9;
            border-radius: 8px;
            padding: 0 13px;
            margin-bottom: 15px;
            background: #fff;
        }

        .search-box i {
            color: #8993a2;
            font-size: 13px;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: #26364a;
            background: transparent;
        }

        .total-info {
            color: #758092;
            font-size: 12px;
            margin: 0 0 16px;
        }

        .total-info strong {
            color: #102b50;
            font-weight: 800;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .data-table th {
            background: #edf2fb;
            color: #102b50;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            padding: 14px 12px;
            white-space: nowrap;
        }

        .data-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f3;
            font-size: 11px;
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .student-name,
        .student-nim {
            display: block;
        }

        .student-name {
            color: #102b50;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .student-nim {
            color: #8993a2;
            font-size: 10px;
        }

        .book-name {
            min-width: 150px;
            max-width: 230px;
            color: #39485b;
            line-height: 1.6;
        }

        .date-text {
            white-space: nowrap;
            color: #526176;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-late {
            background: #fdeaea;
            color: #a52c2c;
        }

        .status-normal {
            background: #e6f5eb;
            color: #17683e;
        }

        /* FORM */
        .return-form {
            display: flex;
            flex-direction: column;
            gap: 9px;
            min-width: 175px;
        }

        .return-form select,
        .return-form textarea {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #dce2e9;
            border-radius: 7px;
            font-family: inherit;
            font-size: 11px;
            outline: none;
            background: #fff;
        }

        .return-form select:focus,
        .return-form textarea:focus {
            border-color: #102b50;
        }

        .return-form textarea {
            resize: vertical;
            min-height: 58px;
        }

        .btn-submit {
            width: 100%;
            background: #102b50;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 10px 12px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-submit:hover {
            background: #1b426f;
        }

        /* ALERT */
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            background: #e6f5eb;
            color: #17683e;
        }

        .alert-error {
            background: #fdeaea;
            color: #a52c2c;
        }

        /* DATA KOSONG */
        .empty-data {
            padding: 40px 15px !important;
            text-align: center;
            color: #8993a2;
        }

        .empty-data i {
            display: block;
            color: #24945b;
            font-size: 25px;
            margin-bottom: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .sidebar {
                width: 70px;
                min-width: 70px;
            }

            .main-content {
                padding: 20px 12px 30px;
            }

            .content-card {
                padding: 14px;
            }

            .page-header h1 {
                font-size: 20px;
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
                    <strong><?= esc(session()->get('nama') ?? 'Petugas') ?></strong>
                    <span>Petugas</span>
                </div>
            </div>
        </div>

        <!-- HEADER -->
        <div class="page-header">
            <h1>Pengembalian Buku</h1>
            <p>Kelola pengembalian buku dan periksa kondisi buku dari mahasiswa.</p>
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

        <!-- DATA PENGEMBALIAN -->
        <section class="content-card">

            <h3 class="card-title">
                <i class="fa-solid fa-book-open"></i>
                Daftar Peminjaman Aktif
            </h3>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    id="searchPeminjaman"
                    placeholder="Cari nama mahasiswa, NIM, atau judul buku..."
                >
            </div>

            <p class="total-info">
                Total peminjaman yang belum dikembalikan:
                <strong><?= count($peminjaman) ?></strong> transaksi
            </p>

            <div class="table-wrapper">
                <table class="data-table" id="tabelPeminjaman">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Mahasiswa</th>
                            <th>Daftar Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Proses Pengembalian</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($peminjaman)) : ?>

                            <?php foreach ($peminjaman as $i => $item) : ?>

                                <?php
                                    $terlambat = strtotime($item['tgl_jatuh_tempo']) < strtotime(date('Y-m-d'));
                                ?>

                                <tr class="data-row">

                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <span class="student-name">
                                            <?= esc($item['nama_mahasiswa']) ?>
                                        </span>

                                        <span class="student-nim">
                                            NIM: <?= esc($item['nim']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="book-name">
                                            <?= esc($item['daftar_buku']) ?>
                                        </div>
                                    </td>

                                    <td class="date-text">
                                        <?= date('d-m-Y', strtotime($item['tgl_pinjam'])) ?>
                                    </td>

                                    <td class="date-text">
                                        <?= date('d-m-Y', strtotime($item['tgl_jatuh_tempo'])) ?>
                                    </td>

                                    <td>
                                        <?php if ($terlambat) : ?>
                                            <span class="status status-late">Terlambat</span>
                                        <?php else : ?>
                                            <span class="status status-normal">Belum terlambat</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <form
                                            action="<?= base_url('petugas/pengembalian/proses') ?>"
                                            method="post"
                                            class="return-form"
                                            onsubmit="return confirm('Apakah Anda yakin ingin memproses pengembalian buku ini?')"
                                        >

                                            <?= csrf_field() ?>

                                            <input
                                                type="hidden"
                                                name="id_peminjaman"
                                                value="<?= esc($item['id_peminjaman']) ?>"
                                            >

                                            <select name="kondisi_kembali" required>
                                                <option value="">Pilih kondisi buku</option>
                                                <option value="baik">Baik</option>
                                                <option value="rusak">Rusak</option>
                                                <option value="hilang">Hilang</option>
                                            </select>

                                            <textarea
                                                name="keterangan"
                                                maxlength="1000"
                                                placeholder="Keterangan kondisi buku (opsional)"
                                            ></textarea>

                                            <button type="submit" class="btn-submit">
                                                <i class="fa-solid fa-check"></i>
                                                Proses Pengembalian
                                            </button>

                                        </form>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="7" class="empty-data">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Tidak ada peminjaman yang menunggu pengembalian.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </section>

    </main>
</div>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

<script>
    document.getElementById('searchPeminjaman').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tabelPeminjaman tbody .data-row');

        rows.forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });
</script>

</body>
</html>

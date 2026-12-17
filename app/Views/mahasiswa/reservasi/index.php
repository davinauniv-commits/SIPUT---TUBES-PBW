<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Tom Select untuk pencarian buku -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            display: flex;
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #f5f7fb;
            color: #26364a;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 32px;
        }

        /* HEADER */
        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            font-weight: 800;
            color: #102b50;
            margin: 0 0 7px;
        }

        .page-header p {
            font-size: 14px;
            color: #758092;
            margin: 0;
        }

        /* NOTIFIKASI */
        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #e8f7ed;
            color: #237543;
            border: 1px solid #bce5c9;
        }

        .alert-danger {
            background: #fdecec;
            color: #b42318;
            border: 1px solid #f5c2c0;
        }

        /* RINGKASAN */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #edf0f5;
            box-shadow: 0 3px 12px rgba(16, 43, 80, .04);
        }

        .summary-icon {
            width: 39px;
            height: 39px;
            border-radius: 10px;
            background: #edf2f9;
            color: #102b50;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 13px;
        }

        .summary-label {
            font-size: 13px;
            color: #758092;
            margin-bottom: 7px;
        }

        .summary-card h2 {
            font-size: 26px;
            color: #102b50;
            font-weight: 800;
            margin: 0;
        }

        /* PANEL */
        .content-card {
            background: #fff;
            padding: 25px;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(16, 43, 80, .04);
            margin-bottom: 24px;
        }

        .section-heading {
            margin-bottom: 22px;
        }

        .section-heading h2 {
            font-size: 18px;
            color: #102b50;
            font-weight: 800;
            margin: 0 0 6px;
        }

        .section-heading p {
            font-size: 13px;
            color: #758092;
            margin: 0;
        }

        /* FORM */
        .form-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .form-group {
            margin-bottom: 18px;
            min-width: 0;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #26364a;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            height: 45px;
            padding: 0 13px;
            border: 1px solid #dce2eb;
            border-radius: 8px;
            background: #fff;
            color: #26364a;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #102b50;
            box-shadow: 0 0 0 3px rgba(16, 43, 80, .07);
        }

        .form-note {
            font-size: 12px;
            color: #758092;
            margin-top: 8px;
        }

        /* TOM SELECT */
        .ts-wrapper {
            width: 100%;
        }

        .ts-control {
            min-height: 45px !important;
            border: 1px solid #dce2eb !important;
            border-radius: 8px !important;
            padding: 10px 13px !important;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 13px !important;
            box-shadow: none !important;
            background: #fff !important;
        }

        .ts-control input {
            font-family: 'DM Sans', sans-serif !important;
            font-size: 13px !important;
        }

        .ts-wrapper.focus .ts-control {
            border-color: #102b50 !important;
            box-shadow: 0 0 0 3px rgba(16, 43, 80, .07) !important;
        }

        .ts-dropdown {
            border: 1px solid #dce2eb !important;
            border-radius: 8px !important;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 13px !important;
            overflow: hidden;
        }

        .ts-dropdown .option {
            padding: 11px 13px !important;
        }

        .ts-dropdown .active {
            background: #edf2f9 !important;
            color: #102b50 !important;
        }

        .ts-dropdown .no-results {
            padding: 12px;
            color: #758092;
            font-size: 13px;
        }

        /* TOMBOL */
        .btn-reservasi {
            height: 45px;
            padding: 0 20px;
            border: none;
            border-radius: 8px;
            background: #102b50;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-reservasi:hover {
            background: #1b416f;
        }

        .btn-reservasi:disabled {
            background: #9ba8b8;
            cursor: not-allowed;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        thead {
            background: #f5f7fb;
        }

        th {
            padding: 14px 13px;
            text-align: left;
            font-size: 12px;
            color: #536176;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
            color: #46546a;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        .book-title {
            font-weight: 700;
            color: #102b50;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff4d8;
            color: #9a6700;
        }

        .status-siap {
            background: #e5f1ff;
            color: #1858a5;
        }

        .status-selesai {
            background: #e6f6eb;
            color: #237543;
        }

        .status-batal,
        .status-kedaluwarsa {
            background: #fdeaea;
            color: #b42318;
        }

        /* KOSONG */
        .empty-state {
            text-align: center;
            padding: 40px 15px;
            color: #758092;
        }

        .empty-state i {
            font-size: 34px;
            color: #c5ccd7;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            font-size: 15px;
            color: #102b50;
            margin: 0 0 7px;
        }

        .empty-state p {
            font-size: 13px;
            margin: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            body {
                display: block;
            }

            .main-content {
                padding: 22px 16px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .summary-grid {
                gap: 10px;
            }

            .summary-card {
                padding: 15px;
            }

            .content-card {
                padding: 18px;
            }
        }

    </style>
</head>

<body>

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <!-- HEADER -->
        <div class="page-header">
            <h1>Reservasi Saya</h1>
            <p>Kelola reservasi buku dan pantau status pengambilan buku.</p>
        </div>

        <!-- NOTIFIKASI -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-circle-check"></i>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-circle-exclamation"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <!-- RINGKASAN -->
        <div class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-bookmark"></i>
                </div>
                <div class="summary-label">Total Reservasi</div>
                <h2><?= esc($totalReservasi ?? 0) ?></h2>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="summary-label">Menunggu</div>
                <h2><?= esc($menunggu ?? 0) ?></h2>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="summary-label">Siap Diambil</div>
                <h2><?= esc($siapDiambil ?? 0) ?></h2>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-circle-check"></i>
                </div>
                <div class="summary-label">Selesai</div>
                <h2><?= esc($selesai ?? 0) ?></h2>
            </div>

        </div>

        <!-- FORM TAMBAH RESERVASI -->
        <section class="content-card">

            <div class="section-heading">
                <h2><i class="fas fa-plus-circle"></i> Tambah Reservasi</h2>
                <p>Pilih buku yang ingin kamu reservasi dan tentukan tanggalnya.</p>
            </div>

            <form action="<?= base_url('mahasiswa/reservasi/simpan') ?>" method="post">

                <?= csrf_field() ?>

                <div class="form-grid">

                    <!-- PILIH BUKU -->
                    <div class="form-group">
                        <label for="id_buku">Pilih Buku</label>

                        <select name="id_buku" id="id_buku" required>
                            <option value="">Cari judul atau pengarang buku...</option>

                            <?php if (!empty($daftarBuku)): ?>
                                <?php foreach ($daftarBuku as $buku): ?>
                                    <option
                                        value="<?= esc($buku['id_buku']) ?>"
                                        data-pengarang="<?= esc($buku['pengarang']) ?>">

                                        <?= esc($buku['judul']) ?>
                                        — <?= esc($buku['pengarang']) ?>
                                        (Tersedia: <?= esc($buku['jumlah_tersedia']) ?>)

                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>

                        </select>

                        <div class="form-note">
                            <i class="fas fa-search"></i>
                            Ketik judul atau nama pengarang untuk mencari buku.
                        </div>
                    </div>

                    <!-- TANGGAL RESERVASI -->
                    <div class="form-group">
                        <label for="tgl_reservasi">Tanggal Reservasi</label>

                        <input
                            type="date"
                            name="tgl_reservasi"
                            id="tgl_reservasi"
                            value="<?= date('Y-m-d') ?>"
                            min="<?= date('Y-m-d') ?>"
                            required>

                        <div class="form-note">
                            Pilih tanggal pengajuan reservasi.
                        </div>
                    </div>

                </div>

                <button
                    type="submit"
                    class="btn-reservasi"
                    <?= empty($daftarBuku) ? 'disabled' : '' ?>>

                    <i class="fas fa-plus"></i>
                    Tambah Reservasi

                </button>

                <?php if (empty($daftarBuku)): ?>
                    <p class="form-note" style="color:#b42318;">
                        Belum ada buku yang tersedia untuk direservasi.
                    </p>
                <?php endif; ?>

            </form>

        </section>

        <!-- RIWAYAT RESERVASI -->
        <section class="content-card">

            <div class="section-heading">
                <h2>Riwayat Reservasi</h2>
                <p>Daftar buku yang pernah kamu reservasi.</p>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Tanggal Reservasi</th>
                            <th>Batas Pengambilan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($reservasi)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($reservasi as $r): ?>

                                <?php
                                $status = strtolower(trim($r['status'] ?? 'menunggu'));
                                $statusClass = 'status-menunggu';

                                if ($status === 'siap diambil') {
                                    $statusClass = 'status-siap';
                                } elseif ($status === 'selesai') {
                                    $statusClass = 'status-selesai';
                                } elseif ($status === 'batal') {
                                    $statusClass = 'status-batal';
                                } elseif ($status === 'kedaluwarsa') {
                                    $statusClass = 'status-kedaluwarsa';
                                }
                                ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td class="book-title">
                                        <?= esc($r['judul'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($r['pengarang'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= !empty($r['tgl_reservasi'])
                                            ? date('d-m-Y', strtotime($r['tgl_reservasi']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= !empty($r['batas_pengambilan'])
                                            ? date('d-m-Y', strtotime($r['batas_pengambilan']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <span class="status <?= $statusClass ?>">
                                            <?= esc(ucwords($r['status'] ?? 'Menunggu')) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-book-open"></i>
                                        <h3>Belum Ada Reservasi</h3>
                                        <p>Reservasi buku yang kamu ajukan akan muncul di sini.</p>
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

    </main>

    <!-- SIDEBAR JAVASCRIPT -->
    <script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

    <!-- TOM SELECT JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const pilihanBuku = document.getElementById('id_buku');

            if (pilihanBuku) {
                new TomSelect(pilihanBuku, {
                    create: false,
                    maxItems: 1,
                    searchField: ['text'],
                    placeholder: 'Ketik judul atau pengarang buku...',
                    allowEmptyOption: true,
                    openOnFocus: true,
                    closeAfterSelect: true,
                    maxOptions: 1000,

                    render: {
                        no_results: function(data, escape) {
                            return '<div class="no-results">Buku "' +
                                escape(data.input) +
                                '" tidak ditemukan.</div>';
                        }
                    }
                });
            }

        });
    </script>

</body>
</html>

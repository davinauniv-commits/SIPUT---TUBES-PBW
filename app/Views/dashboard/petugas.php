<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Petugas | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css?v=3') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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

        /* KONTEN UTAMA */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px 30px;
        }

        /* TOPBAR - SAMA DENGAN HALAMAN PEMINJAMAN */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 28px;
            min-height: 40px;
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

        /* JUDUL HALAMAN */
        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            margin: 0 0 5px;
            font-size: 25px;
            font-weight: 800;
            color: #102b50;
        }

        .page-header p {
            margin: 0;
            font-size: 14px;
            color: #758092;
        }

        /* PANEL SAMBUTAN */
        .welcome-panel {
            background: linear-gradient(110deg, #102b50, #1d4775);
            color: #fff;
            border-radius: 12px;
            padding: 22px 25px;
            margin: 0 0 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .welcome-panel h2 {
            font-size: 19px;
            margin: 0 0 6px;
            font-weight: 700;
        }

        .welcome-panel p {
            color: #d8e3ef;
            font-size: 12px;
            margin: 0;
        }

        .staff-meta {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            margin-top: 13px;
            font-size: 11px;
            color: #e5edf6;
        }

        .staff-meta span {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .welcome-mark {
            font-size: 42px;
            color: #d5ad49;
            opacity: .95;
            padding: 0 15px;
        }

        /* STATISTIK */
        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .dashboard-grid .content-card {
            max-width: none;
            margin-bottom: 20px;
            min-width: 0;
        }

        /* KARTU KONTEN */
        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(16, 43, 80, .06);
            min-width: 0;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .section-header h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #102b50;
        }

        .see-all {
            color: #b89539;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .see-all:hover {
            color: #102b50;
        }

        /* TABEL */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        table thead th {
            background: #f5f7fb;
            color: #758092;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 13px 14px;
            white-space: nowrap;
        }

        table tbody td {
            padding: 14px;
            border-bottom: 1px solid #edf0f4;
            font-size: 12px;
            color: #26364a;
            vertical-align: middle;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        table tbody small {
            display: inline-block;
            margin-top: 4px;
            color: #8993a0;
            font-size: 11px;
        }

        /* INFORMASI */
        .information-list {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .information-item {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .information-item > i {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fdf7e8;
            color: #b89539;
            font-size: 16px;
            flex-shrink: 0;
        }

        .information-item h4 {
            margin: 0 0 4px;
            color: #102b50;
            font-size: 13px;
            font-weight: 700;
        }

        .information-item p {
            margin: 0;
            color: #8993a0;
            font-size: 11px;
        }

        /* AKSES CEPAT */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px;
            border: 1px solid #edf0f4;
            border-radius: 9px;
            text-decoration: none;
            color: #26364a;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .quick-link:hover {
            border-color: #d5ad49;
            background: #fffdf7;
        }

        .quick-link i {
            color: #b89539;
            font-size: 17px;
            width: 20px;
            text-align: center;
        }

        /* STATUS */
        .status-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #eaf2fb;
            color: #416b99;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge.late {
            background: #fbeaec;
            color: #ad5d69;
        }

        .status-badge.pending {
            background: #fff5df;
            color: #987321;
        }

        .small-note {
            color: #8993a0;
            font-size: 10px;
            margin-top: 12px;
            line-height: 1.5;
        }

        .empty-data {
            text-align: center;
            color: #8a94a2;
            padding: 22px !important;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .main-content {
                padding: 20px 15px;
            }

            .welcome-panel {
                padding: 18px;
            }

            .welcome-mark {
                display: none;
            }

            .quick-links {
                grid-template-columns: 1fr;
            }

            .content-card {
                padding: 18px;
            }

            .page-header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="staff-profile">
                <i class="fa-solid fa-circle-user"></i>

                <div class="staff-info">
                    <strong>
                        <?= esc($namaPetugas ?? session()->get('nama') ?? 'Petugas') ?>
                    </strong>
                    <span>Petugas</span>
                </div>
            </div>
        </header>

        <!-- JUDUL HALAMAN -->
        <div class="page-header">
            <h1>Dashboard Petugas</h1>
            <p>Ringkasan pekerjaan dan aktivitas layanan perpustakaan.</p>
        </div>

        <!-- SAMBUTAN PETUGAS -->
        <section class="welcome-panel">
            <div>
                <h2>
                    Selamat datang,
                    <?= esc($namaPetugas ?? session()->get('nama') ?? 'Petugas') ?>!
                </h2>

                <p>
                    Berikut ringkasan aktivitas layanan
                    yang tercatat pada akun petugas Anda.
                </p>

                <div class="staff-meta">
                    <span>
                        <i class="fa-regular fa-id-card"></i>
                        NIP: <?= esc($profilPetugas['nip'] ?? '-') ?>
                    </span>

                    <span>
                        <i class="fa-regular fa-clock"></i>
                        Shift: <?= esc($profilPetugas['shift'] ?? '-') ?>
                    </span>

                    <span>
                        <i class="fa-regular fa-calendar"></i>
                        <?= date('d M Y') ?>
                    </span>
                </div>
            </div>

            <div class="welcome-mark">
                <i class="fa-solid fa-book-open-reader"></i>
            </div>
        </section>

        <!-- STATISTIK -->
        <section class="statistics">

            <div class="stat-card">
                <div class="stat-icon gold">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div>
                    <h2><?= number_format($totalJudul ?? 0, 0, ',', '.') ?></h2>
                    <p>Judul Buku</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                    <h2><?= number_format($totalStokTersedia ?? 0, 0, ',', '.') ?></h2>
                    <p>Stok Tersedia</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-arrow-right-arrow-left"></i>
                </div>
                <div>
                    <h2><?= number_format($peminjamanAktif ?? 0, 0, ',', '.') ?></h2>
                    <p>Peminjaman Aktif Saya</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <h2><?= number_format($terlambat ?? 0, 0, ',', '.') ?></h2>
                    <p>Terlambat</p>
                </div>
            </div>

        </section>

        <!-- PEMINJAMAN DAN INFORMASI -->
        <div class="dashboard-grid">

            <!-- PEMINJAMAN TERBARU -->
            <section class="content-card loan-section">

                <div class="section-header">
                    <h3>Peminjaman Terbaru</h3>

                    <a href="<?= base_url('monitoring/peminjaman') ?>" class="see-all">
                        Lihat Semua
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Peminjam</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($peminjamanTerbaru)): ?>

                                <?php foreach ($peminjamanTerbaru as $pinjam): ?>
                                    <?php
                                    $statusLabel = 'Dipinjam';
                                    $statusClass = '';

                                    if (!empty($pinjam['tgl_kembali'])) {
                                        $statusLabel = 'Selesai';
                                    } elseif (
                                        !empty($pinjam['tgl_jatuh_tempo']) &&
                                        $pinjam['tgl_jatuh_tempo'] < ($hariIni ?? date('Y-m-d'))
                                    ) {
                                        $statusLabel = 'Terlambat';
                                        $statusClass = 'late';
                                    }
                                    ?>

                                    <tr>
                                        <td>
                                            PJM-<?= str_pad($pinjam['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?>
                                        </td>

                                        <td>
                                            <?= esc($pinjam['nama_peminjam'] ?? '-') ?>
                                            <br>
                                            <small><?= esc($pinjam['nim'] ?? '-') ?></small>
                                        </td>

                                        <td>
                                            <?= !empty($pinjam['tgl_pinjam'])
                                                ? date('d M Y', strtotime($pinjam['tgl_pinjam']))
                                                : '-' ?>
                                        </td>

                                        <td>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <?= esc($statusLabel) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="empty-data">
                                        Belum ada peminjaman yang tercatat pada akun Anda.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </section>

            <!-- RINGKASAN DAN AKSES CEPAT -->
            <div>

                <section class="content-card">
                    <div class="section-header">
                        <h3>Ringkasan Hari Ini</h3>
                    </div>

                    <div class="information-list">

                        <div class="information-item">
                            <i class="fa-solid fa-calendar-check"></i>
                            <div>
                                <h4>
                                    <?= number_format($peminjamanHariIni ?? 0, 0, ',', '.') ?>
                                    peminjaman
                                </h4>
                                <p>Transaksi yang dicatat hari ini</p>
                            </div>
                        </div>

                        <div class="information-item">
                            <i class="fa-solid fa-bookmark"></i>
                            <div>
                                <h4>
                                    <?= number_format($reservasiMenunggu ?? 0, 0, ',', '.') ?>
                                    reservasi
                                </h4>
                                <p>Menunggu diproses</p>
                            </div>
                        </div>

                    </div>

                    <p class="small-note">
                        Angka peminjaman dan keterlambatan dihitung berdasarkan
                        transaksi yang ditangani oleh akun petugas ini.
                        Stok buku merupakan total stok tersedia seluruh perpustakaan.
                    </p>
                </section>

                <!-- AKSES CEPAT -->
                <section class="content-card">
                    <div class="section-header">
                        <h3>Akses Cepat</h3>
                    </div>

                    <div class="quick-links">

                        <a class="quick-link" href="<?= base_url('monitoring/peminjaman') ?>">
                            <i class="fa-solid fa-right-left"></i>
                            <span>Data Peminjaman</span>
                        </a>

                        <a class="quick-link" href="<?= base_url('monitoring/reservasi') ?>">
                            <i class="fa-solid fa-bookmark"></i>
                            <span>Data Reservasi</span>
                        </a>

                        <a class="quick-link" href="<?= base_url('monitoring/jaminan') ?>">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Data Jaminan</span>
                        </a>

                        <a class="quick-link" href="<?= base_url('katalog') ?>">
                            <i class="fa-solid fa-book-open"></i>
                            <span>Katalog Buku</span>
                        </a>

                    </div>
                </section>

            </div>
        </div>

        <!-- RESERVASI MENUNGGU -->
        <section class="content-card loan-section">

            <div class="section-header">
                <h3>Reservasi Menunggu Diproses</h3>

                <a href="<?= base_url('monitoring/reservasi') ?>" class="see-all">
                    Lihat Semua
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Mahasiswa</th>
                            <th>Buku</th>
                            <th>Tanggal Reservasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($reservasiTerbaru)): ?>

                            <?php foreach ($reservasiTerbaru as $reservasi): ?>
                                <tr>
                                    <td>
                                        RSV-<?= str_pad($reservasi['id_reservasi'], 4, '0', STR_PAD_LEFT) ?>
                                    </td>

                                    <td>
                                        <?= esc($reservasi['nama_peminjam'] ?? '-') ?>
                                        <br>
                                        <small><?= esc($reservasi['nim'] ?? '-') ?></small>
                                    </td>

                                    <td>
                                        <?= esc($reservasi['judul'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= !empty($reservasi['tgl_reservasi'])
                                            ? date('d M Y', strtotime($reservasi['tgl_reservasi']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <span class="status-badge pending">
                                            <?= esc(ucfirst($reservasi['status'] ?? '-')) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-data">
                                    Tidak ada reservasi yang menunggu diproses.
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

</body>
</html>

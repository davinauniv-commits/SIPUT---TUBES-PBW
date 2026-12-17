<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard Mahasiswa') ?> | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #f5f6f8;
            color: #26364a;
        }

        .dashboard-wrapper { display: flex; min-height: 100vh; }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 28px 32px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 30px;
        }

        .student-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-profile i {
            font-size: 32px;
            color: #102b50;
        }

        .student-profile strong {
            display: block;
            font-size: 14px;
        }

        .student-profile span {
            font-size: 12px;
            color: #758092;
        }

        .welcome {
            background: #102b50;
            color: white;
            padding: 28px 30px;
            border-radius: 12px;
            border-bottom: 4px solid #d5ad49;
            margin-bottom: 25px;
        }

        .welcome h1 { margin: 0 0 8px; font-size: 25px; }
        .welcome p { margin: 0; color: #e1e7ef; font-size: 14px; }

        .student-info {
            margin-top: 15px;
            font-size: 13px;
            color: #f0d995;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin: 25px 0 16px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            border: 1px solid #edf0f3;
        }

        .stat-card .icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #f8f1df;
            color: #a77c1c;
            border-radius: 9px;
            margin-bottom: 13px;
        }

        .stat-card span { font-size: 12px; color: #758092; }
        .stat-card h2 { margin: 5px 0 0; font-size: 25px; color: #102b50; }

        .content-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            border: 1px solid #edf0f3;
            margin-bottom: 20px;
            overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f3;
        }
        th { color: #758092; font-weight: 600; }
        td { color: #34445a; }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #f8f1df;
            color: #8b681b;
            font-size: 11px;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            color: #758092;
            padding: 25px;
        }

        .quick-links {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
        }

        .quick-links a {
            text-decoration: none;
            color: white;
            background: #102b50;
            padding: 11px 17px;
            border-radius: 7px;
            font-size: 13px;
        }

        .quick-links a:hover { background: #1b416f; }

        @media (max-width: 900px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .main-content { padding: 20px 15px; }
            .stats { grid-template-columns: 1fr; }
            .welcome h1 { font-size: 21px; }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <div class="topbar">
            <div class="student-profile">
                <i class="fa-solid fa-circle-user"></i>
                <div>
                    <strong><?= esc(session()->get('nama')) ?></strong>
                    <span>Mahasiswa</span>
                </div>
            </div>
        </div>

        <section class="welcome">
            <h1>Selamat Datang, <?= esc(session()->get('nama')) ?>!</h1>
            <p>Selamat datang di Sistem Informasi Perpustakaan Fakultas Teknik Universitas Pancasila.</p>

            <div class="student-info">
                NIM: <?= esc($mahasiswa['nim'] ?? '-') ?>
                &nbsp; | &nbsp;
                Program Studi: <?= esc($mahasiswa['prodi'] ?? '-') ?>
            </div>
        </section>

        <div class="quick-links">
            <a href="<?= base_url('mahasiswa/daftar-buku') ?>">
                <i class="fa-solid fa-book"></i> Lihat Daftar Buku
            </a>
            <a href="<?= base_url('mahasiswa/reservasi') ?>">
                <i class="fa-solid fa-bookmark"></i> Reservasi Saya
            </a>
            <a href="<?= base_url('mahasiswa/riwayat-peminjaman') ?>">
                <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Peminjaman
            </a>
        </div>

        <h3 class="section-title">Ringkasan Perpustakaan</h3>

        <div class="stats">
            <div class="stat-card">
                <div class="icon"><i class="fa-solid fa-book"></i></div>
                <span>Total Koleksi Buku</span>
                <h2><?= number_format((int) $totalBuku) ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="fa-solid fa-book-open"></i></div>
                <span>Buku Tersedia</span>
                <h2><?= number_format((int) $bukuTersedia) ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="fa-solid fa-bookmark"></i></div>
                <span>Reservasi Aktif</span>
                <h2><?= number_format((int) $reservasiAktif) ?></h2>
            </div>

            <div class="stat-card">
                <div class="icon"><i class="fa-solid fa-book-reader"></i></div>
                <span>Peminjaman Aktif</span>
                <h2><?= number_format((int) $peminjamanAktif) ?></h2>
            </div>
        </div>

        <h3 class="section-title">Riwayat Peminjaman Terbaru</h3>

        <div class="content-card">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($riwayatPeminjaman)): ?>
                        <?php foreach ($riwayatPeminjaman as $i => $item): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($item['daftar_buku'] ?? '-') ?></td>
                                <td><?= esc($item['tgl_pinjam'] ?? '-') ?></td>
                                <td><?= esc($item['tgl_jatuh_tempo'] ?? '-') ?></td>
                                <td><span class="status"><?= esc(ucwords(str_replace('_', ' ', $item['status'] ?? '-'))) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty">Belum ada riwayat peminjaman.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h3 class="section-title">Reservasi Terbaru</h3>

        <div class="content-card">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Reservasi</th>
                        <th>Batas Pengambilan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($riwayatReservasi)): ?>
                        <?php foreach ($riwayatReservasi as $i => $item): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($item['judul'] ?? '-') ?></td>
                                <td><?= esc($item['tgl_reservasi'] ?? '-') ?></td>
                                <td><?= esc($item['batas_pengambilan'] ?? '-') ?></td>
                                <td><span class="status"><?= esc(ucwords($item['status'] ?? '-')) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty">Belum ada reservasi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

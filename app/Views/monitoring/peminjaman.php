<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title) ?> | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/monitoring.css') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <!-- HEADER -->
        <div class="topbar">

            <div class="page-heading">
                <h1>Dashboard Admin</h1>
                <p>Kelola seluruh data perpustakaan Fakultas Teknik.</p>
            </div>

            <div class="topbar-right">
                <i class="fa-regular fa-bell notification"></i>

                <div class="profile">
                    <i class="fa-solid fa-circle-user"></i>
                    <span>Admin</span>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
            </div>

        </div>


        <section class="monitoring-heading">
            <div>
                <h2>Monitoring Data Peminjaman</h2>
                <p>
                    Pantau seluruh transaksi peminjaman aktif,
                    keterlambatan, dan riwayat pengembalian buku.
                </p>
            </div>

            <div class="download-actions">
                <a href="<?= base_url('monitoring/peminjaman/pdf') ?>"
                class="btn-download btn-pdf">
                    <i class="fa-solid fa-file-pdf"></i>
                    Download PDF
                </a>

                <a href="<?= base_url('monitoring/peminjaman/excel') ?>"
                class="btn-download btn-excel">
                    <i class="fa-solid fa-file-excel"></i>
                    Download Excel
                </a>
            </div>
        </section>


        <!-- STATISTIK -->
        <section class="monitoring-statistics">

            <div class="monitoring-stat-card">
                <div class="stat-title">Sedang Dipinjam</div>
                <div class="stat-number">
                    <?= esc($sedangDipinjam) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Jatuh Tempo Hari Ini</div>
                <div class="stat-number yellow">
                    <?= esc($jatuhTempo) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Terlambat</div>
                <div class="stat-number red">
                    <?= esc($terlambat) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Selesai Bulan Ini</div>
                <div class="stat-number green">
                    <?= esc($selesaiBulanIni) ?>
                </div>
            </div>

        </section>

        <!-- TABEL PEMINJAMAN -->
        <section class="monitoring-table-card">

            <div class="table-responsive">

                <table class="monitoring-table">

                    <thead>
                        <tr>
                            <th>Kode Pinjam</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tenggat</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($dataPeminjaman)): ?>

                            <?php foreach ($dataPeminjaman as $item): ?>

                                <?php
                                    $status = 'Dipinjam';
                                    $statusClass = 'dipinjam';

                                    if (!empty($item['tgl_kembali'])) {
                                        $status = 'Selesai';
                                        $statusClass = 'selesai';
                                    } elseif ($item['tgl_jatuh_tempo'] < $hariIni) {
                                        $status = 'Terlambat';
                                        $statusClass = 'terlambat';
                                    } elseif ($item['tgl_jatuh_tempo'] === $hariIni) {
                                        $status = 'Jatuh Tempo Hari Ini';
                                        $statusClass = 'jatuh-tempo';
                                    } elseif ($item['status'] !== 'dipinjam') {
                                        $status = ucfirst($item['status']);
                                    }

                                    $kodePinjam = 'PJM-' .
                                        date('Y', strtotime($item['tgl_pinjam'])) .
                                        '-' .
                                        str_pad($item['id_peminjaman'], 3, '0', STR_PAD_LEFT);
                                ?>

                                <tr>

                                    <td class="kode-pinjam">
                                        <?= esc($kodePinjam) ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= esc($item['nama_peminjam']) ?>
                                        </strong>
                                        <small>
                                            <?= esc($item['nim']) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= esc($item['judul_buku'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= date('d-m-Y', strtotime($item['tgl_jatuh_tempo'])) ?>
                                    </td>

                                    <td>
                                        <span class="status-label <?= esc($statusClass) ?>">
                                            <?= esc($status) ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty-monitoring">
                                    <i class="fa-solid fa-book-open"></i>
                                    <p>Belum ada data peminjaman.</p>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

<script src="<?= base_url('javascript/sidebar.js?v=12') ?>"></script>

</body>
</html>

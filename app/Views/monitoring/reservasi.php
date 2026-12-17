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


        <!-- JUDUL DAN DOWNLOAD -->
        <section class="monitoring-heading">

            <div>
                <h2>Monitoring Data Reservasi</h2>
                <p>
                    Rekap seluruh antrean reservasi buku oleh mahasiswa
                    beserta status konfirmasi petugas.
                </p>
            </div>

            <div class="download-actions">

                <a href="<?= base_url('monitoring/reservasi/pdf') ?>"
                   class="btn-download btn-pdf">
                    <i class="fa-solid fa-file-pdf"></i>
                    Download PDF
                </a>

                <a href="<?= base_url('monitoring/reservasi/excel') ?>"
                   class="btn-download btn-excel">
                    <i class="fa-solid fa-file-excel"></i>
                    Download Excel
                </a>

            </div>

        </section>


        <!-- STATISTIK -->
        <section class="monitoring-statistics">

            <div class="monitoring-stat-card">
                <div class="stat-title">Total Reservasi</div>
                <div class="stat-number">
                    <?= esc($totalReservasi) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Menunggu Konfirmasi</div>
                <div class="stat-number yellow">
                    <?= esc($menunggu) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Dikonfirmasi</div>
                <div class="stat-number green">
                    <?= esc($dikonfirmasi) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Ditolak / Batal</div>
                <div class="stat-number red">
                    <?= esc($ditolakBatal) ?>
                </div>
            </div>

        </section>


        <!-- TABEL RESERVASI -->
        <section class="monitoring-table-card">

            <div class="table-responsive">

                <table class="monitoring-table">

                    <thead>
                        <tr>
                            <th>Kode Reservasi</th>
                            <th>Mahasiswa</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Ambil</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($dataReservasi)): ?>

                            <?php foreach ($dataReservasi as $item): ?>

                                <?php
                                    $status = strtolower($item['status']);

                                    $statusClass = 'menunggu';
                                    $statusLabel = ucfirst($status);

                                    if ($status === 'dikonfirmasi') {
                                        $statusClass = 'dikonfirmasi';
                                        $statusLabel = 'Dikonfirmasi';

                                    } elseif ($status === 'ditolak' || $status === 'batal') {
                                        $statusClass = 'ditolak';
                                        $statusLabel = ucfirst($status);

                                    } elseif ($status === 'menunggu') {
                                        $statusClass = 'menunggu';
                                        $statusLabel = 'Menunggu';
                                    }

                                    $kodeReservasi = 'RSV-' .
                                        date('ym', strtotime($item['tgl_reservasi'])) .
                                        '-' .
                                        str_pad(
                                            $item['id_reservasi'],
                                            2,
                                            '0',
                                            STR_PAD_LEFT
                                        );
                                ?>

                                <tr>

                                    <td class="kode-pinjam">
                                        <?= esc($kodeReservasi) ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= esc($item['nama_mahasiswa']) ?>
                                        </strong>
                                        <small>
                                            <?= esc($item['nim']) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= esc($item['judul_buku']) ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($item['batas_pengambilan'])): ?>
                                            <?= date('d M Y', strtotime($item['batas_pengambilan'])) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span class="status-label <?= esc($statusClass) ?>">
                                            <?= esc($statusLabel) ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty-monitoring">
                                    <i class="fa-solid fa-book-open"></i>
                                    <p>Belum ada data reservasi.</p>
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

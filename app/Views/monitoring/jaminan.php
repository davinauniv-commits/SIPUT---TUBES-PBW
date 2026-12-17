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
                <h2>Monitoring Data Jaminan</h2>
                <p>
                    Pantau rekapitulasi berkas jaminan mahasiswa
                    yang tersimpan dan terkait dengan transaksi peminjaman.
                </p>
            </div>

            <div class="download-actions">

                <a href="<?= base_url('monitoring/jaminan/pdf') ?>"
                   class="btn-download btn-pdf">
                    <i class="fa-solid fa-file-pdf"></i>
                    Download PDF
                </a>

                <a href="<?= base_url('monitoring/jaminan/excel') ?>"
                   class="btn-download btn-excel">
                    <i class="fa-solid fa-file-excel"></i>
                    Download Excel
                </a>

            </div>

        </section>


        <!-- STATISTIK -->
        <section class="monitoring-statistics">

            <div class="monitoring-stat-card">
                <div class="stat-title">Total Berkas</div>
                <div class="stat-number">
                    <?= esc($totalBerkas) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Masih Dipinjam</div>
                <div class="stat-number yellow">
                    <?= esc($masihDipinjam) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Dikembalikan</div>
                <div class="stat-number green">
                    <?= esc($dikembalikan) ?>
                </div>
            </div>

            <div class="monitoring-stat-card">
                <div class="stat-title">Berkas Tanpa Foto</div>
                <div class="stat-number red">
                    <?= esc($tanpaFoto) ?>
                </div>
            </div>

        </section>


        <!-- TABEL JAMINAN -->
        <section class="monitoring-table-card">

            <div class="table-responsive">

                <table class="monitoring-table">

                    <thead>
                        <tr>
                            <th>ID Jaminan</th>
                            <th>Mahasiswa</th>
                            <th>Kode Peminjaman</th>
                            <th>Tanggal Pinjam</th>
                            <th>Foto Jaminan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($dataJaminan)): ?>

                            <?php foreach ($dataJaminan as $item): ?>

                                <?php
                                    $kodePinjam = 'PJM-' .
                                        date('Y', strtotime($item['tgl_pinjam'])) .
                                        '-' .
                                        str_pad(
                                            $item['id_peminjaman'],
                                            3,
                                            '0',
                                            STR_PAD_LEFT
                                        );

                                    $sudahKembali = !empty($item['tgl_kembali']);

                                    $status = $sudahKembali
                                        ? 'Dikembalikan'
                                        : 'Masih Dipinjam';

                                    $statusClass = $sudahKembali
                                        ? 'selesai'
                                        : 'dipinjam';
                                ?>

                                <tr>

                                    <td class="kode-pinjam">
                                        JMN-<?= esc($item['id_jaminan']) ?>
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
                                        <?= esc($kodePinjam) ?>
                                    </td>

                                    <td>
                                        <?= date('d M Y', strtotime($item['tgl_pinjam'])) ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($item['foto_jaminan'])): ?>
                                            <span class="jaminan-file">
                                                <i class="fa-solid fa-image"></i>
                                                <?= esc(basename($item['foto_jaminan'])) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="status-label ditolak">
                                                Tidak ada foto
                                            </span>
                                        <?php endif; ?>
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
                                <td colspan="6" class="empty-monitoring">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <p>Belum ada data jaminan.</p>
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

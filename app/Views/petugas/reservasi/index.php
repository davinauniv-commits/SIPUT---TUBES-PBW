<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservasi | Petugas</title>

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
            background: #f5f6f8;
            color: #26364a;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 28px 32px;
            overflow-x: hidden;
        }

        .topbar {
            min-height: 76px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 25px;
            padding-top: 0;
        }

        .staff-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .staff-profile > i {
            font-size: 27px;
            color: #102b50;
        }

        .staff-info {
            display: flex;
            flex-direction: column;
        }

        .staff-info strong {
            font-size: 13px;
            color: #102b50;
        }

        .staff-info span {
            font-size: 11px;
            color: #758092;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h2 {
            margin: 0 0 5px;
            color: #102b50;
            font-size: 23px;
            font-weight: 800;
        }

        .page-header p {
            margin: 0;
            color: #758092;
            font-size: 13px;
        }

        .section-heading {
            margin: 28px 0 18px;
        }

        .section-heading h3 {
            margin: 0 0 5px;
            color: #102b50;
            font-size: 18px;
        }

        .section-heading p {
            margin: 0;
            font-size: 12px;
            color: #758092;
        }

        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 18px;
            border: 1px solid #e9edf2;
            margin-bottom: 22px;
        }

        .filter-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .tabs {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .tab {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #f1f3f7;
            color: #26364a;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .tab:hover {
            background: #e5eaf1;
        }

        .tab.active {
            background: #102b50;
            color: #fff;
        }

        .tab span {
            font-size: 10px;
            opacity: .8;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 260px;
            max-width: 100%;
            border: 1px solid #dce2e9;
            border-radius: 8px;
            padding: 0 12px;
            background: #fff;
        }

        .search-box i {
            color: #758092;
            font-size: 13px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            padding: 10px 0;
            font-family: inherit;
            font-size: 11px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #fff;
            border-radius: 10px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .data-table thead {
            background: #edf2fb;
        }

        .data-table th {
            color: #102b50;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            padding: 15px 13px;
        }

        .data-table td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f3;
            font-size: 11px;
            color: #344256;
            vertical-align: middle;
        }

        .data-table tbody tr:hover {
            background: #fafbfd;
        }

        .reservation-code {
            color: #102b50;
            font-weight: 800;
        }

        .student-name {
            color: #26364a;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .student-nim {
            color: #8993a2;
            font-size: 10px;
        }

        .book-title {
            font-weight: 600;
            color: #344256;
        }

        .book-author {
            color: #8993a2;
            font-size: 10px;
            margin-top: 4px;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-menunggu {
            color: #946200;
            background: #fff2ce;
        }

        .status-siap {
            color: #17683e;
            background: #e1f5e9;
        }

        .status-selesai {
            color: #17683e;
            background: #e1f5e9;
        }

        .status-batal {
            color: #a52c2c;
            background: #fde8e8;
        }

        .status-kedaluwarsa {
            color: #697386;
            background: #edf0f4;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 9px 11px;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: .2s;
        }

        .btn-confirm {
            background: #102b50;
            color: #fff;
        }

        .btn-confirm:hover {
            background: #1c426f;
        }

        .btn-reject {
            background: #fff;
            color: #b23b3b;
            border: 1px solid #e5caca;
        }

        .btn-reject:hover {
            background: #fff0f0;
        }

        .btn-detail {
            background: #f0f3f7;
            color: #102b50;
        }

        .btn-detail:hover {
            background: #e1e8f1;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            background: #e6f5eb;
            color: #17683e;
            border: 1px solid #c8e8d2;
        }

        .alert-error {
            background: #fdeaea;
            color: #a52c2c;
            border: 1px solid #f3cccc;
        }

        .empty-data {
            padding: 45px 15px;
            text-align: center;
            color: #8993a2;
        }

        .empty-data i {
            font-size: 30px;
            margin-bottom: 12px;
            color: #c2cbd6;
        }

        .empty-data p {
            margin: 0;
            font-size: 12px;
        }

        .detail-info {
            margin-top: 8px;
            color: #758092;
            font-size: 10px;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 0 15px 25px;
            }

            .filter-row {
                align-items: stretch;
            }

            .search-box {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <div class="topbar">
            <div class="staff-profile">
                <i class="fa-solid fa-circle-user"></i>

                <div class="staff-info">
                    <strong><?= esc(session()->get('nama') ?? 'Petugas') ?></strong>
                    <span>Petugas</span>
                </div>
            </div>
        </div>

        <div class="page-header">
            <h2>Petugas</h2>
            <p>Temukan buku dan pantau aktivitas perpustakaan Anda.</p>
        </div>

        <div class="section-heading">
            <h3>
                <i class="fa-regular fa-calendar-check"></i>
                Kelola Reservasi (Verifikasi & Konfirmasi)
            </h3>

            <p>
                Verifikasi antrean reservasi buku mahasiswa sebelum buku disiapkan di loket pengambilan.
            </p>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="content-card">

            <div class="filter-row">

                <div class="tabs">

                    <a href="<?= base_url('petugas/reservasi?status=menunggu') ?>"
                       class="tab <?= $statusAktif === 'menunggu' ? 'active' : '' ?>">
                        Menunggu Konfirmasi
                        <span>(<?= $jumlahMenunggu ?>)</span>
                    </a>

                    <a href="<?= base_url('petugas/reservasi?status=siap') ?>"
                       class="tab <?= $statusAktif === 'siap' ? 'active' : '' ?>">
                        Dikonfirmasi
                        <span>(<?= $jumlahSiap ?>)</span>
                    </a>

                    <a href="<?= base_url('petugas/reservasi?status=riwayat') ?>"
                       class="tab <?= $statusAktif === 'riwayat' ? 'active' : '' ?>">
                        Riwayat
                        <span>(<?= $jumlahRiwayat ?>)</span>
                    </a>

                </div>

                <form action="<?= base_url('petugas/reservasi') ?>" method="get" class="search-box">
                    <input type="hidden" name="status" value="<?= esc($statusAktif) ?>">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        name="q"
                        value="<?= esc($keyword) ?>"
                        placeholder="Cari kode reservasi, NIM, mahasiswa, atau buku..."
                    >
                </form>

            </div>

        </div>

        <div class="content-card">

            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Kode Reservasi</th>
                            <th>Mahasiswa</th>
                            <th>Judul Buku</th>
                            <th>Rencana Reservasi</th>
                            <th>Batas Pengambilan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($reservasi)): ?>

                        <?php foreach ($reservasi as $index => $item): ?>

                            <?php
                                $statusClass = 'status-menunggu';

                                if ($item['status'] === 'siap diambil') {
                                    $statusClass = 'status-siap';
                                } elseif ($item['status'] === 'selesai') {
                                    $statusClass = 'status-selesai';
                                } elseif ($item['status'] === 'batal') {
                                    $statusClass = 'status-batal';
                                } elseif ($item['status'] === 'kedaluwarsa') {
                                    $statusClass = 'status-kedaluwarsa';
                                }
                            ?>

                            <tr>
                                <td>
                                    <span class="reservation-code">
                                        RSV-<?= date('ym', strtotime($item['tgl_reservasi'])) ?>-<?= str_pad($item['id_reservasi'], 3, '0', STR_PAD_LEFT) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="student-name">
                                        <?= esc($item['nama_mahasiswa']) ?>
                                    </div>

                                    <div class="student-nim">
                                        <?= esc($item['nim']) ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="book-title">
                                        <?= esc($item['judul_buku']) ?>
                                    </div>

                                    <div class="book-author">
                                        <?= esc($item['pengarang']) ?>
                                    </div>
                                </td>

                                <td>
                                    <?= date('d M Y', strtotime($item['tgl_reservasi'])) ?>
                                </td>

                                <td>
                                    <?php if (!empty($item['batas_pengambilan'])): ?>
                                        <?= date('d M Y', strtotime($item['batas_pengambilan'])) ?>
                                    <?php else: ?>
                                        <span style="color:#a0a8b4;">-</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="status <?= $statusClass ?>">
                                        <?= esc(ucfirst($item['status'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($item['status'] === 'menunggu'): ?>

                                        <div class="action-group">

                                            <form action="<?= base_url('petugas/reservasi/konfirmasi/' . $item['id_reservasi']) ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Konfirmasi reservasi buku ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit" class="btn btn-confirm">
                                                    <i class="fa-solid fa-check"></i>
                                                    Konfirmasi
                                                </button>

                                            </form>

                                            <form action="<?= base_url('petugas/reservasi/tolak/' . $item['id_reservasi']) ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Yakin ingin menolak reservasi ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit" class="btn btn-reject">
                                                    Tolak
                                                </button>

                                            </form>

                                        </div>

                                    <?php else: ?>

                                        <details>
                                            <summary class="btn btn-detail">
                                                <i class="fa-regular fa-eye"></i>
                                                Lihat Detail
                                            </summary>

                                            <div class="detail-info">
                                                <strong>Nama:</strong>
                                                <?= esc($item['nama_mahasiswa']) ?><br>

                                                <strong>NIM:</strong>
                                                <?= esc($item['nim']) ?><br>

                                                <strong>Program Studi:</strong>
                                                <?= esc($item['prodi']) ?><br>

                                                <strong>Buku:</strong>
                                                <?= esc($item['judul_buku']) ?><br>

                                                <strong>Tanggal Reservasi:</strong>
                                                <?= date('d M Y', strtotime($item['tgl_reservasi'])) ?><br>

                                                <strong>Batas Pengambilan:</strong>
                                                <?= !empty($item['batas_pengambilan'])
                                                    ? date('d M Y', strtotime($item['batas_pengambilan']))
                                                    : '-' ?>
                                            </div>
                                        </details>

                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">
                                <div class="empty-data">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <p>
                                        Belum ada data reservasi pada kategori ini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

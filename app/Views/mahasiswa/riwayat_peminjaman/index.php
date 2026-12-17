<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Riwayat Peminjaman') ?> | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            font-family: 'DM Sans', sans-serif;
            background: #f5f7fb;
            color: #26364a;
            overflow-x: hidden;
        }

        /* KONTEN UTAMA */
        .main-content {
            flex: 1;
            min-width: 0;
            width: 100%;
            padding: 30px 32px;
            box-sizing: border-box;
        }

        /* HEADER */
        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            color: #102b50;
            font-size: 26px;
            font-weight: 800;
        }

        .page-header p {
            margin: 0;
            color: #758092;
            font-size: 14px;
        }

        /* RINGKASAN */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 21px;
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(16, 43, 80, .04);
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #edf2f9;
            color: #102b50;
            font-size: 19px;
        }

        .summary-info {
            min-width: 0;
        }

        .summary-info h3 {
            margin: 0 0 5px;
            color: #758092;
            font-size: 12px;
            font-weight: 600;
        }

        .summary-info strong {
            color: #102b50;
            font-size: 25px;
            font-weight: 800;
            line-height: 1.2;
        }

        /* PANEL RIWAYAT */
        .content-card {
            width: 100%;
            min-width: 0;
            padding: 24px;
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(16, 43, 80, .04);
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .content-heading h2 {
            margin: 0;
            color: #102b50;
            font-size: 18px;
            font-weight: 800;
        }

        .content-heading span {
            padding: 7px 12px;
            border-radius: 7px;
            background: #edf2f9;
            color: #102b50;
            font-size: 12px;
            font-weight: 700;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
        }

        thead {
            background: #f5f7fb;
        }

        th {
            padding: 14px 13px;
            color: #64748b;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #e9edf3;
        }

        td {
            padding: 16px 13px;
            color: #43536a;
            font-size: 13px;
            border-bottom: 1px solid #edf0f4;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafbfd;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .book-title {
            max-width: 260px;
            color: #102b50;
            font-weight: 700;
            line-height: 1.5;
        }

        .book-count {
            display: inline-block;
            margin-top: 5px;
            color: #758092;
            font-size: 11px;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-dipinjam {
            background: #fff3d8;
            color: #9a6700;
        }

        .status-dikembalikan {
            background: #e4f6eb;
            color: #21834b;
        }

        .status-lain {
            background: #edf0f5;
            color: #596579;
        }

        /* DATA KOSONG */
        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 15px;
            color: #b7c2d0;
            font-size: 43px;
        }

        .empty-state h3 {
            margin: 0 0 8px;
            color: #102b50;
            font-size: 17px;
        }

        .empty-state p {
            margin: 0;
            color: #758092;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .main-content {
                padding: 25px 22px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            body {
                display: block;
            }

            .main-content {
                width: 100%;
                padding: 22px 16px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .summary-card {
                padding: 17px;
            }

            .content-card {
                padding: 18px;
            }

            .page-header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <!-- HEADER -->
        <div class="page-header">
            <h1>Riwayat Peminjaman</h1>
            <p>Lihat seluruh riwayat peminjaman dan pengembalian buku Anda.</p>
        </div>

        <!-- RINGKASAN -->
        <div class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div class="summary-info">
                    <h3>Total Peminjaman</h3>
                    <strong><?= esc($totalPeminjaman ?? 0) ?></strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div class="summary-info">
                    <h3>Sedang Dipinjam</h3>
                    <strong><?= esc($sedangDipinjam ?? 0) ?></strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="summary-info">
                    <h3>Sudah Dikembalikan</h3>
                    <strong><?= esc($sudahDikembalikan ?? 0) ?></strong>
                </div>
            </div>

        </div>

        <!-- TABEL RIWAYAT -->
        <section class="content-card">

            <div class="content-heading">
                <h2>
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Daftar Riwayat Buku
                </h2>

                <span>
                    <?= count($riwayat ?? []) ?> Data Peminjaman
                </span>
            </div>

            <?php if (!empty($riwayat)): ?>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Daftar Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($riwayat as $index => $item): ?>

                                <?php
                                    $status = strtolower(trim($item['status'] ?? ''));

                                    if ($status === 'dipinjam') {
                                        $statusClass = 'status-dipinjam';
                                        $statusLabel = 'Sedang Dipinjam';
                                    } elseif ($status === 'dikembalikan') {
                                        $statusClass = 'status-dikembalikan';
                                        $statusLabel = 'Dikembalikan';
                                    } else {
                                        $statusClass = 'status-lain';
                                        $statusLabel = ucfirst($status ?: 'Tidak diketahui');
                                    }
                                ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <div class="book-title">
                                            <?= esc($item['daftar_buku'] ?: 'Data buku tidak ditemukan') ?>
                                        </div>

                                        <span class="book-count">
                                            <?= esc($item['jumlah_buku'] ?? 0) ?> buku
                                            · ID #<?= esc($item['id_peminjaman']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= !empty($item['tgl_pinjam'])
                                            ? date('d-m-Y', strtotime($item['tgl_pinjam']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= !empty($item['tgl_jatuh_tempo'])
                                            ? date('d-m-Y', strtotime($item['tgl_jatuh_tempo']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= !empty($item['tgl_kembali'])
                                            ? date('d-m-Y', strtotime($item['tgl_kembali']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <span class="status <?= $statusClass ?>">
                                            <?= esc($statusLabel) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="empty-state">
                    <i class="fa-solid fa-book-open"></i>
                    <h3>Belum Ada Riwayat Peminjaman</h3>
                    <p>Riwayat peminjaman buku Anda akan muncul di halaman ini.</p>
                </div>

            <?php endif; ?>

        </section>

    </main>

    <script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

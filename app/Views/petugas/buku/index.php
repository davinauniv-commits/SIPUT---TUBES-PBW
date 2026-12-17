<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Data Buku | Perpustakaan Teknik</title>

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

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px 30px;
        }

        /* TOPBAR - SAMA DENGAN PEMINJAMAN */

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

        /* BANNER */

        .page-banner {
            height: 90px;
            border-radius: 10px;
            margin-bottom: 28px;
            padding: 18px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background:
                linear-gradient(90deg, rgba(16,43,80,.97), rgba(16,43,80,.15)),
                url("<?= base_url('img/banner-perpustakaan.jpg') ?>") center/cover;
            color: white;
        }

        .page-banner h2 {
            font-size: 19px;
            margin: 0 0 5px;
        }

        .page-banner p {
            font-size: 11px;
            color: #e0e8f1;
            margin: 0;
        }

        /* JUDUL HALAMAN */

        .book-page-heading {
            margin-bottom: 18px;
        }

        .book-page-heading h2 {
            font-size: 23px;
            color: #26364a;
            margin: 0 0 5px;
        }

        .book-page-heading p {
            color: #8993a0;
            font-size: 12px;
            margin: 0;
        }

        /* PANEL */

        .book-panel {
            background: white;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 18px rgba(16,43,80,.035);
        }

        .book-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .book-search {
            display: flex;
            align-items: center;
            gap: 9px;
            width: min(100%, 440px);
            height: 40px;
            border: 1px solid #e5e8ed;
            border-radius: 7px;
            padding: 0 12px;
        }

        .book-search i {
            color: #8993a0;
            font-size: 12px;
        }

        .book-search input {
            width: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 11px;
            color: #26364a;
        }

        .book-filter {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .book-filter select {
            height: 40px;
            border: 1px solid #e5e8ed;
            border-radius: 7px;
            padding: 0 12px;
            background: white;
            color: #526174;
            font-family: inherit;
            font-size: 11px;
        }

        .btn-add-book {
            height: 40px;
            padding: 0 16px;
            border: none;
            border-radius: 7px;
            background: #102b50;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
        }

        .btn-add-book:hover {
            background: #244a77;
        }

        /* TABEL */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .book-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 700px;
        }

        .book-table th {
            background: #f5f6f8;
            color: #667184;
            font-size: 10px;
            font-weight: 700;
            padding: 13px 10px;
            text-align: left;
            border-top: 1px solid #e9edf1;
            border-bottom: 1px solid #e9edf1;
        }

        .book-table th:first-child {
            border-radius: 8px 0 0 0;
        }

        .book-table th:last-child {
            border-radius: 0 8px 0 0;
            text-align: center;
        }

        .book-table td {
            padding: 11px 10px;
            font-size: 10px;
            color: #526174;
            border-bottom: 1px solid #edf0f3;
            vertical-align: middle;
        }

        .book-table tbody tr:hover {
            background: #fbfcfe;
        }

        .book-title {
            color: #26364a;
            font-weight: 700;
            min-width: 130px;
        }

        .category-tag {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #e9effb;
            color: #486a9d;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .book-table tbody tr:nth-child(3n) .category-tag {
            background: #fff1d4;
            color: #947329;
        }

        .book-table tbody tr:nth-child(3n+2) .category-tag {
            background: #e9f5ed;
            color: #38805a;
        }

        .stock-number {
            display: inline-flex;
            width: 23px;
            height: 23px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e1f6e9;
            color: #25804d;
            font-weight: 700;
        }

        .stock-number.empty {
            background: #fce8e8;
            color: #bd4545;
        }

        /* AKSI */

        .book-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 11px;
        }

        .book-actions a,
        .book-actions button {
            border: none;
            background: none;
            padding: 3px;
            color: #526174;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
        }

        .book-actions .edit-action {
            color: #315b91;
        }

        .book-actions .delete-action {
            color: #c34c55;
        }

        .book-actions button:hover,
        .book-actions a:hover {
            transform: scale(1.15);
        }

        .delete-form {
            display: inline;
        }

        /* FOOTER TABEL */

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 17px;
            flex-wrap: wrap;
        }

        .table-info {
            font-size: 10px;
            color: #8993a0;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pagination a,
        .pagination span {
            min-width: 29px;
            height: 29px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #e7eaf0;
            border-radius: 6px;
            text-decoration: none;
            color: #526174;
            font-size: 10px;
            background: white;
        }

        .pagination .active {
            background: #102b50;
            color: white;
            border-color: #102b50;
        }

        .pagination .disabled {
            opacity: .4;
        }

        /* ALERT */

        .alert-message {
            padding: 12px 15px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #e8f6ed;
            color: #287749;
        }

        .alert-error {
            background: #fcebec;
            color: #a93d47;
        }

        .empty-table {
            text-align: center;
            padding: 40px 15px !important;
            color: #8993a0 !important;
        }

        .empty-table i {
            display: block;
            font-size: 28px;
            margin-bottom: 10px;
            color: #b8c0cb;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .book-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .book-search {
                width: 100%;
            }

            .book-filter {
                width: 100%;
                flex-wrap: wrap;
            }

            .book-filter select {
                flex: 1;
                min-width: 0;
            }
        }

        @media(max-width: 600px) {
            .main-content {
                padding: 20px 15px;
            }

            .book-panel {
                padding: 12px;
            }

            .page-banner {
                padding: 15px;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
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

        <!-- BANNER -->
        <section class="page-banner">

            <div>
                <h2>Perpustakaan Teknik</h2>
                <p>Kelola koleksi buku perpustakaan Fakultas Teknik.</p>
            </div>

            <i class="fa-solid fa-book-open-reader"
               style="font-size:35px;color:#fff;opacity:.8">
            </i>

        </section>

        <!-- JUDUL -->
        <div class="book-page-heading">
            <h2>Kelola Data Buku</h2>

            <p>
                Kelola koleksi buku perpustakaan Fakultas Teknik,
                tambah buku baru, atau perbarui data stok.
            </p>
        </div>

        <!-- NOTIFIKASI -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-message alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-message alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <!-- PANEL BUKU -->
        <section class="book-panel">

            <form action="<?= base_url('petugas/daftar-buku') ?>"
                  method="GET"
                  class="book-toolbar">

                <div class="book-search">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        name="keyword"
                        value="<?= esc($keyword ?? '') ?>"
                        placeholder="Cari judul, pengarang, atau penerbit..."
                    >
                </div>

                <div class="book-filter">

                    <select name="kategori">
                        <option value="">Semua Kategori</option>

                        <?php foreach (($kategori ?? []) as $item): ?>
                            <option
                                value="<?= esc($item['id_kategori']) ?>"
                                <?= (string) ($kategoriTerpilih ?? '') === (string) $item['id_kategori'] ? 'selected' : '' ?>
                            >
                                <?= esc($item['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit"
                            class="btn-add-book"
                            style="background:#526174">

                        <i class="fa-solid fa-filter"></i>
                        Filter

                    </button>

                    <a href="<?= base_url('petugas/buku/tambah') ?>"
                       class="btn-add-book">

                        <i class="fa-solid fa-plus"></i>
                        Tambah Buku

                    </a>

                </div>
            </form>

            <!-- TABEL -->
            <div class="table-responsive">

                <table class="book-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($buku)): ?>

                            <?php foreach ($buku as $index => $item): ?>

                                <tr>
                                    <td>
                                        <?= (int) ($offset ?? 0) + $index + 1 ?>
                                    </td>

                                    <td>
                                        <div class="book-title">
                                            <?= esc($item['judul']) ?>
                                        </div>
                                    </td>

                                    <td>
                                        <?= esc($item['pengarang'] ?: '-') ?>
                                    </td>

                                    <td>
                                        <span class="category-tag">
                                            <?= esc($item['nama_kategori'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= esc($item['tahun_terbit'] ?: '-') ?>
                                    </td>

                                    <td>
                                        <span class="stock-number <?= (int) $item['jumlah_tersedia'] <= 0 ? 'empty' : '' ?>">
                                            <?= esc($item['jumlah_tersedia']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="book-actions">

                                            <a href="<?= base_url('petugas/buku/detail/' . $item['id_buku']) ?>"
                                               title="Lihat Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <a href="<?= base_url('petugas/buku/edit/' . $item['id_buku']) ?>"
                                               class="edit-action"
                                               title="Edit Buku">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <form
                                                action="<?= base_url('petugas/buku/hapus/' . $item['id_buku']) ?>"
                                                method="POST"
                                                class="delete-form"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit"
                                                        class="delete-action"
                                                        title="Hapus Buku">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="empty-table">
                                    <i class="fa-solid fa-book-open"></i>
                                    Tidak ada buku yang ditemukan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

            <!-- FOOTER -->
            <div class="table-footer">

                <div class="table-info">

                    <?php
                    $totalBuku = (int) ($totalBuku ?? 0);
                    $offset = (int) ($offset ?? 0);
                    $perPage = (int) ($perPage ?? 10);
                    $page = (int) ($page ?? 1);
                    $totalHalaman = (int) ($totalHalaman ?? 1);

                    $mulai = $totalBuku > 0 ? $offset + 1 : 0;
                    $selesai = min($offset + $perPage, $totalBuku);
                    ?>

                    Menampilkan <?= $mulai ?>-<?= $selesai ?>
                    dari <?= $totalBuku ?> data buku

                </div>

                <div class="pagination">

                    <?php
                    $queryFilter = [
                        'keyword' => $keyword ?? '',
                        'kategori' => $kategoriTerpilih ?? ''
                    ];

                    $queryFilter = array_filter(
                        $queryFilter,
                        fn($value) => $value !== ''
                    );
                    ?>

                    <?php if ($page > 1): ?>
                        <a href="<?= base_url('petugas/daftar-buku') . '?' . http_build_query(array_merge($queryFilter, ['page' => $page - 1])) ?>">
                            <i class="fa-solid fa-chevron-left"></i>
                        </a>
                    <?php else: ?>
                        <span class="disabled">
                            <i class="fa-solid fa-chevron-left"></i>
                        </span>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                        <a
                            href="<?= base_url('petugas/daftar-buku') . '?' . http_build_query(array_merge($queryFilter, ['page' => $i])) ?>"
                            class="<?= $page === $i ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $totalHalaman): ?>
                        <a href="<?= base_url('petugas/daftar-buku') . '?' . http_build_query(array_merge($queryFilter, ['page' => $page + 1])) ?>">
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    <?php else: ?>
                        <span class="disabled">
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    <?php endif; ?>

                </div>

            </div>

        </section>

    </main>

</div>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

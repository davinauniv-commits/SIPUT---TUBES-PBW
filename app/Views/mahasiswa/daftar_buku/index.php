<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f6f8;
            color: #26364a;
            font-family: 'DM Sans', sans-serif;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 28px 32px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 25px;
        }

        .student-profile {
            display: flex;
            align-items: center;
            gap: 10px;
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
            color: #758092;
            font-size: 12px;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h1 {
            margin: 0 0 7px;
            color: #102b50;
            font-size: 25px;
        }

        .page-heading p {
            margin: 0;
            color: #758092;
            font-size: 14px;
        }

        .search-card {
            background: white;
            padding: 20px;
            border-radius: 11px;
            border: 1px solid #edf0f3;
            margin-bottom: 22px;
        }

        .search-form {
            display: grid;
            grid-template-columns: 1fr 220px auto auto;
            gap: 10px;
        }

        .search-form input,
        .search-form select {
            width: 100%;
            height: 43px;
            padding: 0 13px;
            border: 1px solid #dce1e7;
            border-radius: 7px;
            outline: none;
            background: white;
            color: #26364a;
            font-family: inherit;
            font-size: 13px;
        }

        .search-form input:focus,
        .search-form select:focus {
            border-color: #102b50;
        }

        .btn-search,
        .btn-reset {
            height: 43px;
            padding: 0 17px;
            border: none;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
        }

        .btn-search {
            background: #102b50;
            color: white;
        }

        .btn-reset {
            background: #edf0f3;
            color: #34445a;
        }

        .book-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 15px;
        }

        .book-summary h3 {
            margin: 0;
            color: #102b50;
            font-size: 17px;
        }

        .book-summary span {
            color: #758092;
            font-size: 13px;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .book-card {
            background: white;
            border: 1px solid #edf0f3;
            border-radius: 11px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.035);
            display: flex;
            flex-direction: column;
            min-height: 230px;
        }

        .book-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: #f8f1df;
            color: #a77c1c;
            border-radius: 9px;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .book-category {
            color: #a77c1c;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .book-card h3 {
            color: #102b50;
            font-size: 16px;
            line-height: 1.5;
            margin: 0 0 10px;
        }

        .book-detail {
            color: #758092;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .book-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            border-top: 1px solid #edf0f3;
            padding-top: 13px;
            margin-top: auto;
        }

        .availability {
            font-size: 12px;
            font-weight: 700;
        }

        .available {
            color: #25804b;
        }

        .unavailable {
            color: #c34b4b;
        }

        .empty-state {
            background: white;
            border: 1px solid #edf0f3;
            border-radius: 11px;
            text-align: center;
            padding: 55px 20px;
            color: #758092;
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 38px;
            color: #c5ccd5;
            margin-bottom: 13px;
        }

        .empty-state h3 {
            color: #102b50;
            margin: 0 0 7px;
        }

        @media (max-width: 1100px) {
            .book-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .search-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 650px) {
            .main-content {
                padding: 20px 15px;
            }

            .book-grid,
            .search-form {
                grid-template-columns: 1fr;
            }

            .page-heading h1 {
                font-size: 21px;
            }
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

        <div class="page-heading">
            <h1>Daftar Buku</h1>
            <p>Temukan dan cari buku yang ingin kamu baca di Perpustakaan Fakultas Teknik.</p>
        </div>

        <div class="search-card">
            <form action="<?= base_url('mahasiswa/daftar-buku') ?>" method="get" class="search-form">

                <input
                    type="text"
                    name="q"
                    placeholder="Cari judul, pengarang, atau penerbit..."
                    value="<?= esc($keyword) ?>"
                >

                <select name="kategori">
                    <option value="">Semua Kategori</option>

                    <?php foreach ($daftarKategori as $item): ?>
                        <option
                            value="<?= esc($item['id_kategori']) ?>"
                            <?= (string) $kategoriTerpilih === (string) $item['id_kategori'] ? 'selected' : '' ?>
                        >
                            <?= esc($item['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Cari Buku
                </button>

                <a href="<?= base_url('mahasiswa/daftar-buku') ?>" class="btn-reset">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </a>

            </form>
        </div>

        <div class="book-summary">
            <h3>Koleksi Buku</h3>
            <span><?= count($buku) ?> buku ditemukan</span>
        </div>

        <div class="book-grid">

            <?php if (!empty($buku)): ?>

                <?php foreach ($buku as $item): ?>
                    <article class="book-card">

                        <div class="book-icon">
                            <i class="fa-solid fa-book-open"></i>
                        </div>

                        <div class="book-category">
                            <?= esc($item['nama_kategori'] ?? 'Tanpa Kategori') ?>
                        </div>

                        <h3><?= esc($item['judul']) ?></h3>

                        <div class="book-detail">
                            <div>
                                <i class="fa-solid fa-user-pen"></i>
                                Pengarang: <?= esc($item['pengarang'] ?? '-') ?>
                            </div>

                            <div>
                                <i class="fa-solid fa-building"></i>
                                Penerbit: <?= esc($item['penerbit'] ?? '-') ?>
                            </div>

                            <div>
                                <i class="fa-regular fa-calendar"></i>
                                Tahun terbit: <?= esc($item['tahun_terbit'] ?? '-') ?>
                            </div>
                        </div>

                        <div class="book-footer">
                            <span class="availability <?= (int) $item['jumlah_tersedia'] > 0 ? 'available' : 'unavailable' ?>">
                                <?php if ((int) $item['jumlah_tersedia'] > 0): ?>
                                    <i class="fa-solid fa-circle-check"></i>
                                    Tersedia: <?= (int) $item['jumlah_tersedia'] ?>
                                <?php else: ?>
                                    <i class="fa-solid fa-circle-xmark"></i>
                                    Tidak tersedia
                                <?php endif; ?>
                            </span>
                        </div>

                    </article>
                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-state">
                    <i class="fa-solid fa-book-open"></i>
                    <h3>Buku Tidak Ditemukan</h3>
                    <p>
                        <?php if ($keyword !== '' || $kategoriTerpilih !== ''): ?>
                            Coba gunakan kata kunci atau kategori yang berbeda.
                        <?php else: ?>
                            Belum ada data buku yang tersedia.
                        <?php endif; ?>
                    </p>
                </div>

            <?php endif; ?>

        </div>

    </main>
</div>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

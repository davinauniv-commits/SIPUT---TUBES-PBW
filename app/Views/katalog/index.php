<?php
$buku = $buku ?? [];
$kategori = $kategori ?? [];
$keyword = $keyword ?? '';
$kategori_terpilih = $kategori_terpilih ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Katalog Buku') ?> | Perpustakaan Fakultas Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/katalog.css') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="navbar-container">

            <a href="<?= base_url('/') ?>" class="brand">
                <img src="<?= base_url('img/logo-up.png') ?>"
                     alt="Logo Universitas Pancasila"
                     class="logo">

                <div class="brand-text">
                    <h3>Perpustakaan</h3>
                    <h3>Fakultas Teknik</h3>
                    <p>Universitas Pancasila</p>
                </div>
            </a>

            <nav class="nav-menu">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <a href="<?= base_url('katalog') ?>" class="active">Katalog</a>
                <a href="<?= base_url('tentang') ?>">Tentang</a>
            </nav>

            <a href="<?= base_url('login') ?>" class="btn-login">
                <i class="fa-regular fa-user"></i>
                <span>Masuk</span>
            </a>

        </div>
    </header>

    <main>

        <!-- HEADER KATALOG -->
        <section class="catalog-header">
            <div class="catalog-container">

                <span class="catalog-label">
                    PERPUSTAKAAN FAKULTAS TEKNIK
                </span>

                <h1>Katalog Buku</h1>

                <p>
                    Temukan berbagai koleksi buku untuk mendukung
                    kegiatan belajar dan kebutuhan akademikmu.
                </p>

            </div>
        </section>

        <!-- PENCARIAN DAN FILTER -->
        <section class="catalog-section">
            <div class="catalog-container">

                <form action="<?= base_url('katalog') ?>"
                      method="GET"
                      class="catalog-search">

                    <div class="search-input">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="keyword"
                            value="<?= esc($keyword) ?>"
                            placeholder="Cari judul, pengarang, atau kategori buku..."
                        >
                    </div>

                    <div class="category-filter">
                        <select name="kategori">
                            <option value="">Semua Kategori</option>

                            <?php foreach ($kategori as $item): ?>
                                <option
                                    value="<?= esc($item['id_kategori']) ?>"
                                    <?= ((string) $kategori_terpilih === (string) $item['id_kategori']) ? 'selected' : '' ?>
                                >
                                    <?= esc($item['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <button type="submit" class="btn-search">
                        Cari
                    </button>

                </form>

                <!-- JUDUL DAN JUMLAH BUKU -->
                <div class="catalog-heading">
                    <div>
                        <h2>Koleksi Buku</h2>
                        <p>Daftar koleksi buku Perpustakaan Fakultas Teknik</p>
                    </div>

                    <span class="book-count">
                        <?= count($buku) ?> Buku
                    </span>
                </div>

                <!-- DAFTAR BUKU -->
                <div class="book-grid">

                    <?php if (count($buku) > 0): ?>

                        <?php foreach ($buku as $item): ?>

                            <div class="book-card">

                                <div class="book-cover">
                                    <i class="fa-solid fa-book-open"></i>
                                </div>

                                <div class="book-info">

                                    <span class="book-category">
                                        <?= esc($item['nama_kategori'] ?? 'Tanpa Kategori') ?>
                                    </span>

                                    <h3>
                                        <?= esc($item['judul'] ?? '-') ?>
                                    </h3>

                                    <p class="book-author">
                                        <i class="fa-regular fa-user"></i>
                                        <?= esc($item['pengarang'] ?? '-') ?>
                                    </p>

                                    <div class="book-details">

                                        <p>
                                            <span>Penerbit</span>
                                            <?= esc($item['penerbit'] ?? '-') ?>
                                        </p>

                                        <p>
                                            <span>Tahun Terbit</span>
                                            <?= esc($item['tahun_terbit'] ?? '-') ?>
                                        </p>

                                    </div>

                                    <div class="book-stock">

                                        <?php if ((int) ($item['jumlah_tersedia'] ?? 0) > 0): ?>

                                            <span class="stock-available">
                                                <i class="fa-solid fa-circle-check"></i>
                                                Tersedia
                                            </span>

                                        <?php else: ?>

                                            <span class="stock-empty">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                Stok Habis
                                            </span>

                                        <?php endif; ?>

                                        <strong>
                                            Stok: <?= esc($item['jumlah_tersedia'] ?? 0) ?>
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="empty-catalog">
                            <i class="fa-solid fa-book-open"></i>

                            <h3>
                                <?= $keyword !== '' || $kategori_terpilih !== ''
                                    ? 'Buku Tidak Ditemukan'
                                    : 'Belum Ada Koleksi Buku' ?>
                            </h3>

                            <p>
                                <?= $keyword !== '' || $kategori_terpilih !== ''
                                    ? 'Coba gunakan kata kunci atau kategori lainnya.'
                                    : 'Data buku belum tersedia di database perpustakaan.' ?>
                            </p>

                            <?php if ($keyword !== '' || $kategori_terpilih !== ''): ?>
                                <a href="<?= base_url('katalog') ?>">
                                    Tampilkan Semua Buku
                                </a>
                            <?php endif; ?>
                        </div>

                    <?php endif; ?>

                </div>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="catalog-footer">
        <div class="catalog-container">
            <p>
                &copy; 2026 Perpustakaan Fakultas Teknik
                Universitas Pancasila
            </p>
        </div>
    </footer>

</body>
</html>

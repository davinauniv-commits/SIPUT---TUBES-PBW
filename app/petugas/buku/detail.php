<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Data Buku | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .detail-panel {
            max-width: 800px;
            background: white;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            padding: 25px;
        }

        .detail-cover {
            width: 110px;
            height: 145px;
            background: #f1f3f6;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
            color: #b89539;
            font-size: 45px;
            margin-bottom: 22px;
        }

        .detail-title {
            font-size: 22px;
            color: #102b50;
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #edf0f4;
            font-size: 12px;
        }

        .detail-row span {
            color: #8993a0;
        }

        .detail-row strong {
            color: #26364a;
            text-align: right;
        }

        .btn-back {
            display: inline-block;
            margin-top: 22px;
            padding: 11px 18px;
            border-radius: 7px;
            background: #102b50;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <header class="topbar">

            <div class="page-heading">
                <h1>Petugas</h1>
                <p>Informasi detail koleksi buku perpustakaan.</p>
            </div>

        </header>


        <div class="book-page-heading">
            <h2>Detail Buku</h2>
            <p>Informasi lengkap mengenai koleksi buku.</p>
        </div>


        <section class="detail-panel">

            <div class="detail-cover">
                <i class="fa-solid fa-book-open"></i>
            </div>

            <h2 class="detail-title">
                <?= esc($buku['judul']) ?>
            </h2>


            <div class="detail-row">
                <span>ID Buku</span>
                <strong><?= esc($buku['id_buku']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Pengarang</span>
                <strong><?= esc($buku['pengarang'] ?: '-') ?></strong>
            </div>

            <div class="detail-row">
                <span>Penerbit</span>
                <strong><?= esc($buku['penerbit'] ?: '-') ?></strong>
            </div>

            <div class="detail-row">
                <span>Kategori</span>
                <strong><?= esc($buku['nama_kategori']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Tahun Terbit</span>
                <strong><?= esc($buku['tahun_terbit'] ?: '-') ?></strong>
            </div>

            <div class="detail-row">
                <span>Stok Tersedia</span>
                <strong><?= esc($buku['jumlah_tersedia']) ?> Buku</strong>
            </div>


            <a href="<?= base_url('petugas/daftar-buku') ?>"
               class="btn-back">

                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Daftar Buku

            </a>

        </section>

    </main>

</div>

<script src="<?= base_url('javascript/sidebar.js?v=22') ?>"></script>

</body>
</html>

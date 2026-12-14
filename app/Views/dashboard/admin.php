<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <img src="<?= base_url('img/logo-up.png') ?>" alt="Logo Universitas Pancasila">

            <div>
                <h3>Perpustakaan Teknik</h3>
                <p>Universitas Pancasila</p>
            </div>
        </div>

        <nav class="sidebar-menu">

            <a href="<?= base_url('dashboard/admin') ?>" class="menu-item active">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <div class="menu-heading">
                <i class="fa-solid fa-users"></i>
                <span>Data Pengguna</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </div>

            <div class="submenu">
                <a href="#">Anggota</a>
                <a href="#">Petugas</a>
            </div>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-book-open-reader"></i>
                <span>Akun Pengguna</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-file-shield"></i>
                <span>Hak akses pengguna</span>
            </a>

            <div class="menu-heading">
                <i class="fa-solid fa-right-left"></i>
                <span>Monitoring</span>
                <i class="fa-solid fa-chevron-down arrow"></i>
            </div>

            <div class="submenu">
                <a href="#">Data Peminjaman</a>
                <a href="#">Data Reservasi</a>
                <a href="#">Data Jaminan</a>
            </div>

        </nav>

        <div class="sidebar-bottom">
            <a href="<?= base_url('logout') ?>">
                <i class="fa-solid fa-right-from-bracket"></i>
                Keluar
            </a>
        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">

            <div class="page-heading">
                <h1>Dashboard Admin</h1>
                <p>Kelola seluruh data perpustakaan Fakultas Teknik.</p>
            </div>

            <div class="topbar-right">

                <div class="notification">
                    <i class="fa-regular fa-bell"></i>
                </div>

                <div class="profile">
                    <i class="fa-solid fa-circle-user"></i>
                    <span><?= esc($namaAdmin) ?></span>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>

            </div>

        </header>


        <!-- STATISTIK -->
        <section class="statistics">

            <div class="stat-card">
                <div class="stat-icon gold">
                    <i class="fa-solid fa-book-open"></i>
                </div>

                <div>
                    <h2><?= number_format($totalBuku, 0, ',', '.') ?></h2>
                    <p>Koleksi Buku</p>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <h2><?= number_format($totalAnggota, 0, ',', '.') ?></h2>
                    <p>Anggota</p>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-arrow-right-arrow-left"></i>
                </div>

                <div>
                    <h2><?= number_format($peminjamanAktif, 0, ',', '.') ?></h2>
                    <p>Peminjaman Aktif</p>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <div>
                    <h2><?= number_format($keterlambatan, 0, ',', '.') ?></h2>
                    <p>Keterlambatan</p>
                </div>
            </div>

        </section>


        <!-- PEMINJAMAN TERBARU -->
        <section class="content-card loan-section">

            <div class="section-header">
                <h3>Peminjaman Terbaru</h3>
                <a href="#" class="see-all">
                    Lihat Semua
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($peminjamanTerbaru)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($peminjamanTerbaru as $pinjam): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        PJ-<?= str_pad($pinjam['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?>
                                    </td>

                                    <td>
                                        <?= esc($pinjam['judul_buku'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= date('d M Y', strtotime($pinjam['tgl_pinjam'])) ?>
                                    </td>

                                    <td>
                                        <span class="status-badge">
                                            <?= esc(ucfirst($pinjam['status'])) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty-data">
                                    Belum ada data peminjaman.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>


        <!-- INFORMASI SISTEM -->
        <section class="content-card activity-section">

            <div class="section-header">
                <h3>Informasi Sistem</h3>
            </div>

            <div class="information-list">

                <div class="information-item">
                    <i class="fa-solid fa-layer-group"></i>
                    <div>
                        <h4>Kategori Buku</h4>
                        <p><?= $totalKategori ?> kategori terdaftar</p>
                    </div>
                </div>

                <div class="information-item">
                    <i class="fa-solid fa-user-tie"></i>
                    <div>
                        <h4>Petugas Perpustakaan</h4>
                        <p><?= $totalPetugas ?> petugas terdaftar</p>
                    </div>
                </div>

                <div class="information-item">
                    <i class="fa-solid fa-bookmark"></i>
                    <div>
                        <h4>Reservasi Buku</h4>
                        <p><?= $totalReservasi ?> reservasi tercatat</p>
                    </div>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>

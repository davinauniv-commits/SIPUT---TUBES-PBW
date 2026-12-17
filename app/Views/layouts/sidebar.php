<?php

$currentPath = trim(service('uri')->getPath(), '/');

$currentPath = preg_replace(
    '#^index\.php/?#',
    '',
    $currentPath
);

$role = session()->get('role');

$isAdminRole = $role === 'admin';
$isPetugasRole = $role === 'petugas';
$isMahasiswaRole = $role === 'mahasiswa';

// Dashboard berdasarkan role
if ($isAdminRole) {
    $dashboardPath = 'dashboard/admin';
} elseif ($isPetugasRole) {
    $dashboardPath = 'dashboard/petugas';
} else {
    $dashboardPath = 'dashboard/mahasiswa';
}

// =====================================
// MENU ADMIN
// =====================================

$isAnggota = $currentPath === 'pengguna/anggota';
$isDataPetugas = $currentPath === 'pengguna/petugas';

$isPenggunaOpen = $isAnggota || $isDataPetugas;

$isMonitoringPeminjaman = $currentPath === 'monitoring/peminjaman';
$isMonitoringReservasi = $currentPath === 'monitoring/reservasi';
$isMonitoringJaminan = $currentPath === 'monitoring/jaminan';

$isMonitoringOpen =
    $isMonitoringPeminjaman ||
    $isMonitoringReservasi ||
    $isMonitoringJaminan;

$isProfilAdmin = $currentPath === 'admin/profil';

// =====================================
// MENU PETUGAS
// =====================================

$isDaftarBuku = (
    $currentPath === 'petugas/daftar-buku' ||
    preg_match('#^petugas/buku/(tambah|detail|edit|hapus)(/|$)#', $currentPath)
);

$isPeminjamanBuku = $currentPath === 'petugas/peminjaman';
$isPengembalianBuku = $currentPath === 'petugas/pengembalian';

$isProsesBukuOpen =
    $isPeminjamanBuku ||
    $isPengembalianBuku;

$isReservasiPetugas = $currentPath === 'petugas/reservasi';

$isKelolaBuku = $currentPath === 'petugas/buku';
$isKelolaKategori = $currentPath === 'petugas/kategori';

$isKelolaBukuOpen =
    $isKelolaBuku ||
    $isKelolaKategori;

$isProfilPetugas = $currentPath === 'petugas/profil';

// =====================================
// MENU MAHASISWA
// =====================================

$isDashboardMahasiswa = $currentPath === 'dashboard/mahasiswa';

$isDaftarBukuMahasiswa = (
    $currentPath === 'mahasiswa/daftar-buku' ||
    preg_match('#^mahasiswa/buku(/|$)#', $currentPath)
);

$isReservasiMahasiswa = $currentPath === 'mahasiswa/reservasi';

$isRiwayatMahasiswa = $currentPath === 'mahasiswa/riwayat-peminjaman';

$isProfilMahasiswa = $currentPath === 'mahasiswa/profil';

?>

<aside class="sidebar">

    <!-- LOGO -->
    <div class="brand">

        <img src="<?= base_url('img/logo-up.png') ?>"
             alt="Logo Universitas Pancasila">

        <div>
            <h3>Perpustakaan Teknik</h3>
            <p>Universitas Pancasila</p>
        </div>

    </div>

    <div class="sidebar-menu">

        <!-- DASHBOARD -->
        <a href="<?= base_url($dashboardPath) ?>"
           class="menu-item <?= (
               ($isAdminRole && $currentPath === 'dashboard/admin') ||
               ($isPetugasRole && $currentPath === 'dashboard/petugas') ||
               $isDashboardMahasiswa
           ) ? 'active' : '' ?>">

            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>

        </a>

        <!-- ================================= -->
        <!-- MENU KHUSUS ADMIN -->
        <!-- ================================= -->

        <?php if ($isAdminRole): ?>

            <!-- DATA PENGGUNA -->
            <div class="menu-group">

                <div class="menu-heading <?= $isPenggunaOpen ? 'open' : '' ?>"
                     data-dropdown="true">

                    <i class="fa-solid fa-users"></i>
                    <span>Data Pengguna</span>
                    <i class="fa-solid fa-chevron-down arrow"></i>

                </div>

                <div class="submenu">

                    <a href="<?= base_url('pengguna/anggota') ?>"
                       class="<?= $isAnggota ? 'active' : '' ?>">
                        Anggota
                    </a>

                    <a href="<?= base_url('pengguna/petugas') ?>"
                       class="<?= $isDataPetugas ? 'active' : '' ?>">
                        Petugas
                    </a>

                </div>

            </div>

            <!-- MONITORING -->
            <div class="menu-group">

                <div class="menu-heading <?= $isMonitoringOpen ? 'open' : '' ?>"
                     data-dropdown="true">

                    <i class="fa-solid fa-right-left"></i>
                    <span>Monitoring</span>
                    <i class="fa-solid fa-chevron-down arrow"></i>

                </div>

                <div class="submenu">

                    <a href="<?= base_url('monitoring/peminjaman') ?>"
                       class="<?= $isMonitoringPeminjaman ? 'active' : '' ?>">
                        Data Peminjaman
                    </a>

                    <a href="<?= base_url('monitoring/reservasi') ?>"
                       class="<?= $isMonitoringReservasi ? 'active' : '' ?>">
                        Data Reservasi
                    </a>

                    <a href="<?= base_url('monitoring/jaminan') ?>"
                       class="<?= $isMonitoringJaminan ? 'active' : '' ?>">
                        Data Jaminan
                    </a>

                </div>

            </div>

            <!-- PROFIL ADMIN (DI LUAR DROPDOWN) -->
            <a href="<?= base_url('admin/profil') ?>"
               class="menu-item <?= $isProfilAdmin ? 'active' : '' ?>">

                <i class="fa-solid fa-user"></i>
                <span>Profil</span>

            </a>

        <?php endif; ?>

        <!-- ================================= -->
        <!-- MENU KHUSUS PETUGAS -->
        <!-- ================================= -->

        <?php if ($isPetugasRole): ?>

            <!-- DAFTAR BUKU -->
            <a href="<?= base_url('petugas/daftar-buku') ?>"
               class="menu-item <?= $isDaftarBuku ? 'active' : '' ?>">

                <i class="fa-solid fa-book-open"></i>
                <span>Kelola Buku</span>

            </a>

            <!-- PROSES BUKU -->
            <div class="menu-group">

                <div class="menu-heading <?= $isProsesBukuOpen ? 'open' : '' ?>"
                     data-dropdown="true">

                    <i class="fa-solid fa-gears"></i>
                    <span>Proses Buku</span>
                    <i class="fa-solid fa-chevron-down arrow"></i>

                </div>

                <div class="submenu">

                    <a href="<?= base_url('petugas/peminjaman') ?>"
                       class="<?= $isPeminjamanBuku ? 'active' : '' ?>">
                        Peminjaman Buku
                    </a>

                    <a href="<?= base_url('petugas/pengembalian') ?>"
                       class="<?= $isPengembalianBuku ? 'active' : '' ?>">
                        Pengembalian Buku
                    </a>

                </div>

            </div>

            <!-- RESERVASI -->
            <a href="<?= base_url('petugas/reservasi') ?>"
               class="menu-item <?= $isReservasiPetugas ? 'active' : '' ?>">

                <i class="fa-regular fa-calendar-plus"></i>
                <span>Reservasi</span>

            </a>

            <!-- PROFIL PETUGAS -->
            <a href="<?= base_url('petugas/profil') ?>"
               class="menu-item <?= $isProfilPetugas ? 'active' : '' ?>">

                <i class="fa-solid fa-user"></i>
                <span>Profil</span>

            </a>

        <?php endif; ?>

        <!-- ================================= -->
        <!-- MENU KHUSUS MAHASISWA -->
        <!-- ================================= -->

        <?php if ($isMahasiswaRole): ?>

            <!-- DAFTAR BUKU -->
            <a href="<?= base_url('mahasiswa/daftar-buku') ?>"
               class="menu-item <?= $isDaftarBukuMahasiswa ? 'active' : '' ?>">

                <i class="fa-solid fa-book-open"></i>
                <span>Daftar Buku</span>

            </a>

            <!-- RESERVASI SAYA -->
            <a href="<?= base_url('mahasiswa/reservasi') ?>"
               class="menu-item <?= $isReservasiMahasiswa ? 'active' : '' ?>">

                <i class="fa-regular fa-calendar-check"></i>
                <span>Reservasi Saya</span>

            </a>

            <!-- RIWAYAT PEMINJAMAN -->
            <a href="<?= base_url('mahasiswa/riwayat-peminjaman') ?>"
               class="menu-item <?= $isRiwayatMahasiswa ? 'active' : '' ?>">

                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Riwayat Peminjaman</span>

            </a>

            <!-- PROFIL MAHASISWA -->
            <a href="<?= base_url('mahasiswa/profil') ?>"
               class="menu-item <?= $isProfilMahasiswa ? 'active' : '' ?>">

                <i class="fa-solid fa-user"></i>
                <span>Profil</span>

            </a>

        <?php endif; ?>

    </div>

    <!-- LOGOUT -->
    <div class="sidebar-bottom">

        <a href="<?= base_url('logout') ?>">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Keluar</span>
        </a>

    </div>

</aside>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

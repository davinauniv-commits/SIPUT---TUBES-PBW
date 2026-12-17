<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// =====================================
// HALAMAN UTAMA
// =====================================

$routes->get('/', 'Home::index');
$routes->get('katalog', 'Katalog::index');
$routes->get('tentang', 'Tentang::index');

// =====================================
// LOGIN
// =====================================

$routes->get('login', 'Login::index');
$routes->post('login/proses', 'Login::proses');
$routes->get('logout', 'Login::logout');

// =====================================
// DASHBOARD
// =====================================

$routes->get('dashboard/admin', 'Dashboard_admin::admin');
$routes->get('dashboard/petugas', 'Dashboard_petugas::index');

// =====================================
// DAFTAR BUKU PETUGAS
// =====================================

$routes->get('petugas/daftar-buku', 'BukuPetugas::index');

$routes->match(
    ['get', 'post'],
    'petugas/buku/tambah',
    'BukuPetugas::tambah'
);

$routes->get(
    'petugas/buku/detail/(:num)',
    'BukuPetugas::detail/$1'
);

$routes->match(
    ['get', 'post'],
    'petugas/buku/edit/(:num)',
    'BukuPetugas::edit/$1'
);

$routes->post(
    'petugas/buku/hapus/(:num)',
    'BukuPetugas::hapus/$1'
);

// =====================================
// PENGELOLAAN PENGGUNA
// =====================================

$routes->get('pengguna/anggota', 'Pengguna::anggota');
$routes->get('pengguna/petugas', 'Pengguna::petugas');

// =====================================
// MONITORING PEMINJAMAN
// =====================================

$routes->get('monitoring/peminjaman', 'Monitoring::peminjaman');
$routes->get('monitoring/peminjaman/pdf', 'Monitoring::downloadPdf');
$routes->get('monitoring/peminjaman/excel', 'Monitoring::downloadExcel');

// =====================================
// MONITORING RESERVASI
// =====================================

$routes->get('monitoring/reservasi', 'Monitoring::reservasi');
$routes->get('monitoring/reservasi/pdf', 'Monitoring::downloadReservasiPdf');
$routes->get('monitoring/reservasi/excel', 'Monitoring::downloadReservasiExcel');

// =====================================
// MONITORING JAMINAN
// =====================================

$routes->get('monitoring/jaminan', 'Monitoring::jaminan');
$routes->get('monitoring/jaminan/pdf', 'Monitoring::downloadJaminanPdf');
$routes->get('monitoring/jaminan/excel', 'Monitoring::downloadJaminanExcel');

$routes->get('petugas/peminjaman', 'PeminjamanPetugas::index');
$routes->post('petugas/peminjaman/simpan', 'PeminjamanPetugas::simpan');


$routes->get('petugas/pengembalian', 'PengembalianPetugas::index');
$routes->post('petugas/pengembalian/proses', 'PengembalianPetugas::proses');


// =====================================
// RESERVASI PETUGAS
// =====================================

$routes->get('petugas/reservasi', 'ReservasiPetugas::index');
$routes->post('petugas/reservasi/konfirmasi/(:num)', 'ReservasiPetugas::konfirmasi/$1');
$routes->post('petugas/reservasi/tolak/(:num)', 'ReservasiPetugas::tolak/$1');

$routes->get('dashboard/mahasiswa', 'Dashboard_mahasiswa::index');
$routes->get('mahasiswa/daftar-buku', 'DaftarBukuMahasiswa::index');
$routes->get('mahasiswa/reservasi', 'ReservasiMahasiswa::index');
$routes->post('mahasiswa/reservasi/simpan', 'ReservasiMahasiswa::simpan');

$routes->get('mahasiswa/riwayat-peminjaman', 'RiwayatPeminjamanMahasiswa::index');


$routes->get('mahasiswa/profil', 'ProfilMahasiswa::index');
$routes->post('mahasiswa/profil/ganti-password', 'ProfilMahasiswa::gantiPassword');


$routes->get('petugas/profil', 'PetugasProfil::index');
$routes->post('petugas/profil/ganti-password', 'PetugasProfil::gantiPassword');

$routes->get('admin/profil', 'AdminProfil::index');
$routes->post('admin/profil/ganti-password', 'AdminProfil::gantiPassword');
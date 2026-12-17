<?php

namespace App\Controllers;

class Dashboard_mahasiswa extends BaseController
{
    public function index()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'mahasiswa'
        ) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();
        $idMahasiswa = session()->get('id_pengguna');

        // Data mahasiswa
        $mahasiswa = $db->table('mahasiswa')
            ->where('id_pengguna', $idMahasiswa)
            ->get()
            ->getRowArray();

        if (!$mahasiswa) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        // Total koleksi buku
        $totalBuku = $db->table('buku')
            ->countAllResults();

        // Total buku yang tersedia
        $bukuTersedia = $db->table('buku')
            ->where('jumlah_tersedia >', 0)
            ->countAllResults();

        // Reservasi aktif
        $reservasiAktif = $db->table('reservasi')
            ->where('id_mahasiswa', $idMahasiswa)
            ->whereIn('status', ['menunggu', 'siap diambil'])
            ->countAllResults();

        // Peminjaman aktif
        $peminjamanAktif = $db->table('peminjaman')
            ->where('id_mahasiswa', $idMahasiswa)
            ->where('status', 'dipinjam')
            ->countAllResults();

        // Riwayat peminjaman terbaru
        $riwayatPeminjaman = $db->table('peminjaman p')
            ->select("
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.tgl_kembali,
                p.status,
                GROUP_CONCAT(b.judul SEPARATOR ', ') AS daftar_buku
            ")
            ->join('detail_pinjam dp', 'dp.id_peminjaman = p.id_peminjaman')
            ->join('buku b', 'b.id_buku = dp.id_buku')
            ->where('p.id_mahasiswa', $idMahasiswa)
            ->groupBy([
                'p.id_peminjaman',
                'p.tgl_pinjam',
                'p.tgl_jatuh_tempo',
                'p.tgl_kembali',
                'p.status'
            ])
            ->orderBy('p.id_peminjaman', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // Reservasi terbaru
        $riwayatReservasi = $db->table('reservasi r')
            ->select("
                r.id_reservasi,
                r.tgl_reservasi,
                r.batas_pengambilan,
                r.status,
                b.judul
            ")
            ->join('buku b', 'b.id_buku = r.id_buku')
            ->where('r.id_mahasiswa', $idMahasiswa)
            ->orderBy('r.id_reservasi', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        return view('mahasiswa/dashboard/index', [
            'title' => 'Dashboard Mahasiswa',
            'mahasiswa' => $mahasiswa,
            'totalBuku' => $totalBuku,
            'bukuTersedia' => $bukuTersedia,
            'reservasiAktif' => $reservasiAktif,
            'peminjamanAktif' => $peminjamanAktif,
            'riwayatPeminjaman' => $riwayatPeminjaman,
            'riwayatReservasi' => $riwayatReservasi
        ]);
    }
}

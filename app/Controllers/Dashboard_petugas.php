<?php

namespace App\Controllers;

class Dashboard_petugas extends BaseController
{
    public function index()
    {
        // Validasi hak akses
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        $idPetugas = (int) session()->get('id_pengguna');
        $hariIni = date('Y-m-d');

        // =====================================
        // PROFIL PETUGAS
        // =====================================

        $profilPetugas = $db->table('petugas')
            ->select('nip, shift')
            ->where('id_pengguna', $idPetugas)
            ->get()
            ->getRowArray();

        // =====================================
        // STATISTIK BUKU
        // =====================================

        $totalJudul = $db->table('buku')
            ->countAllResults();

        $stok = $db->table('buku')
            ->selectSum('jumlah_tersedia', 'total')
            ->get()
            ->getRow();

        $totalStokTersedia = (int) ($stok->total ?? 0);

        // =====================================
        // PEMINJAMAN AKTIF
        // =====================================

        $peminjamanAktif = $db->table('peminjaman')
            ->where('id_petugas', $idPetugas)
            ->where('status', 'dipinjam')
            ->where('tgl_kembali', null)
            ->countAllResults();

        // =====================================
        // PEMINJAMAN TERLAMBAT
        // =====================================

        $terlambat = $db->table('peminjaman')
            ->where('id_petugas', $idPetugas)
            ->where('status', 'dipinjam')
            ->where('tgl_kembali', null)
            ->where('tgl_jatuh_tempo <', $hariIni)
            ->countAllResults();

        // =====================================
        // RESERVASI MENUNGGU
        // =====================================

        $reservasiMenunggu = $db->table('reservasi')
            ->groupStart()
                ->where('id_petugas', $idPetugas)
                ->orWhere('id_petugas', null)
            ->groupEnd()
            ->where('status', 'menunggu')
            ->countAllResults();

        // =====================================
        // PEMINJAMAN HARI INI
        // =====================================

        $peminjamanHariIni = $db->table('peminjaman')
            ->where('id_petugas', $idPetugas)
            ->where('tgl_pinjam', $hariIni)
            ->countAllResults();

        // =====================================
        // DATA PEMINJAMAN TERBARU
        // =====================================

        $peminjamanTerbaru = $db->table('peminjaman p')
            ->select("
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.tgl_kembali,
                p.status,
                u.nama AS nama_peminjam,
                m.nim,
                GROUP_CONCAT(
                    DISTINCT b.judul
                    ORDER BY b.judul
                    SEPARATOR ', '
                ) AS judul_buku
            ")
            ->join(
                'mahasiswa m',
                'm.id_pengguna = p.id_mahasiswa'
            )
            ->join(
                'pengguna u',
                'u.id_pengguna = m.id_pengguna'
            )
            ->join(
                'detail_pinjam dp',
                'dp.id_peminjaman = p.id_peminjaman',
                'left'
            )
            ->join(
                'buku b',
                'b.id_buku = dp.id_buku',
                'left'
            )
            ->where('p.id_petugas', $idPetugas)
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.tgl_pinjam', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        // =====================================
        // DATA RESERVASI TERBARU
        // =====================================

        $reservasiTerbaru = $db->table('reservasi r')
            ->select("
                r.id_reservasi,
                r.tgl_reservasi,
                r.batas_pengambilan,
                r.status,
                u.nama AS nama_peminjam,
                m.nim,
                b.judul
            ")
            ->join(
                'mahasiswa m',
                'm.id_pengguna = r.id_mahasiswa'
            )
            ->join(
                'pengguna u',
                'u.id_pengguna = m.id_pengguna'
            )
            ->join(
                'buku b',
                'b.id_buku = r.id_buku'
            )
            ->groupStart()
                ->where('r.id_petugas', $idPetugas)
                ->orWhere('r.id_petugas', null)
            ->groupEnd()
            ->where('r.status', 'menunggu')
            ->orderBy('r.tgl_reservasi', 'ASC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // =====================================
        // TAMPILKAN DASHBOARD
        // =====================================

        return view('dashboard/petugas', [
            'title' => 'Dashboard Petugas',
            'namaPetugas' => session()->get('nama'),
            'profilPetugas' => $profilPetugas,
            'totalJudul' => $totalJudul,
            'totalStokTersedia' => $totalStokTersedia,
            'peminjamanAktif' => $peminjamanAktif,
            'terlambat' => $terlambat,
            'reservasiMenunggu' => $reservasiMenunggu,
            'peminjamanHariIni' => $peminjamanHariIni,
            'peminjamanTerbaru' => $peminjamanTerbaru,
            'reservasiTerbaru' => $reservasiTerbaru,
            'hariIni' => $hariIni
        ]);
    }
}

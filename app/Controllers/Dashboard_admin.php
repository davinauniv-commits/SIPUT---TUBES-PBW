<?php

namespace App\Controllers;

class Dashboard_admin extends BaseController
{
    public function admin()
    {
        // Cek login dan hak akses admin
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(base_url('login'));
        }

        // Koneksi database
        $db = \Config\Database::connect();
        
        
        // 1. Total seluruh buku berdasarkan jumlah tersedia
        $totalBuku = $db->table('buku')
            ->selectSum('jumlah_tersedia', 'total')
            ->get()
            ->getRow()
            ->total ?? 0;

        $totalBuku = $db->table('buku')->countAllResults();

        // 2. Total mahasiswa
        $totalAnggota = $db->table('mahasiswa')
            ->countAllResults();

        // 3. Total peminjaman yang sedang berlangsung
        $peminjamanAktif = $db->table('peminjaman')
            ->where('status', 'dipinjam')
            ->countAllResults();

        // 4. Total peminjaman terlambat
        $keterlambatan = $db->table('peminjaman')
            ->where('status', 'dipinjam')
            ->where('tgl_jatuh_tempo <', date('Y-m-d'))
            ->countAllResults();

        // 5. Data peminjaman terbaru
        $peminjamanTerbaru = $db->table('peminjaman p')
            ->select('
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.status,
                m.nim,
                GROUP_CONCAT(b.judul SEPARATOR ", ") AS judul_buku
            ')
            ->join(
                'mahasiswa m',
                'm.id_pengguna = p.id_mahasiswa',
                'left'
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
            ->groupBy([
                'p.id_peminjaman',
                'p.tgl_pinjam',
                'p.tgl_jatuh_tempo',
                'p.status',
                'm.nim'
            ])
            ->orderBy('p.tgl_pinjam', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // 6. Total kategori buku
        $totalKategori = $db->table('kategori_buku')
            ->countAllResults();

        // 7. Total petugas
        $totalPetugas = $db->table('petugas')
            ->countAllResults();

        // 8. Total reservasi
        $totalReservasi = $db->table('reservasi')
            ->countAllResults();

        // Data yang dikirim ke halaman dashboard
        $data = [
            'title'             => 'Dashboard Admin',
            'namaAdmin'         => session()->get('nama'),
            'totalBuku'         => $totalBuku,
            'totalAnggota'      => $totalAnggota,
            'peminjamanAktif'   => $peminjamanAktif,
            'keterlambatan'     => $keterlambatan,
            'peminjamanTerbaru' => $peminjamanTerbaru,
            'totalKategori'     => $totalKategori,
            'totalPetugas'      => $totalPetugas,
            'totalReservasi'    => $totalReservasi
        ];

        return view('dashboard/admin', $data);
    }
}

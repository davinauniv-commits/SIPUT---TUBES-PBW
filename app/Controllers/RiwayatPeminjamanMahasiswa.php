<?php

namespace App\Controllers;

class RiwayatPeminjamanMahasiswa extends BaseController
{
    public function index()
    {
        // Pastikan mahasiswa sudah login
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'mahasiswa'
        ) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();
        $idMahasiswa = session()->get('id_pengguna');

        // Ambil riwayat peminjaman berdasarkan mahasiswa yang login
        $riwayat = $db->table('peminjaman p')
            ->select("
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.tgl_kembali,
                p.status,
                GROUP_CONCAT(
                    DISTINCT b.judul
                    ORDER BY b.judul
                    SEPARATOR ', '
                ) AS daftar_buku,
                COUNT(DISTINCT dp.id_buku) AS jumlah_buku
            ")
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
            ->where('p.id_mahasiswa', $idMahasiswa)
            ->groupBy([
                'p.id_peminjaman',
                'p.tgl_pinjam',
                'p.tgl_jatuh_tempo',
                'p.tgl_kembali',
                'p.status'
            ])
            ->orderBy('p.tgl_pinjam', 'DESC')
            ->get()
            ->getResultArray();

        // Hitung ringkasan riwayat
        $totalPeminjaman = count($riwayat);
        $sedangDipinjam = 0;
        $sudahDikembalikan = 0;

        foreach ($riwayat as $item) {
            $status = strtolower(trim($item['status'] ?? ''));

            if ($status === 'dipinjam') {
                $sedangDipinjam++;
            } elseif ($status === 'dikembalikan') {
                $sudahDikembalikan++;
            }
        }

        return view('mahasiswa/riwayat_peminjaman/index', [
            'title' => 'Riwayat Peminjaman',
            'riwayat' => $riwayat,
            'totalPeminjaman' => $totalPeminjaman,
            'sedangDipinjam' => $sedangDipinjam,
            'sudahDikembalikan' => $sudahDikembalikan
        ]);
    }
}

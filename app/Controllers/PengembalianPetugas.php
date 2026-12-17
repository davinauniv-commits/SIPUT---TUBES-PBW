<?php

namespace App\Controllers;

class PengembalianPetugas extends BaseController
{
    private function cekPetugas()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(base_url('login'));
        }

        return null;
    }

    // =====================================
    // HALAMAN PENGEMBALIAN
    // =====================================

    public function index()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        // Daftar peminjaman yang belum dikembalikan
        $peminjaman = $db->query("
            SELECT
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.status,
                m.nim,
                u.nama AS nama_mahasiswa,
                GROUP_CONCAT(
                    CONCAT(
                        b.judul,
                        ' (',
                        dp.jumlah,
                        ' eksemplar)'
                    )
                    SEPARATOR ', '
                ) AS daftar_buku
            FROM peminjaman p
            JOIN mahasiswa m
                ON m.id_pengguna = p.id_mahasiswa
            JOIN pengguna u
                ON u.id_pengguna = m.id_pengguna
            JOIN detail_pinjam dp
                ON dp.id_peminjaman = p.id_peminjaman
            JOIN buku b
                ON b.id_buku = dp.id_buku
            WHERE p.status = 'dipinjam'
            GROUP BY
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.status,
                m.nim,
                u.nama
            ORDER BY p.tgl_jatuh_tempo ASC
        ")->getResultArray();

        return view('petugas/pengembalian/index', [
            'peminjaman' => $peminjaman
        ]);
    }

    // =====================================
    // PROSES PENGEMBALIAN
    // =====================================

    public function proses()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        if (!$this->request->is('post')) {
            return redirect()->to(base_url('petugas/pengembalian'));
        }

        $idPeminjaman = (int) $this->request->getPost('id_peminjaman');
        $kondisi      = trim((string) $this->request->getPost('kondisi_kembali'));
        $keterangan   = trim((string) $this->request->getPost('keterangan'));

        // Validasi ID
        if ($idPeminjaman <= 0) {
            return redirect()->back()
                ->with('error', 'ID peminjaman tidak valid.');
        }

        // Validasi kondisi
        $kondisiDiizinkan = ['baik', 'rusak', 'hilang'];

        if (!in_array($kondisi, $kondisiDiizinkan, true)) {
            return redirect()->back()
                ->with('error', 'Pilih kondisi buku yang valid.');
        }

        // Batasi panjang keterangan
        if (mb_strlen($keterangan) > 1000) {
            return redirect()->back()
                ->with('error', 'Keterangan maksimal 1000 karakter.');
        }

        $db = \Config\Database::connect();

        $db->transBegin();

        try {
            // Kunci transaksi peminjaman agar tidak diproses dua kali
            $transaksi = $db->query(
                "SELECT id_peminjaman, status
                 FROM peminjaman
                 WHERE id_peminjaman = ?
                 FOR UPDATE",
                [$idPeminjaman]
            )->getRowArray();

            if (!$transaksi) {
                throw new \RuntimeException('Data peminjaman tidak ditemukan.');
            }

            if ($transaksi['status'] !== 'dipinjam') {
                throw new \RuntimeException('Peminjaman ini sudah diproses atau tidak berstatus dipinjam.');
            }

            // Ambil seluruh detail buku dalam transaksi
            $detail = $db->query(
                "SELECT id_detail, id_buku, jumlah
                 FROM detail_pinjam
                 WHERE id_peminjaman = ?
                 FOR UPDATE",
                [$idPeminjaman]
            )->getResultArray();

            if (empty($detail)) {
                throw new \RuntimeException('Detail buku pada peminjaman tidak ditemukan.');
            }

            // Simpan kondisi pengembalian pada setiap detail
            $db->table('detail_pinjam')
                ->where('id_peminjaman', $idPeminjaman)
                ->update([
                    'kondisi_kembali' => $kondisi,
                    'keterangan'      => $keterangan !== '' ? $keterangan : null
                ]);

            // Stok hanya kembali jika buku dalam kondisi baik
            if ($kondisi === 'baik') {
                foreach ($detail as $item) {
                    $db->table('buku')
                        ->set(
                            'jumlah_tersedia',
                            'jumlah_tersedia + ' . (int) $item['jumlah'],
                            false
                        )
                        ->where('id_buku', (int) $item['id_buku'])
                        ->update();

                    if ($db->affectedRows() !== 1) {
                        throw new \RuntimeException('Stok buku gagal diperbarui.');
                    }
                }
            }

            // Tandai transaksi sudah dikembalikan
            $db->table('peminjaman')
                ->where('id_peminjaman', $idPeminjaman)
                ->where('status', 'dipinjam')
                ->update([
                    'tgl_kembali' => date('Y-m-d'),
                    'status'      => 'dikembalikan'
                ]);

            if ($db->affectedRows() !== 1) {
                throw new \RuntimeException('Status pengembalian gagal diperbarui.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            $pesanStok = $kondisi === 'baik'
                ? ' Stok buku telah ditambahkan kembali.'
                : ' Stok tidak ditambahkan karena buku rusak atau hilang.';

            return redirect()->to(base_url('petugas/pengembalian'))
                ->with(
                    'success',
                    'Pengembalian buku berhasil diproses.' . $pesanStok
                );

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Proses pengembalian peminjaman #' .
                $idPeminjaman . ': ' . $e->getMessage()
            );

            return redirect()->to(base_url('petugas/pengembalian'))
                ->with(
                    'error',
                    'Pengembalian gagal diproses. ' . $e->getMessage()
                );
        }
    }
}

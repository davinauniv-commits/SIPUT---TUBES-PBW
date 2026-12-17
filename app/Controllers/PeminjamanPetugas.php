<?php

namespace App\Controllers;

class PeminjamanPetugas extends BaseController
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

    public function index()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        // Data mahasiswa
        $mahasiswa = $db->table('mahasiswa m')
            ->select('m.id_pengguna, m.nim, m.prodi, u.nama')
            ->join('pengguna u', 'u.id_pengguna = m.id_pengguna')
            ->orderBy('u.nama', 'ASC')
            ->get()
            ->getResultArray();

        // Buku yang masih tersedia
        $buku = $db->table('buku')
            ->select('id_buku, judul, pengarang, jumlah_tersedia')
            ->where('jumlah_tersedia >', 0)
            ->orderBy('judul', 'ASC')
            ->get()
            ->getResultArray();

        // Riwayat peminjaman
        $riwayat = $db->query("
            SELECT
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.tgl_kembali,
                p.status,
                u.nama AS nama_mahasiswa,
                m.nim,
                GROUP_CONCAT(
                    CONCAT(b.judul, ' (', dp.jumlah, ')')
                    SEPARATOR ', '
                ) AS daftar_buku
            FROM peminjaman p
            JOIN mahasiswa m
                ON m.id_pengguna = p.id_mahasiswa
            JOIN pengguna u
                ON u.id_pengguna = m.id_pengguna
            LEFT JOIN detail_pinjam dp
                ON dp.id_peminjaman = p.id_peminjaman
            LEFT JOIN buku b
                ON b.id_buku = dp.id_buku
            GROUP BY
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.tgl_kembali,
                p.status,
                u.nama,
                m.nim
            ORDER BY p.id_peminjaman DESC
            LIMIT 50
        ")->getResultArray();

        return view('petugas/peminjaman/index', [
            'mahasiswa' => $mahasiswa,
            'buku'      => $buku,
            'riwayat'   => $riwayat
        ]);
    }

    public function simpan()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        if (!$this->request->is('post')) {
            return redirect()->to(base_url('petugas/peminjaman'));
        }

        $db = \Config\Database::connect();

        $idMahasiswa = (int) $this->request->getPost('id_mahasiswa');
        $idBuku      = (int) $this->request->getPost('id_buku');
        $tglPinjam   = trim((string) $this->request->getPost('tgl_pinjam'));
        $durasi      = (int) $this->request->getPost('durasi');

        // =====================================
        // VALIDASI PETUGAS
        // =====================================

        $idPetugas = (int) (
            session()->get('id_pengguna')
            ?? session()->get('id_user')
            ?? 0
        );

        if ($idPetugas <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data akun petugas tidak ditemukan. Silakan login kembali.');
        }

        // =====================================
        // VALIDASI MAHASISWA
        // =====================================

        $anggota = $db->table('mahasiswa')
            ->where('id_pengguna', $idMahasiswa)
            ->get()
            ->getRowArray();

        if (!$anggota) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mahasiswa tidak ditemukan.');
        }

        // =====================================
        // VALIDASI BUKU
        // =====================================

        $dataBuku = $db->table('buku')
            ->where('id_buku', $idBuku)
            ->where('jumlah_tersedia >', 0)
            ->get()
            ->getRowArray();

        if (!$dataBuku) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Buku tidak ditemukan atau stok sudah habis.');
        }

        // =====================================
        // VALIDASI TANGGAL
        // =====================================

        $tanggal = \DateTime::createFromFormat('!Y-m-d', $tglPinjam);

        if (
            !$tanggal ||
            $tanggal->format('Y-m-d') !== $tglPinjam ||
            $tglPinjam > date('Y-m-d')
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tanggal peminjaman tidak valid.');
        }

        // =====================================
        // VALIDASI DURASI
        // =====================================

        if ($durasi < 1 || $durasi > 30) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Durasi peminjaman harus antara 1 sampai 30 hari.');
        }

        // =====================================
        // VALIDASI FOTO KTM
        // =====================================

        $fotoKTM = $this->request->getFile('file_ktm');

        if (!$fotoKTM || !$fotoKTM->isValid()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Foto KTM wajib diunggah.');
        }

        if ($fotoKTM->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ukuran foto KTM maksimal 2 MB.');
        }

        $mime = $fotoKTM->getMimeType();

        if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Foto KTM harus berformat JPG, JPEG, atau PNG.');
        }

        // =====================================
        // HITUNG TANGGAL JATUH TEMPO
        // =====================================

        $tanggalJatuhTempo = clone $tanggal;
        $tanggalJatuhTempo->modify('+' . $durasi . ' days');

        $tglJatuhTempo = $tanggalJatuhTempo->format('Y-m-d');

        // =====================================
        // SIAPKAN FOLDER FOTO KTM
        // =====================================

        $folderKTM = WRITEPATH . 'uploads/ktm/';

        if (!is_dir($folderKTM)) {
            if (!mkdir($folderKTM, 0755, true) && !is_dir($folderKTM)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Folder penyimpanan foto KTM gagal dibuat.');
            }
        }

        $namaFile = $fotoKTM->getRandomName();

        try {
            $fotoKTM->move($folderKTM, $namaFile);
        } catch (\Throwable $e) {
            log_message('error', 'Upload KTM: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Foto KTM gagal diunggah.');
        }

        $lokasiFoto = 'uploads/ktm/' . $namaFile;

        // =====================================
        // SIMPAN TRANSAKSI
        // =====================================

        $db->transBegin();

        try {
            // Kunci dan periksa stok terbaru
            $dataBuku = $db->query(
                "SELECT id_buku, jumlah_tersedia
                 FROM buku
                 WHERE id_buku = ?
                 FOR UPDATE",
                [$idBuku]
            )->getRowArray();

            if (!$dataBuku || (int) $dataBuku['jumlah_tersedia'] < 1) {
                throw new \RuntimeException('Stok buku sudah habis.');
            }

            // Kurangi stok
            $db->table('buku')
                ->set('jumlah_tersedia', 'jumlah_tersedia - 1', false)
                ->where('id_buku', $idBuku)
                ->where('jumlah_tersedia >', 0)
                ->update();

            if ($db->affectedRows() !== 1) {
                throw new \RuntimeException('Stok buku gagal diperbarui.');
            }

            // Simpan peminjaman
            $db->table('peminjaman')->insert([
                'id_mahasiswa'   => $idMahasiswa,
                'id_petugas'     => $idPetugas,
                'id_reservasi'   => null,
                'tgl_pinjam'     => $tglPinjam,
                'tgl_jatuh_tempo'=> $tglJatuhTempo,
                'tgl_kembali'    => null,
                'status'         => 'dipinjam'
            ]);

            $idPeminjaman = $db->insertID();

            if (!$idPeminjaman) {
                throw new \RuntimeException('Data peminjaman gagal disimpan.');
            }

            // Simpan detail buku
            $db->table('detail_pinjam')->insert([
                'id_peminjaman'   => $idPeminjaman,
                'id_buku'         => $idBuku,
                'jumlah'          => 1,
                'kondisi_kembali' => null,
                'keterangan'      => null
            ]);

            // Simpan lokasi foto KTM
            $db->table('jaminan')->insert([
                'id_peminjaman' => $idPeminjaman,
                'foto_jaminan' => $lokasiFoto
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            return redirect()->to(base_url('petugas/peminjaman'))
                ->with(
                    'success',
                    'Peminjaman berhasil diproses dan foto KTM berhasil disimpan. ID transaksi: ' . $idPeminjaman
                );

        } catch (\Throwable $e) {
            $db->transRollback();

            // Hapus file jika penyimpanan database gagal
            $pathFoto = $folderKTM . $namaFile;

            if (is_file($pathFoto)) {
                unlink($pathFoto);
            }

            log_message('error', 'Proses peminjaman: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Peminjaman gagal diproses. Periksa kembali data peminjaman dan database.'
                );
        }
    }
}

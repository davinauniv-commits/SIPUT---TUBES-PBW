<?php

namespace App\Controllers;

class ReservasiPetugas extends BaseController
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
    // HALAMAN RESERVASI
    // =====================================

    public function index()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $status = $this->request->getGet('status') ?? 'menunggu';
        $keyword = trim($this->request->getGet('q') ?? '');

        $builder = $db->table('reservasi r');

        $builder->select('
            r.id_reservasi,
            r.id_mahasiswa,
            r.id_buku,
            r.id_petugas,
            r.tgl_reservasi,
            r.batas_pengambilan,
            r.status,
            m.nim,
            m.prodi,
            u.nama AS nama_mahasiswa,
            b.judul AS judul_buku,
            b.pengarang
        ');

        $builder->join(
            'mahasiswa m',
            'm.id_pengguna = r.id_mahasiswa'
        );

        $builder->join(
            'pengguna u',
            'u.id_pengguna = m.id_pengguna'
        );

        $builder->join(
            'buku b',
            'b.id_buku = r.id_buku'
        );

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('r.id_reservasi', $keyword)
                ->orLike('m.nim', $keyword)
                ->orLike('u.nama', $keyword)
                ->orLike('b.judul', $keyword)
                ->groupEnd();
        }

        if ($status === 'menunggu') {
            $builder->where('r.status', 'menunggu');
        } elseif ($status === 'siap') {
            $builder->where('r.status', 'siap diambil');
        } elseif ($status === 'riwayat') {
            $builder->whereIn('r.status', [
                'selesai',
                'batal',
                'kedaluwarsa'
            ]);
        } else {
            $status = 'menunggu';
            $builder->where('r.status', 'menunggu');
        }

        $reservasi = $builder
            ->orderBy('r.tgl_reservasi', 'DESC')
            ->get()
            ->getResultArray();

        // Menghitung jumlah setiap kategori status
        $jumlahMenunggu = $db->table('reservasi')
            ->where('status', 'menunggu')
            ->countAllResults();

        $jumlahSiap = $db->table('reservasi')
            ->where('status', 'siap diambil')
            ->countAllResults();

        $jumlahRiwayat = $db->table('reservasi')
            ->whereIn('status', [
                'selesai',
                'batal',
                'kedaluwarsa'
            ])
            ->countAllResults();

        return view('petugas/reservasi/index', [
            'reservasi' => $reservasi,
            'statusAktif' => $status,
            'keyword' => $keyword,
            'jumlahMenunggu' => $jumlahMenunggu,
            'jumlahSiap' => $jumlahSiap,
            'jumlahRiwayat' => $jumlahRiwayat
        ]);
    }

    // =====================================
    // KONFIRMASI RESERVASI
    // =====================================

    public function konfirmasi($id)
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $dataReservasi = $db->table('reservasi')
            ->where('id_reservasi', $id)
            ->where('status', 'menunggu')
            ->get()
            ->getRowArray();

        if (!$dataReservasi) {
            return redirect()->to(base_url('petugas/reservasi'))
                ->with('error', 'Reservasi tidak ditemukan atau sudah diproses.');
        }

        $idPetugas = session()->get('id_pengguna')
            ?? session()->get('id_user');

        if (!$idPetugas) {
            return redirect()->to(base_url('petugas/reservasi'))
                ->with('error', 'Data petugas tidak ditemukan dalam sesi login.');
        }

        $batasPengambilan = date(
            'Y-m-d',
            strtotime($dataReservasi['tgl_reservasi'] . ' +3 days')
        );

        $berhasil = $db->table('reservasi')
            ->where('id_reservasi', $id)
            ->where('status', 'menunggu')
            ->update([
                'id_petugas' => $idPetugas,
                'status' => 'siap diambil',
                'batas_pengambilan' => $batasPengambilan
            ]);

        if ($berhasil) {
            return redirect()->to(base_url('petugas/reservasi?status=menunggu'))
                ->with('success', 'Reservasi berhasil dikonfirmasi.');
        }

        return redirect()->to(base_url('petugas/reservasi'))
            ->with('error', 'Reservasi gagal dikonfirmasi.');
    }

    // =====================================
    // TOLAK RESERVASI
    // =====================================

    public function tolak($id)
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $dataReservasi = $db->table('reservasi')
            ->where('id_reservasi', $id)
            ->where('status', 'menunggu')
            ->get()
            ->getRowArray();

        if (!$dataReservasi) {
            return redirect()->to(base_url('petugas/reservasi'))
                ->with('error', 'Reservasi tidak ditemukan atau sudah diproses.');
        }

        $idPetugas = session()->get('id_pengguna')
            ?? session()->get('id_user');

        if (!$idPetugas) {
            return redirect()->to(base_url('petugas/reservasi'))
                ->with('error', 'Data petugas tidak ditemukan dalam sesi login.');
        }

        $berhasil = $db->table('reservasi')
            ->where('id_reservasi', $id)
            ->where('status', 'menunggu')
            ->update([
                'id_petugas' => $idPetugas,
                'status' => 'batal'
            ]);

        if ($berhasil) {
            return redirect()->to(base_url('petugas/reservasi?status=menunggu'))
                ->with('success', 'Reservasi berhasil ditolak.');
        }

        return redirect()->to(base_url('petugas/reservasi'))
            ->with('error', 'Reservasi gagal ditolak.');
    }
}

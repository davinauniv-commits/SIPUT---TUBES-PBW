<?php

namespace App\Controllers;

class Pengguna extends BaseController
{
    private function cekAdmin()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(base_url('login'));
        }

        return null;
    }

    public function anggota()
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $anggota = $db->table('mahasiswa m')
            ->select('
                m.id_pengguna,
                m.nim,
                m.prodi,
                m.no_hp,
                p.nama,
                p.username,
                p.email
            ')
            ->join('pengguna p', 'p.id_pengguna = m.id_pengguna')
            ->orderBy('p.nama', 'ASC')
            ->get()
            ->getResultArray();

        return view('pengguna/anggota', [
            'namaAdmin' => session()->get('nama'),
            'anggota' => $anggota
        ]);
    }

    public function petugas()
    {
        if ($redirect = $this->cekAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $petugas = $db->table('petugas pt')
            ->select('
                pt.id_pengguna,
                pt.nip,
                pt.shift,
                p.nama,
                p.username,
                p.email
            ')
            ->join('pengguna p', 'p.id_pengguna = pt.id_pengguna')
            ->orderBy('p.nama', 'ASC')
            ->get()
            ->getResultArray();

        return view('pengguna/petugas', [
            'namaAdmin' => session()->get('nama'),
            'petugas' => $petugas
        ]);
    }
}

<?php

namespace App\Controllers;

class DaftarBukuMahasiswa extends BaseController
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

        $keyword = trim($this->request->getGet('q') ?? '');
        $kategori = $this->request->getGet('kategori') ?? '';

        $builder = $db->table('buku b')
            ->select('b.*, k.nama_kategori')
            ->join('kategori_buku k', 'k.id_kategori = b.id_kategori', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('b.judul', $keyword)
                ->orLike('b.pengarang', $keyword)
                ->orLike('b.penerbit', $keyword)
                ->groupEnd();
        }

        if ($kategori !== '') {
            $builder->where('b.id_kategori', $kategori);
        }

        $buku = $builder
            ->orderBy('b.judul', 'ASC')
            ->get()
            ->getResultArray();

        $daftarKategori = $db->table('kategori_buku')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('mahasiswa/daftar_buku/index', [
            'title' => 'Daftar Buku',
            'buku' => $buku,
            'daftarKategori' => $daftarKategori,
            'keyword' => $keyword,
            'kategoriTerpilih' => $kategori
        ]);
    }
}

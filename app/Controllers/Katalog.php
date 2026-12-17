<?php

namespace App\Controllers;

class Katalog extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Mengambil kata pencarian dan kategori
        $keyword = trim($this->request->getGet('keyword') ?? '');
        $kategoriTerpilih = $this->request->getGet('kategori') ?? '';

        // Mengambil seluruh kategori buku
        $kategori = $db->table('kategori_buku')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        // Mengambil daftar buku beserta nama kategorinya
        $builder = $db->table('buku b');

        $builder->select('
            b.id_buku,
            b.id_kategori,
            b.judul,
            b.pengarang,
            b.penerbit,
            b.tahun_terbit,
            b.jumlah_tersedia,
            kb.nama_kategori
        ');

        $builder->join(
            'kategori_buku kb',
            'kb.id_kategori = b.id_kategori',
            'left'
        );

        // Fitur pencarian judul, pengarang, dan kategori
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('b.judul', $keyword)
                ->orLike('b.pengarang', $keyword)
                ->orLike('kb.nama_kategori', $keyword)
                ->groupEnd();
        }

        // Filter berdasarkan kategori
        if ($kategoriTerpilih !== '') {
            $builder->where('b.id_kategori', $kategoriTerpilih);
        }

        // Urutkan berdasarkan judul buku
        $buku = $builder
            ->orderBy('b.judul', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Katalog Buku',
            'buku' => $buku,
            'kategori' => $kategori,
            'keyword' => $keyword,
            'kategori_terpilih' => $kategoriTerpilih
        ];

        return view('katalog/index', $data);
    }
}

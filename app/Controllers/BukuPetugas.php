<?php

namespace App\Controllers;

class BukuPetugas extends BaseController
{
    // =====================================
    // CEK HAK AKSES PETUGAS
    // =====================================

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
    // HALAMAN DAFTAR BUKU
    // =====================================

    public function index()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $keyword = trim($this->request->getGet('keyword') ?? '');
        $kategoriTerpilih = $this->request->getGet('kategori') ?? '';

        $page = max(1, (int) $this->request->getGet('page'));
        $perPage = 5;
        $offset = ($page - 1) * $perPage;

        // Query buku dan kategori
        $builder = $db->table('buku b')
            ->select('
                b.id_buku,
                b.judul,
                b.pengarang,
                b.penerbit,
                b.tahun_terbit,
                b.jumlah_tersedia,
                b.id_kategori,
                k.nama_kategori
            ')
            ->join(
                'kategori_buku k',
                'k.id_kategori = b.id_kategori'
            );

        // Pencarian buku
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('b.judul', $keyword)
                ->orLike('b.pengarang', $keyword)
                ->orLike('b.penerbit', $keyword)
            ->groupEnd();
        }

        // Filter kategori
        if ($kategoriTerpilih !== '') {
            $builder->where('b.id_kategori', $kategoriTerpilih);
        }

        // Hitung jumlah data
        $totalBuku = (clone $builder)->countAllResults();

        // Ambil data sesuai halaman
        $buku = $builder
            ->orderBy('b.id_buku', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        // Ambil seluruh kategori
        $kategori = $db->table('kategori_buku')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        $totalHalaman = max(
            1,
            (int) ceil($totalBuku / $perPage)
        );

        return view('petugas/buku/index', [
            'title' => 'Daftar Buku',
            'buku' => $buku,
            'kategori' => $kategori,
            'keyword' => $keyword,
            'kategoriTerpilih' => $kategoriTerpilih,
            'totalBuku' => $totalBuku,
            'page' => $page,
            'perPage' => $perPage,
            'totalHalaman' => $totalHalaman,
            'offset' => $offset
        ]);
    }


    // =====================================
    // TAMBAH BUKU
    // =====================================

    public function tambah()
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        if (strtolower($this->request->getMethod()) === 'post') {

            $rules = [
                'judul' => 'required|max_length[150]',
                'pengarang' => 'permit_empty|max_length[100]',
                'penerbit' => 'permit_empty|max_length[100]',
                'tahun_terbit' => 'permit_empty|integer|greater_than_equal_to[1000]|less_than_equal_to[2100]',
                'id_kategori' => 'required|is_natural_no_zero|is_not_unique[kategori_buku.id_kategori]',
                'jumlah_tersedia' => 'required|integer|greater_than_equal_to[0]'
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }

            $db = \Config\Database::connect();

            $db->table('buku')->insert([
                'judul' => trim($this->request->getPost('judul')),
                'pengarang' => trim($this->request->getPost('pengarang') ?? ''),
                'penerbit' => trim($this->request->getPost('penerbit') ?? ''),
                'tahun_terbit' => $this->request->getPost('tahun_terbit') ?: null,
                'id_kategori' => $this->request->getPost('id_kategori'),
                'jumlah_tersedia' => $this->request->getPost('jumlah_tersedia')
            ]);

            return redirect()->to(base_url('petugas/daftar-buku'))
                ->with('success', 'Buku berhasil ditambahkan.');
        }

        $kategori = \Config\Database::connect()
            ->table('kategori_buku')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('petugas/buku/form', [
            'title' => 'Tambah Buku',
            'kategori' => $kategori,
            'buku' => null,
            'aksi' => 'Tambah'
        ]);
    }


    // =====================================
    // DETAIL BUKU
    // =====================================

    public function detail($id)
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $buku = \Config\Database::connect()
            ->table('buku b')
            ->select('b.*, k.nama_kategori')
            ->join(
                'kategori_buku k',
                'k.id_kategori = b.id_kategori'
            )
            ->where('b.id_buku', $id)
            ->get()
            ->getRowArray();

        if (!$buku) {
            return redirect()->to(base_url('petugas/daftar-buku'))
                ->with('error', 'Data buku tidak ditemukan.');
        }

        return view('petugas/buku/detail', [
            'title' => 'Detail Buku',
            'buku' => $buku
        ]);
    }


    // =====================================
    // EDIT BUKU
    // =====================================

    public function edit($id)
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $buku = $db->table('buku')
            ->where('id_buku', $id)
            ->get()
            ->getRowArray();

        if (!$buku) {
            return redirect()->to(base_url('petugas/daftar-buku'))
                ->with('error', 'Data buku tidak ditemukan.');
        }

        if (strtolower($this->request->getMethod()) === 'post') {

            $rules = [
                'judul' => 'required|max_length[150]',
                'pengarang' => 'permit_empty|max_length[100]',
                'penerbit' => 'permit_empty|max_length[100]',
                'tahun_terbit' => 'permit_empty|integer|greater_than_equal_to[1000]|less_than_equal_to[2100]',
                'id_kategori' => 'required|is_natural_no_zero|is_not_unique[kategori_buku.id_kategori]',
                'jumlah_tersedia' => 'required|integer|greater_than_equal_to[0]'
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }

            $db->table('buku')
                ->where('id_buku', $id)
                ->update([
                    'judul' => trim($this->request->getPost('judul')),
                    'pengarang' => trim($this->request->getPost('pengarang') ?? ''),
                    'penerbit' => trim($this->request->getPost('penerbit') ?? ''),
                    'tahun_terbit' => $this->request->getPost('tahun_terbit') ?: null,
                    'id_kategori' => $this->request->getPost('id_kategori'),
                    'jumlah_tersedia' => $this->request->getPost('jumlah_tersedia')
                ]);

            return redirect()->to(base_url('petugas/daftar-buku'))
                ->with('success', 'Data buku berhasil diperbarui.');
        }

        $kategori = $db->table('kategori_buku')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('petugas/buku/form', [
            'title' => 'Edit Buku',
            'kategori' => $kategori,
            'buku' => $buku,
            'aksi' => 'Edit'
        ]);
    }


    // =====================================
    // HAPUS BUKU
    // =====================================

    public function hapus($id)
    {
        if ($redirect = $this->cekPetugas()) {
            return $redirect;
        }

        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to(base_url('petugas/daftar-buku'));
        }

        $db = \Config\Database::connect();

        $buku = $db->table('buku')
            ->where('id_buku', $id)
            ->get()
            ->getRowArray();

        if (!$buku) {
            return redirect()->to(base_url('petugas/daftar-buku'))
                ->with('error', 'Data buku tidak ditemukan.');
        }

        // Buku yang sudah memiliki riwayat peminjaman
        // atau reservasi tidak boleh dihapus.
        $adaPeminjaman = $db->table('detail_pinjam')
            ->where('id_buku', $id)
            ->countAllResults();

        $adaReservasi = $db->table('reservasi')
            ->where('id_buku', $id)
            ->countAllResults();

        if ($adaPeminjaman > 0 || $adaReservasi > 0) {
            return redirect()->to(base_url('petugas/daftar-buku'))
                ->with(
                    'error',
                    'Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman atau reservasi.'
                );
        }

        $db->table('buku')
            ->where('id_buku', $id)
            ->delete();

        return redirect()->to(base_url('petugas/daftar-buku'))
            ->with('success', 'Buku berhasil dihapus.');
    }
}

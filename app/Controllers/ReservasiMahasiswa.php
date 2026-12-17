<?php

namespace App\Controllers;

class ReservasiMahasiswa extends BaseController
{
    private function cekMahasiswa()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'mahasiswa'
        ) {
            return redirect()->to(base_url('login'));
        }

        return null;
    }

    public function index()
    {
        $cek = $this->cekMahasiswa();

        if ($cek !== null) {
            return $cek;
        }

        $db = \Config\Database::connect();

        $idMahasiswa = session()->get('id_pengguna');

        // Ambil kata pencarian dari URL
        $keyword = trim($this->request->getGet('cari') ?? '');

        // Ambil seluruh buku dari database
        $builderBuku = $db->table('buku')
            ->select('id_buku, judul, pengarang, penerbit, tahun_terbit, jumlah_tersedia');

        // Fitur pencarian buku
        if ($keyword !== '') {
            $builderBuku->groupStart()
                ->like('judul', $keyword)
                ->orLike('pengarang', $keyword)
                ->orLike('penerbit', $keyword)
                ->groupEnd();
        }

        $daftarBuku = $builderBuku
            ->orderBy('judul', 'ASC')
            ->get()
            ->getResultArray();

        // Ambil riwayat reservasi mahasiswa
        $reservasi = $db->table('reservasi r')
            ->select('
                r.id_reservasi,
                r.tgl_reservasi,
                r.batas_pengambilan,
                r.status,
                b.judul,
                b.pengarang,
                b.penerbit,
                b.tahun_terbit
            ')
            ->join('buku b', 'b.id_buku = r.id_buku', 'left')
            ->where('r.id_mahasiswa', $idMahasiswa)
            ->orderBy('r.id_reservasi', 'DESC')
            ->get()
            ->getResultArray();

        // Hitung jumlah reservasi
        $totalReservasi = count($reservasi);
        $menunggu = 0;
        $siapDiambil = 0;
        $selesai = 0;

        foreach ($reservasi as $item) {
            $status = strtolower(trim($item['status']));

            if ($status === 'menunggu') {
                $menunggu++;
            } elseif ($status === 'siap diambil') {
                $siapDiambil++;
            } elseif ($status === 'selesai') {
                $selesai++;
            }
        }

        return view('mahasiswa/reservasi/index', [
            'title'           => 'Reservasi Buku',
            'daftarBuku'      => $daftarBuku,
            'reservasi'       => $reservasi,
            'keyword'         => $keyword,
            'totalReservasi'  => $totalReservasi,
            'menunggu'        => $menunggu,
            'siapDiambil'     => $siapDiambil,
            'selesai'         => $selesai
        ]);
    }

    public function simpan()
    {
        $cek = $this->cekMahasiswa();

        if ($cek !== null) {
            return $cek;
        }

        $db = \Config\Database::connect();

        $idMahasiswa = session()->get('id_pengguna');
        $idBuku = $this->request->getPost('id_buku');
        $tglReservasi = $this->request->getPost('tgl_reservasi');

        // Validasi input
        if (empty($idBuku) || empty($tglReservasi)) {
            return redirect()->to(base_url('mahasiswa/reservasi'))
                ->withInput()
                ->with('error', 'Silakan pilih buku dan tanggal reservasi.');
        }

        // Validasi tanggal tidak boleh sebelum hari ini
        if ($tglReservasi < date('Y-m-d')) {
            return redirect()->to(base_url('mahasiswa/reservasi'))
                ->withInput()
                ->with('error', 'Tanggal reservasi tidak boleh sebelum hari ini.');
        }

        // Pastikan buku tersedia di database
        $buku = $db->table('buku')
            ->where('id_buku', $idBuku)
            ->where('jumlah_tersedia >', 0)
            ->get()
            ->getRowArray();

        if (!$buku) {
            return redirect()->to(base_url('mahasiswa/reservasi'))
                ->withInput()
                ->with('error', 'Buku tidak ditemukan atau stok sedang tidak tersedia.');
        }

        // Simpan reservasi
        $data = [
            'id_mahasiswa'      => $idMahasiswa,
            'id_buku'           => $idBuku,
            'id_petugas'        => null,
            'tgl_reservasi'     => $tglReservasi,
            'batas_pengambilan' => null,
            'status'            => 'menunggu'
        ];

        $db->table('reservasi')->insert($data);

        return redirect()->to(base_url('mahasiswa/reservasi'))
            ->with('success', 'Reservasi buku berhasil ditambahkan.');
    }
}

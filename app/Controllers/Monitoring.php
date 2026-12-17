<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Monitoring extends Controller
{
    // =========================================
    // HALAMAN MONITORING DATA PEMINJAMAN
    // =========================================
    public function peminjaman()
    {
        $db = \Config\Database::connect();

        $hariIni = date('Y-m-d');
        $awalBulan = date('Y-m-01');
        $akhirBulan = date('Y-m-t');

        // 1. Sedang dipinjam
        $sedangDipinjam = $db->table('peminjaman')
            ->where('status', 'dipinjam')
            ->where('tgl_kembali', null)
            ->countAllResults();

        // 2. Jatuh tempo hari ini
        $jatuhTempo = $db->table('peminjaman')
            ->where('tgl_jatuh_tempo', $hariIni)
            ->where('tgl_kembali', null)
            ->countAllResults();

        // 3. Terlambat
        $terlambat = $db->table('peminjaman')
            ->where('tgl_jatuh_tempo <', $hariIni)
            ->where('tgl_kembali', null)
            ->countAllResults();

        // 4. Selesai bulan ini
        $selesaiBulanIni = $db->table('peminjaman')
            ->where('tgl_kembali >=', $awalBulan)
            ->where('tgl_kembali <=', $akhirBulan)
            ->countAllResults();

        // Data tabel peminjaman
        $dataPeminjaman = $db->table('peminjaman p')
            ->select("
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.tgl_kembali,
                p.status,
                m.nim,
                u.nama AS nama_peminjam,
                GROUP_CONCAT(
                    DISTINCT b.judul
                    ORDER BY b.judul
                    SEPARATOR ', '
                ) AS judul_buku
            ")
            ->join(
                'mahasiswa m',
                'm.id_pengguna = p.id_mahasiswa'
            )
            ->join(
                'pengguna u',
                'u.id_pengguna = m.id_pengguna'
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
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.tgl_pinjam', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Monitoring Data Peminjaman',
            'sedangDipinjam' => $sedangDipinjam,
            'jatuhTempo' => $jatuhTempo,
            'terlambat' => $terlambat,
            'selesaiBulanIni' => $selesaiBulanIni,
            'dataPeminjaman' => $dataPeminjaman,
            'hariIni' => $hariIni
        ];

        return view('monitoring/peminjaman', $data);
    }


    // =========================================
    // MENGAMBIL DATA UNTUK LAPORAN
    // =========================================
    private function getDataLaporan()
    {
        $db = \Config\Database::connect();

        return $db->table('peminjaman p')
            ->select("
                p.id_peminjaman,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.tgl_kembali,
                p.status,
                m.nim,
                u.nama AS nama_peminjam,
                GROUP_CONCAT(
                    DISTINCT b.judul
                    ORDER BY b.judul
                    SEPARATOR ', '
                ) AS judul_buku
            ")
            ->join(
                'mahasiswa m',
                'm.id_pengguna = p.id_mahasiswa'
            )
            ->join(
                'pengguna u',
                'u.id_pengguna = m.id_pengguna'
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
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.tgl_pinjam', 'DESC')
            ->get()
            ->getResultArray();
    }


    // =========================================
    // DOWNLOAD LAPORAN PDF
    // =========================================
    public function downloadPdf()
    {
        $data = [
            'dataPeminjaman' => $this->getDataLaporan(),
            'tanggalCetak' => date('d-m-Y H:i')
        ];

        $html = view('monitoring/laporan_pdf', $data);

        $dompdf = new \Dompdf\Dompdf();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $dompdf->stream('Laporan-Peminjaman.pdf', [
            'Attachment' => true
        ]);

        exit;
    }


    // =========================================
    // DOWNLOAD LAPORAN EXCEL
    // =========================================
    public function downloadExcel()
    {
        $data = $this->getDataLaporan();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Laporan Peminjaman');

        // Judul laporan
        $sheet->mergeCells('A1:I1');

        $sheet->setCellValue(
            'A1',
            'LAPORAN DATA PEMINJAMAN PERPUSTAKAAN FAKULTAS TEKNIK'
        );

        $sheet->setCellValue(
            'A2',
            'Tanggal Cetak: ' . date('d-m-Y H:i')
        );

        // Header tabel
        $headers = [
            'No',
            'Kode Pinjam',
            'Nama Peminjam',
            'NIM',
            'Judul Buku',
            'Tanggal Pinjam',
            'Tenggat Pengembalian',
            'Tanggal Kembali',
            'Status'
        ];

        $sheet->fromArray($headers, null, 'A4');

        // Isi data tabel
        $baris = 5;

        foreach ($data as $index => $item) {

            $status = 'Dipinjam';

            if (!empty($item['tgl_kembali'])) {
                $status = 'Selesai';

            } elseif ($item['tgl_jatuh_tempo'] < date('Y-m-d')) {
                $status = 'Terlambat';

            } elseif ($item['tgl_jatuh_tempo'] === date('Y-m-d')) {
                $status = 'Jatuh Tempo Hari Ini';

            } elseif ($item['status'] !== 'dipinjam') {
                $status = ucfirst($item['status']);
            }

            $kode = 'PJM-' .
                date('Y', strtotime($item['tgl_pinjam'])) .
                '-' .
                str_pad(
                    $item['id_peminjaman'],
                    3,
                    '0',
                    STR_PAD_LEFT
                );

            $sheet->fromArray([
                $index + 1,
                $kode,
                $item['nama_peminjam'],
                $item['nim'],
                $item['judul_buku'] ?? '-',
                $item['tgl_pinjam'],
                $item['tgl_jatuh_tempo'],
                $item['tgl_kembali'] ?? '-',
                $status
            ], null, 'A' . $baris);

            $baris++;
        }

        // Format judul
        $sheet->getStyle('A1')->getFont()
            ->setBold(true)
            ->setSize(14);

        // Format header tabel
        $sheet->getStyle('A4:I4')->getFont()
            ->setBold(true);

        $sheet->getStyle('A4:I4')->getFill()
            ->setFillType(
                \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID
            )
            ->getStartColor()
            ->setARGB('FFD5AD49');

        // Atur lebar kolom otomatis
        foreach (range('A', 'I') as $kolom) {
            $sheet->getColumnDimension($kolom)
                ->setAutoSize(true);
        }

        // Buat file Excel
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        $filename = 'Laporan-Peminjaman-' .
            date('Ymd-His') .
            '.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), 'laporan_');

        $writer->save($tempFile);

        return $this->response
            ->download($tempFile, null)
            ->setFileName($filename)
            ->setHeader(
                'Content-Type',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            );
    }


    // =========================================
    // MENGAMBIL DATA RESERVASI
    // =========================================
    private function getDataReservasi()
    {
        $db = \Config\Database::connect();

        return $db->table('reservasi r')
            ->select("
                r.id_reservasi,
                r.id_mahasiswa,
                r.id_buku,
                r.id_petugas,
                r.tgl_reservasi,
                r.batas_pengambilan,
                r.status,
                m.nim,
                u.nama AS nama_mahasiswa,
                b.judul AS judul_buku
            ")
            ->join(
                'mahasiswa m',
                'm.id_pengguna = r.id_mahasiswa'
            )
            ->join(
                'pengguna u',
                'u.id_pengguna = m.id_pengguna'
            )
            ->join(
                'buku b',
                'b.id_buku = r.id_buku'
            )
            ->orderBy('r.tgl_reservasi', 'DESC')
            ->orderBy('r.id_reservasi', 'DESC')
            ->get()
            ->getResultArray();
    }


    // =========================================
    // HALAMAN MONITORING DATA RESERVASI
    // =========================================
    public function reservasi()
    {
        $db = \Config\Database::connect();

        // Total reservasi
        $totalReservasi = $db->table('reservasi')
            ->countAllResults();

        // Menunggu konfirmasi
        $menunggu = $db->table('reservasi')
            ->where('status', 'menunggu')
            ->countAllResults();

        // Dikonfirmasi
        $dikonfirmasi = $db->table('reservasi')
            ->where('status', 'dikonfirmasi')
            ->countAllResults();

        // Ditolak atau batal
        $ditolakBatal = $db->table('reservasi')
            ->whereIn('status', ['ditolak', 'batal'])
            ->countAllResults();

        $data = [
            'title' => 'Monitoring Data Reservasi',
            'totalReservasi' => $totalReservasi,
            'menunggu' => $menunggu,
            'dikonfirmasi' => $dikonfirmasi,
            'ditolakBatal' => $ditolakBatal,
            'dataReservasi' => $this->getDataReservasi()
        ];

        return view('monitoring/reservasi', $data);
    }


    // =========================================
    // DOWNLOAD LAPORAN RESERVASI PDF
    // =========================================
    public function downloadReservasiPdf()
    {
        $data = [
            'dataReservasi' => $this->getDataReservasi(),
            'tanggalCetak' => date('d-m-Y H:i')
        ];

        $html = view('monitoring/laporan_reservasi_pdf', $data);

        $dompdf = new \Dompdf\Dompdf();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $dompdf->stream('Laporan-Reservasi.pdf', [
            'Attachment' => true
        ]);

        exit;
    }


    // =========================================
    // DOWNLOAD LAPORAN RESERVASI EXCEL
    // =========================================
    public function downloadReservasiExcel()
    {
        $data = $this->getDataReservasi();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Laporan Reservasi');

        // Judul laporan
        $sheet->mergeCells('A1:H1');

        $sheet->setCellValue(
            'A1',
            'LAPORAN DATA RESERVASI PERPUSTAKAAN FAKULTAS TEKNIK'
        );

        $sheet->setCellValue(
            'A2',
            'Tanggal Cetak: ' . date('d-m-Y H:i')
        );

        // Header tabel
        $headers = [
            'No',
            'Kode Reservasi',
            'Nama Mahasiswa',
            'NIM',
            'Judul Buku',
            'Tanggal Reservasi',
            'Tanggal Ambil',
            'Status'
        ];

        $sheet->fromArray($headers, null, 'A4');

        // Isi tabel
        $baris = 5;

        foreach ($data as $index => $item) {

            $kode = 'RSV-' .
                date('ym', strtotime($item['tgl_reservasi'])) .
                '-' .
                str_pad(
                    $item['id_reservasi'],
                    2,
                    '0',
                    STR_PAD_LEFT
                );

            $sheet->fromArray([
                $index + 1,
                $kode,
                $item['nama_mahasiswa'],
                $item['nim'],
                $item['judul_buku'],
                $item['tgl_reservasi'],
                $item['batas_pengambilan'] ?? '-',
                ucfirst($item['status'])
            ], null, 'A' . $baris);

            $baris++;
        }

        // Format judul
        $sheet->getStyle('A1')->getFont()
            ->setBold(true)
            ->setSize(14);

        // Format header
        $sheet->getStyle('A4:H4')->getFont()
            ->setBold(true);

        $sheet->getStyle('A4:H4')->getFill()
            ->setFillType(
                \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID
            )
            ->getStartColor()
            ->setARGB('FFD5AD49');

        // Lebar kolom otomatis
        foreach (range('A', 'H') as $kolom) {
            $sheet->getColumnDimension($kolom)
                ->setAutoSize(true);
        }

        // Simpan file Excel sementara
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        $filename = 'Laporan-Reservasi-' .
            date('Ymd-His') .
            '.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), 'reservasi_');

        $writer->save($tempFile);

        return $this->response
            ->download($tempFile, null)
            ->setFileName($filename)
            ->setHeader(
                'Content-Type',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            );
    }


    // =========================================
    // MENGAMBIL DATA JAMINAN
    // =========================================
    private function getDataJaminan()
    {
        $db = \Config\Database::connect();

        return $db->table('jaminan j')
            ->select("
                j.id_jaminan,
                j.id_peminjaman,
                j.foto_jaminan,
                p.tgl_pinjam,
                p.tgl_jatuh_tempo,
                p.tgl_kembali,
                p.status AS status_peminjaman,
                m.nim,
                u.nama AS nama_mahasiswa
            ")
            ->join(
                'peminjaman p',
                'p.id_peminjaman = j.id_peminjaman'
            )
            ->join(
                'mahasiswa m',
                'm.id_pengguna = p.id_mahasiswa'
            )
            ->join(
                'pengguna u',
                'u.id_pengguna = m.id_pengguna'
            )
            ->orderBy('j.id_jaminan', 'DESC')
            ->get()
            ->getResultArray();
    }


    // =========================================
    // HALAMAN MONITORING DATA JAMINAN
    // =========================================
    public function jaminan()
    {
        $db = \Config\Database::connect();

        // Total berkas jaminan
        $totalBerkas = $db->table('jaminan')
            ->countAllResults();

        // Berkas dari peminjaman yang masih berlangsung
        $masihDipinjam = $db->table('jaminan j')
            ->join(
                'peminjaman p',
                'p.id_peminjaman = j.id_peminjaman'
            )
            ->where('p.tgl_kembali', null)
            ->countAllResults();

        // Berkas dari peminjaman yang sudah dikembalikan
        $dikembalikan = $db->table('jaminan j')
            ->join(
                'peminjaman p',
                'p.id_peminjaman = j.id_peminjaman'
            )
            ->where('p.tgl_kembali IS NOT NULL', null, false)
            ->countAllResults();

        // Berkas tanpa foto
        $tanpaFoto = $db->table('jaminan')
            ->groupStart()
                ->where('foto_jaminan', null)
                ->orWhere('foto_jaminan', '')
            ->groupEnd()
            ->countAllResults();

        $data = [
            'title' => 'Monitoring Data Jaminan',
            'totalBerkas' => $totalBerkas,
            'masihDipinjam' => $masihDipinjam,
            'dikembalikan' => $dikembalikan,
            'tanpaFoto' => $tanpaFoto,
            'dataJaminan' => $this->getDataJaminan()
        ];

        return view('monitoring/jaminan', $data);
    }


    // =========================================
    // DOWNLOAD LAPORAN JAMINAN PDF
    // =========================================
    public function downloadJaminanPdf()
    {
        $data = [
            'dataJaminan' => $this->getDataJaminan(),
            'tanggalCetak' => date('d-m-Y H:i')
        ];

        $html = view('monitoring/laporan_jaminan_pdf', $data);

        $dompdf = new \Dompdf\Dompdf();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $dompdf->stream('Laporan-Jaminan.pdf', [
            'Attachment' => true
        ]);

        exit;
    }


    // =========================================
    // DOWNLOAD LAPORAN JAMINAN EXCEL
    // =========================================
    public function downloadJaminanExcel()
    {
        $data = $this->getDataJaminan();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Laporan Jaminan');

        // Judul laporan
        $sheet->mergeCells('A1:H1');

        $sheet->setCellValue(
            'A1',
            'LAPORAN DATA JAMINAN PERPUSTAKAAN FAKULTAS TEKNIK'
        );

        $sheet->setCellValue(
            'A2',
            'Tanggal Cetak: ' . date('d-m-Y H:i')
        );

        // Header tabel
        $headers = [
            'No',
            'ID Jaminan',
            'Kode Peminjaman',
            'Nama Mahasiswa',
            'NIM',
            'Tanggal Pinjam',
            'Foto Jaminan',
            'Status Peminjaman'
        ];

        $sheet->fromArray($headers, null, 'A4');

        // Isi data
        $baris = 5;

        foreach ($data as $index => $item) {

            $kodePinjam = 'PJM-' .
                date('Y', strtotime($item['tgl_pinjam'])) .
                '-' .
                str_pad(
                    $item['id_peminjaman'],
                    3,
                    '0',
                    STR_PAD_LEFT
                );

            $status = !empty($item['tgl_kembali'])
                ? 'Dikembalikan'
                : 'Masih Dipinjam';

            $sheet->fromArray([
                $index + 1,
                $item['id_jaminan'],
                $kodePinjam,
                $item['nama_mahasiswa'],
                $item['nim'],
                $item['tgl_pinjam'],
                $item['foto_jaminan'] ?: 'Tidak ada foto',
                $status
            ], null, 'A' . $baris);

            $baris++;
        }

        // Format judul
        $sheet->getStyle('A1')->getFont()
            ->setBold(true)
            ->setSize(14);

        // Format header
        $sheet->getStyle('A4:H4')->getFont()
            ->setBold(true);

        $sheet->getStyle('A4:H4')->getFill()
            ->setFillType(
                \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID
            )
            ->getStartColor()
            ->setARGB('FFD5AD49');

        // Lebar kolom otomatis
        foreach (range('A', 'H') as $kolom) {
            $sheet->getColumnDimension($kolom)
                ->setAutoSize(true);
        }

        // Simpan Excel sementara
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        $filename = 'Laporan-Jaminan-' .
            date('Ymd-His') .
            '.xlsx';

        $tempFile = tempnam(sys_get_temp_dir(), 'jaminan_');

        $writer->save($tempFile);

        return $this->response
            ->download($tempFile, null)
            ->setFileName($filename)
            ->setHeader(
                'Content-Type',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            );
    }

}

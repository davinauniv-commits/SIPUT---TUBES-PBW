<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #26364a;
        }

        h2 {
            text-align: center;
            color: #102b50;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #102b50;
            color: white;
            padding: 8px 5px;
            border: 1px solid #ddd;
        }

        td {
            padding: 7px 5px;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f5f6f8;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA PEMINJAMAN</h2>
    <p>Perpustakaan Fakultas Teknik Universitas Pancasila<br>
        Tanggal Cetak: <?= esc($tanggalCetak) ?>
    </p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Pinjam</th>
                <th>Nama Peminjam</th>
                <th>NIM</th>
                <th>Judul Buku</th>
                <th>Tgl. Pinjam</th>
                <th>Tenggat</th>
                <th>Tgl. Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($dataPeminjaman)): ?>
                <?php foreach ($dataPeminjaman as $i => $item): ?>
                    <?php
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

                        $kode = 'PJM-' . date('Y', strtotime($item['tgl_pinjam']))
                            . '-' . str_pad($item['id_peminjaman'], 3, '0', STR_PAD_LEFT);
                    ?>
                    <tr>
                        <td class="center"><?= $i + 1 ?></td>
                        <td><?= esc($kode) ?></td>
                        <td><?= esc($item['nama_peminjam']) ?></td>
                        <td><?= esc($item['nim']) ?></td>
                        <td><?= esc($item['judul_buku'] ?? '-') ?></td>
                        <td><?= esc($item['tgl_pinjam']) ?></td>
                        <td><?= esc($item['tgl_jatuh_tempo']) ?></td>
                        <td><?= esc($item['tgl_kembali'] ?? '-') ?></td>
                        <td><?= esc($status) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="center">Belum ada data peminjaman.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Jaminan</title>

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

    <h2>LAPORAN DATA JAMINAN</h2>

    <p>
        Perpustakaan Fakultas Teknik Universitas Pancasila<br>
        Tanggal Cetak: <?= esc($tanggalCetak) ?>
    </p>

    <table>

        <thead>
            <tr>
                <th>No.</th>
                <th>ID Jaminan</th>
                <th>Kode Peminjaman</th>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Tanggal Pinjam</th>
                <th>Foto Jaminan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($dataJaminan)): ?>

                <?php foreach ($dataJaminan as $i => $item): ?>

                    <?php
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
                    ?>

                    <tr>
                        <td class="center"><?= $i + 1 ?></td>
                        <td>JMN-<?= esc($item['id_jaminan']) ?></td>
                        <td><?= esc($kodePinjam) ?></td>
                        <td><?= esc($item['nama_mahasiswa']) ?></td>
                        <td><?= esc($item['nim']) ?></td>
                        <td><?= date('d-m-Y', strtotime($item['tgl_pinjam'])) ?></td>
                        <td><?= esc($item['foto_jaminan'] ?: 'Tidak ada foto') ?></td>
                        <td><?= esc($status) ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="center">
                        Belum ada data jaminan.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</body>
</html>

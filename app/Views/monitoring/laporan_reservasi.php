<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Reservasi</title>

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
            line-height: 1.6;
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

    <h2>LAPORAN DATA RESERVASI</h2>

    <p>
        Perpustakaan Fakultas Teknik Universitas Pancasila<br>
        Tanggal Cetak: <?= esc($tanggalCetak) ?>
    </p>

    <table>

        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Reservasi</th>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Judul Buku</th>
                <th>Tanggal Reservasi</th>
                <th>Tanggal Ambil</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($dataReservasi)): ?>

                <?php foreach ($dataReservasi as $i => $item): ?>

                    <?php
                        $kode = 'RSV-' .
                            date('ym', strtotime($item['tgl_reservasi'])) .
                            '-' .
                            str_pad(
                                $item['id_reservasi'],
                                2,
                                '0',
                                STR_PAD_LEFT
                            );
                    ?>

                    <tr>
                        <td class="center"><?= $i + 1 ?></td>
                        <td><?= esc($kode) ?></td>
                        <td><?= esc($item['nama_mahasiswa']) ?></td>
                        <td><?= esc($item['nim']) ?></td>
                        <td><?= esc($item['judul_buku']) ?></td>
                        <td><?= date('d-m-Y', strtotime($item['tgl_reservasi'])) ?></td>
                        <td>
                            <?= !empty($item['batas_pengambilan'])
                                ? date('d-m-Y', strtotime($item['batas_pengambilan']))
                                : '-' ?>
                        </td>
                        <td><?= esc(ucfirst($item['status'])) ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="center">
                        Belum ada data reservasi.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</body>
</html>

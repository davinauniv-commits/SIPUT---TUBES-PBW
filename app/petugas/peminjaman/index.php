<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_petugas.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #f5f7fb;
            color: #26364a;
        }

        .main-content {
            margin-left: 245px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 25px;
        }

        .staff-profile {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #243b58;
            font-size: 12px;
            font-weight: 700;
        }

        .staff-profile i {
            font-size: 20px;
        }

        .staff-profile > div {
            display: flex;
            flex-direction: column;
        }

        .staff-profile strong {
            font-size: 12px;
            font-weight: 700;
            color: #243b58;
        }

        .staff-profile small {
            font-size: 9px;
            font-weight: 400;
            color: #8993a0;
        }

        .page-header {
            background: #102b50;
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .page-header h2 {
            margin: 0 0 7px;
            font-size: 23px;
        }

        .page-header p {
            margin: 0;
            color: #dce5f0;
            font-size: 13px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(16, 43, 80, .05);
            margin-bottom: 25px;
        }

        .section-title {
            color: #102b50;
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #34465e;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dce2ea;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #102b50;
        }

        .form-actions {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-primary {
            background: #102b50;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1b416f;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .table-header h3 {
            margin: 0;
            color: #102b50;
            font-size: 17px;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        .search-form input {
            padding: 9px 12px;
            border: 1px solid #dce2ea;
            border-radius: 7px;
            font-family: inherit;
            font-size: 12px;
            min-width: 220px;
        }

        .btn-search {
            border: none;
            background: #d5ad49;
            color: #102b50;
            padding: 9px 14px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 700;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #f3f5f8;
            color: #34465e;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 14px 12px;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f4;
            font-size: 12px;
            color: #526176;
            vertical-align: middle;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fff4d8;
            color: #936b12;
            font-size: 11px;
            font-weight: 700;
        }

        .empty-data {
            text-align: center;
            padding: 30px;
            color: #8993a0;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            gap: 7px;
            margin-top: 20px;
        }

        .pagination a,
        .pagination span {
            padding: 7px 11px;
            border: 1px solid #dce2ea;
            border-radius: 6px;
            color: #102b50;
            text-decoration: none;
            font-size: 12px;
        }

        .pagination .active {
            background: #102b50;
            color: white;
            border-color: #102b50;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #e7f7ed;
            color: #207344;
        }

        .alert-error {
            background: #fdecec;
            color: #a52d2d;
        }

        @media(max-width: 900px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .table-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                min-width: 0;
                flex: 1;
            }
        }
    </style>
</head>

<body>

    <?= $this->include('petugas/sidebar') ?>

    <main class="main-content">

        <div class="topbar">
            <div class="staff-profile">
                <i class="fa-solid fa-circle-user"></i>
                <div>
                    <strong><?= esc(session()->get('nama')) ?></strong>
                    <small>Petugas</small>
                </div>
            </div>
        </div>

        <div class="page-header">
            <h2>Transaksi Peminjaman</h2>
            <p>Kelola transaksi peminjaman buku mahasiswa Perpustakaan Fakultas Teknik.</p>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <section class="content-card">
            <h3 class="section-title">Form Peminjaman Buku</h3>

            <form action="<?= base_url('petugas/peminjaman/simpan') ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="id_mahasiswa">Mahasiswa</label>
                        <select name="id_mahasiswa" id="id_mahasiswa" required>
                            <option value="">-- Pilih Mahasiswa --</option>
                            <?php foreach (($mahasiswa ?? []) as $m) : ?>
                                <option value="<?= esc($m['id_pengguna']) ?>">
                                    <?= esc($m['nama']) ?> - <?= esc($m['nim']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="id_buku">Buku</label>
                        <select name="id_buku" id="id_buku" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php foreach (($buku ?? []) as $b) : ?>
                                <option value="<?= esc($b['id_buku']) ?>">
                                    <?= esc($b['judul']) ?> (Tersedia: <?= esc($b['jumlah_tersedia']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tgl_pinjam">Tanggal Peminjaman</label>
                        <input
                            type="date"
                            name="tgl_pinjam"
                            id="tgl_pinjam"
                            value="<?= date('Y-m-d') ?>"
                            max="<?= date('Y-m-d') ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="durasi">Durasi Peminjaman</label>
                        <select name="durasi" id="durasi" required>
                            <option value="">-- Pilih Durasi --</option>
                            <?php for ($i = 1; $i <= 30; $i++) : ?>
                                <option value="<?= $i ?>"><?= $i ?> Hari</option>
                            <?php endfor; ?>
                        </select>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Simpan Peminjaman
                    </button>
                </div>
            </form>
        </section>

        <section class="content-card">

            <div class="table-header">
                <h3>Daftar Transaksi Peminjaman</h3>

                <form action="<?= base_url('petugas/peminjaman') ?>" method="get" class="search-form">
                    <input
                        type="text"
                        name="keyword"
                        placeholder="Cari nama, NIM, atau judul buku..."
                        value="<?= esc($keyword ?? '') ?>">

                    <button type="submit" class="btn-search">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Peminjaman</th>
                            <th>Mahasiswa</th>
                            <th>NIM</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($peminjaman)) : ?>
                            <?php $no = isset($pager) ? (($pager->getCurrentPage('default') - 1) * 10 + 1) : 1; ?>

                            <?php foreach ($peminjaman as $p) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($p['id_peminjaman']) ?></td>
                                    <td><?= esc($p['nama_mahasiswa'] ?? '-') ?></td>
                                    <td><?= esc($p['nim'] ?? '-') ?></td>
                                    <td><?= esc($p['daftar_buku'] ?? '-') ?></td>
                                    <td><?= esc($p['tgl_pinjam']) ?></td>
                                    <td><?= esc($p['tgl_jatuh_tempo']) ?></td>
                                    <td>
                                        <span class="status">
                                            <?= esc(ucfirst($p['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else : ?>
                            <tr>
                                <td colspan="8" class="empty-data">
                                    <i class="fa-solid fa-book-open"></i>
                                    <p>Belum ada data peminjaman.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (isset($pager) && $pager->getPageCount('default') > 1) : ?>
                <div class="pagination">
                    <?= $pager->links('default', 'default_full') ?>
                </div>
            <?php endif; ?>

        </section>

    </main>

    <script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengembalian Buku | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css?v=3') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px 30px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 28px;
        }

        .staff-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .staff-profile > i {
            font-size: 30px;
            color: #102b50;
        }

        .staff-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .staff-info strong {
            font-size: 14px;
            color: #102b50;
        }

        .staff-info span {
            font-size: 12px;
            color: #758092;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            color: #102b50;
            font-size: 25px;
            font-weight: 800;
        }

        .page-header p {
            margin: 0;
            color: #758092;
            font-size: 14px;
        }

        .content-card {
            padding: 25px;
            margin-bottom: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(16, 43, 80, .06);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf0f5;
            color: #102b50;
            font-size: 17px;
            font-weight: 700;
        }

        .card-title i {
            color: #d5ad49;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 13px;
        }

        .alert-success {
            color: #176b3a;
            background: #e8f7ee;
            border: 1px solid #b9e7ca;
        }

        .alert-error {
            color: #a32929;
            background: #fff0f0;
            border: 1px solid #f3c5c5;
        }

        .search-box {
            position: relative;
            max-width: 460px;
            margin-bottom: 20px;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 13px;
            transform: translateY(-50%);
            color: #758092;
        }

        .search-box input {
            width: 100%;
            height: 43px;
            padding: 0 14px 0 39px;
            border: 1px solid #dce2eb;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
        }

        .search-box input:focus {
            border-color: #102b50;
            box-shadow: 0 0 0 3px rgba(16, 43, 80, .08);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .data-table th {
            padding: 13px 12px;
            background: #f5f7fb;
            color: #102b50;
            text-align: left;
            font-size: 12px;
            white-space: nowrap;
        }

        .data-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f5;
            color: #4b586a;
            font-size: 12px;
            vertical-align: top;
        }

        .data-table tbody tr:hover {
            background: #fafbfd;
        }

        .late-label {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            color: #a32929;
            background: #fff0f0;
            font-size: 10px;
            font-weight: 700;
        }

        .normal-label {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            color: #176b3a;
            background: #e8f7ee;
            font-size: 10px;
            font-weight: 700;
        }

        .return-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 175px;
        }

        .return-form select,
        .return-form textarea {
            width: 100%;
            padding: 9px;
            border: 1px solid #dce2eb;
            border-radius: 6px;
            font-family: inherit;
            font-size: 11px;
            outline: none;
        }

        .return-form select:focus,
        .return-form textarea:focus {
            border-color: #102b50;
        }

        .return-form textarea {
            min-height: 55px;
            resize: vertical;
        }

        .btn-return {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 12px;
            border: none;
            border-radius: 6px;
            background: #102b50;
            color: #fff;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-return:hover {
            background: #1b416f;
        }

        .empty-data {
            padding: 35px !important;
            text-align: center;
            color: #8993a1 !important;
        }

        .empty-data i {
            display: block;
            margin-bottom: 10px;
            font-size: 27px;
        }

        .info-note {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fff9e9;
            color: #795c16;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px 15px;
            }

            .content-card {
                padding: 18px;
            }

            .page-header h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="staff-profile">
                <i class="fa-solid fa-circle-user"></i>

                <div class="staff-info">
                    <strong>
                        <?= esc(session()->get('nama') ?? 'Petugas') ?>
                    </strong>
                    <span>Petugas</span>
                </div>
            </div>
        </div>

        <!-- HEADER -->
        <div class="page-header">
            <h1>Pengembalian Buku</h1>
            <p>Kelola pengembalian buku dan periksa kondisi buku dari mahasiswa.</p>
        </div>

        <!-- ALERT -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <section class="content-card">

            <h2 class="card-title">
                <i class="fa-solid fa-rotate-left"></i>
                Daftar Buku yang Belum Dikembalikan
            </h2>

            <div class="info-note">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    Pilih kondisi buku sebelum memproses pengembalian.
                    Stok buku hanya bertambah kembali apabila kondisi buku dinyatakan baik.
                    Buku rusak atau hilang tidak ditambahkan ke stok tersedia.
                </div>
            </div>

            <!-- PENCARIAN -->
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    id="cariPeminjaman"
                    placeholder="Cari nama mahasiswa, NIM, judul buku, atau ID peminjaman..."
                    autocomplete="off"
                >
            </div>

            <!-- TABEL -->
            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Peminjaman</th>
                            <th>Mahasiswa</th>
                            <th>NIM</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Keterangan Waktu</th>
                            <th>Proses Pengembalian</th>
                        </tr>
                    </thead>

                    <tbody id="tabelPeminjaman">

                        <?php if (!empty($peminjaman)) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($peminjaman as $p) : ?>

                                <?php
                                    $hariIni = date('Y-m-d');
                                    $terlambat = $p['tgl_jatuh_tempo'] < $hariIni;
                                ?>

                                <tr class="baris-peminjaman">

                                    <td><?= $no++ ?></td>

                                    <td>
                                        #<?= esc($p['id_peminjaman']) ?>
                                    </td>

                                    <td>
                                        <?= esc($p['nama_mahasiswa']) ?>
                                    </td>

                                    <td>
                                        <?= esc($p['nim']) ?>
                                    </td>

                                    <td>
                                        <?= esc($p['daftar_buku']) ?>
                                    </td>

                                    <td>
                                        <?= esc(date('d-m-Y', strtotime($p['tgl_pinjam']))) ?>
                                    </td>

                                    <td>
                                        <?= esc(date('d-m-Y', strtotime($p['tgl_jatuh_tempo']))) ?>
                                    </td>

                                    <td>
                                        <?php if ($terlambat) : ?>
                                            <span class="late-label">
                                                Terlambat
                                            </span>
                                        <?php else : ?>
                                            <span class="normal-label">
                                                Belum Terlambat
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>

                                        <form
                                            action="<?= base_url('petugas/pengembalian/proses') ?>"
                                            method="post"
                                            class="return-form"
                                            onsubmit="return konfirmasiPengembalian(this)"
                                        >

                                            <?= csrf_field() ?>

                                            <input
                                                type="hidden"
                                                name="id_peminjaman"
                                                value="<?= esc($p['id_peminjaman']) ?>"
                                            >

                                            <select
                                                name="kondisi_kembali"
                                                required
                                            >
                                                <option value="">
                                                    Pilih Kondisi Buku
                                                </option>

                                                <option value="baik">
                                                    Baik
                                                </option>

                                                <option value="rusak">
                                                    Rusak
                                                </option>

                                                <option value="hilang">
                                                    Hilang
                                                </option>
                                            </select>

                                            <textarea
                                                name="keterangan"
                                                maxlength="1000"
                                                placeholder="Keterangan kondisi buku (opsional)"
                                            ></textarea>

                                            <button
                                                type="submit"
                                                class="btn-return"
                                            >
                                                <i class="fa-solid fa-check"></i>
                                                Proses Pengembalian
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="9" class="empty-data">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Tidak ada peminjaman yang menunggu pengembalian.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

                <div
                    id="hasilTidakDitemukan"
                    class="empty-data"
                    style="display:none;"
                >
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Data peminjaman tidak ditemukan.
                </div>

            </div>

        </section>

    </main>

</div>

<script>
    // =====================================
    // PENCARIAN PEMINJAMAN
    // =====================================

    const inputCari = document.getElementById('cariPeminjaman');
    const barisPeminjaman = document.querySelectorAll('.baris-peminjaman');
    const hasilTidakDitemukan = document.getElementById('hasilTidakDitemukan');

    inputCari.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let jumlahTampil = 0;

        barisPeminjaman.forEach(function (baris) {
            const teks = baris.textContent.toLowerCase();
            const cocok = teks.includes(keyword);

            baris.style.display = cocok ? '' : 'none';

            if (cocok) {
                jumlahTampil++;
            }
        });

        hasilTidakDitemukan.style.display =
            jumlahTampil === 0 && barisPeminjaman.length > 0
                ? 'block'
                : 'none';
    });

    // =====================================
    // KONFIRMASI PENGEMBALIAN
    // =====================================

    function konfirmasiPengembalian(form) {
        const kondisi = form.querySelector('[name="kondisi_kembali"]').value;

        if (!kondisi) {
            alert('Silakan pilih kondisi buku terlebih dahulu.');
            return false;
        }

        let pesan = 'Apakah kamu yakin ingin memproses pengembalian buku ini?';

        if (kondisi === 'rusak') {
            pesan += '\n\nKondisi buku rusak. Stok tidak akan ditambahkan kembali.';
        }

        if (kondisi === 'hilang') {
            pesan += '\n\nBuku dinyatakan hilang. Stok tidak akan ditambahkan kembali.';
        }

        return confirm(pesan);
    }
</script>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

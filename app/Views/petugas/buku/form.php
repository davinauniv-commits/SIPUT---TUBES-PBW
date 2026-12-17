<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title) ?> | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .form-panel {
            background: white;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            padding: 25px;
            max-width: 850px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            color: #34445a;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 43px;
            padding: 0 12px;
            border: 1px solid #e0e5eb;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: #26364a;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #b89539;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-save,
        .btn-cancel {
            padding: 12px 20px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-save {
            background: #102b50;
            color: white;
            border: none;
        }

        .btn-cancel {
            background: #f1f3f6;
            color: #526174;
        }

        .error-list {
            background: #fcebec;
            color: #a93d47;
            padding: 13px 20px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        @media(max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <header class="topbar">

            <div class="page-heading">
                <h1>Petugas</h1>
                <p>Kelola koleksi buku perpustakaan Fakultas Teknik.</p>
            </div>

        </header>


        <div class="book-page-heading">
            <h2><?= esc($title) ?></h2>
            <p>Lengkapi informasi buku sesuai data koleksi perpustakaan.</p>
        </div>


        <?php if (session()->getFlashdata('errors')): ?>

            <div class="error-list">
                <strong>Periksa kembali data berikut:</strong>

                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        <?php endif; ?>


        <section class="form-panel">

            <form
                action="<?= $buku
                    ? base_url('petugas/buku/edit/' . $buku['id_buku'])
                    : base_url('petugas/buku/tambah') ?>"
                method="POST">

                <?= csrf_field() ?>

                <div class="form-grid">


                    <!-- JUDUL -->
                    <div class="form-group full">

                        <label>Judul Buku *</label>

                        <input
                            type="text"
                            name="judul"
                            value="<?= esc(old('judul', $buku['judul'] ?? '')) ?>"
                            placeholder="Masukkan judul buku"
                            maxlength="150"
                            required>

                    </div>


                    <!-- PENGARANG -->
                    <div class="form-group">

                        <label>Pengarang</label>

                        <input
                            type="text"
                            name="pengarang"
                            value="<?= esc(old('pengarang', $buku['pengarang'] ?? '')) ?>"
                            placeholder="Nama pengarang"
                            maxlength="100">

                    </div>


                    <!-- PENERBIT -->
                    <div class="form-group">

                        <label>Penerbit</label>

                        <input
                            type="text"
                            name="penerbit"
                            value="<?= esc(old('penerbit', $buku['penerbit'] ?? '')) ?>"
                            placeholder="Nama penerbit"
                            maxlength="100">

                    </div>


                    <!-- KATEGORI -->
                    <div class="form-group">

                        <label>Kategori Buku *</label>

                        <select name="id_kategori" required>

                            <option value="">Pilih Kategori</option>

                            <?php foreach ($kategori as $item): ?>

                                <?php
                                $selectedKategori = old(
                                    'id_kategori',
                                    $buku['id_kategori'] ?? ''
                                );
                                ?>

                                <option
                                    value="<?= esc($item['id_kategori']) ?>"
                                    <?= (string) $selectedKategori === (string) $item['id_kategori'] ? 'selected' : '' ?>>

                                    <?= esc($item['nama_kategori']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- TAHUN -->
                    <div class="form-group">

                        <label>Tahun Terbit</label>

                        <input
                            type="number"
                            name="tahun_terbit"
                            value="<?= esc(old('tahun_terbit', $buku['tahun_terbit'] ?? '')) ?>"
                            placeholder="Contoh: 2024"
                            min="1000"
                            max="2100">

                    </div>


                    <!-- STOK -->
                    <div class="form-group">

                        <label>Jumlah Stok *</label>

                        <input
                            type="number"
                            name="jumlah_tersedia"
                            value="<?= esc(old('jumlah_tersedia', $buku['jumlah_tersedia'] ?? 0)) ?>"
                            min="0"
                            required>

                    </div>

                </div>


                <div class="form-actions">

                    <a href="<?= base_url('petugas/daftar-buku') ?>"
                       class="btn-cancel">

                        Batal

                    </a>

                    <button type="submit" class="btn-save">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Buku

                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

<script src="<?= base_url('javascript/sidebar.js?v=22') ?>"></script>

</body>
</html>

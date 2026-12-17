<?php
$profil = $profil ?? [];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya | Perpustakaan Fakultas Teknik</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            background: #f5f7fb;
            font-family: 'DM Sans', sans-serif;
            color: #26364a;
            overflow-x: hidden;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px 32px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            color: #102b50;
            font-size: 27px;
            font-weight: 800;
        }

        .page-header p {
            margin: 0;
            color: #758092;
            font-size: 14px;
        }

        .profile-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }

        .profile-card {
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(16, 43, 80, 0.04);
        }

        .card-heading {
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 1px solid #edf0f4;
        }

        .card-heading h2 {
            margin: 0 0 6px;
            color: #102b50;
            font-size: 18px;
            font-weight: 800;
        }

        .card-heading p {
            margin: 0;
            color: #8792a2;
            font-size: 13px;
        }

        .profile-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #102b50;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .profile-name {
            color: #102b50;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .profile-role {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fff6df;
            color: #9b7523;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 23px;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f0f2f5;
        }

        .info-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-label {
            color: #8792a2;
            font-size: 12px;
            font-weight: 600;
        }

        .info-value {
            color: #26364a;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #34445a;
            font-size: 13px;
            font-weight: 700;
        }

        .form-group input {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #dfe4ec;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #26364a;
            font-family: inherit;
            font-size: 13px;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #102b50;
            box-shadow: 0 0 0 3px rgba(16, 43, 80, .08);
        }

        .password-note {
            margin-top: 7px;
            color: #8792a2;
            font-size: 11px;
        }

        .btn-save {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 8px;
            background: #102b50;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-save:hover {
            background: #183d6d;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .alert-success {
            background: #e8f7ee;
            color: #247345;
            border: 1px solid #c9ead5;
        }

        .alert-error {
            background: #fff0f0;
            color: #bd3b3b;
            border: 1px solid #f3d0d0;
        }

        @media (max-width: 950px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .main-content {
                padding: 22px 16px;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .profile-card {
                padding: 19px;
            }
        }
    </style>
</head>

<body>

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <div class="page-header">
            <h1>Profil Saya</h1>
            <p>Informasi akun dan pengaturan keamanan akun mahasiswa.</p>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="profile-layout">

            <!-- INFORMASI PROFIL -->
            <section class="profile-card">

                <div class="card-heading">
                    <h2>Informasi Profil</h2>
                    <p>Informasi akun mahasiswa yang terdaftar.</p>
                </div>

                <div class="profile-avatar">
                    <?= esc(strtoupper(substr($profil['nama'] ?? 'M', 0, 1))) ?>
                </div>

                <div class="profile-name">
                    <?= esc($profil['nama'] ?? '-') ?>
                </div>

                <div class="profile-role">
                    MAHASISWA
                </div>

                <div class="info-list">

                    <div class="info-item">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value">
                            <?= esc($profil['nama'] ?? '-') ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">NIM</span>
                        <span class="info-value">
                            <?= esc($profil['nim'] ?? '-') ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Program Studi</span>
                        <span class="info-value">
                            <?= esc($profil['prodi'] ?? '-') ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Username</span>
                        <span class="info-value">
                            <?= esc($profil['username'] ?? '-') ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">
                            <?= esc($profil['email'] ?? '-') ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Nomor HP</span>
                        <span class="info-value">
                            <?= esc($profil['no_hp'] ?? '-') ?>
                        </span>
                    </div>

                </div>

            </section>

            <!-- GANTI PASSWORD -->
            <section class="profile-card">

                <div class="card-heading">
                    <h2>Ganti Password</h2>
                    <p>Perbarui password untuk menjaga keamanan akun.</p>
                </div>

                <form action="<?= base_url('mahasiswa/profil/ganti-password') ?>"
                      method="post">

                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="password_lama">Password Lama</label>
                        <input
                            type="password"
                            id="password_lama"
                            name="password_lama"
                            placeholder="Masukkan password lama"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password_baru">Password Baru</label>
                        <input
                            type="password"
                            id="password_baru"
                            name="password_baru"
                            placeholder="Masukkan password baru"
                            minlength="8"
                            required
                        >
                        <div class="password-note">
                            Password baru minimal 8 karakter.
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="konfirmasi_password">
                            Konfirmasi Password Baru
                        </label>
                        <input
                            type="password"
                            id="konfirmasi_password"
                            name="konfirmasi_password"
                            placeholder="Ulangi password baru"
                            minlength="8"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-save">
                        Simpan Password Baru
                    </button>

                </form>

            </section>

        </div>

    </main>

    <script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

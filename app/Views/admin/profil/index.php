<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Admin | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css?v=3') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: 'DM Sans', sans-serif;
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
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 28px;
            min-height: 40px;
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
            font-weight: 700;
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
            margin: 0 0 5px;
            font-size: 25px;
            font-weight: 800;
            color: #102b50;
        }

        .page-header p {
            margin: 0;
            font-size: 14px;
            color: #758092;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }

        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(16, 43, 80, .06);
            min-width: 0;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 17px;
            margin-bottom: 20px;
            border-bottom: 1px solid #edf0f4;
        }

        .card-heading i {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #fdf7e8;
            color: #b89539;
            font-size: 18px;
        }

        .card-heading h3 {
            margin: 0 0 3px;
            font-size: 16px;
            font-weight: 700;
            color: #102b50;
        }

        .card-heading p {
            margin: 0;
            font-size: 11px;
            color: #8993a0;
        }

        .profile-avatar {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 23px;
            padding: 17px;
            background: #f7f9fc;
            border-radius: 10px;
        }

        .profile-avatar i {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #102b50;
            color: #fff;
            border-radius: 50%;
            font-size: 27px;
            flex-shrink: 0;
        }

        .profile-avatar h2 {
            margin: 0 0 5px;
            font-size: 16px;
            color: #102b50;
        }

        .profile-avatar span {
            font-size: 12px;
            color: #758092;
        }

        .profile-data {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .data-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding-bottom: 13px;
            border-bottom: 1px solid #f0f2f5;
        }

        .data-item:last-child {
            border-bottom: none;
        }

        .data-item label {
            color: #8993a0;
            font-size: 11px;
            font-weight: 600;
        }

        .data-item p {
            margin: 0;
            color: #26364a;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .role-badge {
            display: inline-block;
            width: fit-content;
            padding: 5px 12px;
            border-radius: 20px;
            background: #eaf2fb;
            color: #416b99;
            font-size: 11px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #34445a;
            font-size: 12px;
            font-weight: 700;
        }

        .form-group input {
            width: 100%;
            height: 43px;
            padding: 0 13px;
            border: 1px solid #dfe4ec;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #26364a;
            font-family: inherit;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: #102b50;
            box-shadow: 0 0 0 3px rgba(16, 43, 80, .08);
        }

        .password-note {
            margin: 0 0 18px;
            color: #8993a0;
            font-size: 11px;
            line-height: 1.6;
        }

        .btn-submit {
            width: 100%;
            height: 43px;
            border: none;
            border-radius: 8px;
            background: #102b50;
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-submit:hover {
            background: #1d4775;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .alert-success {
            background: #eaf7ef;
            color: #287447;
            border: 1px solid #ccebd7;
        }

        .alert-error {
            background: #fbeaec;
            color: #ad5d69;
            border: 1px solid #f2d0d5;
        }

        @media(max-width: 900px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .main-content {
                padding: 20px 15px;
            }

            .content-card {
                padding: 18px;
            }

            .page-header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <header class="topbar">
            <div class="staff-profile">
                <i class="fa-solid fa-circle-user"></i>

                <div class="staff-info">
                    <strong><?= esc($admin['nama']) ?></strong>
                    <span>Admin</span>
                </div>
            </div>
        </header>

        <div class="page-header">
            <h1>Profil Admin</h1>
            <p>Informasi akun dan pengaturan keamanan akun administrator.</p>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="profile-grid">

            <!-- INFORMASI PROFIL -->
            <section class="content-card">

                <div class="card-heading">
                    <i class="fa-solid fa-user"></i>
                    <div>
                        <h3>Informasi Akun</h3>
                        <p>Informasi identitas akun administrator.</p>
                    </div>
                </div>

                <div class="profile-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                    <div>
                        <h2><?= esc($admin['nama']) ?></h2>
                        <span>Administrator Perpustakaan</span>
                    </div>
                </div>

                <div class="profile-data">

                    <div class="data-item">
                        <label>Nama Lengkap</label>
                        <p><?= esc($admin['nama'] ?? '-') ?></p>
                    </div>

                    <div class="data-item">
                        <label>Username</label>
                        <p><?= esc($admin['username'] ?? '-') ?></p>
                    </div>

                    <div class="data-item">
                        <label>Email</label>
                        <p><?= esc($admin['email'] ?? '-') ?></p>
                    </div>

                    <div class="data-item">
                        <label>Role Akun</label>
                        <span class="role-badge">Administrator</span>
                    </div>

                </div>

            </section>

            <!-- GANTI PASSWORD -->
            <section class="content-card">

                <div class="card-heading">
                    <i class="fa-solid fa-lock"></i>
                    <div>
                        <h3>Ganti Password</h3>
                        <p>Perbarui password untuk menjaga keamanan akun.</p>
                    </div>
                </div>

                <form action="<?= base_url('admin/profil/ganti-password') ?>" method="post">

                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="password_lama">Password Lama</label>
                        <input
                            type="password"
                            id="password_lama"
                            name="password_lama"
                            placeholder="Masukkan password lama"
                            autocomplete="current-password"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="password_baru">Password Baru</label>
                        <input
                            type="password"
                            id="password_baru"
                            name="password_baru"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            autocomplete="new-password"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            id="konfirmasi_password"
                            name="konfirmasi_password"
                            placeholder="Ulangi password baru"
                            minlength="8"
                            autocomplete="new-password"
                            required>
                    </div>

                    <p class="password-note">
                        Pastikan password baru minimal 8 karakter dan
                        berbeda dari password lama.
                    </p>

                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-key"></i>
                        Simpan Password Baru
                    </button>

                </form>

            </section>

        </div>

    </main>

</div>

<script src="<?= base_url('javascript/sidebar.js?v=23') ?>"></script>

</body>
</html>

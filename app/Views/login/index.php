<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Login') ?> | Perpustakaan Fakultas Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/login.css') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <div class="login-page">

        <!-- BAGIAN KIRI -->
        <section class="login-left">

            <div class="left-overlay"></div>

            <div class="left-content">

                <a href="<?= base_url('/') ?>" class="brand">

                    <img src="<?= base_url('img/logo-up.png') ?>" alt="Logo Universitas Pancasila">

                    <div class="brand-text">
                        <h3>Perpustakaan</h3>
                        <h3>Fakultas Teknik</h3>
                        <p>Universitas Pancasila</p>
                    </div>

                </a>

                <div class="welcome-text">

                    <h1 class="gold-text">
                        Jelajahi Ilmu, <br>
                        Temukan Inspirasi,<br>
                        Bangun Masa Depan.
                    </h1>

                    <span class="gold-line"></span>

                </div>

                <div class="book-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>

            </div>

        </section>


        <!-- BAGIAN KANAN -->
        <section class="login-right">

            <div class="login-card">

                <div class="login-heading">

                    <h2>Login</h2>

                    <p>Masuk untuk mengakses sistem perpustakaan</p>

                </div>


                <!-- PESAN ERROR -->
                <?php if (session()->getFlashdata('error')): ?>

                    <div class="alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>

                <?php endif; ?>


                <!-- FORM LOGIN -->
                <form action="<?= base_url('login/proses') ?>" method="post">

                    <?= csrf_field() ?>


                    <!-- USERNAME -->
                    <div class="form-group">

                        <i class="fa-regular fa-user input-icon"></i>

                        <input
                            type="text"
                            name="username"
                            placeholder="Username / NIM"
                            value="<?= esc(old('username') ?? '') ?>"
                            required
                        >

                    </div>


                    <!-- PASSWORD -->
                    <div class="form-group password-group">

                        <i class="fa-solid fa-lock input-icon"></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password"
                        >
                            <i class="fa-regular fa-eye-slash" id="eyeIcon"></i>
                        </button>

                    </div>


                    <!-- TOMBOL LOGIN -->
                    <button type="submit" class="btn-login">

                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        Masuk

                    </button>


                    <!-- PILIH ROLE -->
                    <div class="role-heading">

                        <span></span>
                        <p>Pilih Peran Anda</p>
                        <span></span>

                    </div>


                    <div class="role-options">

                        <label class="role-card active">

                            <input
                                type="radio"
                                name="role"
                                value="mahasiswa"
                                checked
                            >

                            <i class="fa-solid fa-graduation-cap"></i>
                            <strong>Mahasiswa</strong>
                            <span class="radio-circle"></span>

                        </label>


                        <label class="role-card">

                            <input
                                type="radio"
                                name="role"
                                value="petugas"
                            >

                            <i class="fa-solid fa-users"></i>
                            <strong>Petugas</strong>
                            <span class="radio-circle"></span>

                        </label>


                        <label class="role-card">

                            <input
                                type="radio"
                                name="role"
                                value="admin"
                            >

                            <i class="fa-solid fa-gear"></i>
                            <strong>Admin</strong>
                            <span class="radio-circle"></span>

                        </label>

                    </div>

                </form>

            </div>

        </section>

    </div>


    <!-- JAVASCRIPT -->
    <script>

        // Tampilkan dan sembunyikan password
        function togglePassword() {

            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {

                password.type = 'text';

                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');

            } else {

                password.type = 'password';

                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');

            }

        }


        // Mengubah pilihan role ketika kartu diklik
        document.querySelectorAll('.role-card').forEach((card) => {

            card.addEventListener('click', function () {

                const radio = this.querySelector('input[name="role"]');

                radio.checked = true;

                document.querySelectorAll('.role-card').forEach((item) => {
                    item.classList.remove('active');
                });

                this.classList.add('active');

            });

        });

    </script>

</body>

</html>

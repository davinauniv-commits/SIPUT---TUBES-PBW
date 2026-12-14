<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title) ?> | Perpustakaan Fakultas Teknik</title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/tentang.css') ?>">

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>


    <!-- NAVBAR -->
    <header class="navbar">
        <div class="navbar-container">

            <a href="<?= base_url('/') ?>" class="brand">

                <img src="<?= base_url('img/logo-up.png') ?>"
                     alt="Logo Universitas Pancasila"
                     class="logo">

                <div class="brand-text">
                    <h3>Perpustakaan</h3>
                    <h3>Fakultas Teknik</h3>
                    <p>Universitas Pancasila</p>
                </div>

            </a>

            <nav class="nav-menu">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <a href="<?= base_url('katalog') ?>">Katalog</a>
                <a href="<?= base_url('tentang') ?>" class="active">Tentang</a>
            </nav>

            <!-- TOMBOL LOGIN -->
            <a href="<?= base_url('login') ?>" class="btn-login">
                <i class="fa-regular fa-user"></i>
                <span>Masuk</span>
            </a>

        </div>
    </header>


    <!-- Halaman Tentang -->
    <main class="about-page">

        <section class="about-hero">
            <div class="about-hero-content">
                <p class="about-label">PERPUSTAKAAN FAKULTAS TEKNIK</p>
                <h1>Tentang Perpustakaan</h1>
                <p>
                    Mengenal lebih dekat Perpustakaan Fakultas Teknik
                    Universitas Pancasila sebagai pusat informasi dan
                    sumber pengetahuan bagi sivitas akademika.
                </p>
            </div>
        </section>

        <section class="about-content">
            <div class="about-image">
                <img src="<?= base_url('img/perpus-ft.png') ?>"
                     alt="Perpustakaan Fakultas Teknik">
            </div>

            <div class="about-description">
                <p class="section-label">TENTANG KAMI</p>
                <h2>Perpustakaan Fakultas Teknik Universitas Pancasila</h2>

                <p>
                    Perpustakaan Fakultas Teknik Universitas Pancasila
                    merupakan fasilitas pendukung kegiatan akademik yang
                    menyediakan sumber informasi dan bahan bacaan untuk
                    menunjang proses pembelajaran.
                </p>

                <p>
                    Perpustakaan ini diharapkan dapat membantu mahasiswa,
                    dosen, dan sivitas akademika dalam memperoleh informasi
                    serta meningkatkan budaya membaca dan belajar.
                </p>
            </div>
        </section>

        <section class="about-purpose">
            <div class="purpose-card">
                <h2>Visi</h2>
                <p>
                    Menjadi pusat informasi dan sumber pengetahuan yang
                    mendukung kegiatan pendidikan, penelitian, dan
                    pengembangan ilmu pengetahuan di lingkungan Fakultas Teknik.
                </p>
            </div>

            <div class="purpose-card">
                <h2>Misi</h2>
                <ul>
                    <li>Menyediakan sumber informasi yang mendukung kebutuhan akademik.</li>
                    <li>Mendukung kegiatan pembelajaran dan penelitian.</li>
                    <li>Meningkatkan kemudahan akses terhadap koleksi perpustakaan.</li>
                    <li>Menciptakan lingkungan belajar yang nyaman dan informatif.</li>
                </ul>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="about-footer">
        <p>© <?= date('Y') ?> Perpustakaan Fakultas Teknik Universitas Pancasila</p>
    </footer>

</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perpustakaan Fakultas Teknik | Universitas Pancasila</title>

    <!-- CSS -->
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <header class="navbar">

        <div class="navbar-container">

            <!-- LOGO DAN IDENTITAS -->
            <a href="<?= base_url('/') ?>" class="brand">

                <img
                    src="<?= base_url('img/logo-up.png') ?>"
                    alt="Logo Universitas Pancasila"
                    class="logo"
                >

                <div class="brand-text">
                    <h3>Perpustakaan</h3>
                    <h3>Fakultas Teknik</h3>
                    <p>Universitas Pancasila</p>
                </div>

            </a>

            <!-- MENU NAVIGASI -->
            <nav class="nav-menu">

                <a href="<?= base_url('/') ?>" class="active">Beranda</a>
                <a href="<?= base_url('katalog') ?>">Katalog</a>
                <a href="<?= base_url('tentang') ?>">Tentang</a>

            </nav>

            <!-- TOMBOL LOGIN -->
            <a href="<?= base_url('login') ?>" class="btn-login">
                <i class="fa-regular fa-user"></i>
                <span>Masuk</span>
            </a>

        </div>

    </header>


    <!-- ================= MAIN CONTENT ================= -->
    <main>

        <!-- ================= HERO SECTION ================= -->
        <section class="hero">

            <div class="hero-container">

                <!-- BAGIAN KIRI: TEKS DAN PENCARIAN -->
                <div class="hero-content">

                    <div class="hero-label">
                        PERPUSTAKAAN FAKULTAS TEKNIK
                        <br>
                        UNIVERSITAS PANCASILA
                    </div>

                    <h1>
                       Jelajahi Ilmu, <br>
                       Temukan Inspirasi,<br>
                       Bangun Masa Depan.
                    </h1>

                    <!-- SEARCH BOX -->
                    <form
                        action="<?= base_url('katalog') ?>"
                        method="GET"
                        class="search-box"
                    >

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="keyword"
                            placeholder="Cari judul buku, pengarang, atau kata kunci..."
                        >

                        <button type="submit">
                            Cari
                        </button>

                    </form>

                </div>


                <!-- BAGIAN KANAN: FOTO PERPUSTAKAAN -->
                <div class="hero-image">

                    <div class="image-decoration"></div>

                    <img
                        src="<?= base_url('img/teknik-up.png') ?>"
                        alt="Universitas Pancasila"
                    >

                </div>

            </div>

        </section>


        <!-- ================= INFORMASI LAYANAN ================= -->
        <section class="information" id="katalog">

            <div class="information-container">

                <!-- KOLEKSI BUKU -->
                <div class="info-card">

                    <div class="info-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <div class="info-text">
                        <h3>Koleksi Buku</h3>
                        <p>Berbagai referensi teknik</p>
                    </div>

                </div>


                <!-- ANGGOTA -->
                <div class="info-card">

                    <div class="info-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div class="info-text">
                        <h3>Anggota</h3>
                        <p>Mahasiswa & civitas akademika</p>
                    </div>

                </div>


                <!-- LAYANAN PEMINJAMAN -->
                <div class="info-card">

                    <div class="info-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>

                    <div class="info-text">
                        <h3>Layanan Peminjaman</h3>
                        <p>Mendukung kegiatan belajar</p>
                    </div>

                </div>

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="catalog-footer">

        <div class="catalog-container">

            <p>
                &copy; 2026 Perpustakaan Fakultas Teknik
                Universitas Pancasila
            </p>

        </div>

    </footer>


</body>
</html>
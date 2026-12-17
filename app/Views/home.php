<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perpustakaan Fakultas Teknik | Universitas Pancasila</title>

    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* CARD INFORMASI */
        .info-card {
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            border: none;
            width: 100%;
            transition: .25s ease;
        }

        a.info-card {
            display: flex;
        }

        button.info-card {
            display: flex;
            background: #fff;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(16, 43, 80, .10);
        }

        .info-card:focus-visible {
            outline: 3px solid #d5ad49;
            outline-offset: 4px;
        }

        /* INFORMASI LAYANAN */
        .service-information {
            display: none;
            padding: 55px 20px;
            background: #fff;
        }

        .service-information.show {
            display: block;
        }

        .service-information-container {
            width: 88%;
            max-width: 1350px;
            margin: auto;
        }

        .service-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .service-heading h2 {
            color: #102b50;
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin: 0 0 10px;
        }

        .service-heading p {
            color: #758092;
            font-size: 14px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .service-item {
            display: flex;
            gap: 15px;
            padding: 22px;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            background: #fafafa;
        }

        .service-item > i {
            color: #c5a13f;
            font-size: 24px;
            width: 35px;
            text-align: center;
            flex-shrink: 0;
        }

        .service-item h3 {
            color: #102b50;
            font-size: 16px;
            margin: 0 0 8px;
        }

        .service-item p {
            color: #758092;
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
        }

        .service-close {
            display: block;
            margin: 28px auto 0;
            padding: 12px 25px;
            background: #102b50;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .service-close:hover {
            background: #1d4775;
        }

        @media(max-width: 700px) {
            .service-grid {
                grid-template-columns: 1fr;
            }

            .service-heading h2 {
                font-size: 25px;
            }

            .service-information-container {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="navbar-container">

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

            <nav class="nav-menu">
                <a href="<?= base_url('/') ?>" class="active">Beranda</a>
                <a href="<?= base_url('katalog') ?>">Katalog</a>
                <a href="<?= base_url('tentang') ?>">Tentang</a>
            </nav>

            <a href="<?= base_url('login') ?>" class="btn-login">
                <i class="fa-regular fa-user"></i>
                <span>Masuk</span>
            </a>

        </div>

    </header>


    <main>

        <!-- HERO SECTION -->
        <section class="hero">

            <div class="hero-container">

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

                <div class="hero-image">

                    <div class="image-decoration"></div>

                    <img
                        src="<?= base_url('img/teknik-up.png') ?>"
                        alt="Universitas Pancasila"
                    >

                </div>

            </div>

        </section>


        <!-- TIGA CARD INFORMASI -->
        <section class="information" id="informasi">

            <div class="information-container">

                <!-- CARD KOLEKSI BUKU -->
                <a href="<?= base_url('katalog') ?>" class="info-card">

                    <div class="info-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <div class="info-text">
                        <h3>Koleksi Buku</h3>
                        <p>Berbagai referensi teknik</p>
                    </div>

                </a>


                <!-- CARD ANGGOTA -->
                <a href="<?= base_url('pengguna/anggota') ?>" class="info-card">

                    <div class="info-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div class="info-text">
                        <h3>Anggota</h3>
                        <p>Mahasiswa & civitas akademika</p>
                    </div>

                </a>


                <!-- CARD LAYANAN PEMINJAMAN -->
                <button
                    type="button"
                    class="info-card"
                    id="serviceCard"
                    onclick="toggleLayanan()"
                    aria-expanded="false"
                    aria-controls="serviceInformation"
                >

                    <div class="info-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>

                    <div class="info-text">
                        <h3>Layanan Peminjaman</h3>
                        <p>Informasi operasional perpustakaan</p>
                    </div>

                </button>

            </div>

        </section>


        <!-- INFORMASI LAYANAN -->
        <section class="service-information" id="serviceInformation">

            <div class="service-information-container">

                <div class="service-heading">
                    <h2>Informasi Layanan Perpustakaan</h2>
                    <p>
                        Informasi mengenai prosedur dan layanan
                        Perpustakaan Fakultas Teknik Universitas Pancasila.
                    </p>
                </div>

                <div class="service-grid">

                    <div class="service-item">
                        <i class="fa-solid fa-book-open"></i>

                        <div>
                            <h3>Peminjaman Buku</h3>
                            <p>
                                Mahasiswa dapat melakukan peminjaman buku
                                melalui petugas perpustakaan dengan menunjukkan
                                identitas mahasiswa yang berlaku.
                            </p>
                        </div>
                    </div>

                    <div class="service-item">
                        <i class="fa-solid fa-calendar-check"></i>

                        <div>
                            <h3>Reservasi Buku</h3>
                            <p>
                                Mahasiswa dapat melakukan reservasi buku
                                melalui akun masing-masing. Status reservasi
                                dapat dilihat pada halaman Reservasi Saya.
                            </p>
                        </div>
                    </div>

                    <div class="service-item">
                        <i class="fa-solid fa-arrow-rotate-left"></i>

                        <div>
                            <h3>Pengembalian Buku</h3>
                            <p>
                                Buku yang dipinjam harus dikembalikan kepada
                                petugas sesuai tanggal jatuh tempo yang
                                tercantum pada transaksi peminjaman.
                            </p>
                        </div>
                    </div>

                    <div class="service-item">
                        <i class="fa-solid fa-clock"></i>

                        <div>
                            <h3>Jam Operasional</h3>
                            <p>
                                Layanan perpustakaan mengikuti jadwal
                                operasional Fakultas Teknik Universitas
                                Pancasila. Untuk kepastian jadwal layanan,
                                silakan menghubungi petugas perpustakaan.
                            </p>
                        </div>
                    </div>

                </div>

                <button
                    type="button"
                    class="service-close"
                    onclick="toggleLayanan()"
                >
                    <i class="fa-solid fa-chevron-up"></i>
                    Tutup Informasi
                </button>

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


    <script>
        function toggleLayanan() {
            const section = document.getElementById('serviceInformation');
            const button = document.getElementById('serviceCard');

            section.classList.toggle('show');

            const isOpen = section.classList.contains('show');

            button.setAttribute('aria-expanded', isOpen);

            if (isOpen) {
                section.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            } else {
                document.getElementById('informasi').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }
    </script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota | Perpustakaan Teknik</title>

    <link rel="stylesheet" href="<?= base_url('css/dashboard_admin.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/pengguna.css') ?>">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="dashboard-wrapper">
<?= $this->include('layouts/sidebar') ?>

    <main class="main-content">

        <header class="topbar">
            <div class="page-heading">
                <h1>Data Anggota</h1>
                <p>Kelola data anggota perpustakaan Fakultas Teknik.</p>
            </div>

            <div class="topbar-right">
                <div class="notification">
                    <i class="fa-regular fa-bell"></i>
                </div>
                <div class="profile">
                    <i class="fa-solid fa-circle-user"></i>
                    <span><?= esc($namaAdmin) ?></span>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
            </div>
        </header>

        <section class="content-card pengguna-card">

            <div class="pengguna-header">
                <div>
                    <h3>Daftar Anggota</h3>
                    <p>Data anggota yang terdaftar pada sistem perpustakaan.</p>
                </div>

                <div class="total-data">
                    <i class="fa-solid fa-users"></i>
                    <?= count($anggota) ?> Anggota
                </div>
            </div>

            <div class="table-responsive">
                <table class="pengguna-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>NIM</th>
                            <th>Program Studi</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No. HP</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($anggota)): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($anggota as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nama']) ?></td>
                                    <td><?= esc($row['nim']) ?></td>
                                    <td><?= esc($row['prodi']) ?></td>
                                    <td><?= esc($row['username']) ?></td>
                                    <td><?= esc($row['email']) ?></td>
                                    <td><?= esc($row['no_hp']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="empty-data">
                                    Belum ada data anggota.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>
    </main>
</div>

<script src="<?= base_url('javascript/sidebar.js?v=11') ?>"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title><?= isset($title) ? htmlspecialchars($title) : 'Dashboard'; ?> - Bengkel Rajawali Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .wrapper {
            display: flex;
            height: 100vh;
            overflow: auto;
        }

        .sidebar {
            width: 260px;
            background-color: #343a40;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
        }

        .sidebar a {
            color: #adb5bd;
            display: block;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: #fff;
            font-weight: bold;
            background-color: #495057;
            box-shadow: 0 0 8px #ff6600;
            transition: all 0.3s ease;
        }

        .content-area {
            flex-grow: 1;
            overflow-y: auto;
            padding: 40px;
        }

        .collapse .nav-link {
            padding-left: 30px;
        }
    </style>
</head>

<body>
    <?php
    $session = $this->session;
    $uri = $this->uri;
    $role = htmlspecialchars($session->userdata('role'));
    $halaman = isset($halaman) ? $halaman : ''; // supaya tidak undefined
    ?>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div>
                <h4><i class="fa-solid fa-motorcycle me-2"></i> Bengkel App</h4>
                <hr class="bg-secondary">
                <div class="mb-2">👋 Halo, <strong><?= htmlspecialchars($session->userdata('nama')); ?></strong></div>
                <div class="mb-3">Peran: <span class="badge bg-info"><?= $role; ?></span></div>

                <ul class="nav flex-column">
                    <li><a href="<?= base_url('dashboard'); ?>" class="<?= ($uri->segment(1) == 'dashboard' && $uri->segment(2) == '') ? 'active' : ''; ?>">
                            <i class="fa-solid fa-house me-2"></i> Dashboard</a></li>

                    <?php if ($role === 'kasir'): ?>
                        <li><a href="<?= base_url('dashboard/tambah_antrean'); ?>" class="<?= ($uri->segment(2) == 'tambah_antrean') ? 'active' : ''; ?>">
                                <i class="fa-solid fa-plus me-2"></i> Tambah Antrean</a></li>
                        <li><a href="<?= base_url('dashboard/daftar_antrean'); ?>" class="<?= ($uri->segment(2) == 'daftar_antrean') ? 'active' : ''; ?>">
                                <i class="fa-solid fa-list me-2"></i> Daftar Antrean</a></li>
                        <li><a href="<?= base_url('dashboard/riwayat_servis'); ?>" class="<?= ($uri->segment(2) == 'riwayat_servis') ? 'active' : ''; ?>">
                                <i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat Servis</a></li>
                        <li><a href="<?= base_url('dashboard/belum-bayar'); ?>" class="<?= ($uri->segment(2) == 'belum-bayar') ? 'active' : ''; ?>">
                                <i class="fa-solid fa-hourglass-half me-2"></i> Menunggu Pembayaran</a></li>
                        <li><a href="<?= base_url('dashboard/sudah-bayar'); ?>" class="<?= ($uri->segment(2) == 'sudah-bayar') ? 'active' : ''; ?>">
                                <i class="fa-solid fa-circle-check me-2"></i> Sudah Dibayar</a></li>

                        <!-- Owner menu kalau ada bisa ditambah di sini -->
                    <?php elseif ($role == 'owner'): ?>

                        <!-- Daftar Antrean -->
                        <li>
                            <a href="<?= base_url('owner/antrean'); ?>" class="<?= ($uri->segment(2) == 'antrean') ? 'active' : ''; ?>">
                                <i class="fa-solid fa-list-ol me-2"></i> Daftar Antrean
                            </a>
                        </li>

                        <!-- Riwayat Servis -->
                        <li>
                            <a href="<?= base_url('owner/riwayat'); ?>" class="<?= ($uri->segment(1) == 'owner' && $uri->segment(2) == 'riwayat') ? 'active' : ''; ?>">
                                <i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat Servis
                            </a>
                        </li>

                        <!-- Laporan -->
                        <?php $laporanAktif = in_array($uri->segment(2), array('transaksi', 'servis-teknisi', 'penggunaan-sparepart')); ?>
                        <li>
                            <a href="#laporanSubmenu" data-bs-toggle="collapse" aria-expanded="<?= $laporanAktif ? 'true' : 'false'; ?>"
                                class="dropdown-toggle nav-link <?= $laporanAktif ? 'active' : ''; ?>">
                                <i class="fa-solid fa-chart-line me-2"></i> Laporan
                            </a>
                            <ul class="collapse list-unstyled ps-3 <?= $laporanAktif ? 'show' : ''; ?>" id="laporanSubmenu">
                                <li><a href="<?= base_url('owner/transaksi'); ?>" class="<?= ($uri->segment(2) == 'transaksi') ? 'active' : ''; ?>">
                                        <i class="fa-solid fa-file-invoice-dollar me-2"></i> Laporan Transaksi</a></li>
                                <li>
                                    <a href="<?= base_url('laporan/servis-teknisi'); ?>" class="<?= ($this->uri->segment(2) == 'servis-teknisi') ? 'active' : ''; ?>">
                                        <i class="fa-solid fa-wrench me-2"></i> Laporan Servis per Teknisi
                                    </a>
                                </li>
                                <li><a href="<?= base_url('laporan/penggunaan-sparepart'); ?>" class="<?= ($uri->segment(2) == 'penggunaan-sparepart') ? 'active' : ''; ?>">
                                        <i class="fa-solid fa-boxes-stacked me-2"></i> Laporan Sparepart</a></li>
                            </ul>
                        </li>

                        <!-- Data Master -->
                        <?php $masterAktif = in_array($uri->segment(2), array('layanan', 'sparepart', 'teknisi', 'jenis-motor', 'user')); ?>
                        <li>
                            <a href="#masterSubmenu" data-bs-toggle="collapse" aria-expanded="<?= $masterAktif ? 'true' : 'false'; ?>"
                                class="dropdown-toggle nav-link <?= $masterAktif ? 'active' : ''; ?>">
                                <i class="fa-solid fa-database me-2"></i> Data Master
                            </a>
                            <ul class="collapse list-unstyled ps-3 <?= $masterAktif ? 'show' : ''; ?>" id="masterSubmenu">
                                <li><a href="<?= base_url('data-master/layanan'); ?>" class="<?= ($uri->segment(2) == 'layanan') ? 'active' : ''; ?>">
                                        <i class="fa-solid fa-tools me-2"></i> Data Layanan</a></li>
                                <li><a href="<?= base_url('data-master/sparepart'); ?>" class="<?= ($uri->segment(2) == 'sparepart') ? 'active' : ''; ?>">
                                        <i class="fa-solid fa-boxes-stacked me-2"></i> Data Sparepart</a></li>
                                <li><a href="<?= base_url('data-master/teknisi'); ?>" class="<?= ($uri->segment(2) == 'teknisi') ? 'active' : ''; ?>">
                                        <i class="fa-solid fa-user-cog me-2"></i> Data Teknisi</a></li>
                                <li><a href="<?= base_url('data-master/jenis-motor'); ?>" class="<?= ($uri->segment(2) == 'jenis-motor') ? 'active' : ''; ?>">
                                        <i class="fa-solid fa-motorcycle me-2"></i> Jenis Motor</a></li>
                                <li><a href="<?= base_url('data-master/user'); ?>" class="<?= ($uri->segment(2) == 'user') ? 'active' : ''; ?>">
                                        <i class="fa-solid fa-users me-2"></i> Manajemen User</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            <ul class="nav flex-column">
                <li><a href="<?= base_url('login/logout'); ?>" class="text-danger" id="logoutLink">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Content -->
        <main class="content-area">
            <div class="container">
                <?php if ($halaman === 'dashboard'): ?>
                    <h4 class="mb-4"><i class="fa fa-chart-line text-primary me-2"></i> Dashboard</h4>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white shadow rounded-4">
                                <div class="card-body">
                                    <h6>Antrean Hari Ini</h6>
                                    <h3><?= $statistik['jumlah_antrean'] ?></h3>
                                    <i class="fa fa-clipboard-list fa-2x float-end"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white shadow rounded-4">
                                <div class="card-body">
                                    <h6>Total Transaksi Hari Ini</h6>
                                    <h3>Rp<?= number_format($statistik['total_transaksi'], 0, ',', '.') ?></h3>
                                    <i class="fa fa-receipt fa-2x float-end"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-warning text-dark shadow rounded-4">
                                <div class="card-body">
                                    <h6>Belum Ditangani</h6>
                                    <h3><?= $statistik['belum_ditangani'] ?></h3>
                                    <i class="fa fa-hourglass-half fa-2x float-end"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($halaman === 'form_antrean'): ?>
                    <?php $this->load->view('kasir/form_antrean'); ?>
                <?php elseif ($halaman === 'daftar_antrean'): ?>
                    <?php $this->load->view('kasir/daftar_antrean'); ?>
                <?php elseif ($halaman === 'detail_antrean'): ?>
                    <?php $this->load->view('kasir/detail_antrean'); ?>
                <?php elseif ($halaman === 'form_transaksi'): ?>
                    <?php $this->load->view('kasir/form_transaksi'); ?>
                <?php elseif ($halaman === 'riwayat_servis'): ?>
                    <?php $this->load->view('kasir/riwayat_servis'); ?>
                <?php elseif ($halaman === 'detail_riwayat_servis'): ?>
                    <?php $this->load->view('kasir/detail_riwayat_servis'); ?>
                <?php elseif ($halaman === 'transaksi_belum_bayar'): ?>
                    <?php $this->load->view('kasir/transaksi_belum_bayar'); ?>
                <?php elseif ($halaman === 'transaksi_sudah_bayar'): ?>
                    <?php $this->load->view('kasir/transaksi_sudah_bayar'); ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('logoutLink').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari sistem.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ff6600',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = this.href;
                }
            });
        });
    </script>
</body>

</html>
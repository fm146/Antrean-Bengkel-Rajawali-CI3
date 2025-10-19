<aside class="sidebar">
    <div>
        <h4><i class="fa-solid fa-motorcycle me-2"></i> Bengkel App</h4>
        <hr class="bg-secondary">
        <div class="mb-2">👋 Halo, <strong><?= isset($this->session) ? htmlspecialchars($this->session->userdata('nama')) : 'User'; ?></strong></div>
        <div class="mb-3">Peran: <span class="badge bg-info"><?= isset($role) ? $role : '-'; ?></span></div>
        <ul class="nav flex-column">
            <li><a href="<?= base_url('dashboard'); ?>"><i class="fa-solid fa-house me-2"></i> Dashboard</a></li>
            <li><a href="<?= base_url('owner/antrean'); ?>"><i class="fa-solid fa-list-ol me-2"></i> Daftar Antrean</a></li>
            <li><a href="<?= base_url('owner/riwayat'); ?>"><i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat Servis</a></li>
            <li><a href="<?= base_url('owner/transaksi'); ?>"><i class="fa-solid fa-file-invoice-dollar me-2"></i> Laporan Transaksi</a></li>
            <li><a href="<?= base_url('data-master/layanan'); ?>"><i class="fa-solid fa-tools me-2"></i> Data Layanan</a></li>
            <li><a href="<?= base_url('data-master/sparepart'); ?>"><i class="fa-solid fa-boxes-stacked me-2"></i> Data Sparepart</a></li>
            <li><a href="<?= base_url('data-master/teknisi'); ?>"><i class="fa-solid fa-user-cog me-2"></i> Data Teknisi</a></li>
            <li><a href="<?= base_url('data-master/jenis-motor'); ?>"><i class="fa-solid fa-motorcycle me-2"></i> Jenis Motor</a></li>
            <li><a href="<?= base_url('data-master/user'); ?>"><i class="fa-solid fa-users me-2"></i> Manajemen User</a></li>
        </ul>
    </div>
    <ul class="nav flex-column mt-3">
        <li><a href="<?= base_url('login/logout'); ?>" class="text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
    </ul>
</aside>
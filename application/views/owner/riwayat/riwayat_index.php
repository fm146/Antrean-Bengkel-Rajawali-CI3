<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <div class="container mt-4">
        <h4 class="mb-3">Riwayat Transaksi Servis</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr class="text-center">
                        <th>No</th>
                        <th>No. Antrean</th>
                        <th>Nama Pelanggan</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Motor</th>
                        <th>Tanggal Masuk</th>
                        <th>Tanggal Selesai</th>
                        <th>Daftar Layanan</th>
                        <th>Total Biaya</th>
                        <th>Kasir</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($riwayat)) : ?>
                        <?php $no = 1;
                        foreach ($riwayat as $row) : ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nomor_antrian'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['nama_pelanggan'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['plat_nomor'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['jenis_motor'] ?? '-'); ?></td>
                                <td><?= isset($row['tanggal_masuk']) ? date('d-m-Y H:i', strtotime($row['tanggal_masuk'])) : '-'; ?></td>
                                <td><?= isset($row['tanggal_selesai']) ? date('d-m-Y H:i', strtotime($row['tanggal_selesai'])) : '-'; ?></td>
                                <td>
                                    <?php if (!empty($row['layanan'])) : ?>
                                        <ul class="mb-0 ps-3">
                                            <?php foreach ($row['layanan'] as $layanan) : ?>
                                                <li><?= htmlspecialchars($layanan); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else : ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>Rp<?= number_format($row['total'], 0, ',', '.'); ?></td>
                                <td><?= htmlspecialchars($row['nama_kasir'] ?? '-'); ?></td>
                                <td><span class="badge bg-success">Lunas</span></td>
                                <td class="text-center">
                                    <a href="<?= site_url('owner/riwayat/detail/' . $row['transaksi_id']); ?>" class="btn btn-info btn-sm mb-1">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="<?= site_url('owner/riwayat/cetak/' . $row['transaksi_id']); ?>" class="btn btn-secondary btn-sm mb-1" target="_blank">
                                        <i class="fa fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="12" class="text-center">Belum ada data transaksi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php $this->load->view('layout/footer'); ?>
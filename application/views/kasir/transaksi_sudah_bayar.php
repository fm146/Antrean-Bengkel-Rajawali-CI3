<?php $this->load->view('layout/header'); ?>
<main class="content-area">

    <style>
        .table th,
        .table td {
            vertical-align: middle;
            text-align: center;
        }

        .table-wrapper {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        h2.page-title {
            color: #198754;
            /* warna hijau bootstrap success */
            font-weight: bold;
        }

        .text-muted em {
            font-size: 0.9rem;
        }
    </style>

    <div class="container py-4">
        <div class="text-center mb-4">
            <h2 class="page-title"><i class="fa-solid fa-circle-check me-2"></i>Daftar Transaksi Selesai & Sudah Dibayar</h2>
        </div>

        <div class="table-responsive table-wrapper">
            <table class="table table-bordered table-hover table-striped align-middle text-center">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nomor Antrean</th>
                        <th>Nama Pelanggan</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Motor</th>
                        <th>Total Bayar</th>
                        <th>Waktu Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transaksi)): ?>
                        <?php foreach ($transaksi as $i => $t): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($t['nomor_antrian']) ?></strong></td>
                                <td><?= htmlspecialchars($t['nama_pelanggan']) ?></td>
                                <td><?= htmlspecialchars($t['plat_nomor']) ?></td>
                                <td><?= isset($t['jenis_motor']) ? htmlspecialchars($t['jenis_motor']) : '-' ?></td>
                                <td>Rp<?= number_format($t['total'], 0, ',', '.') ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($t['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <em>Tidak ada transaksi yang sudah dibayar.</em>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-start">
            <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

</main>

<?php $this->load->view('layout/footer'); ?>
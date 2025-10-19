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
            color: #343a40;
            font-weight: bold;
        }

        .btn-action {
            margin: 2px;
            font-size: 0.8rem;
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 6px 12px;
        }

        .text-muted em {
            font-size: 0.9rem;
        }
    </style>

    <div class="container py-4">
        <div class="text-center mb-4">
            <h2 class="page-title"><i class="fa-solid fa-money-bill-wave me-2"></i>Daftar Antrean Selesai (Belum Dibayar)</h2>
        </div>

        <div class="table-responsive table-wrapper">
            <table class="table table-bordered table-hover table-striped align-middle text-center">
                <thead class="thead-primary">
                    <tr>
                        <th>No</th>
                        <th>Nomor Antrean</th>
                        <th>Nama Pelanggan</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Motor</th>
                        <th>Waktu Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($antrean)): ?>
                        <?php foreach ($antrean as $i => $a): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($a['nomor_antrian']) ?></strong></td>
                                <td><?= htmlspecialchars($a['nama_pelanggan']) ?></td>
                                <td><?= htmlspecialchars($a['plat_nomor']) ?></td>
                                <td><?= isset($a['nama_jenis_motor']) ? htmlspecialchars($a['nama_jenis_motor']) : '-' ?></td>
                                <td>
                                    <?php if ($a['waktu_selesai']): ?>
                                        <?= date('d-m-Y H:i', strtotime($a['waktu_selesai'])) ?>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Belum Diisi</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= site_url('dashboard/form_transaksi/' . $a['id']) ?>" class="btn btn-sm btn-success btn-action">
                                        <i class="fa-solid fa-money-bill-wave"></i> Bayar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <em>Tidak ada antrean yang siap dibayar.</em>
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
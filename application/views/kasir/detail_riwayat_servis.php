<?php $this->load->view('layout/header'); ?>
<main class="content-area">

    <style>
        .card-title i {
            margin-right: 6px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .fs-5 {
            font-size: 1.25rem;
        }

        .info-table td {
            padding: 6px 8px;
        }

        .info-table td:first-child {
            font-weight: bold;
            width: 200px;
        }
    </style>

    <div class="container py-4">
        <h2 class="text-center mb-4"><i class="fas fa-wrench me-2"></i>Detail Riwayat Servis</h2>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user"></i> Informasi Pelanggan</h5>
                <table class="table table-borderless info-table">
                    <tr>
                        <td>Nomor Antrean:</td>
                        <td><?= html_escape($antrean->nomor_antrian) ?></td>
                    </tr>
                    <tr>
                        <td>Nama:</td>
                        <td><?= html_escape($antrean->nama_pelanggan) ?></td>
                    </tr>
                    <tr>
                        <td>Plat Nomor:</td>
                        <td><?= html_escape($antrean->plat_nomor) ?></td>
                    </tr>
                    <tr>
                        <td>Jenis Motor:</td>
                        <td><?= html_escape($antrean->nama_jenis_motor) ?></td>
                    </tr>
                    <tr>
                        <td>Teknisi:</td>
                        <td><?= isset($antrean->nama_teknisi) ? html_escape($antrean->nama_teknisi) : '-' ?></td>
                    </tr>
                    <tr>
                        <td>Waktu Masuk:</td>
                        <td><?= date('d-m-Y H:i', strtotime($antrean->waktu_masuk)) ?></td>
                    </tr>
                    <tr>
                        <td>Waktu Selesai:</td>
                        <td><?= !empty($antrean->waktu_selesai) ? date('d-m-Y H:i', strtotime($antrean->waktu_selesai)) : '-' ?></td>
                    </tr>
                    <tr>
                        <td>Status:</td>
                        <td><span class="badge bg-info text-dark"><?= html_escape($antrean->status) ?></span></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-tools"></i> Daftar Layanan</h5>
                <table class="table table-bordered table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Layanan</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($layanan)): ?>
                            <?php foreach ($layanan as $i => $l): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= html_escape($l->nama_layanan) ?></td>
                                    <td>Rp<?= number_format($l->biaya, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada layanan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (!empty($spareparts)): ?>
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-cogs"></i> Sparepart Tambahan</h5>
                    <table class="table table-bordered table-hover table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Sparepart</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($spareparts as $i => $s): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= html_escape($s->nama_sparepart) ?></td>
                                    <td>Rp<?= number_format($s->harga, 0, ',', '.') ?></td>
                                    <td><?= $s->qty ?></td>
                                    <td>Rp<?= number_format($s->subtotal, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-money-bill-wave"></i> Total Biaya</h5>
                <p><strong>Total Layanan:</strong> Rp<?= number_format($totalLayanan, 0, ',', '.') ?></p>
                <p><strong>Total Sparepart:</strong> Rp<?= number_format($totalSparepart, 0, ',', '.') ?></p>
                <hr>
                <p class="fs-5"><strong>Total Keseluruhan:</strong> Rp<?= number_format($total, 0, ',', '.') ?></p>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= base_url('dashboard/riwayat_servis') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <?php if (!$sudahBayar && $antrean->status === 'Selesai'): ?>
                <a href="<?= base_url('dashboard/form_transaksi/' . $antrean->id) ?>" class="btn btn-warning text-dark">
                    <i class="fas fa-money-bill-wave"></i> Bayar Sekarang
                </a>
            <?php endif; ?>
        </div>
    </div>

</main>

<?php $this->load->view('layout/footer'); ?>
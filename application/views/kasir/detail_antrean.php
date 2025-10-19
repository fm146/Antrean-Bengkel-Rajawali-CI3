<?php $this->load->view('layout/header'); ?>
<main class="content-area">

    <style>
        .container-detail {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            color: #343a40;
        }

        .table th {
            width: 220px;
            background-color: #f8f9fa;
        }

        .badge {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 6px;
        }

        .badge.Menunggu {
            background: #6c757d;
        }

        .badge.Diproses {
            background: #0d6efd;
        }

        .badge.Selesai {
            background: #198754;
        }

        .badge.Batal {
            background: #dc3545;
        }

        .total {
            background: #f1f3f5;
            padding: 16px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 20px;
            text-align: right;
            border-radius: 8px;
        }

        .btn-action-group {
            margin-top: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-back {
            margin-top: 30px;
        }
    </style>

    <div class="container container-detail mt-4">
        <h2><i class="fa-solid fa-info-circle me-2 text-primary"></i> Detail Antrean</h2>
        <hr>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th><i class="fa fa-qrcode me-1"></i> Nomor Antrean</th>
                    <td><?= htmlspecialchars($antrean->nomor_antrian) ?></td>
                </tr>
                <tr>
                    <th><i class="fa fa-user me-1"></i> Nama</th>
                    <td><?= htmlspecialchars($antrean->nama_pelanggan) ?></td>
                </tr>
                <tr>
                    <th><i class="fa fa-motorcycle me-1"></i> Jenis Motor</th>
                    <td><?= htmlspecialchars(isset($antrean->nama_jenis_motor) ? $antrean->nama_jenis_motor : '-') ?></td>
                </tr>
                <tr>
                    <th><i class="fa fa-car-side me-1"></i> Plat Nomor</th>
                    <td><?= htmlspecialchars($antrean->plat_nomor) ?></td>
                </tr>
                <tr>
                    <th><i class="fa fa-circle-info me-1"></i> Status</th>
                    <td><span class="badge <?= htmlspecialchars($antrean->status) ?>"><?= htmlspecialchars($antrean->status) ?></span></td>
                </tr>
                <tr>
                    <th><i class="fa fa-user-gear me-1"></i> Teknisi</th>
                    <td><?= htmlspecialchars(isset($antrean->nama_teknisi) ? $antrean->nama_teknisi : 'Belum ditentukan') ?></td>
                </tr>
                <tr>
                    <th><i class="fa fa-clock me-1"></i> Waktu Masuk</th>
                    <td><?= date('d-m-Y H:i', strtotime($antrean->waktu_masuk)) ?></td>
                </tr>
                <?php if (!empty($antrean->waktu_mulai_proses)): ?>
                    <tr>
                        <th><i class="fa fa-play-circle me-1"></i> Waktu Mulai Proses</th>
                        <td><?= date('d-m-Y H:i', strtotime($antrean->waktu_mulai_proses)) ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <th><i class="fa fa-hourglass-half me-1"></i> Estimasi Selesai</th>
                    <td>
                        <?php if (!empty($antrean->estimasi_selesai)): ?>
                            <?= date('d-m-Y H:i', strtotime($antrean->estimasi_selesai)) ?>
                        <?php else: ?>
                            <span class="text-muted"><em>-</em></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if (!empty($antrean->waktu_selesai)): ?>
                    <tr>
                        <th><i class="fa fa-check-circle me-1"></i> Waktu Selesai</th>
                        <td><?= date('d-m-Y H:i', strtotime($antrean->waktu_selesai)) ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h5 class="mt-4 mb-3"><i class="fa fa-tools me-1 text-secondary"></i> Layanan Servis</h5>
        <?php if (count($layanan) > 0): ?>
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Nama Layanan</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($layanan as $l): ?>
                        <tr>
                            <td><?= htmlspecialchars($l->nama_layanan) ?></td>
                            <td>Rp<?= number_format($l->biaya, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-muted"><em>Tidak ada layanan dipilih.</em></p>
        <?php endif; ?>

        <div class="total">
            Total Biaya Sementara: Rp<?= number_format($total, 0, ',', '.') ?>
        </div>

        <div class="btn-action-group">
            <?php if ($antrean->status === 'Menunggu'): ?>
                <a href="<?= site_url('kasir/antrean/proses/' . $antrean->id) ?>" class="btn btn-primary btn-sm">
                    <i class="fa fa-play me-1"></i> Proses
                </a>
                <a href="<?= site_url('kasir/antrean/batal/' . $antrean->id) ?>" onclick="return confirm('Batalkan antrean ini?')" class="btn btn-danger btn-sm">
                    <i class="fa fa-xmark me-1"></i> Batalkan
                </a>
            <?php elseif ($antrean->status === 'Diproses'): ?>
                <a href="<?= site_url('kasir/antrean/selesai/' . $antrean->id) ?>" class="btn btn-success btn-sm">
                    <i class="fa fa-check me-1"></i> Tandai Selesai
                </a>
            <?php elseif ($antrean->status === 'Selesai' && !$sudahBayar): ?>
                <a href="<?= site_url('transaksi/bayar/' . $antrean->id) ?>" class="btn btn-warning text-dark btn-sm">
                    <i class="fa fa-money-bill me-1"></i> Bayar Sekarang
                </a>
            <?php elseif ($antrean->status === 'Selesai' && $sudahBayar): ?>
                <span class="text-muted"><em><i class="fa fa-check-double me-1"></i> Pembayaran sudah dilakukan.</em></span>
            <?php endif; ?>
        </div>

        <a href="<?= site_url('dashboard/daftar_antrean') ?>" class="btn btn-secondary btn-back">
            ← Kembali
        </a>
    </div>

</main>

<?php $this->load->view('layout/footer'); ?>
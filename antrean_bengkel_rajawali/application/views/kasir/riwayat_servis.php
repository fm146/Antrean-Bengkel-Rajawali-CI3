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
            <h2 class="page-title"><i class="fas fa-history me-2"></i>Riwayat Servis</h2>
        </div>

        <div class="table-responsive table-wrapper">
            <table class="table table-bordered table-hover table-striped align-middle">
                <thead class="thead-primary">
                    <tr>
                        <th>No</th>
                        <th>Nomor Antrean</th>
                        <th>Nama</th>
                        <th>Jenis Motor</th>
                        <th>Plat</th>
                        <th>Status</th>
                        <th>Teknisi</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Mulai</th>
                        <th>Estimasi</th>
                        <th>Selesai</th>
                        <th>Status Waktu</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($antrean)): ?>
                        <?php foreach ($antrean as $i => $a): ?>
                            <?php
                            $rowClass = '';
                            $statusWaktu = '-';
                            $now = time();
                            $estimasi = !empty($a->estimasi_selesai) ? strtotime($a->estimasi_selesai) : null;
                            $waktuSelesai = !empty($a->waktu_selesai) ? strtotime($a->waktu_selesai) : null;

                            if ($a->status === 'Selesai' && $estimasi && $waktuSelesai) {
                                $selisih = round(($waktuSelesai - $estimasi) / 60);
                                if ($selisih > 0) {
                                    $statusWaktu = "<span class='badge badge-danger text-dark'>Terlambat $selisih menit</span>";
                                    $rowClass = 'table-danger';
                                } elseif ($selisih < 0) {
                                    $statusWaktu = "<span class='badge badge-success text-dark'>Lebih cepat " . abs($selisih) . " menit</span>";
                                    $rowClass = 'table-success';
                                } else {
                                    $statusWaktu = "<span class='badge badge-success text-dark'>Tepat waktu</span>";
                                }
                            }

                            switch ($a->status) {
                                case 'Menunggu':
                                    $badgeClass = 'badge-secondary';
                                    break;
                                case 'Diproses':
                                    $badgeClass = 'badge-primary';
                                    break;
                                case 'Selesai':
                                    $badgeClass = 'badge-success';
                                    break;
                                case 'Dibatalkan':
                                    $badgeClass = 'badge-danger';
                                    break;
                                default:
                                    $badgeClass = 'badge-dark';
                            }
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($a->nomor_antrian) ?></strong></td>
                                <td><?= htmlspecialchars($a->nama_pelanggan) ?></td>
                                <td><?= !empty($a->nama_jenis_motor) ? htmlspecialchars($a->nama_jenis_motor) : '-' ?></td>
                                <td><?= htmlspecialchars($a->plat_nomor) ?></td>
                                <td><span class="badge <?= $badgeClass ?> text-dark status-badge"><?= htmlspecialchars($a->status) ?></span></td>
                                <td><?= !empty($a->nama_teknisi) ? htmlspecialchars($a->nama_teknisi) : '-' ?></td>
                                <td><?= !empty($a->waktu_masuk) ? date('d-m-Y H:i', strtotime($a->waktu_masuk)) : '-' ?></td>
                                <td><?= !empty($a->waktu_mulai_proses) ? date('d-m-Y H:i', strtotime($a->waktu_mulai_proses)) : '-' ?></td>
                                <td><?= !empty($a->estimasi_selesai) ? date('d-m-Y H:i', strtotime($a->estimasi_selesai)) : '-' ?></td>
                                <td><?= !empty($a->waktu_selesai) ? date('d-m-Y H:i', strtotime($a->waktu_selesai)) : '-' ?></td>
                                <td><?= $statusWaktu ?></td>
                                <td>
                                    <?php if (!empty($a->sudah_bayar)): ?>
                                        <span class="badge bg-success">Sudah</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Belum</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap">
                                    <a href="<?= site_url('dashboard/detail_riwayat_servis/' . $a->id) ?>" class="btn btn-sm btn-secondary btn-action">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                    <?php if ($a->status === 'Selesai' && empty($a->sudah_bayar)): ?>
                                        <a href="<?= site_url('dashboard/form_transaksi/' . $a->id) ?>" class="btn btn-sm btn-warning text-dark btn-action">
                                            <i class="fa fa-money-bill"></i> Bayar
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="14" class="text-center text-muted py-4">
                                <em><i class="fas fa-info-circle"></i> Tidak ada riwayat ditemukan.</em>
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
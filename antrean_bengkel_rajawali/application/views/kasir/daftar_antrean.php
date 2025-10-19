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
            <h2 class="page-title"><i class="fa fa-list me-2"></i>Daftar Antrean</h2>
        </div>

        <form method="get" action="" class="row justify-content-end mb-3">
            <div class="col-md-4 col-sm-6">
                <label for="status" class="form-label">Filter Status:</label>
                <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    <option value="Menunggu" <?= (isset($status) && $status == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
                    <option value="Diproses" <?= (isset($status) && $status == 'Diproses') ? 'selected' : '' ?>>Diproses</option>
                    <option value="Selesai" <?= (isset($status) && $status == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                    <option value="Dibatalkan" <?= (isset($status) && $status == 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>
        </form>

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
                        <th>Waktu Mulai Proses</th>
                        <th>Estimasi Selesai</th>
                        <th>Waktu Selesai</th>
                        <th>Status Waktu</th>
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

                            if ($a->status === 'Diproses' && $estimasi) {
                                $selisih = round(($estimasi - $now) / 60);
                                if ($selisih > 0) {
                                    $statusWaktu = "<span class='badge bg-warning text-dark waktu-dinamis' data-estimasi='{$estimasi}'>Sisa {$selisih} menit</span>";
                                    $rowClass = 'table-warning';
                                } else {
                                    $terlambat = abs($selisih);
                                    $statusWaktu = "<span class='badge bg-danger text-dark waktu-dinamis' data-estimasi='{$estimasi}'>Terlambat {$terlambat} menit</span>";
                                    $rowClass = 'table-danger';
                                }
                            } elseif ($a->status === 'Selesai' && $estimasi && $waktuSelesai) {
                                $selisih = round(($waktuSelesai - $estimasi) / 60);
                                if ($selisih > 0) {
                                    $statusWaktu = "<span class='badge bg-danger'>Terlambat {$selisih} menit</span>";
                                    $rowClass = 'table-danger';
                                } elseif ($selisih < 0) {
                                    $statusWaktu = "<span class='badge bg-success'>Lebih cepat " . abs($selisih) . " menit</span>";
                                    $rowClass = 'table-success';
                                } else {
                                    $statusWaktu = "<span class='badge bg-success'>Tepat waktu</span>";
                                    $rowClass = 'table-success';
                                }
                            }

                            switch ($a->status) {
                                case 'Menunggu':
                                    $badgeClass = 'bg-secondary';
                                    break;
                                case 'Diproses':
                                    $badgeClass = 'bg-primary';
                                    break;
                                case 'Selesai':
                                    $badgeClass = 'bg-success';
                                    break;
                                case 'Dibatalkan':
                                    $badgeClass = 'bg-danger';
                                    break;
                                default:
                                    $badgeClass = 'bg-dark';
                            }
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($a->nomor_antrian) ?></strong></td>
                                <td><?= htmlspecialchars($a->nama_pelanggan) ?></td>
                                <td><?= !empty($a->nama_jenis_motor) ? htmlspecialchars($a->nama_jenis_motor) : '-' ?></td>
                                <td><?= htmlspecialchars($a->plat_nomor) ?></td>
                                <td><span class="badge <?= $badgeClass ?> status-badge"><?= htmlspecialchars($a->status) ?></span></td>
                                <td><?= !empty($a->nama_teknisi) ? htmlspecialchars($a->nama_teknisi) : '-' ?></td>
                                <td><?= !empty($a->waktu_masuk) ? date('d-m-Y H:i', strtotime($a->waktu_masuk)) : '-' ?></td>
                                <td><?= !empty($a->waktu_mulai_proses) ? date('d-m-Y H:i', strtotime($a->waktu_mulai_proses)) : '-' ?></td>
                                <td><?= !empty($a->estimasi_selesai) ? date('d-m-Y H:i', strtotime($a->estimasi_selesai)) : '-' ?></td>
                                <td><?= !empty($a->waktu_selesai) ? date('d-m-Y H:i', strtotime($a->waktu_selesai)) : '-' ?></td>
                                <td><?= $statusWaktu ?></td>
                                <td class="text-nowrap">
                                    <?php if ($a->status === 'Menunggu'): ?>
                                        <a href="<?= site_url('dashboard/proses/' . $a->id) ?>" class="btn btn-sm btn-primary btn-action">
                                            <i class="fa fa-play me-1"></i> Proses
                                        </a>
                                        <a href="<?= site_url('dashboard/batal/' . $a->id) ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Batalkan antrean ini?')">
                                            <i class="fa fa-times me-1"></i> Batal
                                        </a>
                                    <?php elseif ($a->status === 'Diproses'): ?>
                                        <a href="<?= site_url('dashboard/selesai/' . $a->id) ?>" class="btn btn-sm btn-success btn-action">
                                            <i class="fa fa-check me-1"></i> Selesai
                                        </a>
                                    <?php elseif ($a->status === 'Selesai' && empty($a->sudah_bayar)): ?>
                                        <a href="<?= site_url('dashboard/form_transaksi/' . $a->id) ?>"
                                            class="btn btn-sm btn-warning text-dark btn-action">
                                            <i class="fa fa-money-bill me-1"></i> Bayar
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?= site_url('dashboard/detail_antrean/' . $a->id) ?>"
                                        class="btn btn-sm btn-info text-white btn-action">
                                        <i class="fa fa-info-circle me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="13" class="text-center text-muted py-4"><em>Tidak ada antrean ditemukan.</em></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-start">
            <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary"><i class="fa fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateWaktuDinamis() {
                var elements = document.querySelectorAll('.waktu-dinamis');
                var now = Math.floor(Date.now() / 1000);
                elements.forEach(function(el) {
                    var estimasi = parseInt(el.getAttribute('data-estimasi'));
                    var selisih = Math.round((estimasi - now) / 60);
                    if (selisih > 0) {
                        el.textContent = 'Sisa ' + selisih + ' menit';
                        el.className = 'badge bg-warning text-dark waktu-dinamis';
                    } else {
                        el.textContent = 'Terlambat ' + Math.abs(selisih) + ' menit';
                        el.className = 'badge bg-danger text-dark waktu-dinamis';
                    }
                });
            }
            updateWaktuDinamis();
            setInterval(updateWaktuDinamis, 60000);
        });
    </script>

</main>

<?php $this->load->view('layout/footer'); ?>
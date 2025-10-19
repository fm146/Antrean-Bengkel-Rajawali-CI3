<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <div class="container mt-4">
        <h4 class="mb-4">Laporan Transaksi</h4>

        <form method="get" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <label>Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="<?= isset($_GET['dari']) ? $_GET['dari'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="<?= isset($_GET['sampai']) ? $_GET['sampai'] : '' ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </form>

        <?php
        $query_string = '';
        if (isset($_GET['dari']) && isset($_GET['sampai'])) {
            $query_string = '?dari=' . $_GET['dari'] . '&sampai=' . $_GET['sampai'];
        }
        ?>

        <div class="mb-3">
            <a href="<?= base_url('owner/transaksi/cetak_pdf' . $query_string); ?>" target="_blank" class="btn btn-danger">
                <i class="fa fa-file-pdf"></i> Cetak PDF
            </a>
            <a href="<?= base_url('owner/transaksi/export_excel' . $query_string); ?>" class="btn btn-success">
                <i class="fa fa-file-excel"></i> Export Excel
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>No. Transaksi</th>
                        <th>No. Antrean</th>
                        <th>Nama Pelanggan</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Motor</th>
                        <th>Waktu Transaksi</th>
                        <th>Total Bayar</th>
                        <th>Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($laporan)) : ?>
                        <?php $no = 1;
                        foreach ($laporan as $row) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= 'T' . str_pad($row['transaksi_id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><?= $row['nomor_antrian']; ?></td>
                                <td><?= $row['nama_pelanggan']; ?></td>
                                <td><?= $row['plat_nomor']; ?></td>
                                <td><?= $row['nama_jenis_motor']; ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($row['waktu_transaksi'])); ?></td>
                                <td><?= 'Rp' . number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                                <td><?= $row['nama_kasir']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="9" class="text-center">Belum ada transaksi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-right">
            <span class="badge badge-primary p-2">
                Total Omzet: <?= 'Rp' . number_format($total_omzet, 0, ',', '.'); ?>
            </span>
        </div>
    </div>
</main>

<?php $this->load->view('layout/footer'); ?>
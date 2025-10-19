<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <div class="container mt-4">
        <h4>Laporan Penggunaan Sparepart</h4>

        <form method="get" class="mb-3">
            <div class="row">
                <div class="col-md-3">
                    <label>Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="<?= htmlspecialchars($dari) ?>">
                </div>
                <div class="col-md-3">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="<?= htmlspecialchars($sampai) ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>

        <div class="mb-3">
            <a href="<?= site_url('laporan/penggunaan-sparepart-pdf?dari=' . urlencode($dari) . '&sampai=' . urlencode($sampai)) ?>" class="btn btn-danger" target="_blank">Cetak PDF</a>
            <a href="<?= site_url('laporan/penggunaan-sparepart-excel?dari=' . urlencode($dari) . '&sampai=' . urlencode($sampai)) ?>" class="btn btn-success" target="_blank">Export Excel</a>
        </div>

        <table class="table table-bordered table-striped mt-3">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Sparepart</th>
                    <th>Total Qty</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($laporan)) : ?>
                    <?php $no = 1;
                    $grand_total = 0;
                    foreach ($laporan as $row) : $grand_total += $row['subtotal']; ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_sparepart']) ?></td>
                            <td><?= $row['total_qty'] ?></td>
                            <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td>Rp<?= number_format($row['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total</th>
                        <th>Rp<?= number_format($grand_total, 0, ',', '.') ?></th>
                    </tr>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php $this->load->view('layout/footer'); ?>
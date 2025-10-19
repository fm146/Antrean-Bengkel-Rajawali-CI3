<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <div class="container mt-4">
        <h4>Laporan Servis Per Teknisi</h4>

        <form method="get" class="mb-3">
            <div class="row">
                <div class="col-md-3">
                    <label>Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="<?= $dari ?>">
                </div>
                <div class="col-md-3">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="<?= $sampai ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>

        <div class="mb-3">
            <a href="<?= site_url('owner/transaksi/laporan_teknisi_pdf?dari=' . $dari . '&sampai=' . $sampai) ?>" class="btn btn-danger" target="_blank">Cetak PDF</a>
            <a href="<?= site_url('owner/transaksi/laporan_teknisi_excel?dari=' . $dari . '&sampai=' . $sampai) ?>" class="btn btn-success" target="_blank">Export Excel</a>
        </div>

        <table class="table table-bordered table-striped mt-3">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Teknisi</th>
                    <th>Total Servis</th>
                    <th>Total Omzet</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($laporan)) : ?>
                    <?php $no = 1;
                    foreach ($laporan as $row) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama_teknisi'] ?: '-' ?></td>
                            <td><?= $row['total_servis'] ?></td>
                            <td><?= 'Rp' . number_format($row['total_omzet'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php $this->load->view('layout/footer'); ?>
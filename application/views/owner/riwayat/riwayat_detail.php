<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <div class="container mt-4">
        <h4 class="mb-4">Detail Riwayat Transaksi Servis</h4>

        <div class="card mb-3">
            <div class="card-body">
                <h5>✅ Identitas Kendaraan & Pelanggan</h5>
                <p><strong>Nomor Antrean:</strong> <?= $transaksi['nomor_antrian']; ?></p>
                <p><strong>Plat Nomor:</strong> <?= $transaksi['plat_nomor']; ?></p>
                <p><strong>Nama Pelanggan:</strong> <?= $transaksi['nama_pelanggan'] ?: '-'; ?></p>
                <p><strong>Jenis Motor:</strong> <?= $transaksi['nama_jenis_motor']; ?></p>

                <h5 class="mt-4">✅ Waktu</h5>
                <p><strong>Tanggal Masuk:</strong> <?= date('d-m-Y H:i', strtotime($transaksi['tanggal_masuk'])); ?></p>
                <p><strong>Estimasi Selesai:</strong> <?= date('d-m-Y H:i', strtotime($transaksi['estimasi_awal'])); ?></p>
                <p><strong>Tanggal Selesai:</strong> <?= date('d-m-Y H:i', strtotime($transaksi['tanggal_selesai'])); ?></p>

                <h5 class="mt-4">✅ Teknisi</h5>
                <p><strong>Nama Teknisi:</strong> <?= $transaksi['nama_teknisi'] ?: '-'; ?></p>
            </div>
        </div>

        <h5>Layanan</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Biaya</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_layanan = 0;
                foreach ($layanan as $l) :
                    $total_layanan += $l['biaya'];
                ?>
                    <tr>
                        <td><?= $l['nama_layanan']; ?></td>
                        <td>Rp<?= number_format($l['biaya'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th>Total Layanan</th>
                    <th>Rp<?= number_format($total_layanan, 0, ',', '.'); ?></th>
                </tr>
            </tbody>
        </table>

        <h5>Sparepart</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Sparepart</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_sparepart = 0;
                if (empty($sparepart)) : ?>
                    <tr>
                        <td colspan="4" class="text-center">- Tidak ada sparepart -</td>
                    </tr>
                    <?php else :
                    foreach ($sparepart as $s) :
                        $total_sparepart += $s['subtotal'];
                    ?>
                        <tr>
                            <td><?= $s['nama_sparepart']; ?></td>
                            <td><?= $s['qty']; ?></td>
                            <td>Rp<?= number_format($s['harga'], 0, ',', '.'); ?></td>
                            <td>Rp<?= number_format($s['subtotal'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <th colspan="3">Total Sparepart</th>
                        <th>Rp<?= number_format($total_sparepart, 0, ',', '.'); ?></th>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="text-end mt-3">
            <h5>Total Keseluruhan: Rp<?= number_format($transaksi['total_biaya'], 0, ',', '.'); ?></h5>
            <p>Uang Diterima: Rp<?= number_format($transaksi['uang_diterima'], 0, ',', '.'); ?></p>
            <p>Kembalian: Rp<?= number_format($transaksi['kembalian'], 0, ',', '.'); ?></p>
            <p>Status Pembayaran: <span class="badge bg-success">Lunas</span></p>
            <p>Kasir: <?= $transaksi['nama_kasir']; ?></p>
        </div>

        <div class="mt-4">
            <a href="<?= site_url('owner/riwayat'); ?>" class="btn btn-secondary">Kembali</a>
            <a href="<?= site_url('owner/riwayat/cetak/' . $transaksi['id']); ?>" target="_blank" class="btn btn-primary">
                Cetak Struk
            </a>
        </div>
    </div>
</main>

<?php $this->load->view('layout/footer'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body>

    <div style="max-width: 400px; margin:auto; font-family:'Courier New', monospace; font-size:13px;">
        <div class="bg-white p-3 border rounded shadow-sm">
            <h4 class="text-center mb-1">RAJAWALI MOTOR</h4>
            <h6 class="text-center mb-2">Struk Pembayaran</h6>
            <hr class="my-2">

            <p>
                No Antrean: <strong><?= htmlspecialchars($transaksi['nomor_antrian']) ?></strong><br>
                Nama: <?= htmlspecialchars($transaksi['nama_pelanggan']) ?><br>
                Plat: <?= htmlspecialchars($transaksi['plat_nomor']) ?><br>
                Jenis Motor: <?= htmlspecialchars(isset($transaksi['nama_jenis_motor']) ? $transaksi['nama_jenis_motor'] : '-') ?><br>
                Kasir: <?= htmlspecialchars(isset($transaksi['nama_kasir']) ? $transaksi['nama_kasir'] : '-') ?><br>
                Tanggal: <?= date('d/m/Y H:i', strtotime($transaksi['waktu_transaksi'])) ?>
            </p>

            <hr class="my-2">
            <strong>LAYANAN</strong>
            <table class="w-100 small">
                <?php foreach ($layanan as $l): ?>
                    <tr>
                        <td><?= htmlspecialchars($l['nama_layanan']) ?></td>
                        <td class="text-end">Rp<?= number_format($l['biaya'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <?php if (!empty($sparepart)): ?>
                <hr class="my-2">
                <strong>SPAREPART</strong>
                <table class="w-100 small">
                    <?php foreach ($sparepart as $sp): ?>
                        <tr>
                            <td><?= htmlspecialchars($sp['nama_sparepart']) ?> x<?= $sp['qty'] ?></td>
                            <td class="text-end">Rp<?= number_format($sp['qty'] * $sp['harga'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>

            <hr class="my-2">
            <table class="w-100 small">
                <tr>
                    <td><strong>Total</strong></td>
                    <td class="text-end"><strong>Rp<?= number_format($total_layanan + $total_sparepart, 0, ',', '.') ?></strong></td>
                </tr>
                <tr>
                    <td>Uang Diterima</td>
                    <td class="text-end">Rp<?= number_format($transaksi['uang_diterima']) ?></td>
                </tr>
                <tr>
                    <td>Kembalian</td>
                    <td class="text-end">Rp<?= number_format($transaksi['uang_diterima'] - ($total_layanan + $total_sparepart)) ?></td>
                </tr>
            </table>

            <hr class="my-2">
            <p class="text-center small mb-0">Terima kasih atas kunjungan Anda!</p>
        </div>

        <div class="text-center mt-3">
            <button class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="fa fa-print me-1"></i> Cetak Struk
            </button>
            <a href="<?= site_url('dashboard/sudah-bayar') ?>" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
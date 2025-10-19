<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Struk Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6px 10px;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .no-border {
            border: none;
        }

        .summary {
            margin-top: 20px;
            float: right;
        }

        .summary td {
            padding: 4px 8px;
        }

        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 13px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <h2>Struk Transaksi Bengkel Rajawali Motor</h2>

    <p><strong>Nomor Antrean:</strong> <?= $transaksi['nomor_antrian']; ?></p>
    <p><strong>Nama Pelanggan:</strong> <?= $transaksi['nama_pelanggan']; ?></p>
    <p><strong>Plat Nomor:</strong> <?= $transaksi['plat_nomor']; ?></p>
    <p><strong>Jenis Motor:</strong> <?= $transaksi['nama_jenis_motor']; ?></p>
    <p><strong>Kasir:</strong> <?= $transaksi['nama_kasir']; ?></p>
    <p><strong>Waktu Transaksi:</strong> <?= date('d-m-Y H:i', strtotime($transaksi['waktu_transaksi'])); ?></p>

    <h4>Layanan</h4>
    <table>
        <thead>
            <tr>
                <th>Nama Layanan</th>
                <th>Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($layanan)) : ?>
                <?php foreach ($layanan as $l) : ?>
                    <tr>
                        <td><?= $l['nama_layanan']; ?></td>
                        <td class="text-right">Rp<?= number_format($l['biaya'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="2">-</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h4>Sparepart</h4>
    <table>
        <thead>
            <tr>
                <th>Nama Sparepart</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($sparepart)) : ?>
                <?php foreach ($sparepart as $sp) : ?>
                    <tr>
                        <td><?= $sp['nama_sparepart']; ?></td>
                        <td><?= $sp['qty']; ?></td>
                        <td class="text-right">Rp<?= number_format($sp['harga'], 0, ',', '.'); ?></td>
                        <td class="text-right">Rp<?= number_format($sp['harga'] * $sp['qty'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4">-</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td><strong>Total Biaya:</strong></td>
            <td>Rp<?= number_format($transaksi['total_biaya'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td><strong>Uang Diterima:</strong></td>
            <td>Rp<?= number_format($transaksi['uang_diterima'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td><strong>Kembalian:</strong></td>
            <td>Rp<?= number_format($transaksi['kembalian'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="footer">
        <p>~ Terima Kasih ~</p>
        <p>Dicetak pada <?= date('d-m-Y H:i'); ?></p>
        <button onclick="window.print()" class="no-print">Cetak</button>
    </div>

</body>

</html>
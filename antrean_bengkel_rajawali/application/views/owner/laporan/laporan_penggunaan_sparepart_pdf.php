<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penggunaan Sparepart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>
    <h3 style="text-align:center">Laporan Penggunaan Sparepart</h3>
    <p>Periode: <?= htmlspecialchars($dari) ?> s/d <?= htmlspecialchars($sampai) ?></p>
    <table>
        <thead>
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
                    <th colspan="4" style="text-align:right">Grand Total</th>
                    <th>Rp<?= number_format($grand_total, 0, ',', '.') ?></th>
                </tr>
            <?php else : ?>
                <tr>
                    <td colspan="5" style="text-align:center">Data tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>
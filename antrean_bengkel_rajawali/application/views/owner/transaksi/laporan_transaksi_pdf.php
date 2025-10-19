<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: sans-serif;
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
            text-align: center;
        }

        th {
            background-color: #eee;
        }

        p.total-omzet {
            margin-top: 20px;
            text-align: right;
        }
    </style>
</head>

<body>
    <h3 style="text-align: center;">Laporan Transaksi</h3>
    <table>
        <thead>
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
                    <td colspan="9">Belum ada transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <p class="total-omzet"><strong>Total Omzet: </strong><?= 'Rp' . number_format($total_omzet, 0, ',', '.'); ?></p>
</body>

</html>
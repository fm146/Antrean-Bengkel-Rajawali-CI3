<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
</head>

<body>
    <h3>Laporan Transaksi</h3>
    <table border="1" cellspacing="0" cellpadding="5">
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
    <p style="margin-top:20px; text-align:right;"><strong>Total Omzet: </strong><?= 'Rp' . number_format($total_omzet, 0, ',', '.'); ?></p>
</body>

</html>
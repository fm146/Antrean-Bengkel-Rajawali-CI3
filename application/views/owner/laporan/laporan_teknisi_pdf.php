<!DOCTYPE html>
<html>

<head>
    <title>Laporan Servis Per Teknisi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>
    <h3>Laporan Servis Per Teknisi</h3>
    <p>Periode: <?= $dari ?> s/d <?= $sampai ?></p>
    <table>
        <thead>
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
                    <td colspan="4" style="text-align:center;">Data tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>
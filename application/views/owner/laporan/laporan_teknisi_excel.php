<table border="1">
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
                <td colspan="4" class="text-center">Data tidak ditemukan.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
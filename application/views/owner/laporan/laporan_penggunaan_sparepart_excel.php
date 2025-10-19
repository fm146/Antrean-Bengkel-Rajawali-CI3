<table border="1" cellpadding="6" cellspacing="0">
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
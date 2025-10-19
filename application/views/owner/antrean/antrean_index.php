<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Daftar Antrean Servis</h4>

    <table class="table table-bordered table-striped mt-3">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>No. Antrean</th>
                <th>Nama</th>
                <th>Plat Nomor</th>
                <th>Jenis Motor</th>
                <th>Layanan</th>
                <th>Teknisi</th>
                <th>Total Biaya</th>
                <th>Kasir</th>
                <th>Tanggal Masuk</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($antrean)) : ?>
                <?php $no = 1;
                foreach ($antrean as $a) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $a['nomor_antrian']; ?></td>
                        <td><?= $a['nama_pelanggan']; ?></td>
                        <td><?= $a['plat_nomor']; ?></td>
                        <td><?= $a['nama_jenis_motor']; ?></td>
                        <td><?= $a['layanan']; ?></td>
                        <td><?= $a['nama_teknisi']; ?></td>
                        <td><?= $a['total_biaya'] ? 'Rp' . number_format($a['total_biaya'], 0, ',', '.') : '-'; ?></td>
                        <td><?= $a['nama_kasir'] ? $a['nama_kasir'] : '-'; ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($a['waktu_masuk'])); ?></td>
                        <td>
                            <?php
                            if ($a['status'] == 'Menunggu') echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                            elseif ($a['status'] == 'Diproses') echo '<span class="badge bg-primary">Diproses</span>';
                            elseif ($a['status'] == 'Selesai' && !$a['total_biaya']) echo '<span class="badge bg-info text-dark">Belum Bayar</span>';
                            elseif ($a['status'] == 'Selesai' && $a['total_biaya']) echo '<span class="badge bg-success">Lunas</span>';
                            else echo $a['status'];
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="11" class="text-center">Tidak ada antrean.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>
<?php $this->load->view('layout/footer'); ?>
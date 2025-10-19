<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Data Layanan</h4>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <a href="<?php echo site_url('data-master/layanan/tambah'); ?>" class="btn btn-success mb-3">+ Tambah Layanan</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Biaya</th>
                <th>Durasi (menit)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($layanan as $l): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $l->nama_layanan; ?></td>
                    <td><?php echo $l->nama_kategori; ?></td>
                    <td>Rp<?php echo number_format($l->biaya, 0, ',', '.'); ?></td>
                    <td><?php echo $l->durasi_menit; ?></td>
                    <td>
                        <a href="<?php echo site_url('data-master/layanan/edit/' . $l->id); ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="<?php echo site_url('data-master/layanan/hapus/' . $l->id); ?>"
                            onclick="return confirm('Hapus data ini?')" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php $this->load->view('layout/footer'); ?>
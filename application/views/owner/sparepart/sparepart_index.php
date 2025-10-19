<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Data Sparepart</h4>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <a href="<?php echo site_url('data-master/sparepart/tambah'); ?>" class="btn btn-primary mb-3">Tambah Sparepart</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Sparepart</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sparepart as $sp): ?>
                <tr>
                    <td><?php echo $sp->nama_sparepart; ?></td>
                    <td>Rp<?php echo number_format($sp->harga, 0, ',', '.'); ?></td>
                    <td><?php echo $sp->nama_kategori; ?></td>
                    <td>
                        <a href="<?php echo site_url('data-master/sparepart/edit/' . $sp->id); ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?php echo site_url('data-master/sparepart/hapus/' . $sp->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php $this->load->view('layout/footer'); ?>
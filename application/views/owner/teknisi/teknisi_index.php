<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Data Teknisi</h4>
    <a href="<?php echo site_url('data-master/teknisi/tambah'); ?>" class="btn btn-success mb-3">+ Tambah Teknisi</a>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Teknisi</th>
                <th>Status</th>
                <th>Jenis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($teknisi as $tek): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $tek->nama_teknisi; ?></td>
                    <td><?php echo $tek->status; ?></td>
                    <td><?php echo $tek->jenis; ?></td>
                    <td>
                        <a href="<?php echo site_url('data-master/teknisi/edit/' . $tek->id); ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="<?php echo site_url('data-master/teknisi/hapus/' . $tek->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau dihapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php $this->load->view('layout/footer'); ?>
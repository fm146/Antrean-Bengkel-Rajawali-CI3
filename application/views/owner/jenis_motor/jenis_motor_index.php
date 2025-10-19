<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Data Jenis Motor</h4>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <a href="<?php echo site_url('JenisMotor/tambah'); ?>" class="btn btn-primary mb-3">Tambah Jenis Motor</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Ringan</th>
                <th>Sedang</th>
                <th>Berat</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jenis_motor as $jm): ?>
                <tr>
                    <td><?php echo $jm['nama']; ?></td>
                    <td><?php echo $jm['deskripsi']; ?></td>
                    <td><?php echo $jm['servis_ringan'] ? 'Ya' : 'Tidak'; ?></td>
                    <td><?php echo $jm['servis_sedang'] ? 'Ya' : 'Tidak'; ?></td>
                    <td><?php echo $jm['servis_berat'] ? 'Ya' : 'Tidak'; ?></td>
                    <td><?php echo $jm['status']; ?></td>
                    <td>
                        <a href="<?php echo site_url('JenisMotor/edit/' . $jm['id']); ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?php echo site_url('JenisMotor/hapus/' . $jm['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data?');">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php $this->load->view('layout/footer'); ?>
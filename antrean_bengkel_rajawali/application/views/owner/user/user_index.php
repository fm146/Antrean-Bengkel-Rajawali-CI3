<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Data User</h4>
    <a href="<?php echo site_url('data-master/user/tambah'); ?>" class="btn btn-success mb-3">+ Tambah User</a>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($user as $u): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $u->username; ?></td>
                    <td><?php echo $u->nama; ?></td>
                    <td><?php echo $u->role; ?></td>
                    <td>
                        <a href="<?php echo site_url('data-master/user/edit/' . $u->id); ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="<?php echo site_url('data-master/user/hapus/' . $u->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php $this->load->view('layout/footer'); ?>
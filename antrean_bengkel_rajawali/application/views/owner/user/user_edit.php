<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Edit User</h4>
    <form method="post" action="<?php echo site_url('data-master/user/update/' . $user->id); ?>">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?php echo $user->username; ?>" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="text" name="password" class="form-control" value="<?php echo $user->password; ?>" required>
        </div>
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?php echo $user->nama; ?>" required>
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="owner" <?php echo $user->role == 'owner' ? 'selected' : ''; ?>>Owner</option>
                <option value="kasir" <?php echo $user->role == 'kasir' ? 'selected' : ''; ?>>Kasir</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo site_url('data-master/user'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</main>
<?php $this->load->view('layout/footer'); ?>
<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Edit Teknisi</h4>
    <form method="post" action="<?php echo site_url('data-master/teknisi/update/' . $teknisi->id); ?>">
        <div class="form-group">
            <label>Nama Teknisi</label>
            <input type="text" name="nama_teknisi" class="form-control" value="<?php echo $teknisi->nama_teknisi; ?>" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Siap" <?php echo $teknisi->status == 'Siap' ? 'selected' : ''; ?>>Siap</option>
                <option value="Sibuk" <?php echo $teknisi->status == 'Sibuk' ? 'selected' : ''; ?>>Sibuk</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jenis</label>
            <select name="jenis" class="form-control" required>
                <option value="Mekanik" <?php echo $teknisi->jenis == 'Mekanik' ? 'selected' : ''; ?>>Mekanik</option>
                <option value="Helper" <?php echo $teknisi->jenis == 'Helper' ? 'selected' : ''; ?>>Helper</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo site_url('data-master/teknisi'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</main>
<?php $this->load->view('layout/footer'); ?>
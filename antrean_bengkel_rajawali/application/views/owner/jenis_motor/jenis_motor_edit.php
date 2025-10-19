<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Edit Jenis Motor</h4>
    <form method="post" action="<?php echo site_url('JenisMotor/update/' . $motor['id']); ?>">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?php echo $motor['nama']; ?>" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required><?php echo $motor['deskripsi']; ?></textarea>
        </div>
        <div class="form-group">
            <label>Servis</label><br>
            <label><input type="checkbox" name="servis_ringan" value="1" <?php echo $motor['servis_ringan'] ? 'checked' : ''; ?>> Ringan</label>
            <label><input type="checkbox" name="servis_sedang" value="1" <?php echo $motor['servis_sedang'] ? 'checked' : ''; ?>> Sedang</label>
            <label><input type="checkbox" name="servis_berat" value="1" <?php echo $motor['servis_berat'] ? 'checked' : ''; ?>> Berat</label>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Dilayani" <?php echo $motor['status'] == 'Dilayani' ? 'selected' : ''; ?>>Dilayani</option>
                <option value="Tidak Dilayani" <?php echo $motor['status'] == 'Tidak Dilayani' ? 'selected' : ''; ?>>Tidak Dilayani</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo site_url('JenisMotor'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</main>
<?php $this->load->view('layout/footer'); ?>
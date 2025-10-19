<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Tambah Jenis Motor</h4>
    <form method="post" action="<?php echo site_url('JenisMotor/simpan'); ?>">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Servis</label><br>
            <label><input type="checkbox" name="servis_ringan" value="1"> Ringan</label>
            <label><input type="checkbox" name="servis_sedang" value="1"> Sedang</label>
            <label><input type="checkbox" name="servis_berat" value="1"> Berat</label>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Dilayani">Dilayani</option>
                <option value="Tidak Dilayani">Tidak Dilayani</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?php echo site_url('JenisMotor'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</main>
<?php $this->load->view('layout/footer'); ?>
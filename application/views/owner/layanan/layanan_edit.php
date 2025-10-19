<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Edit Data Layanan</h4>
    <form method="post" action="<?php echo site_url('data-master/layanan/update/' . $layanan->id); ?>">
        <div class="form-group">
            <label>Nama Layanan</label>
            <input type="text" name="nama_layanan" class="form-control" value="<?php echo $layanan->nama_layanan; ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?php echo $k->id; ?>" <?php echo $layanan->kategori_id == $k->id ? 'selected' : ''; ?>>
                        <?php echo $k->nama_kategori; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Biaya</label>
            <input type="number" name="biaya" class="form-control" value="<?php echo $layanan->biaya; ?>" required>
        </div>
        <div class="form-group">
            <label>Durasi (menit)</label>
            <input type="number" name="durasi_menit" class="form-control" value="<?php echo $layanan->durasi_menit; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo site_url('data-master/layanan'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</main>
<?php $this->load->view('layout/footer'); ?>
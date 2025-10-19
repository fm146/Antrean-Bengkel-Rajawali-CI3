<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Tambah Data Layanan</h4>
    <form method="post" action="<?php echo site_url('data-master/layanan/simpan'); ?>">
        <div class="form-group">
            <label>Nama Layanan</label>
            <input type="text" name="nama_layanan" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?php echo $k->id; ?>"><?php echo $k->nama_kategori; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Biaya</label>
            <input type="number" name="biaya" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Durasi (menit)</label>
            <input type="number" name="durasi_menit" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?php echo site_url('data-master/layanan'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</main>
<?php $this->load->view('layout/footer'); ?>
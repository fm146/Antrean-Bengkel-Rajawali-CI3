<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Tambah Sparepart</h4>

    <form method="post" action="<?php echo site_url('data-master/sparepart/simpan'); ?>">
        <div class="form-group">
            <label>Nama Sparepart</label>
            <input type="text" name="nama_sparepart" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php if (!empty($kategori)) : ?>
                    <?php foreach ($kategori as $kat): ?>
                        <option value="<?php echo $kat->id; ?>">
                            <?php echo htmlspecialchars($kat->nama_kategori); ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option disabled>Tidak ada kategori tersedia</option>
                <?php endif; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success mt-2">Simpan</button>
        <a href="<?php echo site_url('data-master/sparepart'); ?>" class="btn btn-secondary mt-2">Kembali</a>
    </form>
</main>

<?php $this->load->view('layout/footer'); ?>
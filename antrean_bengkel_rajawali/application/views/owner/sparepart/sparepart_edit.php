<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <div class="container mt-4">
        <h4>Edit Sparepart</h4>

        <form method="post" action="<?php echo site_url('data-master/sparepart/update/' . $sparepart->id); ?>">
            <div class="form-group">
                <label>Nama Sparepart</label>
                <input type="text" name="nama_sparepart" class="form-control"
                    value="<?php echo htmlspecialchars($sparepart->nama_sparepart); ?>" required>
            </div>
            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control"
                    value="<?php echo htmlspecialchars($sparepart->harga); ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php if (!empty($kategori)) : ?>
                        <?php foreach ($kategori as $kat): ?>
                            <option value="<?php echo $kat->id; ?>"
                                <?php echo ($sparepart->kategori_id == $kat->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($kat->nama_kategori); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option disabled>Tidak ada kategori tersedia</option>
                    <?php endif; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Update</button>
            <a href="<?php echo site_url('data-master/sparepart'); ?>" class="btn btn-secondary mt-2">Kembali</a>
        </form>
    </div>
</main>

<?php $this->load->view('layout/footer'); ?>
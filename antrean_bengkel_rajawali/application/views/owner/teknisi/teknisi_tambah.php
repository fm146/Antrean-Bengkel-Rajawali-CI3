<?php $this->load->view('layout/header'); ?>
<main class="content-area">
    <h4>Tambah Teknisi</h4>
    <form method="post" action="<?php echo site_url('data-master/teknisi/simpan'); ?>">
        <div class="form-group">
            <label>Nama Teknisi</label>
            <input type="text" name="nama_teknisi" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Siap">Siap</option>
                <option value="Sibuk">Sibuk</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jenis</label>
            <select name="jenis" class="form-control" required>
                <option value="Mekanik">Mekanik</option>
                <option value="Helper">Helper</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?php echo site_url('data-master/teknisi'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</main>
<?php $this->load->view('layout/footer'); ?>
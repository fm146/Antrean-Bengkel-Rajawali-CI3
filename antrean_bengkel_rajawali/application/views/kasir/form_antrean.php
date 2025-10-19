<?php
$nomor_antrian = isset($nomor_antrian) ? $nomor_antrian : '-';
$layanan_ringan = isset($layanan_ringan) ? $layanan_ringan : [];
$layanan_sedang = isset($layanan_sedang) ? $layanan_sedang : [];
$layanan_berat = isset($layanan_berat) ? $layanan_berat : [];
$teknisi = isset($teknisi) ? $teknisi : [];
$semuaSibuk = isset($semuaSibuk) ? $semuaSibuk : false;
$jenis_motor = isset($jenis_motor) ? $jenis_motor : [];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? $title : 'Form Antrean' ?> - Bengkel Rajawali Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mb-4 mt-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold"><i class="fa-solid fa-motorcycle me-2"></i>BENGKEL RAJAWALI MOTOR</h2>
            <h4 class="text-muted">Form Antrean Servis Kendaraan</h4>
        </div>
        <form action="<?= base_url('antrean/simpan') ?>" method="post" class="bg-white p-4 rounded shadow-sm border">

            <!-- Info Antrean -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><i class="fa fa-calendar-day me-1 text-primary"></i>Tanggal Hari Ini</label>
                    <div class="form-control-plaintext"><?= date('d F Y') ?></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><i class="fa fa-hashtag me-1 text-primary"></i>Nomor Antrean</label>
                    <div class="form-control-plaintext fw-bold text-primary fs-5"><?= htmlspecialchars($nomor_antrian) ?></div>
                </div>
            </div>

            <!-- Data Pelanggan -->
            <h5 class="text-dark fw-semibold mb-3"><i class="fa fa-user me-2 text-success"></i>Data Pelanggan</h5>
            <div class="mb-3">
                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control" name="nama_pelanggan" id="nama_pelanggan" required>
            </div>

            <div class="mb-3">
                <label for="plat_nomor" class="form-label">Nomor Plat</label>
                <input type="text" class="form-control" name="plat_nomor" id="plat_nomor" required>
            </div>

            <div class="mb-4">
                <label for="jenis_motor" class="form-label">Jenis Motor</label>
                <select class="form-select" name="jenis_motor" id="jenis_motor" required>
                    <option value="">-- Pilih Jenis Motor --</option>
                    <?php foreach ($jenis_motor as $motor): ?>
                        <option value="<?= $motor['id'] ?>" data-nama="<?= htmlspecialchars($motor['nama']) ?>">
                            <?= htmlspecialchars($motor['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div id="peringatan" class="form-text text-danger fw-semibold d-none mt-1"></div>
            </div>

            <!-- Pilih Layanan -->
            <h5 class="text-dark fw-semibold mb-3"><i class="fa fa-wrench me-2 text-warning"></i>Pilih Layanan Servis</h5>

            <div class="mb-4">
                <h6 class="fw-semibold text-primary">✅ Servis Ringan</h6>
                <div class="row">
                    <?php foreach ($layanan_ringan as $l): ?>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="layanan[]" value="<?= $l['id'] ?>" data-biaya="<?= $l['biaya'] ?>" id="layanan_ringan_<?= $l['id'] ?>">
                                <label class="form-check-label" for="layanan_ringan_<?= $l['id'] ?>">
                                    <?= htmlspecialchars($l['nama_layanan']) ?> - Rp<?= number_format($l['biaya'], 0, ',', '.') ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div id="layanan-sedang" class="mt-3">
                    <h6 class="fw-semibold text-success">🛠️ Servis Sedang</h6>
                    <div class="row">
                        <?php foreach ($layanan_sedang as $l): ?>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="layanan[]" value="<?= $l['id'] ?>" data-biaya="<?= $l['biaya'] ?>" id="layanan_sedang_<?= $l['id'] ?>">
                                    <label class="form-check-label" for="layanan_sedang_<?= $l['id'] ?>">
                                        <?= htmlspecialchars($l['nama_layanan']) ?> - Rp<?= number_format($l['biaya'], 0, ',', '.') ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="layanan-berat" class="mt-3">
                    <h6 class="fw-semibold text-danger">🔧 Servis Berat</h6>
                    <div class="row">
                        <?php foreach ($layanan_berat as $l): ?>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="layanan[]" value="<?= $l['id'] ?>" data-biaya="<?= $l['biaya'] ?>" id="layanan_berat_<?= $l['id'] ?>">
                                    <label class="form-check-label" for="layanan_berat_<?= $l['id'] ?>">
                                        <?= htmlspecialchars($l['nama_layanan']) ?> - Rp<?= number_format($l['biaya'], 0, ',', '.') ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Estimasi Biaya -->
            <div class="alert alert-info sticky-top" id="totalBiaya">
                <i class="fa fa-calculator me-1"></i>Total Estimasi: <strong>Rp0</strong><br>
                <small>*Estimasi hanya untuk jasa layanan. Sparepart akan ditambahkan saat pembayaran.</small>
            </div>

            <!-- Pilih Teknisi -->
            <h5 class="text-dark fw-semibold mb-3"><i class="fa fa-user-gear me-2 text-secondary"></i>Pilih Teknisi</h5>
            <div class="mb-4">
                <select name="teknisi_id" class="form-select" <?= $semuaSibuk ? 'disabled' : '' ?> required>
                    <option value="">-- Pilih Teknisi --</option>
                    <?php foreach ($teknisi as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= ($t['status'] === 'Sibuk') ? 'disabled' : '' ?>>
                            <?= htmlspecialchars($t['nama_teknisi']) ?> (<?= htmlspecialchars($t['jenis']) ?> - <?= htmlspecialchars($t['status']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($semuaSibuk): ?>
                    <small class="text-danger mt-1 d-block">⚠ Semua teknisi sedang sibuk. Antrean akan ditangani otomatis saat teknisi tersedia.</small>
                <?php endif; ?>
            </div>

            <!-- Tombol -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-print me-2"></i>Simpan & Cetak Antrean</button>
                <button type="reset" class="btn btn-secondary ms-2"><i class="fa-solid fa-rotate-right me-2"></i>Reset Form</button>
            </div>
        </form>
    </div>

    <script>
        const jenisMotorEl = document.getElementById('jenis_motor');
        const layananSedang = document.getElementById('layanan-sedang');
        const layananBerat = document.getElementById('layanan-berat');
        const peringatan = document.getElementById('peringatan');
        const layananCheckbox = document.querySelectorAll('input[name="layanan[]"]');
        const totalBiayaEl = document.getElementById('totalBiaya');

        function resetLayananTersembunyi() {
            layananCheckbox.forEach(l => {
                const label = l.closest('.form-check');
                label.style.display = 'block';
                l.disabled = false;
            });
        }

        function hideLayananDalam(section) {
            const checkboxes = section.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(cb => {
                cb.checked = false;
                cb.disabled = true;
                cb.closest('.form-check').style.display = 'none';
            });
        }

        jenisMotorEl.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const namaJenis = selectedOption.getAttribute('data-nama');

            resetLayananTersembunyi();
            layananSedang.classList.remove('d-none');
            layananBerat.classList.remove('d-none');
            peringatan.classList.add('d-none');
            peringatan.innerText = '';

            if (namaJenis === 'Motor Sport (≤250cc)') {
                layananBerat.classList.add('d-none');
                hideLayananDalam(layananBerat);
                peringatan.classList.remove('d-none');
                peringatan.innerText = '⚠ Motor Sport ≤250cc hanya bisa servis ringan dan sedang.';
            } else if (namaJenis === 'Motor Sport (>250cc)') {
                layananSedang.classList.add('d-none');
                layananBerat.classList.add('d-none');
                hideLayananDalam(layananSedang);
                hideLayananDalam(layananBerat);
                peringatan.classList.remove('d-none');
                peringatan.innerText = '⚠ Motor Sport >250cc hanya bisa servis ringan.';
            } else if (namaJenis === 'Vespa') {
                layananSedang.classList.add('d-none');
                layananBerat.classList.add('d-none');
                hideLayananDalam(layananSedang);
                hideLayananDalam(layananBerat);
                peringatan.classList.remove('d-none');
                peringatan.innerText = '❌ Vespa tidak dilayani di bengkel ini.';
            }

            hitungTotal();
        });

        function hitungTotal() {
            let total = 0;
            layananCheckbox.forEach(l => {
                if (l.checked && !l.disabled) {
                    total += parseInt(l.dataset.biaya || 0);
                }
            });

            totalBiayaEl.innerHTML =
                '<i class="fa fa-calculator me-1"></i>Total Estimasi: <strong>Rp' +
                total.toLocaleString('id-ID') +
                '</strong><br><small>*Estimasi hanya untuk jasa layanan. Sparepart akan ditambahkan saat pembayaran.</small>';
        }

        layananCheckbox.forEach(cb => cb.addEventListener('change', hitungTotal));
        window.addEventListener('DOMContentLoaded', hitungTotal);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
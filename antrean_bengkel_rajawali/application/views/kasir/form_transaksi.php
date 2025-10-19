<?php $this->load->view('layout/header'); ?>
<main class="content-area">

    <style>
        .container-detail {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .table th {
            width: 220px;
            background-color: #f8f9fa;
        }

        .total-box {
            background: #f1f3f5;
            padding: 16px;
            border-radius: 8px;
            font-size: 1rem;
            margin-top: 20px;
            font-weight: 600;
            text-align: right;
        }

        .btn-action-group {
            margin-top: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
    </style>

    <div class="container container-detail mt-4">
        <h4 class="mb-4"><i class="fa fa-cash-register me-2 text-success"></i>Form Transaksi Pembayaran</h4>

        <!-- Informasi Pelanggan -->
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Nomor Antrean</th>
                    <td><?= htmlspecialchars($antrean->nomor_antrian) ?></td>
                </tr>
                <tr>
                    <th>Nama Pelanggan</th>
                    <td><?= htmlspecialchars($antrean->nama_pelanggan) ?></td>
                </tr>
                <tr>
                    <th>Jenis Motor</th>
                    <td><?= htmlspecialchars($antrean->nama_jenis_motor) ?></td>
                </tr>
                <tr>
                    <th>Plat Nomor</th>
                    <td><?= htmlspecialchars($antrean->plat_nomor) ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><?= htmlspecialchars($antrean->status) ?></td>
                </tr>
                <tr>
                    <th>Teknisi</th>
                    <td><?= htmlspecialchars($antrean->nama_teknisi) ?></td>
                </tr>
                <tr>
                    <th>Waktu Masuk</th>
                    <td><?= htmlspecialchars($antrean->waktu_masuk) ?></td>
                </tr>
                <tr>
                    <th>Estimasi Selesai</th>
                    <td><?= htmlspecialchars($antrean->estimasi_selesai) ?></td>
                </tr>
                <tr>
                    <th>Waktu Selesai</th>
                    <td><?= htmlspecialchars($antrean->waktu_selesai) ?></td>
                </tr>
                <tr>
                    <th>Estimasi Awal</th>
                    <td><?= htmlspecialchars($antrean->estimasi_awal) ?></td>
                </tr>
            </tbody>
        </table>

        <!-- Tabel Layanan -->
        <h5 class="mt-4 mb-3"><i class="fa fa-wrench me-2 text-primary"></i>Detail Layanan</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Layanan</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalLayanan = 0;
                    if (!empty($layanan)):
                        foreach ($layanan as $l): ?>
                            <tr>
                                <td><?= htmlspecialchars($l->nama_layanan) ?></td>
                                <td>Rp<?= number_format($l->biaya, 0, ',', '.') ?></td>
                            </tr>
                            <?php $totalLayanan += $l->biaya; ?>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="2" class="text-center">Tidak ada layanan terdaftar</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Form Transaksi -->
        <form method="post" action="<?= base_url('transaksi/simpan') ?>">
            <input type="hidden" name="antrian_id" value="<?= htmlspecialchars($antrean->id) ?>">

            <h5 class="mt-4 mb-3"><i class="fa fa-tools me-2 text-warning"></i>Sparepart Tambahan</h5>
            <div id="sparepart-container">
                <div class="row g-2 align-items-center mb-2 spare-row">
                    <div class="col-md-4">
                        <select class="form-select" name="sparepart_id[]" onchange="updateSubtotal(this)">
                            <option value="">-- Pilih Sparepart --</option>
                            <?php if (!empty($spareparts)): ?>
                                <?php foreach ($spareparts as $sp): ?>
                                    <option value="<?= htmlspecialchars($sp['id']) ?>"
                                        data-harga="<?= htmlspecialchars($sp['harga']) ?>">
                                        <?= htmlspecialchars($sp['nama_sparepart']) ?> - Rp<?= number_format($sp['harga'], 0, ',', '.') ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control" name="qty[]" value="1" min="1" onchange="updateSubtotal(this)">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="subtotal[]" readonly value="0">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm" onclick="hapusRow(this)">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="tambahSparepart()">
                <i class="fa fa-plus"></i> Tambah Sparepart
            </button>

            <input type="hidden" id="total_layanan" value="<?= $totalLayanan ?>">
            <input type="hidden" id="total_biaya" name="total_biaya" value="<?= $totalLayanan ?>">

            <div class="total-box">
                Total Bayar: Rp<span id="total_bayar_text"><?= number_format($totalLayanan, 0, ',', '.') ?></span>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label for="uang_diterima" class="form-label fw-semibold">Uang Diterima</label>
                    <input type="text" class="form-control" id="uang_diterima" name="uang_diterima"
                        placeholder="Masukkan nominal" value="0" oninput="formatRupiah(this)" required>
                </div>
                <div class="col-md-6">
                    <label for="kembalian" class="form-label fw-semibold">Kembalian</label>
                    <input type="text" class="form-control bg-light" id="kembalian" readonly value="0">
                </div>
            </div>

            <div class="btn-action-group">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-print me-1"></i> Proses & Cetak Struk
                </button>
                <a href="<?= site_url('dashboard/daftar_antrean') ?>" class="btn btn-secondary">
                    ← Kembali
                </a>
            </div>
        </form>
    </div>

    <script>
        function tambahSparepart() {
            const container = document.getElementById('sparepart-container');
            const newRow = container.children[0].cloneNode(true);
            newRow.querySelector('select').selectedIndex = 0;
            newRow.querySelector('input[name="qty[]"]').value = 1;
            newRow.querySelector('input[name="subtotal[]"]').value = 0;
            container.appendChild(newRow);
        }

        function hapusRow(btn) {
            const container = document.getElementById('sparepart-container');
            if (container.children.length > 1) {
                btn.closest('.spare-row').remove();
            } else {
                const row = btn.closest('.spare-row');
                row.querySelector('select').selectedIndex = 0;
                row.querySelector('input[name="qty[]"]').value = 1;
                row.querySelector('input[name="subtotal[]"]').value = 0;
            }
            updateTotal();
        }

        function updateSubtotal(el) {
            const row = el.closest('.spare-row');
            const harga = parseInt(row.querySelector('select').selectedOptions[0]?.dataset.harga || 0);
            const qty = parseInt(row.querySelector('input[name="qty[]"]').value || 0);
            row.querySelector('input[name="subtotal[]"]').value = harga * qty;
            updateTotal();
        }

        function updateTotal() {
            const subtotals = document.querySelectorAll('input[name="subtotal[]"]');
            let total = parseInt(document.getElementById('total_layanan').value);
            subtotals.forEach(s => total += parseInt(s.value) || 0);
            document.getElementById('total_bayar_text').textContent = total.toLocaleString('id-ID');
            document.getElementById('total_biaya').value = total;
            hitungKembalian();
        }

        function formatRupiah(input) {
            let angka = input.value.replace(/[^,\d]/g, '');
            input.value = new Intl.NumberFormat('id-ID').format(angka || '0');
            hitungKembalian();
        }

        function hitungKembalian() {
            const total = parseInt(document.getElementById('total_biaya').value || 0);
            const uang = parseInt(document.getElementById('uang_diterima').value.replace(/[^\d]/g, '')) || 0;
            document.getElementById('kembalian').value = (uang - total >= 0 ? uang - total : 0).toLocaleString('id-ID');
        }

        window.addEventListener('DOMContentLoaded', updateTotal);
    </script>

</main>

<?php $this->load->view('layout/footer'); ?>
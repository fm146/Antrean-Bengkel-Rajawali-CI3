<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Nomor Antrean</title>
    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            width: 240px;
            margin: auto;
            padding: 10px;
            border: 1px dashed #000;
            font-size: 12px;
            text-align: center;
        }

        h2 {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .box {
            border: 2px solid #000;
            padding: 6px;
            margin: 10px 0;
            font-size: 18px;
        }

        .note {
            margin-top: 12px;
            font-style: italic;
            font-size: 11px;
        }

        table.tabel-info {
            width: 100%;
            margin-top: 10px;
            text-align: left;
        }

        .tabel-info td {
            padding: 4px 0;
            vertical-align: top;
            font-size: 12px;
        }

        .tabel-info .label {
            font-weight: 600;
            width: 90px;
        }

        .tabel-info .value {
            text-align: left;
        }

        hr {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <h2>BENGKEL RAJAWALI MOTOR</h2>
    <p class="mb-1">Jl. Mertojoyo Selatan No. 4A, B</p>
    <p class="mb-1">Merjosari, Lowokwaru - Malang</p>
    <hr>

    <div class="box">
        <p class="mb-1"><strong><i class="fa fa-ticket"></i> Nomor Antrean</strong></p>
        <h1 class="m-0">
            <?= htmlspecialchars($antrean->nomor_antrian) ?>
        </h1>
    </div>

    <table class="tabel-info">
        <tr>
            <td class="label">Nama</td>
            <td class="value">: <?= htmlspecialchars($antrean->nama_pelanggan) ?></td>
        </tr>
        <tr>
            <td class="label">Plat Nomor</td>
            <td class="value">: <?= htmlspecialchars($antrean->plat_nomor) ?></td>
        </tr>
        <tr>
            <td class="label">Jenis Motor</td>
            <td class="value">: <?= isset($antrean->nama_jenis_motor) ? htmlspecialchars($antrean->nama_jenis_motor) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Masuk</td>
            <td class="value">: <?= !empty($antrean->waktu_masuk) ? date('d/m/Y H:i', strtotime($antrean->waktu_masuk)) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Estimasi Sementara</td>
            <td class="value">: <?= !empty($antrean->estimasi_awal) ? date('H:i', strtotime($antrean->estimasi_awal)) : 'Belum ditentukan' ?></td>
        </tr>
        <tr>
            <td class="label">Durasi</td>
            <td class="value">
                : <?php
                    if (!empty($antrean->estimasi_awal) && !empty($antrean->waktu_masuk)) {
                        echo '± ' . round((strtotime($antrean->estimasi_awal) - strtotime($antrean->waktu_masuk)) / 60) . ' menit';
                    } else {
                        echo '-';
                    }
                    ?>
            </td>
        </tr>
    </table>

    <div class="note text-muted">
        <i class="fa fa-info-circle"></i> Estimasi ini dapat berubah tergantung antrean atau teknisi.<br>
        <i class="fa fa-clock"></i> Silakan menunggu panggilan servis Anda.
    </div>

    <div class="no-print mt-3 text-center">
        <button class="btn btn-sm btn-success" onclick="window.print()">
            <i class="fa fa-print"></i> Cetak
        </button>
        <br>
        <a href="<?= base_url('dashboard/daftar_antrean') ?>" class="btn btn-sm btn-secondary mt-2">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
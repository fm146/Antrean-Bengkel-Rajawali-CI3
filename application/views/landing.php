<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Selamat Datang - Bengkel Rajawali Motor</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            background: linear-gradient(135deg, #007bff, #6610f2);
            min-height: 100vh;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .card h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .btn-custom {
            background: #ffc107;
            color: #343a40;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #ffca2c;
            color: #212529;
        }
    </style>
</head>

<body>
    <div class="card">
        <i class="fa-solid fa-motorcycle fa-3x mb-4"></i>
        <h1>Selamat Datang di <br> Bengkel Rajawali Motor</h1>
        <p class="mb-4">Sistem Manajemen Servis & Transaksi Terintegrasi</p>
        <a href="<?= base_url('login'); ?>" class="btn btn-custom">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Sistem
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
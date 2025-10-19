<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title><?= isset($title) ? htmlspecialchars($title) : 'Bengkel Rajawali Motor'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .wrapper {
            display: flex;
            height: 100vh;
            overflow: auto;
        }

        .sidebar {
            width: 260px;
            background-color: #343a40;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
        }

        .sidebar a {
            color: #adb5bd;
            display: block;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: #fff;
            font-weight: bold;
            background-color: #495057;
            box-shadow: 0 0 8px #ff6600;
            transition: all 0.3s ease;
        }

        .content-area {
            flex-grow: 1;
            overflow-y: auto;
            padding: 40px;
        }

        .collapse .nav-link {
            padding-left: 30px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php $this->load->view('layout/sidebar'); ?>
    </div>
</body>

</html>
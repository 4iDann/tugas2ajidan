<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>System Monitor | Database</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0d0d0d; font-family: 'Inter', sans-serif; color: #fff; }
        .monitor-card {
            background: linear-gradient(145deg, #1a1a1a, #121212);
            border: 1px solid #333;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .status-icon { font-size: 3rem; margin-bottom: 20px; color: #2ecc71; }
        .btn-custom {
            background: #fff; color: #000; border-radius: 8px; font-weight: 700;
            transition: 0.3s;
        }
        .btn-custom:hover { background: #e50914; color: #fff; }
    </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="monitor-card text-center col-md-5">
        <?php
        $host = 'db_ajidan';
        $user = 'root';
        $pass = 'root';
        $db   = 'my_first_db';

        $conn = @mysqli_connect($host, $user, $pass, $db);

        if (!$conn) {
            echo '<div class="status-icon text-danger">❌</div>
                  <h3>Database Offline</h3>
                  <p class="text-secondary">' . mysqli_connect_error() . '</p>';
        } else {
            $mysql_version = mysqli_get_server_info($conn);
            echo '<div class="status-icon">✅</div>
                  <h3>Database Terhubung</h3>
                  <p class="text-secondary">Koneksi MySQL berhasil dilakukan dengan sistem berjalan normal.</p>
                  <div class="bg-dark p-2 rounded mb-4 text-start small">
                    <code class="text-success">HOST: ' . $host . '</code><br>
                    <code class="text-info">VERSION: ' . $mysql_version . '</code>
                  </div>
                  <button class="btn btn-custom w-100">View Data</button>';
            mysqli_close($conn);
        }
        ?>
    </div>
</div>

</body>
</html>
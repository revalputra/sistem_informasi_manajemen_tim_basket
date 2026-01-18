<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-danger d-flex align-items-center justify-content-center" style="height:100vh;">

<div class="card shadow-lg text-center" style="width:400px;">
    <div class="card-body">
        <h3 class="mb-3">👋 Logout Berhasil</h3>
        <p class="text-muted">
            Anda telah keluar dari sistem<br>
            Sistem Informasi Manajemen Tim Basket
        </p>

        <a href="../login.php" class="btn btn-danger w-100">
            Login Kembali
        </a>
    </div>
</div>

</body>
</html>

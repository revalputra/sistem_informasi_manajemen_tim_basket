<?php
$conn = mysqli_connect("localhost","root","","db_tim_basket");
$data = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemain");
$pemain = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand mb-0 h1">🏀 SIM Tim Basket</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">

    <!-- JUDUL -->
    <div class="text-center mb-4">
        <h2>Dashboard Admin</h2>
        <p class="text-muted">Sistem Informasi Manajemen Tim Basket</p>
    </div>

    <!-- CARD STATISTIK -->
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow">
                <div class="card-body text-center">
                    <h5>Total Pemain</h5>
                    <h1><?= $pemain['total']; ?></h1>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <h5>📋 Manajemen Pemain</h5>
                    <p>Kelola data pemain basket</p>
                    <a href="pemain.php" class="btn btn-primary">Lihat Data Pemain</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <h5>➕ Tambah Data</h5>
                    <p>Input pemain baru ke sistem</p>
                    <a href="tambah_pemain.php" class="btn btn-success">Tambah Pemain</a>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>

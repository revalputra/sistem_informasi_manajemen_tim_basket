<?php
$conn = mysqli_connect("localhost","root","","db_tim_basket");

if(isset($_POST['simpan'])){
    $nama   = $_POST['nama'];
    $posisi = $_POST['posisi'];
    $tinggi = $_POST['tinggi'];
    $berat  = $_POST['berat'];

    mysqli_query($conn, "INSERT INTO pemain VALUES ('','$nama','$posisi','$tinggi','$berat')");
    header("Location: pemain.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pemain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">🏀 SIM Tim Basket</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
</nav>

<!-- FORM -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Tambah Pemain</h3>

                    <form method="post">
                        <div class="mb-3">
                            <label>Nama Pemain</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Posisi</label>
                            <select name="posisi" class="form-select" required>
                                <option value="">-- Pilih Posisi --</option>
                                <option>Point Guard</option>
                                <option>Shooting Guard</option>
                                <option>Small Forward</option>
                                <option>Power Forward</option>
                                <option>Center</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Tinggi (cm)</label>
                            <input type="number" name="tinggi" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Berat (kg)</label>
                            <input type="number" name="berat" class="form-control" required>
                        </div>

                        <button name="simpan" class="btn btn-primary w-100">
                            Simpan Data
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>

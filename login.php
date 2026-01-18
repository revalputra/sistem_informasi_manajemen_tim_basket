<?php
session_start();
$conn = mysqli_connect("localhost","root","","db_tim_basket");

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    $cek = mysqli_num_rows($query);

    if($cek > 0){
        $_SESSION['login'] = true;
        header("Location: admin/dashboard.php");
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-primary d-flex align-items-center" style="height:100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow-lg">
                <div class="card-body">

                    <h3 class="text-center mb-3">🏀 Login Admin</h3>
                    <p class="text-center text-muted">Sistem Informasi Manajemen Tim Basket</p>

                    <?php if(isset($error)) { ?>
                        <div class="alert alert-danger text-center">
                            <?= $error; ?>
                        </div>
                    <?php } ?>

                    <form method="post">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button name="login" class="btn btn-primary w-100">
                            Login
                        </button>
                    </form>

                </div>
            </div>

            <p class="text-center text-white mt-3 small">
                © <?= date('Y'); ?> SIM Tim Ba

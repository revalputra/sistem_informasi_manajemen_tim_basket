<?php
$conn = mysqli_connect("localhost","root","","db_tim_basket");

if (!$conn) {
    die("Koneksi gagal");
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM pemain WHERE id='$id'");

header("Location: pemain.php");
exit;
?>

<?php
$conn = mysqli_connect("localhost","root","","db_tim_basket");
$data = mysqli_query($conn, "SELECT * FROM pemain");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pemain</title>
</head>
<body>

<h2>DATA PEMAIN</h2>

<a href="tambah_pemain.php">Tambah Pemain</a>
<br><br>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Posisi</th>
    <th>Tinggi</th>
    <th>Berat</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['posisi'] ?></td>
    <td><?= $row['tinggi'] ?> cm</td>
    <td><?= $row['berat'] ?> kg</td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php">Kembali</a>

</body>
</html>

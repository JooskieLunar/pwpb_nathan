<?php
include "koneksi.php";

$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM penjualan_detail WHERE id_detail='$id'");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $id_sepatu = $_POST['id_sepatu'];
    $qty       = $_POST['qty'];

    $h = mysqli_query($koneksi, "SELECT harga FROM sepatu WHERE id_sepatu='$id_sepatu'");
    $row = mysqli_fetch_assoc($h);
    $harga = $row['harga'];

    $subtotal = $harga * $qty;

    $sql = "UPDATE penjualan_detail 
            SET id_sepatu='$id_sepatu', qty='$qty', subtotal='$subtotal'
            WHERE id_detail='$id'";
    mysqli_query($koneksi, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Data Penjualan</h2>
<form method="post">
    <label>ID Sepatu</label><br>
    <input type="number" name="id_sepatu" value="<?= $data['id_sepatu'] ?>" required><br><br>

    <label>Jumlah (qty)</label><br>
    <input type="number" name="qty" value="<?= $data['qty'] ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>
</body>
</html>

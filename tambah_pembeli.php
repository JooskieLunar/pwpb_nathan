<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // insert ke tabel konsumen
    $sql = "INSERT INTO konsumen (nama, alamat) VALUES ('$nama', '$alamat')";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: pembeli.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pembeli</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
<nav>
  <a href="index.php">Home</a>
  <a href="search.php">Search</a>
  <a href="pembeli.php">Pembeli</a>
  <a href="sepatu.php">Sepatu</a>
</nav>
</div>

<h2>Tambah Pembeli Baru</h2>
<form method="post">
  <label>Nama</label><br>
  <input type="text" name="nama" required><br><br>

  <label>Alamat</label><br>
  <textarea name="alamat" rows="3" required></textarea><br><br>

  <button type="submit" name="simpan">Simpan</button>
  <a href="pembeli.php">Batal</a>
</form>
</body>
</html>

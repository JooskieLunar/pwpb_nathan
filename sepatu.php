<?php
include "koneksi.php";

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM sepatu WHERE id_sepatu=$id");
    header("Location: sepatu.php");
    exit;
}

// Tambah stok
if (isset($_POST['tambah_stok'])) {
    $id_sepatu = $_POST['id_sepatu'];
    $jumlah_tambah = $_POST['jumlah'];

    mysqli_query($koneksi, "UPDATE sepatu SET stok = stok + $jumlah_tambah WHERE id_sepatu=$id_sepatu");
    header("Location: sepatu.php");
    exit;
}

// Tambah sepatu baru
if (isset($_POST['tambah_sepatu'])) {
    $id_sepatu = $_POST['id_sepatu'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "INSERT INTO sepatu (id_sepatu, stok, harga) VALUES ('$id_sepatu', '$stok', '$harga')");
    header("Location: sepatu.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Sepatu</title>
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

<h2>Data Sepatu</h2>

<!-- Form Tambah Sepatu Baru -->
<h3>Tambah Sepatu Baru</h3>
<form method="POST" action="sepatu.php">
    <label>ID Sepatu:</label><br>
    <input type="text" name="id_sepatu" required><br><br>
    
    <label>Stok:</label><br>
    <input type="number" name="stok" required><br><br>
    
    <label>Harga:</label><br>
    <input type="number" name="harga" required><br><br>
    
    <button type="submit" name="tambah_sepatu">Tambah Sepatu</button>
</form>

<br><hr><br>

<!-- Tabel Data Sepatu -->
<table border="1" cellpadding="8" cellspacing="0">
  <tr>
    <th>ID Sepatu</th>
    <th>Stok</th>
    <th>Harga</th>
    <th>Aksi</th>
  </tr>
  <?php
  $query = mysqli_query($koneksi, "SELECT * FROM sepatu");
  while ($row = mysqli_fetch_assoc($query)) {
      echo "<tr>
        <td>".$row['id_sepatu']."</td>
        <td>".$row['stok']."</td>
        <td>Rp ".number_format($row['harga'],0,',','.')."</td>
        <td>
          <a href='edit_sepatu.php?id=".$row['id_sepatu']."'>Edit</a> | 
          <a href='sepatu.php?hapus=".$row['id_sepatu']."' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
          <br><br>
          <form method='POST' action='sepatu.php' style='display:inline;'>
              <input type='hidden' name='id_sepatu' value='".$row['id_sepatu']."'>
              <input type='number' name='jumlah' placeholder='Tambah stok' min='1' required>
              <button type='submit' name='tambah_stok'>Tambah</button>
          </form>
        </td>
      </tr>";
  }
  ?>
</table>

</body>
</html>

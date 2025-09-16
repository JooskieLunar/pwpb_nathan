<?php
include "koneksi.php";

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM konsumen WHERE id_konsumen=$id");
    header("Location: pembeli.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
  <title>Data Pembeli</title>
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
<h2>Data Pembeli</h2>
<a href="tambah_pembeli.php">+ Tambah Pembeli</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Aksi</th>
  </tr>
  <?php
  $query = mysqli_query($koneksi, "SELECT * FROM konsumen");
  while ($row = mysqli_fetch_assoc($query)) {
      echo "<tr>
        <td>".$row['id_konsumen']."</td>
        <td>".$row['nama']."</td>
        <td>".$row['alamat']."</td>
        <td>
          <a href='edit_pembeli.php?id=".$row['id_konsumen']."'>Edit</a> | 
          <a href='pembeli.php?hapus=".$row['id_konsumen']."' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
        </td>
      </tr>";
  }
  ?>
</table>

</body>
</html>

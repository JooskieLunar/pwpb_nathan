<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
  <title>Search</title>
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
<h2>Cari Data</h2>
<form method="GET">
  <input type="text" name="keyword" placeholder="Cari nama pembeli atau ID sepatu">
  <button type="submit">Cari</button>
</form>
<br>

<table border="1" cellpadding="8" cellspacing="0">
  <tr>
    <th>No</th>
    <th>ID Sepatu</th>
    <th>Nama Pembeli</th>
    <th>Harga</th>
    <th>Stok</th>
  </tr>
  <?php
  if (isset($_GET['keyword'])) {
      $keyword = $_GET['keyword'];
      $no = 1;
      $query = mysqli_query($koneksi, "
        SELECT s.id_sepatu, k.nama, s.harga, s.stok 
        FROM penjualan pj
        JOIN konsumen k ON pj.id_konsumen = k.id_konsumen
        JOIN penjualan_detail pd ON pj.id_jual = pd.id_jual
        JOIN sepatu s ON pd.id_sepatu = s.id_sepatu
        WHERE k.nama LIKE '%$keyword%' OR s.id_sepatu LIKE '%$keyword%'
      ");

      while ($row = mysqli_fetch_assoc($query)) {
          echo "<tr>
            <td>".$no++."</td>
            <td>".$row['id_sepatu']."</td>
            <td>".$row['nama']."</td>
            <td>".$row['harga']."</td>
            <td>".$row['stok']."</td>
          </tr>";
      }
  }
  ?>
</table>

</body>
</html>

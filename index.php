<?php
include "koneksi.php";

$query = "SELECT pd.id_detail, s.id_sepatu, k.nama AS nama_pembeli, s.harga, s.stok
        FROM penjualan_detail pd
        JOIN penjualan p ON pd.id_jual = p.id_jual
        JOIN konsumen k ON p.id_konsumen = k.id_konsumen
        JOIN sepatu s ON pd.id_sepatu = s.id_sepatu";

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sepatu & Pembeli</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="search.php">Search</a>
        <a href="pembeli.php">Pembeli</a>
        <a href="sepatu.php">Sepatu</a>
    </div>

    <h2>Daftar Sepatu & Pembeli</h2>

    <table border="1" cellspacing="0" cellpadding="8" style="width:90%; margin:auto; text-align:center;">
        <tr>
            <th>No</th>
            <th>ID Sepatu</th>
            <th>Nama Pembeli</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>".$no++."</td>
                    <td>".$row['id_sepatu']."</td>
                    <td>".$row['nama_pembeli']."</td>
                    <td>Rp ".number_format($row['harga'],0,',','.')."</td>
                    <td>".$row['stok']."</td>
                    <td>
                        <a href='edit.php?id=".$row['id_sepatu']."'><button class='action-btn btn-edit'>Edit</button></a>
                        <a href='hapus.php?id=".$row['id_sepatu']."' onclick=\"return confirm('Yakin ingin hapus data ini?')\"><button class='action-btn btn-delete'>Hapus</button></a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
    <div style="text-align:center; margin:20px;">
        <a href="tambah.php"><button class='action-btn btn-add'>Tambah Data</button></a>
    </div>

</body>
</html>

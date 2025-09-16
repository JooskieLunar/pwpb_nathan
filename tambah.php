<?php
include "koneksi.php";

// ambil data pembeli
$pembeli = mysqli_query($koneksi, "SELECT * FROM konsumen");
// ambil data sepatu
$sepatu = mysqli_query($koneksi, "SELECT * FROM sepatu");

if (isset($_POST['simpan'])) {
    $id_konsumen = $_POST['id_konsumen'];
    $id_sepatu   = $_POST['id_sepatu'];
    $qty      = (int) $_POST['qty'];

    // simpan ke tabel penjualan (1 transaksi 1 konsumen)
    $query_jual = "INSERT INTO penjualan (id_konsumen, tanggal) VALUES ('$id_konsumen', NOW())";
    mysqli_query($koneksi, $query_jual);

    // ambil id_jual terakhir
    $id_jual = mysqli_insert_id($koneksi);

    // simpan ke detail penjualan
    $query_detail = "INSERT INTO penjualan_detail (id_jual, id_sepatu, qty) 
                     VALUES ('$id_jual', '$id_sepatu', '$qty')";
    mysqli_query($koneksi, $query_detail);

    // kurangi stok sepatu
    $query_stok = "UPDATE sepatu SET stok = stok - $qty WHERE id_sepatu = '$id_sepatu'";
    mysqli_query($koneksi, $query_stok);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penjualan</title>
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

    <h2 style="text-align:center;">Tambah Penjualan Baru</h2>

    <form method="POST" action="" style="width:400px; margin:auto;">
        <label>Pembeli</label><br>
        <select name="id_konsumen" required style="width:100%; padding:8px;">
            <option value="">-- Pilih Pembeli --</option>
            <?php while ($row = mysqli_fetch_assoc($pembeli)) { ?>
                <option value="<?= $row['id_konsumen'] ?>"><?= $row['nama'] ?></option>
            <?php } ?>
        </select><br><br>

        <label>Sepatu</label><br>
        <select name="id_sepatu" required style="width:100%; padding:8px;">
            <option value="">-- Pilih Sepatu --</option>
            <?php while ($row = mysqli_fetch_assoc($sepatu)) { ?>
                <option value="<?= $row['id_sepatu'] ?>"> (Stok: <?= $row['stok'] ?>)</option>
            <?php } ?>
        </select><br><br>

        <label>Jumlah Beli</label><br>
        <input type="number" name="jumlah" min="1" required style="width:100%; padding:8px;"><br><br>

        <button type="submit" name="simpan" class="action-btn btn-add">Simpan</button>
        <a href="index.php"><button type="button" class="action-btn btn-delete">Batal</button></a>
    </form>
</body>
</html>

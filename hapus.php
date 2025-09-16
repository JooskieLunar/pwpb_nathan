<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id_sepatu = (int) $_GET['id'];

    // Hapus dulu relasi di tabel penjualan_detail
    $delete_detail = mysqli_query($koneksi, "DELETE FROM penjualan_detail WHERE id_sepatu = $id_sepatu");

    // Hapus data sepatunya
    $delete_sepatu = mysqli_query($koneksi, "DELETE FROM sepatu WHERE id_sepatu = $id_sepatu");

    if ($delete_sepatu) {
        // kembali ke index.php
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    echo "ID tidak ditemukan.";
}
?>

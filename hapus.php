<?php
include 'koneksi.php';

$target = "";
if (isset($_GET['target'])) {
    $target = $_GET['target'];
}

$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

if ($target == 'produk' && $id > 0) {
    mysqli_query($conn, "DELETE FROM produk WHERE id_produk=$id");
    header("Location: index.php");
    exit();
}

if ($target == 'kategori' && $id > 0) {
    $cek = mysqli_query($conn, "SELECT id_produk FROM produk WHERE id_kategori=$id LIMIT 1");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Kategori tidak bisa dihapus karena masih dipakai produk.'); window.location='kategori.php';</script>";
        exit();
    }

    mysqli_query($conn, "DELETE FROM kategori_produk WHERE id_kategori=$id");
    header("Location: kategori.php");
    exit();
}

header("Location: index.php");
exit();
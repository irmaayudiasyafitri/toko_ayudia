<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "db_toko";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$halaman = basename($_SERVER['PHP_SELF']);

if ($halaman != 'login.php') {
    if (!isset($_SESSION['role'])) {
        header("Location: login.php");
        exit();
    }

    $boleh_kasir = array('pembayaran.php', 'riwayat.php');
    if ($_SESSION['role'] == 'kasir' && !in_array($halaman, $boleh_kasir)) {
        header("Location: pembayaran.php");
        exit();
    }
}
?>
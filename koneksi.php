<?php
if(session_status() !== PHP_SESSION_ACTIVE) session_start();

$host="localhost";
$user="root";
$pass="";
$db="db_toko";

$conn=mysqli_connect($host,$user,$pass,$db);

if (!$conn){
    die("koneksi ke database db_toko gagal:".
mysqli_connect_error());
}

$halaman =basename($_SERVER['PHP_SELF']);
if ($halaman !== 'login.php'){
    if(!isset($_SESSION['role'])){
        header("location:login.php");
        exit;
    }
    if($_SESSION['role']==='kasir'&& !in_array($halaman,['pembayaran.php','riwayat.php'])) {
      header ("location";"pembayaran.php");
      exit;
    }
}
?>
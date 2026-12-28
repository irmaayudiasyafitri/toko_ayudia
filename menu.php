<div class="no-print">
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
        <a href="index.php" class="btn btn-toko-outline">Produk</a>
        <a href="kategori.php" class="btn btn-toko-outline">Kategori</a>
    <?php } ?>
    <a href="pembayaran.php" class="btn btn-toko-outline">Pembayaran</a>
    <a href="riwayat.php" class="btn btn-toko-outline">Riwayat</a>
    <a href="logout.php" class="btn btn-toko" onclick="return confirm('Yakin ingin logout?')">Logout</a>
</div>
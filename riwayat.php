<?php
include 'koneksi.php';

$sql = "SELECT t.id_transaksi, t.tanggal, t.total, t.bayar, u.username,
        GROUP_CONCAT(CONCAT(p.nama_produk, ' x', d.jumlah) SEPARATOR ', ') AS barang
        FROM transaksi t
        JOIN pengguna u ON u.id_pengguna = t.id_pengguna
        JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
        JOIN produk p ON p.id_produk = d.id_produk
        GROUP BY t.id_transaksi, t.tanggal, t.total, t.bayar, u.username
        ORDER BY t.id_transaksi DESC";
$query = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat - Toko Ayudia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="m-0 judul-toko">Toko Ayudia</h3>
        <?php include 'menu.php'; ?>
    </div>
    <div class="card shadow-sm">
        <div class="card-header">Riwayat Transaksi</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th>Tanggal</th>
                    <th>Petugas</th>
                    <th>Barang</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th class="no-print">Aksi</th>
                </tr>
                <?php
                while ($row = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['barang']); ?></td>
                    <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($row['bayar'], 0, ',', '.'); ?></td>
                    <td class="no-print">
    <a href="struk.php?id=<?php echo (int) $row['id_transaksi']; ?>" target="_blank">Cetak Struk</a>
</td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
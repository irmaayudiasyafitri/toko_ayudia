<?php include 'koneksi.php'; ?>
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
                <tr><th>Tanggal</th><th>Petugas</th><th>Barang</th><th>Total</th><th>Bayar</th></tr>
                <?php
                $q = mysqli_query($conn, "SELECT t.id_transaksi, t.tanggal, t.total, t.bayar, u.username,
                        GROUP_CONCAT(CONCAT(p.nama_produk, ' x', d.jumlah) SEPARATOR ', ') AS barang
                    FROM transaksi t
                    JOIN pengguna u ON u.id_pengguna = t.id_pengguna
                    JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
                    JOIN produk p ON p.id_produk = d.id_produk
                    GROUP BY t.id_transaksi, t.tanggal, t.total, t.bayar, u.username
                    ORDER BY t.id_transaksi DESC");
                while ($r = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td><?= $r['tanggal'] ?></td>
                    <td><?= htmlspecialchars($r['username']) ?></td>
                    <td><?= htmlspecialchars($r['barang']) ?></td>
                    <td>Rp <?= number_format($r['total'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($r['bayar'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
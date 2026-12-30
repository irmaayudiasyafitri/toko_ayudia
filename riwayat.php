<?php
require_once 'koneksi.php';

$sql = "SELECT
            t.id_transaksi,
            t.tanggal,
            t.total,
            t.bayar,
            COALESCE(p.username, 'Kasir') AS nama_kasir,
            GROUP_CONCAT(CONCAT(pr.nama_produk, ' (', dt.jumlah, ')') SEPARATOR ', ') AS barang
        FROM transaksi t
        LEFT JOIN pengguna p ON t.id_pengguna = p.id_pengguna
        LEFT JOIN detail_transaksi dt ON t.id_transaksi = dt.id_transaksi
        LEFT JOIN produk pr ON dt.id_produk = pr.id_produk
        GROUP BY t.id_transaksi
        ORDER BY t.id_transaksi DESC";

$query = mysqli_query($conn, $sql);

$data_riwayat = array();
$total_pendapatan = 0;

if ($query) {
    while ($r = mysqli_fetch_assoc($query)) {
        $data_riwayat[] = $r;
        $total_pendapatan += (float) $r['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - Toko Ayudia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="m-0 judul-toko">Toko Ayudia</h3>
        <div class="no-print">
            <a href="index.php" class="btn btn-outline-primary btn-sm">Katalog</a>
            <a href="pembayaran.php" class="btn btn-success btn-sm">Beli / Kasir</a>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded text-white no-print" style="background-color: #7a1c7a;">
    <span>Total Pendapatan</span>
    <strong class="text-nowrap">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></strong>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">Riwayat Transaksi</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <tr>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Barang</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                    <?php foreach ($data_riwayat as $row) { ?>
                    <tr>
                        <td class="text-nowrap"><?php echo htmlspecialchars($row['tanggal']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_kasir']); ?></td>
                        <td><?php echo htmlspecialchars($row['barang'] ?? '-'); ?></td>
                        <td class="text-nowrap">Rp <?php echo number_format((int) $row['total'], 0, ',', '.'); ?></td>
                        <td class="text-nowrap">Rp <?php echo number_format((int) $row['bayar'], 0, ',', '.'); ?></td>
                        <td class="no-print text-nowrap">
                            <a href="struk.php?id=<?php echo (int) $row['id_transaksi']; ?>" target="_blank" class="btn btn-sm btn-outline-dark text-nowrap">Cetak Struk</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
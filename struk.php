<?php
include 'koneksi.php';

$id_transaksi = 0;
if (isset($_GET['id'])) {
    $id_transaksi = (int) $_GET['id'];
}

if ($id_transaksi <= 0) {
    header("Location: riwayat.php");
    exit();
}

$sql_trx = "SELECT t.id_transaksi, t.tanggal, t.total, t.bayar, u.username
            FROM transaksi t
            JOIN pengguna u ON u.id_pengguna = t.id_pengguna
            WHERE t.id_transaksi = $id_transaksi
            LIMIT 1";
$res_trx = mysqli_query($conn, $sql_trx);
$trx = mysqli_fetch_assoc($res_trx);

if (!$trx) {
    header("Location: riwayat.php");
    exit();
}

$sql_detail = "SELECT d.jumlah, d.harga, p.nama_produk
               FROM detail_transaksi d
               JOIN produk p ON p.id_produk = d.id_produk
               WHERE d.id_transaksi = $id_transaksi";
$res_detail = mysqli_query($conn, $sql_detail);

$kembalian = $trx['bayar'] - $trx['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #<?php echo (int) $trx['id_transaksi']; ?> - Toko Ayudia</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .struk-box {
            max-width: 380px;
            margin: 24px auto;
            padding: 18px;
            background: #fff;
            border: 1px dashed #8e246c;
            border-radius: 8px;
        }
        .struk-header {
            text-align: center;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .struk-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .struk-table th,
        .struk-table td {
            padding: 5px 0;
            font-size: 0.9rem;
        }
        .struk-total {
            border-top: 1px dashed #ccc;
            padding-top: 8px;
            font-size: 0.95rem;
        }
        .struk-aksi {
            margin-top: 16px;
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        @media print {
            .struk-box {
                max-width: 100%;
                margin: 0;
                border: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
<div class="struk-box">
    <div class="struk-header">
        <h4 class="judul-toko" style="margin:0;">Toko Ayudia</h4>
        <div class="subjudul-toko">Struk Pembayaran</div>
        <small>No: #<?php echo (int) $trx['id_transaksi']; ?> | <?php echo htmlspecialchars($trx['tanggal']); ?></small><br>
        <small>Kasir: <?php echo htmlspecialchars($trx['username']); ?></small>
    </div>

    <table class="struk-table">
        <tr>
            <th align="left">Item</th>
            <th align="right">Subtotal</th>
        </tr>
        <?php
        while ($d = mysqli_fetch_assoc($res_detail)) {
            $subtotal = $d['jumlah'] * $d['harga'];
        ?>
        <tr>
            <td>
                <?php echo htmlspecialchars($d['nama_produk']); ?><br>
                <small><?php echo (int) $d['jumlah']; ?> x Rp <?php echo number_format($d['harga'], 0, ',', '.'); ?></small>
            </td>
            <td align="right">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
        </tr>
        <?php } ?>
    </table>

    <div class="struk-total">
        <div>Total: <strong>Rp <?php echo number_format($trx['total'], 0, ',', '.'); ?></strong></div>
        <div>Bayar: Rp <?php echo number_format($trx['bayar'], 0, ',', '.'); ?></div>
        <div>Kembali: Rp <?php echo number_format(max(0, $kembalian), 0, ',', '.'); ?></div>
    </div>

    <div class="struk-aksi no-print">
        <button type="button" class="btn-toko" onclick="window.print()">Cetak Struk</button>
        <a href="riwayat.php">Kembali</a>
    </div>
</div>
</body>
</html>
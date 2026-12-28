<?php
require_once 'koneksi.php';
$pesan = '';
if (isset($_POST['bayar_sekarang'])) {
    $bayar = (int) $_POST['bayar'];
    mysqli_begin_transaction($conn);
    try {
        $total = 0;
        $item = [];
        foreach ($_POST['jumlah'] as $id => $jml) {
            $id = (int) $id;
            $jml = (int) $jml;
            if ($jml <= 0) continue;
            $r = mysqli_query($conn, "SELECT harga, stok FROM produk WHERE id_produk=$id FOR UPDATE");
            $p = mysqli_fetch_assoc($r);
            if (!$p || $jml > $p['stok']) throw new Exception('Stok tidak cukup.');
            $total += $p['harga'] * $jml;
            $item[] = [$id, $jml, $p['harga']];
        }
        if (!$item) throw new Exception('Isi jumlah minimal satu produk.');
        if ($bayar < $total) throw new Exception('Uang kurang. Total: Rp' . number_format($total, 0, ',', '.'));

        mysqli_query($conn, "INSERT INTO transaksi (total, bayar) VALUES ($total, $bayar)");
        $idt = mysqli_insert_id($conn);
        foreach ($item as [$id, $jml, $harga]) {
            mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, harga) VALUES ($idt, $id, $jml, $harga)");
            mysqli_query($conn, "UPDATE produk SET stok = stok - $jml WHERE id_produk=$id");
        }
        mysqli_commit($conn);
        $pesan = 'Pembayaran berhasil. Kembalian: Rp' . number_format($bayar - $total, 0, ',', '.');
    } catch (Exception $x) {
        mysqli_rollback($conn);
        $pesan = $x->getMessage();
    }
}
include 'header.php';
?>
<h2>Pembayaran</h2>
<?php if ($pesan) echo "<p class='pesan'>" . e($pesan) . "</p>"; ?>
<form method="post">
<table>
<tr><th>Produk</th><th>Harga</th><th>Stok</th><th>Jumlah</th></tr>
<?php foreach (mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk") as $p): ?>
<tr>
    <td><?= e($p['nama_produk']) ?></td>
    <td>Rp<?= number_format($p['harga'], 0, ',', '.') ?></td>
    <td><?= $p['stok'] ?></td>
    <td><input type="number" name="jumlah[<?= $p['id_produk'] ?>]" min="0" max="<?= $p['stok'] ?>" value="0"></td>
</tr>
<?php endforeach; ?>
</table>
<input type="number" name="bayar" min="0" placeholder="Uang dibayar" required>
<button name="bayar_sekarang">Bayar</button>
</form>
</body>
</html>
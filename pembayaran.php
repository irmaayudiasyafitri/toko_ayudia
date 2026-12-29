<?php
require_once 'koneksi.php';

$pesan = "";
$id_transaksi = 0;
if (isset($_POST['bayar_sekarang'])) {
    $bayar = (int) $_POST['bayar'];
    $id_pengguna = isset($_SESSION['id_pengguna']) ? (int) $_SESSION['id_pengguna'] : 1;

    mysqli_begin_transaction($conn);

    try {
        $total = 0;
        $item = array();

        if (isset($_POST['jumlah']) && is_array($_POST['jumlah'])) {
            foreach ($_POST['jumlah'] as $id => $jml) {
                $id = (int) $id;
                $jml = (int) $jml;

                if ($jml <= 0) {
                    continue;
                }

                $query_produk = mysqli_query($conn, "SELECT harga_jual, stok FROM produk WHERE id_produk=$id FOR UPDATE");
                $produk = mysqli_fetch_assoc($query_produk);

                if (!$produk || $jml > $produk['stok']) {
                    throw new Exception("Stok tidak cukup.");
                }

                $total += $produk['harga_jual'] * $jml;
                $item[] = array(
                    'id' => $id,
                    'jml' => $jml,
                    'harga' => $produk['harga_jual']
                );
            }
        }

        if (count($item) == 0) {
            throw new Exception("Isi jumlah minimal satu produk.");
        }

        if ($bayar < $total) {
            throw new Exception("Uang kurang. Total: Rp" . number_format($total, 0, ',', '.'));
        }

        mysqli_query($conn, "INSERT INTO transaksi (id_pengguna, total, bayar) VALUES ($id_pengguna, $total, $bayar)");
        $id_transaksi = mysqli_insert_id($conn);

        foreach ($item as $row_item) {
            $id_p = $row_item['id'];
            $jml_p = $row_item['jml'];
            $hrg_p = $row_item['harga'];

            mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, harga) VALUES ($id_transaksi, $id_p, $jml_p, $hrg_p)");
            mysqli_query($conn, "UPDATE produk SET stok = stok - $jml_p WHERE id_produk=$id_p");
        }

        mysqli_commit($conn);
        $kembalian = $bayar - $total;
        $pesan = "Pembayaran berhasil. Kembalian: Rp" . number_format($kembalian, 0, ',', '.');
    } catch (Exception $err) {
        mysqli_rollback($conn);
        $pesan = $err->getMessage();
    }
}

include 'header.php';
?>
<h2>Pembayaran</h2>
<?php
if ($pesan != "") {
    echo "<p class='pesan'>" . htmlspecialchars($pesan) . "</p>";
    if ($id_transaksi > 0) {
        echo "<p><a href='struk.php?id=" . (int) $id_transaksi . "' target='_blank'>Cetak Struk #" . (int) $id_transaksi . "</a></p>";
    }
}
?>
<form method="post">
<table>
<tr>
    <th>Produk</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Jumlah</th>
</tr>
<?php
$daftar_produk = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0 AND status_aktif='aktif' ORDER BY nama_produk ASC");
while ($p = mysqli_fetch_assoc($daftar_produk)) {
?>
<tr>
    <td><?php echo htmlspecialchars($p['nama_produk']); ?></td>
    <td>Rp<?php echo number_format($p['harga_jual'], 0, ',', '.'); ?></td>
    <td><?php echo (int) $p['stok']; ?></td>
    <td><input type="number" name="jumlah[<?php echo $p['id_produk']; ?>]" min="0" max="<?php echo (int) $p['stok']; ?>" value="0"></td>
</tr>
<?php } ?>
</table>
<input type="number" name="bayar" min="0" placeholder="Uang dibayar" required>
<button type="submit" name="bayar_sekarang">Bayar</button>
<p>Total sementara: <strong id="total-otomatis">Rp 0</strong></p>
<p>Kembalian sementara: <strong id="kembalian-otomatis">Rp 0</strong></p>
</form>
<script>
function hitungTotal() {
    var total = 0;
    var rows = document.querySelectorAll("table tr");

    for (var i = 1; i < rows.length; i++) {
        var inputJml = rows[i].querySelector("input[type='number']");
        if (!inputJml) continue;

        var jml = parseInt(inputJml.value) || 0;
        var hargaTeks = rows[i].cells[1].textContent.replace(/[^0-9]/g, "");
        var harga = parseInt(hargaTeks) || 0;

        total += jml * harga;
    }

    var totalEl = document.getElementById("total-otomatis");
    if (totalEl) {
        totalEl.textContent = "Rp " + total.toLocaleString("id-ID");
    }

    var bayarInput = document.querySelector("input[name='bayar']");
    var kembaliEl = document.getElementById("kembalian-otomatis");
    if (bayarInput && kembaliEl) {
        var bayar = parseInt(bayarInput.value) || 0;
        var kembali = bayar - total;
        kembaliEl.textContent = "Rp " + (kembali > 0 ? kembali : 0).toLocaleString("id-ID");
    }
}

document.addEventListener("input", function(e) {
    if (e.target.matches("input[name^='jumlah'], input[name='bayar']")) {
        hitungTotal();
    }
});
</script>
</body>
</html>
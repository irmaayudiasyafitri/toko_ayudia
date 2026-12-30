<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';

$pesan = "";
$id_transaksi = 0;
$produk_terpilih = isset($_GET['produk']) ? (int) $_GET['produk'] : 0;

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

                $query_produk = mysqli_query($conn, "SELECT harga_jual, stok FROM produk WHERE id_produk = $id FOR UPDATE");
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
            mysqli_query($conn, "UPDATE produk SET stok = stok - $jml_p WHERE id_produk = $id_p");
        }

        mysqli_commit($conn);
        $kembalian = $bayar - $total;
        $pesan = "Pembayaran berhasil. Kembalian: Rp" . number_format($kembalian, 0, ',', '.');
        $produk_terpilih = 0;
    } catch (Exception $err) {
        mysqli_rollback($conn);
        $pesan = $err->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran - Toko Ayudia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="m-0 judul-toko">Toko Ayudia</h3>
        <div>
            <a href="index.php" class="btn btn-outline-primary btn-sm">Katalog</a>
            <a href="riwayat.php" class="btn btn-outline-secondary btn-sm">Riwayat</a>
        </div>
    </div>

    <?php if ($pesan != "") { ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($pesan); ?>
            <?php if ($id_transaksi > 0) { ?>
                <br>
                <a href="struk.php?id=<?php echo (int) $id_transaksi; ?>" target="_blank" class="btn btn-success btn-sm mt-2">
                    Cetak Struk #<?php echo (int) $id_transaksi; ?>
                </a>
            <?php } ?>
        </div>
    <?php } ?>

    <div class="card shadow-sm">
        <div class="card-header">Form Pembayaran / Kasir</div>
        <div class="card-body">
            <form method="post">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Jumlah</th>
                    </tr>
                    <?php
                    $daftar_produk = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0 AND status_aktif='aktif' ORDER BY nama_produk ASC");
                    while ($p = mysqli_fetch_assoc($daftar_produk)) {
                        $is_selected = ((int) $p['id_produk'] === $produk_terpilih);
                        $default_jml = $is_selected ? 1 : 0;
                    ?>
                    <tr <?php echo $is_selected ? 'class="table-warning"' : ''; ?>>
                        <td><?php echo htmlspecialchars($p['nama_produk']); ?></td>
                        <td>Rp<?php echo number_format($p['harga_jual'], 0, ',', '.'); ?></td>
                        <td><?php echo (int) $p['stok']; ?></td>
                        <td>
                            <input type="number" name="jumlah[<?php echo (int) $p['id_produk']; ?>]"
                                   class="form-control form-control-sm"
                                   min="0" max="<?php echo (int) $p['stok']; ?>"
                                   value="<?php echo $default_jml; ?>">
                        </td>
                    </tr>
                    <?php } ?>
                </table>

                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Uang Dibayar (Rp)</label>
                        <input type="number" name="bayar" class="form-control" min="0" placeholder="Masukkan uang bayar" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="bayar_sekarang" class="btn btn-primary btn-toko">Bayar</button>
                    </div>
                </div>

                <p class="mt-3 mb-1">Total sementara: <strong id="total-otomatis">Rp 0</strong></p>
                <p class="mb-0">Kembalian sementara: <strong id="kembalian-otomatis">Rp 0</strong></p>
            </form>
        </div>
    </div>
</div>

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

window.addEventListener("DOMContentLoaded", hitungTotal);
</script>
</body>
</html>
<?php
require_once 'koneksi.php';
if (isset($_POST['simpan'])) {
    $kat = (int) $_POST['kategori'];
    $nama = trim($_POST['nama']);
    $harga = max(0, (int) $_POST['harga']);
    $stok = max(0, (int) $_POST['stok']);
    $id = (int) $_POST['id'];
    if ($id) {
        $q = mysqli_prepare($conn, "UPDATE produk SET id_kategori=?, nama_produk=?, harga=?, stok=? WHERE id_produk=?");
        mysqli_stmt_bind_param($q, 'isiii', $kat, $nama, $harga, $stok, $id);
    } else {
        $q = mysqli_prepare($conn, "INSERT INTO produk (id_kategori, nama_produk, harga, stok) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($q, 'isii', $kat, $nama, $harga, $stok);
    }
    mysqli_stmt_execute($q);
    header('Location: index.php');
    exit;
}
if (isset($_POST['hapus'])) {
    try {
        mysqli_query($conn, "DELETE FROM produk WHERE id_produk=" . (int) $_POST['hapus']);
    } catch (mysqli_sql_exception $x) {
        header('Location: index.php?gagal=1');
        exit;
    }
    header('Location: index.php');
    exit;
}

$edit = ['id_produk' => 0, 'id_kategori' => 0, 'nama_produk' => '', 'harga' => '', 'stok' => ''];
if (isset($_GET['edit'])) {
    $r = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk=" . (int) $_GET['edit']);
    $edit = mysqli_fetch_assoc($r) ?: $edit;
}
include 'header.php';
?>
<h2>Produk</h2>
<?php if (isset($_GET['gagal'])) echo "<p class='pesan'>Produk sudah pernah terjual, jadi tidak bisa dihapus.</p>"; ?>
<form method="post">
    <input type="hidden" name="id" value="<?= $edit['id_produk'] ?>">
    <select name="kategori" required>
        <option value="">Pilih kategori</option>
        <?php foreach (mysqli_query($conn, "SELECT * FROM kategori_produk") as $k): ?>
        <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $edit['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
        <?php endforeach; ?>
    </select>
    <input name="nama" placeholder="Nama produk" required value="<?= e($edit['nama_produk']) ?>">
    <input name="harga" type="number" min="0" placeholder="Harga" required value="<?= e($edit['harga']) ?>">
    <input name="stok" type="number" min="0" placeholder="Stok" required value="<?= e($edit['stok']) ?>">
    <button name="simpan">Simpan</button>
</form>
<?php
$cari = $_GET['cari'] ?? '';
$filter = (int) ($_GET['filter'] ?? 0);
$q = mysqli_prepare($conn, "SELECT p.*, k.nama_kategori FROM produk p JOIN kategori_produk k ON p.id_kategori = k.id_kategori WHERE p.nama_produk LIKE ? AND (? = 0 OR p.id_kategori = ?) ORDER BY p.nama_produk");
$like = "%$cari%";
mysqli_stmt_bind_param($q, 'sii', $like, $filter, $filter);
mysqli_stmt_execute($q);
$data = mysqli_stmt_get_result($q);
?>
<form method="get">
    <input name="cari" placeholder="Cari produk" value="<?= e($cari) ?>">
    <select name="filter">
        <option value="0">Semua kategori</option>
        <?php foreach (mysqli_query($conn, "SELECT * FROM kategori_produk") as $k): ?>
        <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $filter ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Cari</button>
</form>
<table>
<tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
<?php foreach ($data as $p): ?>
<tr>
    <td><?= e($p['nama_produk']) ?></td>
    <td><?= e($p['nama_kategori']) ?></td>
    <td>Rp<?= number_format($p['harga'], 0, ',', '.') ?></td>
    <td><?= $p['stok'] ?></td>
    <td>
        <a href="?edit=<?= $p['id_produk'] ?>">Edit</a>
        <form method="post" class="inline" onsubmit="return confirm('Hapus produk ini?')">
            <button class="hapus" name="hapus" value="<?= $p['id_produk'] ?>">Hapus</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
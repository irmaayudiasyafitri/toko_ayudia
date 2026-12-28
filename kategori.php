<?php
require_once 'koneksi.php';
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $id = (int) $_POST['id'];
    if ($nama !== '') {
        if ($id) {
            $q = mysqli_prepare($conn, "UPDATE kategori_produk SET nama_kategori=? WHERE id_kategori=?");
            mysqli_stmt_bind_param($q, 'si', $nama, $id);
        } else {
            $q = mysqli_prepare($conn, "INSERT INTO kategori_produk (nama_kategori) VALUES (?)");
            mysqli_stmt_bind_param($q, 's', $nama);
        }
        mysqli_stmt_execute($q);
    }
    header('Location: kategori.php');
    exit;
}
if (isset($_POST['hapus'])) {
    try {
        mysqli_query($conn, "DELETE FROM kategori_produk WHERE id_kategori=" . (int) $_POST['hapus']);
    } catch (mysqli_sql_exception $x) {
        header('Location: kategori.php?gagal=1');
        exit;
    }
    header('Location: kategori.php');
    exit;
}

$edit = ['id_kategori' => 0, 'nama_kategori' => ''];
if (isset($_GET['edit'])) {
    $r = mysqli_query($conn, "SELECT * FROM kategori_produk WHERE id_kategori=" . (int) $_GET['edit']);
    $edit = mysqli_fetch_assoc($r) ?: $edit;
}
include 'header.php';
?>
<h2>Kategori</h2>
<?php if (isset($_GET['gagal'])) echo "<p class='pesan'>Kategori masih dipakai produk, jadi tidak bisa dihapus.</p>"; ?>
<form method="post">
    <input type="hidden" name="id" value="<?= $edit['id_kategori'] ?>">
    <input name="nama" placeholder="Nama kategori" required value="<?= e($edit['nama_kategori']) ?>">
    <button name="simpan">Simpan</button>
</form>
<table>
<tr><th>Nama</th><th>Aksi</th></tr>
<?php foreach (mysqli_query($conn, "SELECT * FROM kategori_produk ORDER BY nama_kategori") as $k): ?>
<tr>
    <td><?= e($k['nama_kategori']) ?></td>
    <td>
        <a href="?edit=<?= $k['id_kategori'] ?>">Edit</a>
        <form method="post" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
            <button class="hapus" name="hapus" value="<?= $k['id_kategori'] ?>">Hapus</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
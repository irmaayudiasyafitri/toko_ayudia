<?php
include 'koneksi.php';

if (isset($_POST['simpan_produk'])) {
    $id = (int) $_POST['id_produk'];
    $sku = mysqli_real_escape_string($conn, $_POST['sku']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = (int) $_POST['id_kategori'];
    $stok = (int) $_POST['stok'];
    $harga_jual = (float) $_POST['harga_jual'];
    $status = mysqli_real_escape_string($conn, $_POST['status_aktif']);

    if ($id == 0) {
        $sql = "INSERT INTO produk (sku, nama_produk, id_kategori, stok, harga_jual, status_aktif) VALUES ('$sku', '$nama', $id_kategori, $stok, $harga_jual, '$status')";
    } else {
        $sql = "UPDATE produk SET sku='$sku', nama_produk='$nama', id_kategori=$id_kategori, stok=$stok, harga_jual=$harga_jual, status_aktif='$status' WHERE id_produk=$id";
    }

    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
}

$edit = array(
    'id_produk' => '',
    'sku' => '',
    'nama_produk' => '',
    'id_kategori' => '',
    'stok' => 0,
    'harga_jual' => 0,
    'status_aktif' => 'aktif'
);

if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $query_edit = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk=$id_edit");
    if ($data_edit = mysqli_fetch_assoc($query_edit)) {
        $edit = $data_edit;
    }
}

$filter_kat = 0;
if (isset($_GET['kategori'])) {
    $filter_kat = (int) $_GET['kategori'];
}

$cari = '';
if (isset($_GET['cari'])) {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk - Toko Ayudia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">    
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h3 class="m-0 judul-toko">Toko Ayudia</h3>
            <div class="subjudul-toko">Sistem Manajemen Produk & Kategori</div>
        </div>
        <div>
            <a href="index.php" class="btn btn-toko">Produk</a>
            <a href="kategori.php" class="btn btn-toko-outline">Kategori</a>
            <a href="pembayaran.php" class="btn btn-ungu-muda">Beli / Kasir</a>        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header text-white">Form Produk</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($edit['id_produk']); ?>">
                        <div class="mb-2">
                            <label class="form-label">Kode SKU</label>
                            <input type="text" name="sku" class="form-control" value="<?php echo htmlspecialchars($edit['sku']); ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="<?php echo htmlspecialchars($edit['nama_produk']); ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php
                                $kat_q = mysqli_query($conn, "SELECT * FROM kategori_produk ORDER BY nama_kategori ASC");
                                while ($k = mysqli_fetch_assoc($kat_q)) {
                                    $sel = "";
                                    if ($k['id_kategori'] == $edit['id_kategori']) {
                                        $sel = "selected";
                                    }
                                ?>
                                    <option value="<?php echo $k['id_kategori']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control" value="<?php echo htmlspecialchars($edit['stok']); ?>" required>
                            </div>
                            <div class="col-6 mb-2">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" step="0.01" name="harga_jual" class="form-control" value="<?php echo htmlspecialchars($edit['harga_jual']); ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status_aktif" class="form-select">
                                <option value="aktif" <?php if ($edit['status_aktif'] == 'aktif') echo 'selected'; ?>>Aktif</option>
                                <option value="nonaktif" <?php if ($edit['status_aktif'] == 'nonaktif') echo 'selected'; ?>>Nonaktif</option>
                            </select>
                        </div>
                        <button type="submit" name="simpan_produk" class="btn btn-ungu w-100">Simpan Produk</button>       
                        <?php if ($edit['id_produk'] != '') { ?>
                            <a href="index.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                        <?php } ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">Katalog Produk Toko</div>
                <div class="card-body">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-5">
                            <input type="text" name="cari" class="form-control" placeholder="Cari nama atau SKU..." value="<?php echo htmlspecialchars($cari); ?>">
                        </div>
                        <div class="col-md-4">
                            <select name="kategori" class="form-select">
                                <option value="0">Semua Kategori</option>
                                <?php
                                $kat_f = mysqli_query($conn, "SELECT * FROM kategori_produk ORDER BY nama_kategori ASC");
                                while ($kf = mysqli_fetch_assoc($kat_f)) {
                                    $fsel = "";
                                    if ($kf['id_kategori'] == $filter_kat) {
                                        $fsel = "selected";
                                    }
                                ?>
                                    <option value="<?php echo $kf['id_kategori']; ?>" <?php echo $fsel; ?>><?php echo htmlspecialchars($kf['nama_kategori']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                           <button type="submit" class="btn btn-ungu w-100">Filter</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>SKU</th>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $sql_produk = "SELECT p.*, k.nama_kategori FROM produk p INNER JOIN kategori_produk k ON p.id_kategori = k.id_kategori WHERE 1=1";
                            if ($filter_kat > 0) {
                                $sql_produk .= " AND p.id_kategori = $filter_kat";
                            }
                            if ($cari != '') {
                                $sql_produk .= " AND (p.nama_produk LIKE '%$cari%' OR p.sku LIKE '%$cari%')";
                            }
                            $sql_produk .= " ORDER BY p.id_produk DESC";

                            $q_produk = mysqli_query($conn, $sql_produk);
                            while ($row = mysqli_fetch_assoc($q_produk)) {
                                $badge_class = "bg-secondary";
                                if ($row['status_aktif'] == 'aktif') {
                                    $badge_class = "bg-success";
                                }
                            ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars($row['sku']); ?></code></td>
                                    <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                                    <td><?php echo (int) $row['stok']; ?></td>
                                    <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge <?php echo $badge_class; ?>">
                                            <?php echo htmlspecialchars($row['status_aktif']); ?>
                                        </span>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="pembayaran.php?produk=<?php echo (int) $row['id_produk']; ?>" class="btn btn-ungu-muda btn-sm">Beli</a>
                                        <a href="index.php?edit=<?php echo $row['id_produk']; ?>" class="btn btn-ungu btn-sm">Edit</a>
                                        <a href="hapus.php?target=produk&id=<?php echo $row['id_produk']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
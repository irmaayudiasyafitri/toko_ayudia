<?php
include 'koneksi.php';

$cek_user = mysqli_query($conn, "SELECT id_pengguna FROM pengguna LIMIT 1");
if (mysqli_num_rows($cek_user) == 0) {
    $pass_admin = password_hash("admin123", PASSWORD_DEFAULT);
    $pass_kasir = password_hash("kasir123", PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO pengguna (username, password, role) VALUES ('admin', '$pass_admin', 'admin')");
    mysqli_query($conn, "INSERT INTO pengguna (username, password, role) VALUES ('kasir', '$pass_kasir', 'kasir')");
}

$pesan = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM pengguna WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_pengguna'] = $user['id_pengguna'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: index.php");
        } else {
            header("Location: pembayaran.php");
        }
        exit();
    } else {
        $pesan = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Toko Ayudia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container py-5" style="max-width: 420px">
    <div class="card shadow-sm">
        <div class="card-header">Login Toko Ayudia</div>
        <div class="card-body">
            <?php if ($pesan != "") { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($pesan); ?></div>
            <?php } ?>
            <form method="POST">
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                <input type="password" name="password" id="password" class="form-control mb-2" placeholder="Password" required>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="lihat" onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'">
                    <label class="form-check-label" for="lihat">Lihat password</label>
                </div>
                <button type="submit" name="login" class="btn btn-toko w-100">Masuk</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
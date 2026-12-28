<?php
include 'koneksi.php';


if (mysqli_num_rows(mysqli_query($conn, "SELECT id_pengguna FROM pengguna LIMIT 1")) === 0) {
    foreach (['admin' => 'admin123', 'kasir' => 'kasir123'] as $nama => $sandi) {
        $hash = password_hash($sandi, PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO pengguna (username, password, role) VALUES ('$nama', '$hash', '$nama')");
    }
}

$pesan = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $res = mysqli_query($conn, "SELECT * FROM pengguna WHERE username='$username'");
    $u = mysqli_fetch_assoc($res);
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_pengguna'] = $u['id_pengguna'];
        $_SESSION['username'] = $u['username'];
        $_SESSION['role'] = $u['role'];
        header("Location: " . ($u['role'] === 'admin' ? 'index.php' : 'pembayaran.php'));
        exit;
    }
    $pesan = 'Username atau password salah.';
}
?>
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
            <?php if ($pesan): ?><div class="alert alert-danger"><?= $pesan ?></div><?php endif; ?>
           <form method="POST">
    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
    <input type="password" name="password" id="password" class="form-control mb-2" placeholder="Password" required>
    <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="lihat"
            onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'">
        <label class="form-check-label" for="lihat">Lihat password</label>
    </div>
    <button type="submit" name="login" class="btn btn-toko w-100">Masuk</button>
</form>
        </div>
    </div>
</div>
</body>
</html>
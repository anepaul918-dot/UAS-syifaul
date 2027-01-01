<?php
session_start();

require_once "konfig/koneksi.php";

$pesan = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $query = mysqli_prepare(
        $conn,
        "SELECT id_user, nama_lengkap, username, password_hash FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($query, "s", $username);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        header("Location: dashboard.php");
        exit;
    } else{
        $pesan = "username atau password salah!";
    }

    mysqli_stmt_close($query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Keuanganku</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Login keuanganmu</h1>
        <p><?= htmlspecialchars($pesan) ?></p>

        <div class="welcome">
            <form method="POST">
                <label>Username</label>
                <input type="text" name="username" required>
                <br><br>

                <label>Password</label>
                <input type="password" name="password" required>
                <br><br>

                <button type="submit" name="login" class="btn">
                    Login
                </button>

            </form>
        </div>
    </div>
</body>
</html>
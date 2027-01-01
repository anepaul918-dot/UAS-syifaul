<?php
require_once "config/koneksi.php";

$pesan = "";

if (isset($_POST['daftar'])) {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = mysqli_prepare(
        $conn,"INSERT INTO user (nama_lengkap, username, password_hash)VALUES(?,?,?)"
    );

    mysqli_stmt_bind_param($query, "sss", $nama, $username, $password_hash);
    if (mysqli_stmt_execute($query)) {
        $pesan = "pendaftaran belhasil!";
    } else {
        $pesan = "pendaftaran gagal. username mungkin sudah digunakan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Keuanganku</title>
</head>
<body>
    <h1>Daftar Akun Keuanganku</h1>
    <p><?= htmlspecialchars($pesan)?></p>

    <form method="POST">
        <label>Nama Lengkap</label> <br>
        <input type="text" name="nama_lengkap" required>
        <br><br>

        <label>username</label> <br>
        <input type="text" name="Username" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="sumbit" name="daftar>Daftar
    </button>
    </form>
</body>
</html>
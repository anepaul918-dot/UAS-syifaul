<?php
session_start();

if (isset($_SESSION['id_user'])) {
    $tujuan = "dashboard.php";
} else {
    $tujuan = "login.php";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keuanganku</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Keuanganku</h1>
        <p>kelola keuanganmu dengan lebih mudah.</p>

        <div class="welcome">
            <h2>Selamat Datang!</h2>
            <p>catat semua pemasukan dan pengeluaran di aplikasi ini</p>
            <a href="$tujuan ?>" class="btn">Mulai Sekarang</a>
        </div>
    </div>
</body>
</html>
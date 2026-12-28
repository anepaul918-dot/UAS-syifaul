<?php
session_start();

if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama_lengkap'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard - Keuanganku</title>
</head>
<body>
    <div class="container">
        <h1>Dashboard keuanganku</h1>
        <p>selamat datang, <?=htmlspecialchars($nama) ?>!</p>

        <div class="welcome">
            <h2>Ringkasan keuangan</h2>

            <p>Total Saldo</p>
            <h2>Rp0</h2>
            <p>Total Pengeluaran</p>
            <h2>Rp0</h2>
        </div>
        <br>
        <div class="welcome">
            <h2>Menu Keuangan</h2>
            <a href="kategori.php" class="btn">Kategori</a>
            <a href="transaksi.php" class="btn">Transaksi</a>
            <a href="logout.php" class="btn">Logout</a>

        </div>
    </div>
</body>
</html>
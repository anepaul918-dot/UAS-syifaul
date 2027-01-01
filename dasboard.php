<?php
session_start();

if (!isset($_SESSION['id_user'])) {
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
    <title>Dashboard - Keuanganku</title>

    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Dashboard Keuanganku</h1>
        <p>Selamat datang, <?= htmlspecialchars($nama) ?>!</p>

        <div class="welcome">
            <h2>Ringkasan Keuanganku</h2>
            <p>Total Saldo</p>
            <h2>Rp0</h2>
            
            <p>Total Pengeluaran</p>
            <h2>Rp0</h2>
        </div>
        <br>

        <div class="welcome">
            <h2>Menu Keuangan</h2>
            <a href="Kategori.php" class="btn">Kategori</a>
            <a href="transaksi.php" class="btn">Transaksi</a>
            <a href="logout.php" class="btn">Logout</a>

        </div>
</div>
</body>
</html>
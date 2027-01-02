<?php
session_start();

require_once "konfig/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama_lengkap'];
$query = mysqli_prepare(
    $conn,
    "SELECT
    COALESCE(SUM(CASE WHEN k.jenis = 'pemasukan' THEN t.jumlah ELSE 0 END), 0) AS total_pemasukan,
    COALESCE(SUM(CASE WHEN k.jenis = 'pengeluaran' THEN t.jumlah ELSE 0 END), 0) AS total_pengeluaran
    FROM transaksi AS t
    INNER JOIN kategori AS k
        ON t.id_kategori = k.id_kategori
        WHERE t.id_user = ?"
);

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

$total_pemasukan = $data['total_pemasukan'];
$total_pengeluaran = $data['total_pengeluaran'];
$total_saldo = $total_pemasukan - $total_pengeluaran;

function rupiah($angka){
    return "Rp " . number_format($angka, 0, ',', '.');
}

mysqli_stmt_close($query);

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

            <p>Total Pemasukan</p>
            <h2><?= rupiah($total_pemasukan) ?></h2>
            
            <p>Total Pengeluaran</p>
            <h2><?= rupiah($total_pengeluaran) ?></h2>

            <p>Total Saldo</p>
            <h2><?= rupiah($total_saldo) ?></h2>
        </div>
        <br>

        <div class="welcome">
            <h2>Menu Keuangan</h2>
            <a href="pemasukan.php" class="btn">Pemasukan</a>
            <a href="pengeluaran.php" class="btn">Pengeluaran</a>
            <a href="transaksi.php" class="btn">Transaksi</a>
            <a href="kategori.php" class="btn">Kategori</a>
            <a href="laporan.php" class="tn">Laporan Keuangan</a>
            <a href="logout.php" class="btn">Logout</a>

        </div>
</div>
</body>
</html>
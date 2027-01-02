<?php 
session_start();

require_once "konfig/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query(
    $conn,
    "SELECT
        transaksi. *,
        kategori.nama_kategori,
        kategori.jenis
    FORM transaksi
    JOIN kategori
        ON transaksi.id_kategori = kategori.id_kategori
    WHERE transaksi.id_user = '$id_user'
    ORDER BY transaksi.tanggal DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="welcome">
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>

            <?php if (mysqli_num_rows($query) >0) : ?>
                <?php while ($transaksi = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($transaksi['tanggal']) ?>
                        </td>
                        
                        <td>
                            <?= htmlspecialchars($transaksi['nama_kategori']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(ucfirst($transaksi['jenis'])) ?>
                        </td>

                        <td>
                            Rp<?= number_format($transaksi['jumlah'], 0, ',','.') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($transaksi['keterangan'] ?? '-') ?>
                        </td>
                    </tr>

                <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" align="center">
                            Belum ada transaksi
                        </td>
                    </tr>
                <?php endif; ?>
        </table>
    </div>
    <br>
    <a href="dashboard.php" class="btn">
        Kembali ke Dashboard
    </a>
</body>
</html>
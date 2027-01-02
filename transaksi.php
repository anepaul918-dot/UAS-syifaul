<?php 
session_start();

require_once "konfig/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$query = mysqli_prepare(
    $conn,
    "SELECT
        t.tanggal,
        t.jumlah,
        t.keterangan,
        k.nama_kategori,
        k.jenis
    FROM transaksi AS t
    INNER JOIN kategori AS k
        ON t.id_kategori = k.id_kategori
    WHERE t.id_user = ?
    ORDER BY t.tanggal DESC"
);

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);
$hasil = mysqli_stmt_get_result($query);

?>

<!DOCTYPE html>
<html lang="in">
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

            <?php if (mysqli_num_rows($hasil) >0) : ?>
                <?php while ($transaksi = mysqli_fetch_assoc($hasil)) : ?>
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
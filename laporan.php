<?php
session_start();

require_once "konfig/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$tanggal_awal = $_GET['tanggal_awal'] ?? date('y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('y-m-t');

$query_ringkasan = mysqli_prepare(
    $conn,
    "SELECT
    COALESCE(SUM(CASE WHEN k.jenis = 'pemasukan' THEN t.jumlah ELSE 0 END), 0) AS pemasukan,
    COALESCE(SUM(CASE WHEN k.jenis = 'pengeluaran' THEN t.jumlah ELSE 0 END), 0) AS pengeluaran
    FROM transaksi AS k
        ON t.id_user = ?
        AND t.tanggal BETWEEN ? AND ?"
);

mysqli_stmt_bind_param(
    $query_ringkasan,
    "iss",
    $id_user,
    $tanggal_awal,
    $tanggal_akhir
);

mysqli_stmt_execute($query_ringkasan);
$hasil_ringkasan = mysqli_stmt_get_result($query_ringkasan);
$ringkasan = mysqli_fetch_assoc($hasil_ringkasan);

$total_pemasukan = $ringkasan['pemasukan'];
$total_pengeluaran = $ringkasan['pengeluaran'];
$total_saldo = $total_pemasukan - $total_pengeluaran;

$query_transaksi = mysqli_prepare(
    $conn,
    "SELECT
        t.tanggal,
        t.jumlah,
        t.keterangan,
        k.nam_kategori,
        k.jenis
    FROM transaksi AS t 
    INNER JOIN kategori AS k
        ON t.id_kategori = k.id_kategori
    WHERE T.id_user = ?
    AND t.tanggal BETWEEN ? AND ?
    ORDER BY t.tanggal DESC"
);

mysqli_stmt_bind_param(
    $query_transaksi,
    "iss",
    $id_user,
    $tanggal_awal,
    $tanggal_akhir
);

mysqli_stmt_execute($query_transaksi);
$hasil_transaksi = mysqli_stmt_get_result($guery_transaksi);

function rupian($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuanganku</title>

    <link rel="stylesheet" href="assets/style.css">

</head>
<body>
    <div class="container">
        
    <h1>Laporan keuangan</h1>
    <p>Berikut ringkasan keunganmu berdasarkan periode tanggal.</p>

    <div class="welcome">
        <h2>Filter Laporan</h2>

        <form method="GET" class="filter-laporan">
            <label>Tanggal Awal</label><br>
            <input type="date" name="tanggal_awal" value="<?= htmlspecialchars($tanggal_awal)?>" required >
            <br>

            <label>Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" value="<?= htmlspecialchars($tanggal_akhir) ?>" required>
            <br><br>

            <button type="sumbit" class="btn">Tampilan Laporan</button>
        </form>

    </div>

    <div class="welcome">
        <h2>Ringkasan keuangan</h2>

        <p>Total Pemasukan</p>
        <h2 class="pemasukan">
            <?= rupian($total_pemasukan) ?>
        </h2>

        <p>Total Pengeluaran</p>
        <h2 class="pengeluaran">
            <?=rupiah($total_pengeluaran) ?>
        </h2>

        <p>Total Saldo</p>
        <h2>
            <?=rupiah($total_saldo) ?>
        </h2>

    </div>

    <div class="welcome">
        <h2>Rincian Transaksi</h2>

    <table class="laporan-table">
        <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>

        <?php if (mysqli_num_rows($hasil_transaksi) > 0) : ?>
            <?php while ($transaksi = mysqli_fetch_assoc($hasil_transaksi)) : 
        ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($transaksi['tanggal']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($transaksi['nama_kategori']) ?>
                    </td>

                    <td>
                        <span class="<?= htmlspecialchars($transaksi['jenis']) ?>">
                            <?= htmlspecialchars(ucfirst($transaksi['jenis'])) ?>
                        </span>
                    </td>

                    <td>
                        <?= rupiah($transaksi['keterangan'] ?? '_') ?>
                    </td>
                </tr>

            <?php endwhile; ?>
        <?php else : ?>
             
            <tr>
                <td colspan="5">
                    Belum ada transaksi pada periode ini.
                </td>
            </tr>

        <?php endif; ?>

    </table>

    <br>
    <a href="dashboard.php" class="btn">
    kembali ke Dashboard 
    </a>

    </div>

    </div>
</body>
</html>

<?php
mysqli_stmt_close($query_ringkasan);
mysqli_stmt_close($query_transaksi);
?>

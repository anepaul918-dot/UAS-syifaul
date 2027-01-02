<?php
session_start();

require_once "konfig/koneksi.php";

if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
$query_kategori = mysqli_query(
    $conn,
    "SELECT * FROM kategori WHERE jenis = 'pengeluaran'"
);

if (isset($_POST['simpan'])) {
    $id_user =$_SESSION['id_user'];
    $id_kategori = $_POST['id_kategori'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];
    $tanggal = $_POST['tanggal'];

    $query = mysqli_prepare(
        $conn,
        "INSERT INTO transaksi
        (id_user, id_kategori, jumlah, keterangan, tanggal)
        VALUES (?,?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $query,
        "iidss",
        $id_user,
        $id_kategori,
        $jumlah,
        $keterangan,
        $tanggal
    );

    if (mysqli_stmt_execute($query)) {
        $pesan = "Pengeluaran berhasil disimpan!";
    } else {
        $pesan = "Pengeluaran gagal disimpan!";
    }

    mysqli_stmt_close($query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengeluaran - Keuanganku</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">

    <h1>Tambah Pengeluaran</h1>

    <p><?= htmlspecialchars($pesan) ?></p>

    <div class="welcome">

        <form method="POST">

            <label>Kategori Pengeluaran</label>
            <select name="id_kategori" required>
                <option value="">Pilih Kategori</option>

                <?php while ($kategori = mysqli_fetch_assoc($query_kategori)) : ?>
                    <option value="<?= $kategori['id_kategori'] ?>">
                        <?= htmlspecialchars($kategori['nama_kategori']) ?>
                    </option>
                <?php endwhile; ?>

            </select>

            <br><br>

            <label>Jumlah Pengeluaran</label>
            <input type="number" name="jumlah" min="0.01" step="0.01" required>

            <br><br>

            <label>Keterangan</label>
            <textarea name="keterangan"></textarea>

            <br><br>

            <label>Tanggal</label>
            <input type="date" name="tanggal" required>

            <br><br>

            <button type="submit" name="simpan" class="btn">
                Simpan Pengeluaran
            </button>

        </form>

    </div>

    <br>

    <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>

</div>

</body>
</html>

<?php
mysqli_stmt_close($query_ringkasan);
mysqli_stmt_close($query_transaksi);
?>

<?php
require 'koneksi.php';

// Menentukan halaman yang sedang dibuka
$per_halaman = 10;
$halaman = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

// Menghitung total produk
$sql_total = "SELECT COUNT(*) AS total FROM produk";
$result_total = mysqli_query($koneksi, $sql_total);
$data_total = mysqli_fetch_assoc($result_total);
$total_produk = (int) $data_total['total'];

// Menghitung total halaman
$total_halaman = ceil($total_produk / $per_halaman);

// Membatasi halaman agar tidak melebihi jumlah halaman
if ($total_halaman > 0 && $halaman > $total_halaman) {
    $halaman = $total_halaman;
}

// Menghitung offset
$offset = ($halaman - 1) * $per_halaman;

// Mengambil 10 produk sesuai halaman
$sql = "SELECT p.id_produk, p.merk, p.nama_produk, p.harga, p.stok,
            k.nama_kategori
        FROM produk AS p
        INNER JOIN kategori AS k ON k.id_kategori = p.id_kategori
        ORDER BY p.id_produk
        LIMIT $per_halaman OFFSET $offset";

$hasil = mysqli_query($koneksi, $sql);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Daftar Produk</h1>

    <p><a href="pelanggan.php">Kelola pelanggan</a></p>
    <p><a href="tambah.php">Tambah produk</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Merk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php while ($baris = mysqli_fetch_assoc($hasil)): ?>
        <tr>
            <td><?= e($baris['nama_produk']) ?></td>
            <td><?= e($baris['nama_kategori']) ?></td>
            <td><?= e($baris['merk'] ?? '-') ?></td>
            <td>Rp <?= e(number_format((float) $baris['harga'], 0, ',', '.')) ?></td>
            <td><?= e($baris['stok']) ?></td>
            <td>
                <a href="edit.php?id=<?= e($baris['id_produk']) ?>">Edit</a>

                <form method="post" action="hapus.php" style="display: inline;">
                    <input type="hidden" name="id" value="<?= e($baris['id_produk']) ?>">
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php if ($total_produk === 0): ?>
        <p>Belum ada produk.</p>
    <?php endif; ?>

    <?php if ($total_halaman > 1): ?>
        <p>
            <?php if ($halaman > 1): ?>
                <a href="?page=<?= $halaman - 1 ?>"> &laquo; Sebelumnya </a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                <?php if ($i == $halaman): ?>
                    <strong>[<?= $i ?>]</strong>
                <?php else: ?>
                    <a href="?page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($halaman < $total_halaman): ?>
                <a href="?page=<?= $halaman + 1 ?>"> Berikutnya &raquo; </a>
            <?php endif; ?>
        </p>
    <?php endif; ?>

</body>
</html>

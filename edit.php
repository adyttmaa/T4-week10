<?php
require_once 'config/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$pesan = '';

$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = :id");
$stmt->execute(['id' => $id]);
$produk = $stmt->fetch();

if (!$produk) {
    die("Produk tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama_barang']);
    $kategori = trim($_POST['kategori']);
    $jumlah   = $_POST['jumlah'];
    $harga    = $_POST['harga'];
    $lokasi   = trim($_POST['lokasi']);

    if (!empty($nama) && !empty($kategori)) {
        $sql = "UPDATE barang SET nama_barang = :nama, kategori = :kategori, jumlah = :jumlah, harga = :harga, lokasi = :lokasi WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nama' => $nama,
            ':kategori' => $kategori,
            ':jumlah' => $jumlah,
            ':harga' => $harga,
            ':lokasi' => $lokasi,
            ':id' => $id
        ]);

        header("Location: index.php?pesan=edit_sukses");
        exit;
    } else {
        $pesan = "Nama Barang dan Kategori wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 600px;">
    <h2>Edit Produk</h2>

    <?php if ($pesan): ?>
        <div class="alert alert-danger"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" 
                   value="<?= htmlspecialchars($produk['nama_barang']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" 
                   value="<?= htmlspecialchars($produk['kategori']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" 
                   value="<?= $produk['jumlah'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Harga Satuan</label>
            <input type="number" name="harga" class="form-control" 
                   value="<?= $produk['harga'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" 
                   value="<?= htmlspecialchars($produk['lokasi']) ?>">
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
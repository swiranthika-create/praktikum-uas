<?php
session_start();
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
require_once 'classes.php';

$inventaris = new BarangKelontong();

if (!isset($_GET['id'])) {
    header("Location: inventaris.php"); exit;
}

$id = $_GET['id'];
$dataBarang = $inventaris->tampilkanSatuBarang($id);

if (!$dataBarang) {
    header("Location: inventaris.php"); exit;
}

if (isset($_POST['update'])) {
    $inventaris->editBarang($id, $_POST['kode'], $_POST['nama'], $_POST['stok'], $_POST['harga']);
    header("Location: inventaris.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang | Sistem Toko</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="app-body">
    <div class="login-glass-card" style="max-width: 460px;">
        <div class="login-header">
            <div class="avatar-circle login-icon" style="background-color: #3b82f6;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            </div>
            <h2>Edit Data Barang</h2>
            <p>Perbarui informasi produk di bawah ini</p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode" value="<?= htmlspecialchars($dataBarang['kode_barang']) ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($dataBarang['nama_barang']) ?>" required>
            </div>
            <div class="form-group">
                <label>Jumlah Stok Terkini</label>
                <input type="number" name="stok" min="0" value="<?= $dataBarang['stok'] ?>" required>
            </div>
            <div class="form-group" style="margin-bottom: 25px;">
                <label>Harga Satuan (Rp)</label>
                <input type="number" name="harga" min="0" value="<?= $dataBarang['harga'] ?>" required>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <a href="inventaris.php" class="btn-secondary w-full" style="padding: 12px; display: inline-block; text-align: center;">Batal</a>
                <button type="submit" name="update" class="btn-primary w-full" style="padding: 12px; font-size: 0.95rem;">Perbarui Data</button>
            </div>
        </form>
    </div>
</body>
</html>
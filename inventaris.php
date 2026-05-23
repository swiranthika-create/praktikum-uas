<?php
session_start();
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
require_once 'classes.php';

$inventaris = new BarangKelontong();

$nama_pekerja = 'Sendhu Wiranthika';
$role_pekerja = '(Admin)';

if (isset($_POST['tambah'])) {
    $inventaris->tambahBarang($_POST['kode'], $_POST['nama'], $_POST['stok'], $_POST['harga']);
    header("Location: inventaris.php"); exit;
}

if (isset($_POST['update'])) {
    $inventaris->editBarang($_POST['id'], $_POST['kode'], $_POST['nama'], $_POST['stok'], $_POST['harga']);
    header("Location: inventaris.php"); exit;
}

$dataBarang = $inventaris->tampilkanSemua();

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
if ($keyword !== '') {
    $dataBarang = array_filter($dataBarang, function($row) use ($keyword) {
        $nama_cocok = strpos(strtolower($row['nama_barang']), strtolower($keyword)) !== false;
        $kode_cocok = strpos(strtolower($row['kode_barang']), strtolower($keyword)) !== false;
        return $nama_cocok || $kode_cocok;
    });
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris | Sistem Toko</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="app-body">
    <div class="glass-container">
        
        <aside class="sidebar">
            <div class="user-profile">
                <div class="avatar-img">
                    <div class="avatar-circle">S</div>
                </div>
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($nama_pekerja) ?></div>
                    <div class="user-role"><?= htmlspecialchars($role_pekerja) ?></div>
                </div>
            </div>

            <nav class="nav-menu">
                <a href="index.php" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    Dasbor
                </a>
                <a href="inventaris.php" class="nav-item active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    Inventaris
                </a>
            </nav>

            <div class="nav-bottom">
                <div class="nav-item" style="cursor: default; opacity: 0.6; pointer-events: none;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    Pengaturan
                </div>
                <a href="logout.php" class="nav-item text-danger-nav">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Keluar
                </a>
            </div>
        </aside>

        <main class="main-content">
            <div class="header-action">
                <h1 class="page-title">Laporan Ketersediaan Stok</h1>
                <div class="action-right">
                    <form method="GET" action="inventaris.php" class="search-bar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input type="text" name="keyword" placeholder="Cari produk..." value="<?= htmlspecialchars($keyword) ?>" autocomplete="off">
                    </form>
                    <button class="btn-primary" onclick="bukaModalTambah()">
                        + Tambah Barang
                    </button>
                </div>
            </div>

            <div class="table-card">
                <table class="inventory-table">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%">Kode Produk</th>
                            <th width="27%">Nama Produk</th>
                            <th width="8%" class="text-center">Stok</th>
                            <th width="12%" class="text-center">Status</th>
                            <th width="14%" class="text-right">Harga</th>
                            <th width="14%" class="text-right">Total</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($dataBarang)): ?>
                            <tr>
                                <td class="text-center">-</td>
                                <td>-</td>
                                <td>-</td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                                <td class="text-right">-</td>
                                <td class="text-right">-</td>
                                <td class="text-center">-</td>
                            </tr>
                        <?php else: $no=1; foreach($dataBarang as $row): 
                            $stok = $row['stok'];
                            $harga = $row['harga'];
                            $total = $stok * $harga;

                            if ($stok <= 0) { $badge = "badge-kritis"; $status = "Stok Habis"; }
                            elseif ($stok <= 10) { $badge = "badge-rendah"; $status = "Stok Rendah"; }
                            else { $badge = "badge-aman"; $status = "Tersedia"; }
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="font-medium text-dark"><?= htmlspecialchars($row['kode_barang']) ?></td>
                            <td>
                                <div class="product-name-col">
                                    <span class="p-name"><?= htmlspecialchars($row['nama_barang']) ?></span>
                                </div>
                            </td>
                            <td class="text-center font-bold text-dark"><?= $stok ?></td>
                            <td class="text-center"><span class="status-badge <?= $badge ?>"><?= $status ?></span></td>
                            <td class="text-right">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                            <td class="text-right font-bold text-dark">Rp <?= number_format($total, 0, ',', '.') ?></td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <a href="#" class="btn-icon" title="Edit" onclick="bukaModalEdit(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['kode_barang'])) ?>', '<?= htmlspecialchars(addslashes($row['nama_barang'])) ?>', <?= $row['stok'] ?>, <?= $row['harga'] ?>); return false;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </a>
                                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-icon text-danger" title="Hapus" onclick="return confirm('Hapus data ini?')">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="modalTambah" class="modal-backdrop">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3>Tambah Barang Baru</h3>
                <button type="button" class="btn-close" onclick="tutupModalTambah()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="tambah" value="1">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input type="text" name="kode" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Stok Awal</label>
                        <input type="number" name="stok" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan (Rp)</label>
                        <input type="number" name="harga" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="tutupModalTambah()">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEdit" class="modal-backdrop">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3>Edit Data Barang</h3>
                <button type="button" class="btn-close" onclick="tutupModalEdit()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="update" value="1">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input type="text" name="kode" id="edit_kode" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" id="edit_nama" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Stok Terkini</label>
                        <input type="number" name="stok" id="edit_stok" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan (Rp)</label>
                        <input type="number" name="harga" id="edit_harga" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="tutupModalEdit()">Batal</button>
                    <button type="submit" class="btn-primary">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalTambah() { document.getElementById('modalTambah').style.display = 'flex'; }
        function tutupModalTambah() { document.getElementById('modalTambah').style.display = 'none'; }

        function bukaModalEdit(id, kode, nama, stok, harga) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_kode').value = kode;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_stok').value = stok;
            document.getElementById('edit_harga').value = harga;
            document.getElementById('modalEdit').style.display = 'flex';
        }
        function tutupModalEdit() { document.getElementById('modalEdit').style.display = 'none'; }
    </script>
</body>
</html>
<?php
session_start();
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
require_once 'classes.php';

$inventaris = new BarangKelontong();
$user = $_SESSION['user'];

// Identitas Pekerja Tetap Sesuai Desain UI
$nama_pekerja = 'Sendhu Wiranthika';
$role_pekerja = '(Admin)';

// Mengambil data produk dan log riwayat dari database
$dataBarang = $inventaris->tampilkanSemua();
$dataLog = $inventaris->tampilkanLog();

// Logika Perhitungan Kotak Ringkasan Dinamis
if (empty($dataBarang)) {
    $total_produk = '-';
    $stok_rendah = '-';
    $stok_habis = '-';
} else {
    $total_produk = count($dataBarang);
    $stok_rendah = 0;
    $stok_habis = 0;

    foreach ($dataBarang as $row) {
        if ($row['stok'] <= 0) {
            $stok_habis++;
        } elseif ($row['stok'] <= 10) {
            $stok_rendah++;
        }
    }
}

// Fungsi internal untuk menghitung waktu relatif log aktivitas
function selisihWaktu($timestamp) {
    $selisih = time() - strtotime($timestamp);
    if ($selisih < 60) {
        return "Baru saja";
    }
    $menit = round($selisih / 60);
    if ($menit < 60) {
        return $menit . " menit yang lalu";
    }
    $jam = round($selisih / 3600);
    if ($jam < 24) {
        return $jam . " jam yang lalu";
    }
    return date('d M Y, H:i', strtotime($timestamp));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Ringkasan | Sistem Toko</title>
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
                <a href="index.php" class="nav-item active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    Dasbor
                </a>
                <a href="inventaris.php" class="nav-item">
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
            <h1 class="page-title">Dasbor Ringkasan Inventaris</h1>

            <div class="summary-grid">
                <div class="summary-card active-card">
                    <div class="card-icon bg-blue">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="#3b82f6"><path d="M12 2L2 7l10 5 10-5-10-5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
                    </div>
                    <div class="card-info">
                        <p>Total Produk</p>
                        <h3><?= $total_produk ?></h3>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="card-icon bg-yellow">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="#eab308"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0zM12 9v4m0 4h.01" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <div class="card-info">
                        <p>Produk Stok Rendah</p>
                        <h3><?= $stok_rendah ?></h3>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="card-icon bg-red">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="#ef4444"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0zM12 9v4m0 4h.01" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
                    </div>
                    <div class="card-info">
                        <p>Produk Stok Habis</p>
                        <h3><?= $stok_habis ?></h3>
                    </div>
                </div>
            </div>

            <div class="bottom-grid">
                <div class="widget-box">
                    <h4>Log Aktivitas Terbaru</h4>
                    <div class="activity-list">
                        <?php if(empty($dataLog)): ?>
                            <div class="activity-item">
                                <span class="desc" style="font-style: italic; color: #9ca3af;">- Belum ada aktivitas yang terekam dalam sistem.</span>
                            </div>
                        <?php else: 
                            $totalLog = count($dataLog);
                            $counter = 0;
                            foreach($dataLog as $log): 
                                $counter++;
                        ?>
                            <div class="activity-item">
                                <span class="time"><?= selisihWaktu($log['waktu']) ?>:</span>
                                <span class="desc"><?= htmlspecialchars($log['aktivitas']) ?></span>
                            </div>
                            <?php if($counter < $totalLog): ?><hr><?php endif; ?>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
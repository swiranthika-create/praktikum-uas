<?php
session_start();
require_once 'classes.php';

// Jika sudah login, langsung arahkan ke Dasbor
if(isset($_SESSION['user'])) header("Location: index.php");

$auth = new Auth();
$error = '';

if(isset($_POST['login'])) {
    $user = $auth->login($_POST['username'], $_POST['password']);
    if($user) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Inventaris</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="app-body">
    <div class="login-glass-card">
        <div class="login-header">
            <div class="avatar-circle login-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            </div>
            <h2>Sistem Inventaris Toko Kelontong</h2>
        </div>
        
        <?php if($error): ?>
            <div class="alert-error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username..." required autocomplete="off">
            </div>
            <div class="form-group" style="margin-bottom: 25px;">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password..." required>
            </div>
            <button type="submit" name="login" class="btn-primary w-full btn-large" style="text-align: center;">Masuk</button>
        </form>
    </div>
</body>
</html>
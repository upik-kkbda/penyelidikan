<?php
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Jika sudah log masuk, redirect terus
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$error = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'sila_log_masuk')  $error = 'Sila log masuk untuk meneruskan.';
    if ($_GET['msg'] === 'akses_ditolak')   $error = 'Anda tidak mempunyai akses ke halaman tersebut.';
    if ($_GET['msg'] === 'log_keluar')      $error = '';
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk — Sistem Pengurusan Penyelidikan KKBDA</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="login-wrap">
    <div class="login-box">
        <div class="login-logo">
            <h1>KKBDA Research</h1>
            <p>Kolej Komuniti Bandar Darulaman<br>Sistem Pengurusan Kertas Kajian & Penyelidikan</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'log_keluar'): ?>
            <div class="alert alert-success">Anda telah berjaya log keluar.</div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/auth/login.php" method="POST">
            <div class="form-group">
                <label for="emel">Emel <span class="required">*</span></label>
                <input type="email" id="emel" name="emel" class="form-control"
                       placeholder="nama@kkbda.edu.my" required autofocus>
            </div>
            <div class="form-group">
                <label for="kata_laluan">Kata Laluan <span class="required">*</span></label>
                <input type="password" id="kata_laluan" name="kata_laluan" class="form-control"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:11px;">
                Log Masuk
            </button>
        </form>

        <p class="text-muted text-center mt-16" style="font-size:12px;">
            Hubungi UPIK jika anda menghadapi masalah log masuk.
        </p>
    </div>
</div>
</body>
</html>

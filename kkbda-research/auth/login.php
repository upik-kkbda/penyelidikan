<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$emel        = trim($_POST['emel'] ?? '');
$kata_laluan = $_POST['kata_laluan'] ?? '';

if (!$emel || !$kata_laluan) {
    header('Location: ' . BASE_URL . '/index.php?msg=sila_log_masuk');
    exit;
}

$stmt = $conn->prepare("SELECT id, nama, no_staf, emel, kata_laluan, peranan, jabatan FROM users WHERE emel = ?");
$stmt->bind_param("s", $emel);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($kata_laluan, $user['kata_laluan'])) {
    header('Location: ' . BASE_URL . '/index.php?msg=gagal&error=' . urlencode('Emel atau kata laluan tidak sah.'));
    exit;
}

// Simpan maklumat pengguna dalam sesi
$_SESSION['user_id']  = $user['id'];
$_SESSION['nama']     = $user['nama'];
$_SESSION['no_staf']  = $user['no_staf'];
$_SESSION['emel']     = $user['emel'];
$_SESSION['peranan']  = $user['peranan'];
$_SESSION['jabatan']  = $user['jabatan'];

// Redirect mengikut peranan
switch ($user['peranan']) {
    case 'kupik':
        header('Location: ' . BASE_URL . '/kupik/dashboard.php');
        break;
    case 'pengarah':
        header('Location: ' . BASE_URL . '/pengarah/dashboard.php');
        break;
    default: // pensyarah
        header('Location: ' . BASE_URL . '/pensyarah/semak_status.php');
        break;
}
exit;

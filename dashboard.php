<?php
require_once __DIR__ . '/config/constants.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

switch ($_SESSION['peranan']) {
    case 'kupik':     header('Location: ' . BASE_URL . '/kupik/dashboard.php');     break;
    case 'pengarah':  header('Location: ' . BASE_URL . '/pengarah/dashboard.php');  break;
    default:          header('Location: ' . BASE_URL . '/pensyarah/semak_status.php'); break;
}
exit;

<?php
/**
 * session_check.php
 * Disertakan di setiap halaman yang memerlukan log masuk.
 * Gunakan: require_once __DIR__ . '/../auth/session_check.php';
 *
 * Parameter pilihan:
 *   $allowed_roles — array peranan yang dibenarkan, contoh: ['kupik', 'pengarah']
 *                    Jika tidak ditetapkan, semua peranan yang telah log masuk dibenarkan.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php?msg=sila_log_masuk');
    exit;
}

// Semak peranan jika $allowed_roles ditetapkan oleh halaman pemanggil
if (!empty($allowed_roles) && !in_array($_SESSION['peranan'], $allowed_roles)) {
    header('Location: ' . BASE_URL . '/index.php?msg=akses_ditolak');
    exit;
}

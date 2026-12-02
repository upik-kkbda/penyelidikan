<?php
if (session_status() === PHP_SESSION_NONE) session_start();
session_unset();
session_destroy();

require_once __DIR__ . '/../config/constants.php';
header('Location: ' . BASE_URL . '/index.php?msg=log_keluar');
exit;

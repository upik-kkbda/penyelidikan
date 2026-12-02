<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['kupik'];
require_once __DIR__ . '/../auth/session_check.php';

$id = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];

$stmt = $conn->prepare("UPDATE kajian_selesai SET disahkan_oleh=?, tarikh_sahkan=NOW() WHERE id=? AND disahkan_oleh IS NULL");
$stmt->bind_param("ii", $uid, $id);
$stmt->execute();
$stmt->close();

set_flash('Kajian berjaya disahkan.', 'success');
header('Location: ' . BASE_URL . '/kupik/rekod_kajian.php');
exit;

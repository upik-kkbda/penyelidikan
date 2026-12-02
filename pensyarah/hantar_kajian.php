<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['pensyarah'];
require_once __DIR__ . '/../auth/session_check.php';

$uid = $_SESSION['user_id'];
$pid = (int)($_GET['id'] ?? 0);

// Sahkan permohonan milik pemohon dan diluluskan
$stmt = $conn->prepare(
    "SELECT p.id, p.tajuk_kajian,
            (SELECT COUNT(*) FROM kajian_selesai WHERE permohonan_id = p.id) AS sudah_hantar
     FROM permohonan p
     WHERE p.id = ? AND p.user_id = ? AND p.status = 'diluluskan'"
);
$stmt->bind_param("ii", $pid, $uid);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$p) {
    set_flash('Permohonan tidak ditemui atau belum diluluskan.', 'danger');
    header('Location: ' . BASE_URL . '/pensyarah/semak_status.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['fail_kajian']) || $_FILES['fail_kajian']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Sila pilih fail PDF untuk dimuat naik.';
    } else {
        $file   = $_FILES['fail_kajian'];
        $ext    = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $size   = $file['size'];

        if ($ext !== 'pdf') {
            $error = 'Hanya fail PDF dibenarkan.';
        } elseif ($size > MAX_UPLOAD_SIZE) {
            $error = 'Saiz fail melebihi had maksimum (10MB).';
        } else {
            $nama_fail = 'kajian_' . $pid . '_' . time() . '.pdf';
            $dest      = UPLOAD_PATH . '/kajian/' . $nama_fail;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $stmt2 = $conn->prepare(
                    "INSERT INTO kajian_selesai (permohonan_id, nama_fail) VALUES (?, ?)"
                );
                $stmt2->bind_param("is", $pid, $nama_fail);
                $stmt2->execute();
                $stmt2->close();

                set_flash('Kajian berjaya diserahkan kepada UPIK. Terima kasih!', 'success');
                header('Location: ' . BASE_URL . '/pensyarah/semak_status.php');
                exit;
            } else {
                $error = 'Ralat semasa muat naik fail. Sila cuba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hantar Kajian Selesai — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('pensyarah'); topbar('Hantar Kajian Selesai', 'Muat naik salinan kajian anda ke UPIK'); ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($p['sudah_hantar'] > 0): ?>
    <div class="alert alert-warning">
        Anda telah menghantar kajian untuk permohonan ini sebelum ini. Muat naik semula akan menambah salinan baru.
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-title">Maklumat Kajian</div>
    <div class="form-group">
        <label>Tajuk Kajian</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($p['tajuk_kajian']) ?>" readonly>
    </div>
</div>

<div class="card">
    <div class="card-title">Muat Naik Kajian (PDF)</div>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label>Fail Kajian (PDF) <span class="required">*</span></label>
            <input type="file" name="fail_kajian" class="form-control" accept=".pdf" required>
            <div class="form-hint">Hanya fail PDF. Saiz maksimum: 10MB.</div>
        </div>
        <div class="flex-gap">
            <button type="submit" class="btn btn-primary">Hantar Kajian</button>
            <a href="<?= BASE_URL ?>/pensyarah/semak_status.php" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php layout_end(); ?>
</body>
</html>

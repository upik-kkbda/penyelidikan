<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['pensyarah'];
require_once __DIR__ . '/../auth/session_check.php';

$uid = $_SESSION['user_id'];
$id  = (int)($_GET['id'] ?? 0);

// Pastikan permohonan ini milik pemohon dan berstatus ditolak
$stmt = $conn->prepare(
    "SELECT * FROM permohonan WHERE id = ? AND user_id = ? AND status IN ('ditolak_kupik','ditolak_pengarah')"
);
$stmt->bind_param("ii", $id, $uid);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$p) {
    set_flash('Permohonan tidak ditemui atau tidak boleh diedit.', 'danger');
    header('Location: ' . BASE_URL . '/pensyarah/semak_status.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tajuk         = trim($_POST['tajuk_kajian']       ?? '');
    $objektif      = trim($_POST['objektif']           ?? '');
    $kaedah        = trim($_POST['kaedah_kajian']      ?? '');
    $bil_responden = (int)($_POST['bil_responden']     ?? 0);
    $mkl_responden = trim($_POST['maklumat_responden'] ?? '');
    $tarikh_mula   = $_POST['tarikh_mula']             ?? '';
    $tarikh_tamat  = $_POST['tarikh_tamat']            ?? '';

    if (!$tajuk || !$objektif || !$kaedah || !$bil_responden || !$mkl_responden || !$tarikh_mula || !$tarikh_tamat) {
        $error = 'Sila lengkapkan semua medan yang bertanda (*).';
    } elseif ($tarikh_tamat < $tarikh_mula) {
        $error = 'Tarikh tamat tidak boleh lebih awal dari tarikh mula.';
    } else {
        $stmt = $conn->prepare(
            "UPDATE permohonan SET
                tajuk_kajian=?, objektif=?, kaedah_kajian=?, bil_responden=?,
                maklumat_responden=?, tarikh_mula=?, tarikh_tamat=?,
                status='menunggu_semakan', komen_kupik=NULL, komen_pengarah=NULL
             WHERE id=? AND user_id=?"
        );
        $stmt->bind_param("sssississi", $tajuk, $objektif, $kaedah, $bil_responden, $mkl_responden, $tarikh_mula, $tarikh_tamat, $id, $uid);

        if ($stmt->execute()) {
            set_flash('Permohonan berjaya dikemaskini dan dihantar semula untuk semakan.', 'success');
            header('Location: ' . BASE_URL . '/pensyarah/semak_status.php');
            exit;
        } else {
            $error = 'Ralat sistem. Sila cuba lagi.';
        }
        $stmt->close();
    }
}

// Guna nilai POST jika ada (selepas ralat), atau nilai asal dari DB
$v = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $p;
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Permohonan — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('pensyarah'); topbar('Edit Permohonan', 'Kemaskini dan hantar semula permohonan anda'); ?>

<?php if ($p['status'] === 'ditolak_kupik' && $p['komen_kupik']): ?>
    <div class="alert alert-warning">
        <strong>Sebab penolakan KUPIK:</strong> <?= htmlspecialchars($p['komen_kupik']) ?>
    </div>
<?php elseif ($p['status'] === 'ditolak_pengarah' && $p['komen_pengarah']): ?>
    <div class="alert alert-warning">
        <strong>Sebab penolakan Pengarah:</strong> <?= htmlspecialchars($p['komen_pengarah']) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="card">
        <div class="card-title">Maklumat Kajian</div>

        <div class="form-group">
            <label>Tajuk Kajian <span class="required">*</span></label>
            <input type="text" name="tajuk_kajian" class="form-control"
                   value="<?= htmlspecialchars($v['tajuk_kajian'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Objektif Kajian <span class="required">*</span></label>
            <textarea name="objektif" class="form-control" rows="4" required><?= htmlspecialchars($v['objektif'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Kaedah Kajian <span class="required">*</span></label>
            <textarea name="kaedah_kajian" class="form-control" rows="3" required><?= htmlspecialchars($v['kaedah_kajian'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div>
                <div class="form-group">
                    <label>Tarikh Mula <span class="required">*</span></label>
                    <input type="date" name="tarikh_mula" class="form-control"
                           value="<?= htmlspecialchars($v['tarikh_mula'] ?? '') ?>" required>
                </div>
            </div>
            <div>
                <div class="form-group">
                    <label>Tarikh Tamat <span class="required">*</span></label>
                    <input type="date" name="tarikh_tamat" class="form-control"
                           value="<?= htmlspecialchars($v['tarikh_tamat'] ?? '') ?>" required>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Maklumat Responden</div>

        <div class="form-row">
            <div>
                <div class="form-group">
                    <label>Bilangan Responden <span class="required">*</span></label>
                    <input type="number" name="bil_responden" class="form-control" min="1"
                           value="<?= htmlspecialchars($v['bil_responden'] ?? '') ?>" required>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Maklumat Responden <span class="required">*</span></label>
            <textarea name="maklumat_responden" class="form-control" rows="3" required><?= htmlspecialchars($v['maklumat_responden'] ?? '') ?></textarea>
        </div>
    </div>

    <div class="flex-gap mt-8">
        <button type="submit" class="btn btn-primary">Hantar Semula</button>
        <a href="<?= BASE_URL ?>/pensyarah/semak_status.php" class="btn btn-outline">Batal</a>
    </div>
</form>

<?php layout_end(); ?>
</body>
</html>

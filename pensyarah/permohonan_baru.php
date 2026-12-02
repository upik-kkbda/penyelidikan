<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['pensyarah'];
require_once __DIR__ . '/../auth/session_check.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tajuk             = trim($_POST['tajuk_kajian']       ?? '');
    $objektif          = trim($_POST['objektif']           ?? '');
    $kaedah            = trim($_POST['kaedah_kajian']      ?? '');
    $bil_responden     = (int)($_POST['bil_responden']     ?? 0);
    $mkl_responden     = trim($_POST['maklumat_responden'] ?? '');
    $tarikh_mula       = $_POST['tarikh_mula']             ?? '';
    $tarikh_tamat      = $_POST['tarikh_tamat']            ?? '';

    if (!$tajuk || !$objektif || !$kaedah || !$bil_responden || !$mkl_responden || !$tarikh_mula || !$tarikh_tamat) {
        $error = 'Sila lengkapkan semua medan yang bertanda (*).';
    } elseif ($tarikh_tamat < $tarikh_mula) {
        $error = 'Tarikh tamat tidak boleh lebih awal dari tarikh mula.';
    } else {
        $uid  = $_SESSION['user_id'];
        $stmt = $conn->prepare(
            "INSERT INTO permohonan
             (user_id, tajuk_kajian, objektif, kaedah_kajian, bil_responden, maklumat_responden, tarikh_mula, tarikh_tamat, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'menunggu_semakan')"
        );
        $stmt->bind_param("isssisss", $uid, $tajuk, $objektif, $kaedah, $bil_responden, $mkl_responden, $tarikh_mula, $tarikh_tamat);

        if ($stmt->execute()) {
            set_flash('Permohonan berjaya dihantar dan sedang menunggu semakan KUPIK.', 'success');
            header('Location: ' . BASE_URL . '/pensyarah/semak_status.php');
            exit;
        } else {
            $error = 'Ralat sistem. Sila cuba lagi.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Baru — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('pensyarah'); topbar('Borang Permohonan Kajian', 'Kategori I — Penyelidik & Responden dari institusi yang sama'); ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-title">Maklumat Penyelidik</div>
    <div class="form-row">
        <div>
            <div class="form-group">
                <label>Nama Penyelidik</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['nama']) ?>" readonly>
            </div>
        </div>
        <div>
            <div class="form-group">
                <label>No. Staf</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['no_staf']) ?>" readonly>
            </div>
        </div>
    </div>
    <div class="form-row">
        <div>
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['jabatan']) ?>" readonly>
            </div>
        </div>
        <div>
            <div class="form-group">
                <label>Institusi</label>
                <input type="text" class="form-control" value="Kolej Komuniti Bandar Darulaman" readonly>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="">
    <div class="card">
        <div class="card-title">Maklumat Kajian</div>

        <div class="form-group">
            <label>Tajuk Kajian <span class="required">*</span></label>
            <input type="text" name="tajuk_kajian" class="form-control"
                   value="<?= htmlspecialchars($_POST['tajuk_kajian'] ?? '') ?>"
                   placeholder="Masukkan tajuk kajian penyelidikan" required>
        </div>

        <div class="form-group">
            <label>Objektif Kajian <span class="required">*</span></label>
            <textarea name="objektif" class="form-control" rows="4"
                      placeholder="Nyatakan objektif-objektif kajian anda" required><?= htmlspecialchars($_POST['objektif'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Kaedah Kajian <span class="required">*</span></label>
            <textarea name="kaedah_kajian" class="form-control" rows="3"
                      placeholder="Contoh: Kuantitatif — soal selidik, Kualitatif — temu bual" required><?= htmlspecialchars($_POST['kaedah_kajian'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div>
                <div class="form-group">
                    <label>Tarikh Mula Kajian <span class="required">*</span></label>
                    <input type="date" name="tarikh_mula" class="form-control"
                           value="<?= htmlspecialchars($_POST['tarikh_mula'] ?? '') ?>" required>
                </div>
            </div>
            <div>
                <div class="form-group">
                    <label>Tarikh Tamat Kajian <span class="required">*</span></label>
                    <input type="date" name="tarikh_tamat" class="form-control"
                           value="<?= htmlspecialchars($_POST['tarikh_tamat'] ?? '') ?>" required>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Maklumat Responden</div>
        <p class="text-muted mb-16" style="font-size:13px;">
            <strong>Kategori I:</strong> Responden mestilah dari Politeknik / Kolej Komuniti yang sama (KKBDA).
        </p>

        <div class="form-row">
            <div>
                <div class="form-group">
                    <label>Bilangan Responden <span class="required">*</span></label>
                    <input type="number" name="bil_responden" class="form-control" min="1"
                           value="<?= htmlspecialchars($_POST['bil_responden'] ?? '') ?>"
                           placeholder="Contoh: 50" required>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Maklumat Responden <span class="required">*</span></label>
            <textarea name="maklumat_responden" class="form-control" rows="3"
                      placeholder="Contoh: Pensyarah dari semua jabatan di KKBDA, Pelajar semester 3 program IT" required><?= htmlspecialchars($_POST['maklumat_responden'] ?? '') ?></textarea>
            <div class="form-hint">Huraikan jawatan, jabatan atau ciri-ciri responden.</div>
        </div>
    </div>

    <div class="flex-gap mt-8">
        <button type="submit" class="btn btn-primary">Hantar Permohonan</button>
        <a href="<?= BASE_URL ?>/pensyarah/semak_status.php" class="btn btn-outline">Batal</a>
    </div>
</form>

<?php layout_end(); ?>
</body>
</html>

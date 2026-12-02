<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['kupik'];
require_once __DIR__ . '/../auth/session_check.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT p.*, u.nama, u.no_staf, u.jabatan, u.emel
     FROM permohonan p
     JOIN users u ON u.id = p.user_id
     WHERE p.id = ? AND p.status = 'menunggu_semakan'"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$p) {
    set_flash('Permohonan tidak ditemui atau telah diproses.', 'danger');
    header('Location: ' . BASE_URL . '/kupik/senarai_permohonan.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tindakan = $_POST['tindakan'] ?? '';
    $komen    = trim($_POST['komen'] ?? '');

    if (!in_array($tindakan, ['sokong', 'tolak'])) {
        $error = 'Sila pilih tindakan yang sah.';
    } elseif ($tindakan === 'tolak' && !$komen) {
        $error = 'Sila berikan sebab penolakan dalam ruang komen.';
    } else {
        $status_baru = ($tindakan === 'sokong') ? 'disokong' : 'ditolak_kupik';

        $stmt = $conn->prepare(
            "UPDATE permohonan SET status=?, komen_kupik=? WHERE id=?"
        );
        $stmt->bind_param("ssi", $status_baru, $komen, $id);

        if ($stmt->execute()) {
            $msg = ($tindakan === 'sokong')
                ? 'Permohonan berjaya disokong dan telah dihantar kepada Pengarah untuk kelulusan.'
                : 'Permohonan telah ditolak dan pemohon perlu membuat pembetulan.';
            set_flash($msg, 'success');
            header('Location: ' . BASE_URL . '/kupik/senarai_permohonan.php');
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
    <title>Semak Permohonan — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('kupik'); topbar('Semak Permohonan', 'Beri sokongan atau tolak permohonan'); ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-title">Maklumat Pemohon</div>
    <div class="form-row">
        <div>
            <div class="form-group">
                <label>Nama Pemohon</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($p['nama']) ?>" readonly>
            </div>
        </div>
        <div>
            <div class="form-group">
                <label>No. Staf</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($p['no_staf']) ?>" readonly>
            </div>
        </div>
    </div>
    <div class="form-row">
        <div>
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($p['jabatan']) ?>" readonly>
            </div>
        </div>
        <div>
            <div class="form-group">
                <label>Emel</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($p['emel']) ?>" readonly>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title">Butiran Kajian</div>

    <div class="form-group">
        <label>Tajuk Kajian</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($p['tajuk_kajian']) ?>" readonly>
    </div>
    <div class="form-group">
        <label>Objektif Kajian</label>
        <textarea class="form-control" rows="4" readonly><?= htmlspecialchars($p['objektif']) ?></textarea>
    </div>
    <div class="form-group">
        <label>Kaedah Kajian</label>
        <textarea class="form-control" rows="3" readonly><?= htmlspecialchars($p['kaedah_kajian']) ?></textarea>
    </div>
    <div class="form-row">
        <div>
            <div class="form-group">
                <label>Tarikh Mula</label>
                <input type="text" class="form-control" value="<?= date('d/m/Y', strtotime($p['tarikh_mula'])) ?>" readonly>
            </div>
        </div>
        <div>
            <div class="form-group">
                <label>Tarikh Tamat</label>
                <input type="text" class="form-control" value="<?= date('d/m/Y', strtotime($p['tarikh_tamat'])) ?>" readonly>
            </div>
        </div>
    </div>
    <div class="form-row">
        <div>
            <div class="form-group">
                <label>Bilangan Responden</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($p['bil_responden']) ?>" readonly>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label>Maklumat Responden</label>
        <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($p['maklumat_responden']) ?></textarea>
    </div>
</div>

<div class="card">
    <div class="card-title">Keputusan Semakan KUPIK</div>
    <form method="POST" action="">
        <div class="form-group">
            <label>Tindakan <span class="required">*</span></label>
            <div style="display:flex; gap:20px; margin-top:4px;">
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:400;">
                    <input type="radio" name="tindakan" value="sokong" required> Sokong Permohonan
                </label>
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-weight:400;">
                    <input type="radio" name="tindakan" value="tolak"> Tolak Permohonan
                </label>
            </div>
        </div>
        <div class="form-group">
            <label>Komen / Nota <span id="komen-required" style="display:none;" class="required">*</span></label>
            <textarea name="komen" id="komen" class="form-control" rows="3"
                      placeholder="Isi komen jika perlu (wajib jika menolak)"></textarea>
        </div>
        <div class="flex-gap">
            <button type="submit" class="btn btn-primary">Hantar Keputusan</button>
            <a href="<?= BASE_URL ?>/kupik/senarai_permohonan.php" class="btn btn-outline">Kembali</a>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('input[name="tindakan"]').forEach(function(r) {
    r.addEventListener('change', function() {
        var req = document.getElementById('komen-required');
        req.style.display = (this.value === 'tolak') ? 'inline' : 'none';
    });
});
</script>
<?php layout_end(); ?>
</body>
</html>

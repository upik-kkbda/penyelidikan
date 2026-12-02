<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['pensyarah'];
require_once __DIR__ . '/../auth/session_check.php';

$uid = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT p.*, si_surat.nama_fail AS fail_surat, si_borang.nama_fail AS fail_borang
     FROM permohonan p
     LEFT JOIN surat_iringan si_surat ON si_surat.permohonan_id = p.id AND si_surat.jenis = 'surat_iringan'
     LEFT JOIN surat_iringan si_borang ON si_borang.permohonan_id = p.id AND si_borang.jenis = 'borang_permohonan'
     WHERE p.user_id = ?
     ORDER BY p.tarikh_hantar DESC"
);
$stmt->bind_param("i", $uid);
$stmt->execute();
$permohonan_list = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Permohonan — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('pensyarah'); topbar('Status Permohonan Saya'); ?>
<?php flash_message(); ?>

<div class="page-header">
    <div>
        <h1>Permohonan Saya</h1>
        <p>Semak status kesemua permohonan kajian anda</p>
    </div>
    <a href="<?= BASE_URL ?>/pensyarah/permohonan_baru.php" class="btn btn-primary">+ Permohonan Baru</a>
</div>

<?php if (empty($permohonan_list)): ?>
    <div class="card text-center" style="padding:40px;">
        <p class="text-muted">Tiada permohonan lagi.</p>
        <a href="<?= BASE_URL ?>/pensyarah/permohonan_baru.php" class="btn btn-primary mt-16">Hantar Permohonan Pertama</a>
    </div>
<?php else: ?>
    <?php foreach ($permohonan_list as $p): ?>
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
            <div>
                <div style="font-size:15px; font-weight:600;"><?= htmlspecialchars($p['tajuk_kajian']) ?></div>
                <div class="text-muted" style="font-size:12px; margin-top:4px;">
                    Dihantar: <?= date('d/m/Y', strtotime($p['tarikh_hantar'])) ?>
                    &nbsp;|&nbsp; Tempoh: <?= date('d/m/Y', strtotime($p['tarikh_mula'])) ?> — <?= date('d/m/Y', strtotime($p['tarikh_tamat'])) ?>
                </div>
            </div>
            <?= status_badge($p['status']) ?>
        </div>

        <?php if ($p['status'] === 'ditolak_kupik' && $p['komen_kupik']): ?>
            <div class="alert alert-danger mt-16">
                <strong>Komen KUPIK:</strong> <?= htmlspecialchars($p['komen_kupik']) ?>
            </div>
        <?php endif; ?>

        <?php if ($p['status'] === 'ditolak_pengarah' && $p['komen_pengarah']): ?>
            <div class="alert alert-danger mt-16">
                <strong>Komen Pengarah:</strong> <?= htmlspecialchars($p['komen_pengarah']) ?>
            </div>
        <?php endif; ?>

        <?php if ($p['status'] === 'disokong' && $p['komen_kupik']): ?>
            <div class="alert alert-info mt-16">
                <strong>Nota KUPIK:</strong> <?= htmlspecialchars($p['komen_kupik']) ?>
            </div>
        <?php endif; ?>

        <div class="flex-gap mt-16" style="flex-wrap:wrap;">
            <?php if (in_array($p['status'], ['ditolak_kupik', 'ditolak_pengarah'])): ?>
                <a href="<?= BASE_URL ?>/pensyarah/edit_permohonan.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                    ✏ Edit & Hantar Semula
                </a>
            <?php endif; ?>

            <?php if ($p['status'] === 'diluluskan'): ?>
                <?php if ($p['fail_surat']): ?>
                    <a href="<?= BASE_URL ?>/uploads/surat/<?= htmlspecialchars($p['fail_surat']) ?>" target="_blank" class="btn btn-success btn-sm">
                        ⬇ Muat Turun Surat Iringan
                    </a>
                <?php endif; ?>
                <?php if ($p['fail_borang']): ?>
                    <a href="<?= BASE_URL ?>/uploads/surat/<?= htmlspecialchars($p['fail_borang']) ?>" target="_blank" class="btn btn-accent btn-sm">
                        ⬇ Muat Turun Borang Permohonan
                    </a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/pensyarah/hantar_kajian.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">
                    📄 Hantar Kajian Selesai
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php layout_end(); ?>
</body>
</html>

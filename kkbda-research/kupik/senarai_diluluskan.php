<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['kupik'];
require_once __DIR__ . '/../auth/session_check.php';

$stmt = $conn->prepare(
    "SELECT p.*, u.nama, u.no_staf, u.jabatan,
            si_surat.nama_fail AS fail_surat,
            si_borang.nama_fail AS fail_borang
     FROM permohonan p
     JOIN users u ON u.id = p.user_id
     LEFT JOIN surat_iringan si_surat ON si_surat.permohonan_id = p.id AND si_surat.jenis = 'surat_iringan'
     LEFT JOIN surat_iringan si_borang ON si_borang.permohonan_id = p.id AND si_borang.jenis = 'borang_permohonan'
     WHERE p.status = 'diluluskan'
     ORDER BY p.tarikh_kemaskini DESC"
);
$stmt->execute();
$senarai = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Diluluskan — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('kupik'); topbar('Permohonan Diluluskan', 'Jana surat iringan dan borang permohonan PDF'); ?>
<?php flash_message(); ?>

<div class="page-header">
    <div>
        <h1>Permohonan Diluluskan</h1>
        <p><?= count($senarai) ?> permohonan telah diluluskan Pengarah</p>
    </div>
</div>

<?php if (empty($senarai)): ?>
    <div class="card text-center" style="padding:40px;">
        <p class="text-muted">Tiada permohonan yang diluluskan lagi.</p>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pemohon</th>
                        <th>Tajuk Kajian</th>
                        <th>Tarikh Lulus</th>
                        <th>Surat Iringan</th>
                        <th>Borang PDF</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($senarai as $i => $p): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <div><?= htmlspecialchars($p['nama']) ?></div>
                            <div class="text-muted" style="font-size:11px;"><?= htmlspecialchars($p['no_staf']) ?></div>
                        </td>
                        <td><?= htmlspecialchars($p['tajuk_kajian']) ?></td>
                        <td><?= date('d/m/Y', strtotime($p['tarikh_kemaskini'])) ?></td>
                        <td>
                            <?php if ($p['fail_surat']): ?>
                                <a href="<?= BASE_URL ?>/uploads/surat/<?= htmlspecialchars($p['fail_surat']) ?>"
                                   target="_blank" class="btn btn-success btn-sm">⬇ Muat Turun</a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/kupik/jana_dokumen.php?id=<?= $p['id'] ?>&jenis=surat_iringan"
                                   class="btn btn-primary btn-sm">Jana Surat</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($p['fail_borang']): ?>
                                <a href="<?= BASE_URL ?>/uploads/surat/<?= htmlspecialchars($p['fail_borang']) ?>"
                                   target="_blank" class="btn btn-accent btn-sm">⬇ Muat Turun</a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/kupik/jana_dokumen.php?id=<?= $p['id'] ?>&jenis=borang_permohonan"
                                   class="btn btn-outline btn-sm">Jana Borang</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php layout_end(); ?>
</body>
</html>

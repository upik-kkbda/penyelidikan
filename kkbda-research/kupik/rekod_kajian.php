<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['kupik'];
require_once __DIR__ . '/../auth/session_check.php';

$stmt = $conn->query(
    "SELECT ks.*, p.tajuk_kajian, u.nama, u.no_staf
     FROM kajian_selesai ks
     JOIN permohonan p ON p.id = ks.permohonan_id
     JOIN users u ON u.id = p.user_id
     ORDER BY ks.tarikh_serah DESC"
);
$senarai = $stmt->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekod Kajian Selesai — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('kupik'); topbar('Kajian Diserahkan', 'Senarai kajian yang telah diserahkan oleh pemohon'); ?>
<?php flash_message(); ?>

<div class="page-header">
    <div>
        <h1>Kajian Diserahkan</h1>
        <p><?= count($senarai) ?> kajian telah diserahkan</p>
    </div>
</div>

<?php if (empty($senarai)): ?>
    <div class="card text-center" style="padding:40px;">
        <p class="text-muted">Tiada kajian yang diserahkan lagi.</p>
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
                        <th>Tarikh Serah</th>
                        <th>Status</th>
                        <th>Fail</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($senarai as $i => $k): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <div><?= htmlspecialchars($k['nama']) ?></div>
                            <div class="text-muted" style="font-size:11px;"><?= htmlspecialchars($k['no_staf']) ?></div>
                        </td>
                        <td><?= htmlspecialchars($k['tajuk_kajian']) ?></td>
                        <td><?= date('d/m/Y', strtotime($k['tarikh_serah'])) ?></td>
                        <td>
                            <?php if ($k['disahkan_oleh']): ?>
                                <span class="badge badge-diluluskan">Disahkan</span>
                                <div class="text-muted" style="font-size:11px;"><?= date('d/m/Y', strtotime($k['tarikh_sahkan'])) ?></div>
                            <?php else: ?>
                                <span class="badge badge-menunggu">Belum Disahkan</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>/uploads/kajian/<?= htmlspecialchars($k['nama_fail']) ?>"
                               target="_blank" class="btn btn-success btn-sm">⬇ Muat Turun</a>
                        </td>
                        <td>
                            <?php if (!$k['disahkan_oleh']): ?>
                                <a href="<?= BASE_URL ?>/kupik/sahkan_kajian.php?id=<?= $k['id'] ?>"
                                   class="btn btn-primary btn-sm"
                                   onclick="return confirm('Sahkan penerimaan kajian ini?')">Sahkan</a>
                            <?php else: ?>
                                <span class="text-muted">—</span>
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

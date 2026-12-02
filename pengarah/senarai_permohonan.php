<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['pengarah'];
require_once __DIR__ . '/../auth/session_check.php';

$stmt = $conn->prepare(
    "SELECT p.*, u.nama, u.no_staf, u.jabatan
     FROM permohonan p
     JOIN users u ON u.id = p.user_id
     WHERE p.status = 'disokong'
     ORDER BY p.tarikh_kemaskini ASC"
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
    <title>Kelulusan Permohonan — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('pengarah'); topbar('Permohonan Untuk Kelulusan', 'Permohonan yang telah disokong KUPIK'); ?>
<?php flash_message(); ?>

<div class="page-header">
    <div>
        <h1>Senarai Untuk Kelulusan</h1>
        <p><?= count($senarai) ?> permohonan menunggu kelulusan Pengarah</p>
    </div>
</div>

<?php if (empty($senarai)): ?>
    <div class="card text-center" style="padding:40px;">
        <p class="text-muted">Tiada permohonan menunggu kelulusan pada masa ini.</p>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pemohon</th>
                        <th>Jabatan</th>
                        <th>Tajuk Kajian</th>
                        <th>Disokong Pada</th>
                        <th>Tindakan</th>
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
                        <td><?= htmlspecialchars($p['jabatan']) ?></td>
                        <td><?= htmlspecialchars($p['tajuk_kajian']) ?></td>
                        <td><?= date('d/m/Y', strtotime($p['tarikh_kemaskini'])) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/pengarah/kelulusan.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">
                                Semak & Lulus
                            </a>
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

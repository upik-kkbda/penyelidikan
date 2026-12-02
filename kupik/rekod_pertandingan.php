<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['kupik'];
require_once __DIR__ . '/../auth/session_check.php';

$stmt = $conn->query(
    "SELECT t.*, u.nama, u.no_staf, u.jabatan
     FROM pertandingan t
     JOIN users u ON u.id = t.user_id
     ORDER BY t.tarikh DESC"
);
$senarai = $stmt->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekod Pertandingan — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('kupik'); topbar('Rekod Pertandingan', 'Senarai semua pertandingan yang didaftarkan oleh pensyarah'); ?>

<div class="page-header">
    <div>
        <h1>Rekod Pertandingan</h1>
        <p><?= count($senarai) ?> rekod pertandingan</p>
    </div>
</div>

<?php if (empty($senarai)): ?>
    <div class="card text-center" style="padding:40px;">
        <p class="text-muted">Tiada rekod pertandingan lagi.</p>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pensyarah</th>
                        <th>Nama Pertandingan</th>
                        <th>Tarikh</th>
                        <th>Peringkat</th>
                        <th>Keputusan</th>
                        <th>Sijil</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($senarai as $i => $t): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <div><?= htmlspecialchars($t['nama']) ?></div>
                            <div class="text-muted" style="font-size:11px;"><?= htmlspecialchars($t['jabatan']) ?></div>
                        </td>
                        <td><?= htmlspecialchars($t['nama_pertandingan']) ?></td>
                        <td><?= date('d/m/Y', strtotime($t['tarikh'])) ?></td>
                        <td>
                            <?php
                            $peringkat_class = ['institusi' => 'badge-menunggu', 'kebangsaan' => 'badge-disokong', 'antarabangsa' => 'badge-diluluskan'];
                            $cls = $peringkat_class[$t['peringkat']] ?? 'badge-menunggu';
                            ?>
                            <span class="badge <?= $cls ?>"><?= htmlspecialchars(PERINGKAT_LABEL[$t['peringkat']] ?? $t['peringkat']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($t['keputusan']) ?></td>
                        <td>
                            <?php if ($t['nama_fail_sijil']): ?>
                                <a href="<?= BASE_URL ?>/uploads/pertandingan/<?= htmlspecialchars($t['nama_fail_sijil']) ?>"
                                   target="_blank" class="btn btn-success btn-sm">⬇ Lihat</a>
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

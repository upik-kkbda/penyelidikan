<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['pengarah'];
require_once __DIR__ . '/../auth/session_check.php';

// Statistik
$stats = [];
$r = $conn->query("SELECT status, COUNT(*) AS jumlah FROM permohonan GROUP BY status");
while ($row = $r->fetch_assoc()) $stats[$row['status']] = (int)$row['jumlah'];

$menunggu_lulus   = $stats['disokong'] ?? 0;
$total_diluluskan = $stats['diluluskan'] ?? 0;
$total_ditolak    = ($stats['ditolak_kupik'] ?? 0) + ($stats['ditolak_pengarah'] ?? 0);
$total            = array_sum($stats);

$r2 = $conn->query("SELECT COUNT(*) AS j FROM kajian_selesai"); $kajian_selesai = (int)$r2->fetch_assoc()['j'];
$r3 = $conn->query("SELECT COUNT(*) AS j FROM pertandingan");   $total_pertandingan = (int)$r3->fetch_assoc()['j'];

$pertandingan_data = ['institusi' => 0, 'kebangsaan' => 0, 'antarabangsa' => 0];
$r4 = $conn->query("SELECT peringkat, COUNT(*) AS jumlah FROM pertandingan GROUP BY peringkat");
while ($row = $r4->fetch_assoc()) $pertandingan_data[$row['peringkat']] = (int)$row['jumlah'];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengarah — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<?php sidebar_start('pengarah'); topbar('Dashboard Pengarah', 'Ringkasan keseluruhan aktiviti penyelidikan KKBDA'); ?>
<?php flash_message(); ?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Menunggu Kelulusan</div>
        <div class="stat-value" style="color:var(--warning);"><?= $menunggu_lulus ?></div>
        <div class="stat-sub">Perlu kelulusan Pengarah</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Jumlah Diluluskan</div>
        <div class="stat-value" style="color:var(--success);"><?= $total_diluluskan ?></div>
        <div class="stat-sub">Kajian berjalan / selesai</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Jumlah Permohonan</div>
        <div class="stat-value"><?= $total ?></div>
        <div class="stat-sub">Keseluruhan rekod</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kajian Diserahkan</div>
        <div class="stat-value" style="color:#6b21a8;"><?= $kajian_selesai ?></div>
        <div class="stat-sub">Kajian siap diterima UPIK</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Jumlah Pertandingan</div>
        <div class="stat-value" style="color:var(--accent);"><?= $total_pertandingan ?></div>
        <div class="stat-sub">Penyertaan pertandingan</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
    <div class="card">
        <div class="card-title">Status Permohonan Keseluruhan</div>
        <canvas id="chartStatus" height="200"></canvas>
    </div>
    <div class="card">
        <div class="card-title">Pertandingan Mengikut Peringkat</div>
        <canvas id="chartPertandingan" height="200"></canvas>
    </div>
</div>

<?php if ($menunggu_lulus > 0): ?>
<div class="card">
    <div class="alert alert-warning" style="margin:0;">
        <strong>Tindakan Diperlukan:</strong> Terdapat <strong><?= $menunggu_lulus ?></strong> permohonan menunggu kelulusan anda.
        <a href="<?= BASE_URL ?>/pengarah/senarai_permohonan.php" class="btn btn-warning btn-sm" style="margin-left:12px;">Semak Sekarang</a>
    </div>
</div>
<?php endif; ?>

<script>
new Chart(document.getElementById('chartStatus'), {
    type: 'bar',
    data: {
        labels: ['Menunggu Semakan', 'Disokong', 'Diluluskan', 'Ditolak'],
        datasets: [{
            label: 'Bilangan',
            data: [
                <?= $stats['menunggu_semakan'] ?? 0 ?>,
                <?= $stats['disokong'] ?? 0 ?>,
                <?= $stats['diluluskan'] ?? 0 ?>,
                <?= $total_ditolak ?>
            ],
            backgroundColor: ['#f59e0b', '#3b82f6', '#22c55e', '#ef4444'],
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
        plugins: { legend: { display: false } }
    }
});

new Chart(document.getElementById('chartPertandingan'), {
    type: 'doughnut',
    data: {
        labels: ['Institusi', 'Kebangsaan', 'Antarabangsa'],
        datasets: [{
            data: [
                <?= $pertandingan_data['institusi'] ?>,
                <?= $pertandingan_data['kebangsaan'] ?>,
                <?= $pertandingan_data['antarabangsa'] ?>
            ],
            backgroundColor: ['#0ea5e9', '#8b5cf6', '#10b981'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

<?php layout_end(); ?>
</body>
</html>

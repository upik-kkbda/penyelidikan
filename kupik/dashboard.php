<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['kupik'];
require_once __DIR__ . '/../auth/session_check.php';

// Statistik permohonan
$stats_permohonan = [];
$r = $conn->query("SELECT status, COUNT(*) AS jumlah FROM permohonan GROUP BY status");
while ($row = $r->fetch_assoc()) {
    $stats_permohonan[$row['status']] = (int)$row['jumlah'];
}

$total_permohonan   = array_sum($stats_permohonan);
$menunggu_semakan   = $stats_permohonan['menunggu_semakan'] ?? 0;
$disokong           = $stats_permohonan['disokong'] ?? 0;
$diluluskan         = $stats_permohonan['diluluskan'] ?? 0;
$total_ditolak      = ($stats_permohonan['ditolak_kupik'] ?? 0) + ($stats_permohonan['ditolak_pengarah'] ?? 0);

// Statistik kajian selesai
$r2 = $conn->query("SELECT COUNT(*) AS jumlah FROM kajian_selesai");
$kajian_selesai = (int)$r2->fetch_assoc()['jumlah'];

// Statistik pertandingan
$pertandingan_data = ['institusi' => 0, 'kebangsaan' => 0, 'antarabangsa' => 0];
$r3 = $conn->query("SELECT peringkat, COUNT(*) AS jumlah FROM pertandingan GROUP BY peringkat");
while ($row = $r3->fetch_assoc()) {
    $pertandingan_data[$row['peringkat']] = (int)$row['jumlah'];
}
$total_pertandingan = array_sum($pertandingan_data);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard KUPIK — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<?php sidebar_start('kupik'); topbar('Dashboard KUPIK', 'Ringkasan keseluruhan aktiviti penyelidikan KKBDA'); ?>
<?php flash_message(); ?>

<!-- Kad Statistik Utama -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Jumlah Permohonan</div>
        <div class="stat-value"><?= $total_permohonan ?></div>
        <div class="stat-sub">Keseluruhan permohonan</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Menunggu Semakan</div>
        <div class="stat-value" style="color:var(--warning);"><?= $menunggu_semakan ?></div>
        <div class="stat-sub">Perlu tindakan KUPIK</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Menunggu Kelulusan</div>
        <div class="stat-value" style="color:#1e40af;"><?= $disokong ?></div>
        <div class="stat-sub">Disokong, di Pengarah</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kajian Diluluskan</div>
        <div class="stat-value" style="color:var(--success);"><?= $diluluskan ?></div>
        <div class="stat-sub">Sedang / telah berjalan</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kajian Selesai</div>
        <div class="stat-value" style="color:#6b21a8;"><?= $kajian_selesai ?></div>
        <div class="stat-sub">Kajian telah diserahkan</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Jumlah Pertandingan</div>
        <div class="stat-value" style="color:var(--accent);"><?= $total_pertandingan ?></div>
        <div class="stat-sub">Disertai oleh pensyarah</div>
    </div>
</div>

<!-- Carta -->
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

    <div class="card">
        <div class="card-title">Status Permohonan</div>
        <canvas id="chartPermohonan" height="200"></canvas>
    </div>

    <div class="card">
        <div class="card-title">Pertandingan Mengikut Peringkat</div>
        <canvas id="chartPertandingan" height="200"></canvas>
    </div>

</div>

<!-- Pautan Pantas -->
<div class="card">
    <div class="card-title">Pautan Pantas</div>
    <div class="flex-gap" style="flex-wrap:wrap;">
        <?php if ($menunggu_semakan > 0): ?>
            <a href="<?= BASE_URL ?>/kupik/senarai_permohonan.php" class="btn btn-warning">
                ⚠ <?= $menunggu_semakan ?> Permohonan Menunggu Semakan
            </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/kupik/senarai_diluluskan.php" class="btn btn-primary">Jana Dokumen PDF</a>
        <a href="<?= BASE_URL ?>/kupik/rekod_kajian.php" class="btn btn-outline">Rekod Kajian</a>
        <a href="<?= BASE_URL ?>/kupik/rekod_pertandingan.php" class="btn btn-outline">Rekod Pertandingan</a>
    </div>
</div>

<script>
// Carta: Status Permohonan (Doughnut)
new Chart(document.getElementById('chartPermohonan'), {
    type: 'doughnut',
    data: {
        labels: ['Menunggu Semakan', 'Disokong', 'Diluluskan', 'Ditolak'],
        datasets: [{
            data: [
                <?= $menunggu_semakan ?>,
                <?= $disokong ?>,
                <?= $diluluskan ?>,
                <?= $total_ditolak ?>
            ],
            backgroundColor: ['#f59e0b', '#3b82f6', '#22c55e', '#ef4444'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// Carta: Pertandingan Mengikut Peringkat (Bar)
new Chart(document.getElementById('chartPertandingan'), {
    type: 'bar',
    data: {
        labels: ['Institusi', 'Kebangsaan', 'Antarabangsa'],
        datasets: [{
            label: 'Bilangan Pertandingan',
            data: [
                <?= $pertandingan_data['institusi'] ?>,
                <?= $pertandingan_data['kebangsaan'] ?>,
                <?= $pertandingan_data['antarabangsa'] ?>
            ],
            backgroundColor: ['#0ea5e9', '#8b5cf6', '#10b981'],
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
        plugins: { legend: { display: false } }
    }
});
</script>

<?php layout_end(); ?>
</body>
</html>

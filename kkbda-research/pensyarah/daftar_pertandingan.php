<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['pensyarah'];
require_once __DIR__ . '/../auth/session_check.php';

$uid   = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pertandingan = trim($_POST['nama_pertandingan'] ?? '');
    $tarikh            = $_POST['tarikh']    ?? '';
    $peringkat         = $_POST['peringkat'] ?? '';
    $keputusan         = trim($_POST['keputusan'] ?? '');

    $valid_peringkat = ['institusi', 'kebangsaan', 'antarabangsa'];

    if (!$nama_pertandingan || !$tarikh || !in_array($peringkat, $valid_peringkat) || !$keputusan) {
        $error = 'Sila lengkapkan semua medan yang bertanda (*).';
    } else {
        $nama_fail_sijil = null;

        // Proses muat naik sijil jika ada
        if (isset($_FILES['sijil']) && $_FILES['sijil']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['sijil'];
            $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'])) {
                $error = 'Fail sijil hanya boleh dalam format PDF, JPG atau PNG.';
            } elseif ($file['size'] > MAX_UPLOAD_SIZE) {
                $error = 'Saiz fail sijil melebihi had maksimum (10MB).';
            } else {
                $nama_fail_sijil = 'sijil_' . $uid . '_' . time() . '.' . $ext;
                $dest = UPLOAD_PATH . '/pertandingan/' . $nama_fail_sijil;
                if (!move_uploaded_file($file['tmp_name'], $dest)) {
                    $error = 'Ralat semasa muat naik sijil. Sila cuba lagi.';
                    $nama_fail_sijil = null;
                }
            }
        }

        if (!$error) {
            $stmt = $conn->prepare(
                "INSERT INTO pertandingan (user_id, nama_pertandingan, tarikh, peringkat, keputusan, nama_fail_sijil)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("isssss", $uid, $nama_pertandingan, $tarikh, $peringkat, $keputusan, $nama_fail_sijil);

            if ($stmt->execute()) {
                set_flash('Rekod pertandingan berjaya didaftarkan. Terima kasih!', 'success');
                header('Location: ' . BASE_URL . '/pensyarah/daftar_pertandingan.php');
                exit;
            } else {
                $error = 'Ralat sistem. Sila cuba lagi.';
            }
            $stmt->close();
        }
    }
}

// Dapatkan senarai pertandingan pensyarah ini
$stmt = $conn->prepare(
    "SELECT * FROM pertandingan WHERE user_id = ? ORDER BY tarikh DESC"
);
$stmt->bind_param("i", $uid);
$stmt->execute();
$senarai = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pertandingan — KKBDA Research</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php sidebar_start('pensyarah'); topbar('Daftar Pertandingan', 'Maklumkan penyertaan pertandingan anda kepada UPIK'); ?>
<?php flash_message(); ?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-title">Daftar Pertandingan Baru</div>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-row">
            <div>
                <div class="form-group">
                    <label>Nama Pertandingan <span class="required">*</span></label>
                    <input type="text" name="nama_pertandingan" class="form-control"
                           value="<?= htmlspecialchars($_POST['nama_pertandingan'] ?? '') ?>"
                           placeholder="Contoh: Pertandingan Inovasi Kebangsaan 2026" required>
                </div>
            </div>
            <div>
                <div class="form-group">
                    <label>Tarikh Pertandingan <span class="required">*</span></label>
                    <input type="date" name="tarikh" class="form-control"
                           value="<?= htmlspecialchars($_POST['tarikh'] ?? '') ?>" required>
                </div>
            </div>
        </div>

        <div class="form-row">
            <div>
                <div class="form-group">
                    <label>Peringkat <span class="required">*</span></label>
                    <select name="peringkat" class="form-control" required>
                        <option value="">-- Pilih Peringkat --</option>
                        <?php foreach (PERINGKAT_LABEL as $val => $label): ?>
                            <option value="<?= $val ?>" <?= (($_POST['peringkat'] ?? '') === $val) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <div class="form-group">
                    <label>Keputusan / Anugerah <span class="required">*</span></label>
                    <input type="text" name="keputusan" class="form-control"
                           value="<?= htmlspecialchars($_POST['keputusan'] ?? '') ?>"
                           placeholder="Contoh: Pingat Emas, Tempat Pertama, Penyertaan" required>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Muat Naik Sijil / Bukti Penyertaan</label>
            <input type="file" name="sijil" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
            <div class="form-hint">Format: PDF, JPG, PNG. Saiz maksimum: 10MB. (Tidak wajib)</div>
        </div>

        <button type="submit" class="btn btn-primary">Daftar Pertandingan</button>
    </form>
</div>

<?php if (!empty($senarai)): ?>
<div class="card">
    <div class="card-title">Rekod Pertandingan Saya</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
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
                    <td><?= htmlspecialchars($t['nama_pertandingan']) ?></td>
                    <td><?= date('d/m/Y', strtotime($t['tarikh'])) ?></td>
                    <td><?= htmlspecialchars(PERINGKAT_LABEL[$t['peringkat']] ?? $t['peringkat']) ?></td>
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

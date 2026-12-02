<?php
/**
 * jana_dokumen.php — Jana PDF surat iringan atau borang permohonan
 * Guna: kupik/jana_dokumen.php?id=X&jenis=surat_iringan  ATAU  &jenis=borang_permohonan
 *
 * Memerlukan mPDF. Pasang dengan:
 *   composer require mpdf/mpdf
 *
 * Jika tidak ada Composer, guna mod 'print' — buka halaman HTML untuk print manual ke PDF.
 */

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

$allowed_roles = ['kupik'];
require_once __DIR__ . '/../auth/session_check.php';

$id    = (int)($_GET['id']    ?? 0);
$jenis = $_GET['jenis'] ?? 'surat_iringan';

if (!in_array($jenis, ['surat_iringan', 'borang_permohonan'])) {
    set_flash('Jenis dokumen tidak sah.', 'danger');
    header('Location: ' . BASE_URL . '/kupik/senarai_diluluskan.php');
    exit;
}

// Dapatkan data permohonan
$stmt = $conn->prepare(
    "SELECT p.*, u.nama, u.no_staf, u.jabatan, u.emel
     FROM permohonan p
     JOIN users u ON u.id = p.user_id
     WHERE p.id = ? AND p.status = 'diluluskan'"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    set_flash('Permohonan tidak ditemui atau belum diluluskan.', 'danger');
    header('Location: ' . BASE_URL . '/kupik/senarai_diluluskan.php');
    exit;
}

// Pisah data pemohon dan permohonan untuk template
$permohonan = $row;
$pemohon    = [
    'nama'    => $row['nama'],
    'no_staf' => $row['no_staf'],
    'jabatan' => $row['jabatan'],
    'emel'    => $row['emel'],
];
$kupik = [
    'nama'    => $_SESSION['nama'],
    'jabatan' => $_SESSION['jabatan'],
];

// Cuba jana PDF dengan mPDF jika tersedia
$mpdf_path = __DIR__ . '/../vendor/autoload.php';
$use_mpdf  = file_exists($mpdf_path);

if ($use_mpdf) {
    require_once $mpdf_path;

    ob_start();
    $template = ($jenis === 'surat_iringan')
        ? __DIR__ . '/../templates/surat_iringan.php'
        : __DIR__ . '/../templates/borang_permohonan.php';
    include $template;
    $html = ob_get_clean();

    $prefix    = ($jenis === 'surat_iringan') ? 'surat' : 'borang';
    $nama_fail = $prefix . '_' . $id . '_' . time() . '.pdf';
    $save_path = __DIR__ . '/../uploads/surat/' . $nama_fail;

    $mpdf = new \Mpdf\Mpdf(['margin_left' => 20, 'margin_right' => 20, 'margin_top' => 15, 'margin_bottom' => 15]);
    $mpdf->WriteHTML($html);
    $mpdf->Output($save_path, 'F'); // Simpan ke fail

    // Simpan rekod ke jadual surat_iringan
    $jana_oleh = $_SESSION['user_id'];
    $stmt2 = $conn->prepare(
        "INSERT INTO surat_iringan (permohonan_id, jenis, nama_fail, jana_oleh)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE nama_fail=VALUES(nama_fail), tarikh_jana=NOW()"
    );
    $stmt2->bind_param("issi", $id, $jenis, $nama_fail, $jana_oleh);
    $stmt2->execute();
    $stmt2->close();

    // Hantar PDF ke browser
    $mpdf->Output($nama_fail, 'D');
    exit;

} else {
    // Fallback: Papar halaman HTML untuk print ke PDF secara manual
    $template = ($jenis === 'surat_iringan')
        ? __DIR__ . '/../templates/surat_iringan.php'
        : __DIR__ . '/../templates/borang_permohonan.php';
    ?>
    <!DOCTYPE html>
    <html lang="ms">
    <head>
        <meta charset="UTF-8">
        <title>Jana Dokumen</title>
        <style>
            @media print { .no-print { display: none !important; } body { margin: 0; } }
        </style>
    </head>
    <body>
    <div class="no-print" style="background:#1a5276;color:#fff;padding:12px 20px;font-family:sans-serif;font-size:13px;">
        ⚠ mPDF tidak dipasang. Gunakan fungsi <strong>Cetak (Ctrl+P)</strong> dan pilih "Save as PDF" untuk menyimpan dokumen ini.
        &nbsp;<button onclick="window.print()" style="background:#fff;color:#1a5276;border:none;padding:6px 14px;border-radius:4px;cursor:pointer;font-weight:bold;">🖨 Cetak / Simpan PDF</button>
        &nbsp;<a href="<?= BASE_URL ?>/kupik/senarai_diluluskan.php" style="color:#fff;">← Kembali</a>
    </div>
    <?php include $template; ?>
    </body>
    </html>
    <?php
}

<?php
/**
 * layout.php — Helper fungsi untuk sidebar dan layout
 * Disertakan oleh semua halaman selepas session_check.
 */

function sidebar_start(string $peranan): void {
    $nama    = htmlspecialchars($_SESSION['nama'] ?? '');
    $jabatan = htmlspecialchars($_SESSION['jabatan'] ?? '');
    echo <<<HTML
    <div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="logo-title">KKBDA Research</div>
            <div class="logo-sub">Sistem Pengurusan Penyelidikan</div>
        </div>
        <nav class="sidebar-nav">
    HTML;

    if ($peranan === 'pensyarah') {
        echo nav_link('Semak Status Permohonan', BASE_URL . '/pensyarah/semak_status.php');
        echo nav_link('Permohonan Baru',          BASE_URL . '/pensyarah/permohonan_baru.php');
        echo nav_link('Hantar Kajian Selesai',    BASE_URL . '/pensyarah/hantar_kajian.php');
        echo nav_link('Daftar Pertandingan',      BASE_URL . '/pensyarah/daftar_pertandingan.php');
    } elseif ($peranan === 'kupik') {
        echo nav_link('Dashboard',               BASE_URL . '/kupik/dashboard.php');
        echo '<div class="nav-section">Permohonan</div>';
        echo nav_link('Senarai Permohonan',      BASE_URL . '/kupik/senarai_permohonan.php');
        echo nav_link('Permohonan Diluluskan',   BASE_URL . '/kupik/senarai_diluluskan.php');
        echo '<div class="nav-section">Rekod</div>';
        echo nav_link('Kajian Diserahkan',       BASE_URL . '/kupik/rekod_kajian.php');
        echo nav_link('Rekod Pertandingan',      BASE_URL . '/kupik/rekod_pertandingan.php');
    } elseif ($peranan === 'pengarah') {
        echo nav_link('Dashboard',               BASE_URL . '/pengarah/dashboard.php');
        echo nav_link('Senarai Untuk Kelulusan', BASE_URL . '/pengarah/senarai_permohonan.php');
    }

    echo <<<HTML
        </nav>
        <div class="sidebar-footer">
            <div>$nama</div>
            <div class="text-muted" style="font-size:11px;">$jabatan</div>
            <a href="{$_SERVER['SCRIPT_NAME']}/../auth/logout.php" style="margin-top:8px;display:block;">Log Keluar</a>
        </div>
    </aside>
    <div class="main">
    HTML;
}

function nav_link(string $label, string $url): string {
    $current = BASE_URL . str_replace($_SERVER['DOCUMENT_ROOT'], '', $_SERVER['SCRIPT_FILENAME']);
    $active  = ($current === $url) ? ' active' : '';
    $label_e = htmlspecialchars($label);
    $url_e   = htmlspecialchars($url);
    return "<a href=\"$url_e\" class=\"$active\">$label_e</a>\n";
}

function topbar(string $title, string $subtitle = ''): void {
    $t = htmlspecialchars($title);
    $s = $subtitle ? '<div style="font-size:12px;color:var(--muted);">' . htmlspecialchars($subtitle) . '</div>' : '';
    echo <<<HTML
    <div class="topbar">
        <div>
            <div class="topbar-title">$t</div>
            $s
        </div>
    </div>
    <div class="content">
    HTML;
}

function layout_end(): void {
    echo '</div></div></div>'; // .content, .main, .wrapper
}

function status_badge(string $status): string {
    require_once __DIR__ . '/constants.php';
    $label = STATUS_LABEL[$status] ?? $status;
    $class = STATUS_BADGE[$status] ?? 'badge-menunggu';
    return "<span class=\"badge $class\">" . htmlspecialchars($label) . "</span>";
}

function flash_message(): void {
    if (!empty($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'] ?? 'info';
        $msg  = htmlspecialchars($_SESSION['flash']['msg']);
        echo "<div class=\"alert alert-$type\">$msg</div>";
        unset($_SESSION['flash']);
    }
}

function set_flash(string $msg, string $type = 'success'): void {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

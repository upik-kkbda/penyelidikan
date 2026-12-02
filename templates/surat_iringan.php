<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 11pt;
        color: #000;
        margin: 0;
        padding: 0;
    }
    .letterhead {
        display: flex;
        align-items: center;
        border-bottom: 3px double #1a5276;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }
    .letterhead-text h1 { font-size: 14pt; color: #1a5276; margin: 0 0 2px; }
    .letterhead-text p  { font-size: 9pt; color: #555; margin: 0; }
    .ref-block { margin-bottom: 20px; font-size: 10.5pt; }
    .ref-block table td { padding: 2px 8px 2px 0; vertical-align: top; }
    h2.subject { font-size: 12pt; text-decoration: underline; margin: 20px 0 16px; }
    .body-text { line-height: 1.8; text-align: justify; margin-bottom: 12px; }
    .info-table { width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 10.5pt; }
    .info-table td { padding: 5px 10px; border: 1px solid #ccc; }
    .info-table td:first-child { font-weight: bold; width: 35%; background: #f5f5f5; }
    .signature-block { margin-top: 48px; }
    .signature-line { width: 240px; border-top: 1px solid #000; margin-top: 50px; }
    .footer-note { font-size: 8.5pt; color: #777; margin-top: 40px; border-top: 1px solid #ddd; padding-top: 8px; }
</style>
</head>
<body>

<div class="letterhead">
    <div class="letterhead-text">
        <h1>KOLEJ KOMUNITI BANDAR DARULAMAN</h1>
        <p>Unit Penyelidikan, Inovasi &amp; Komersial (UPIK)</p>
        <p>Jalan Kolej Komuniti, 06000 Jitra, Kedah Darul Aman</p>
        <p>Tel: 04-917 xxxx &nbsp;|&nbsp; Faks: 04-917 xxxx &nbsp;|&nbsp; www.kkbda.edu.my</p>
    </div>
</div>

<div class="ref-block">
    <table>
        <tr>
            <td><strong>Ruj. Kami:</strong></td>
            <td>KKBDA/UPIK/<?= date('Y') ?>/<?= str_pad($permohonan['id'], 4, '0', STR_PAD_LEFT) ?></td>
        </tr>
        <tr>
            <td><strong>Tarikh:</strong></td>
            <td><?= date('d F Y') ?></td>
        </tr>
    </table>
</div>

<div>
    <strong><?= htmlspecialchars($pemohon['nama']) ?></strong><br>
    <?= htmlspecialchars($pemohon['jabatan']) ?><br>
    Kolej Komuniti Bandar Darulaman<br>
    06000 Jitra, Kedah.
</div>

<h2 class="subject">SURAT IRINGAN KEBENARAN MENJALANKAN KAJIAN PENYELIDIKAN</h2>

<p class="body-text">
    Dengan segala hormatnya perkara di atas adalah dirujuk.
</p>

<p class="body-text">
    2. Sukacita dimaklumkan bahawa permohonan tuan/puan untuk menjalankan kajian penyelidikan
    di Kolej Komuniti Bandar Darulaman <strong>telah diluluskan</strong> oleh Pengarah Institusi.
    Butiran kajian adalah seperti berikut:
</p>

<table class="info-table">
    <tr><td>Tajuk Kajian</td><td><?= htmlspecialchars($permohonan['tajuk_kajian']) ?></td></tr>
    <tr><td>Penyelidik</td><td><?= htmlspecialchars($pemohon['nama']) ?> (<?= htmlspecialchars($pemohon['no_staf']) ?>)</td></tr>
    <tr><td>Jabatan</td><td><?= htmlspecialchars($pemohon['jabatan']) ?></td></tr>
    <tr><td>Kaedah Kajian</td><td><?= htmlspecialchars($permohonan['kaedah_kajian']) ?></td></tr>
    <tr><td>Bilangan Responden</td><td><?= htmlspecialchars($permohonan['bil_responden']) ?> orang</td></tr>
    <tr><td>Maklumat Responden</td><td><?= htmlspecialchars($permohonan['maklumat_responden']) ?></td></tr>
    <tr><td>Tempoh Kajian</td><td><?= date('d/m/Y', strtotime($permohonan['tarikh_mula'])) ?> hingga <?= date('d/m/Y', strtotime($permohonan['tarikh_tamat'])) ?></td></tr>
</table>

<p class="body-text">
    3. Pihak tuan/puan diingatkan supaya mematuhi semua syarat dan etika penyelidikan yang telah
    ditetapkan oleh Kementerian Pendidikan Malaysia dan polisi dalaman institusi ini. Salinan kajian
    yang telah siap hendaklah diserahkan kepada Unit Penyelidikan, Inovasi &amp; Komersial (UPIK)
    setelah kajian selesai dijalankan.
</p>

<p class="body-text">
    4. Kerjasama tuan/puan dalam perkara ini amatlah dihargai.
</p>

<p class="body-text">Sekian, terima kasih.</p>

<div class="signature-block">
    <p><strong>Yang Menjalankan Tugas,</strong><br>
    Ketua Unit Penyelidikan, Inovasi &amp; Komersial (UPIK)</p>
    <div class="signature-line"></div>
    <p style="margin-top:6px;">
        <strong><?= htmlspecialchars($kupik['nama']) ?></strong><br>
        Unit Penyelidikan, Inovasi &amp; Komersial (UPIK)<br>
        Kolej Komuniti Bandar Darulaman
    </p>
</div>

<div class="footer-note">
    * Surat ini dijana secara automatik oleh Sistem Pengurusan Penyelidikan KKBDA pada <?= date('d/m/Y H:i') ?>.
    Sila hubungi UPIK sekiranya terdapat sebarang pertanyaan.
</div>

</body>
</html>

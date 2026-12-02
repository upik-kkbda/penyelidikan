<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 10.5pt; color: #000; margin: 0; padding: 0; }
    .letterhead { border-bottom: 3px double #1a5276; padding-bottom: 12px; margin-bottom: 16px; text-align: center; }
    .letterhead h1 { font-size: 13pt; color: #1a5276; margin: 0 0 2px; }
    .letterhead p  { font-size: 9pt; color: #555; margin: 0; }
    .form-title { text-align: center; font-size: 13pt; font-weight: bold; text-transform: uppercase;
                  margin: 16px 0; text-decoration: underline; }
    .section-title { background: #1a5276; color: #fff; padding: 5px 10px; font-weight: bold;
                     font-size: 10pt; margin: 16px 0 8px; }
    table.info { width: 100%; border-collapse: collapse; font-size: 10pt; }
    table.info td { padding: 6px 10px; border: 1px solid #aaa; }
    table.info td.label { font-weight: bold; width: 35%; background: #f9f9f9; }
    .status-box { display: inline-block; padding: 4px 16px; border: 2px solid #1e8449;
                  color: #1e8449; font-weight: bold; border-radius: 4px; font-size: 11pt; }
    .signature-row { display: flex; justify-content: space-between; margin-top: 48px; }
    .sig-block { width: 44%; }
    .sig-line { border-top: 1px solid #000; margin-top: 50px; }
    .footer { font-size: 8pt; color: #888; margin-top: 30px; border-top: 1px solid #ddd; padding-top: 6px; text-align: center; }
</style>
</head>
<body>

<div class="letterhead">
    <h1>KOLEJ KOMUNITI BANDAR DARULAMAN</h1>
    <p>Unit Penyelidikan, Inovasi &amp; Komersial (UPIK) | Jitra, Kedah</p>
</div>

<div class="form-title">Borang Maklumat Penyelidikan</div>
<p style="text-align:center;font-size:9pt;color:#555;margin-bottom:16px;">
    Kategori I — Penyelidik dan Responden dari Politeknik / Kolej Komuniti yang sama
</p>

<div class="section-title">A. MAKLUMAT PENYELIDIK</div>
<table class="info">
    <tr><td class="label">Nama Penyelidik</td><td><?= htmlspecialchars($pemohon['nama']) ?></td></tr>
    <tr><td class="label">No. Staf</td><td><?= htmlspecialchars($pemohon['no_staf']) ?></td></tr>
    <tr><td class="label">Jabatan</td><td><?= htmlspecialchars($pemohon['jabatan']) ?></td></tr>
    <tr><td class="label">Emel</td><td><?= htmlspecialchars($pemohon['emel']) ?></td></tr>
    <tr><td class="label">Institusi</td><td>Kolej Komuniti Bandar Darulaman</td></tr>
</table>

<div class="section-title">B. MAKLUMAT KAJIAN</div>
<table class="info">
    <tr><td class="label">Tajuk Kajian</td><td><?= htmlspecialchars($permohonan['tajuk_kajian']) ?></td></tr>
    <tr><td class="label">Objektif Kajian</td><td style="white-space:pre-line;"><?= htmlspecialchars($permohonan['objektif']) ?></td></tr>
    <tr><td class="label">Kaedah Kajian</td><td><?= htmlspecialchars($permohonan['kaedah_kajian']) ?></td></tr>
    <tr><td class="label">Tarikh Mula</td><td><?= date('d/m/Y', strtotime($permohonan['tarikh_mula'])) ?></td></tr>
    <tr><td class="label">Tarikh Tamat</td><td><?= date('d/m/Y', strtotime($permohonan['tarikh_tamat'])) ?></td></tr>
</table>

<div class="section-title">C. MAKLUMAT RESPONDEN</div>
<table class="info">
    <tr><td class="label">Bilangan Responden</td><td><?= htmlspecialchars($permohonan['bil_responden']) ?> orang</td></tr>
    <tr><td class="label">Keterangan Responden</td><td><?= htmlspecialchars($permohonan['maklumat_responden']) ?></td></tr>
    <tr><td class="label">Institusi Responden</td><td>Kolej Komuniti Bandar Darulaman (institusi yang sama)</td></tr>
</table>

<div class="section-title">D. KELULUSAN</div>
<table class="info">
    <tr>
        <td class="label">Status Permohonan</td>
        <td><span class="status-box">DILULUSKAN</span></td>
    </tr>
    <tr>
        <td class="label">Tarikh Kelulusan</td>
        <td><?= date('d/m/Y', strtotime($permohonan['tarikh_kemaskini'])) ?></td>
    </tr>
    <tr>
        <td class="label">No. Rujukan</td>
        <td>KKBDA/UPIK/<?= date('Y') ?>/<?= str_pad($permohonan['id'], 4, '0', STR_PAD_LEFT) ?></td>
    </tr>
</table>

<div class="signature-row">
    <div class="sig-block">
        <p><strong>Tandatangan Pemohon:</strong></p>
        <div class="sig-line"></div>
        <p style="margin-top:6px;">
            <?= htmlspecialchars($pemohon['nama']) ?><br>
            Tarikh: _______________
        </p>
    </div>
    <div class="sig-block">
        <p><strong>Disahkan oleh KUPIK:</strong></p>
        <div class="sig-line"></div>
        <p style="margin-top:6px;">
            <?= htmlspecialchars($kupik['nama']) ?><br>
            Ketua UPIK<br>
            Tarikh: _______________
        </p>
    </div>
</div>

<div class="footer">
    Dijana oleh Sistem Pengurusan Penyelidikan KKBDA pada <?= date('d/m/Y H:i') ?> —
    Ruj: KKBDA/UPIK/<?= date('Y') ?>/<?= str_pad($permohonan['id'], 4, '0', STR_PAD_LEFT) ?>
</div>

</body>
</html>

<?php
// BASE_URL — ubah mengikut persekitaran anda
// Contoh tempatan: 'http://localhost/kkbda-research'
// Contoh server:   'https://domain.edu.my/kkbda-research'
define('BASE_URL', 'http://localhost/kkbda-research');
define('UPLOAD_PATH', __DIR__ . '/uploads');
define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024); // 10MB

// Label status untuk paparan
define('STATUS_LABEL', [
    'menunggu_semakan'  => 'Menunggu Semakan',
    'ditolak_kupik'     => 'Ditolak (KUPIK)',
    'disokong'          => 'Disokong KUPIK',
    'ditolak_pengarah'  => 'Ditolak (Pengarah)',
    'diluluskan'        => 'Diluluskan',
]);

define('STATUS_BADGE', [
    'menunggu_semakan'  => 'badge-menunggu',
    'ditolak_kupik'     => 'badge-ditolak',
    'disokong'          => 'badge-disokong',
    'ditolak_pengarah'  => 'badge-ditolak',
    'diluluskan'        => 'badge-diluluskan',
]);

define('PERINGKAT_LABEL', [
    'institusi'      => 'Institusi',
    'kebangsaan'     => 'Kebangsaan',
    'antarabangsa'   => 'Antarabangsa',
]);

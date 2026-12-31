<?php
// Magazzino privato Cloudflare R2 con le app da scaricare. Sul server: config/r2.php (mai nel repository).
// Token "Object Read only", limitato a questo magazzino.
return [
    'endpoint' => 'https://031ffc90c2d05fc3e0903910c8dd0416.r2.cloudflarestorage.com',
    'bucket'   => 'italyslotcar-app',
    'id'       => 'INCOLLA QUI ACCESS KEY ID',
    'segreto'  => 'INCOLLA QUI SECRET ACCESS KEY',
];

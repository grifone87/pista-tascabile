<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
intestazioni_sicurezza(true);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Accesso::controllaCsrf();
    Accesso::esci();
}
header('Location: /adminV1/login.php');

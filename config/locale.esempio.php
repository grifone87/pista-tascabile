<?php
/**
 * Esempio dei dati riservati del sito. NON mettere mai quelli veri nel repository.
 *
 * Sul server (Plesk -> File): copia questo file in config/locale.php e compila i valori.
 * config/locale.php e' escluso da git (.gitignore) e la cartella config/ non e'
 * raggiungibile dal web (.htaccess).
 */
return [
    // Database MySQL/MariaDB creato da Plesk -> Database
    'db' => [
        'host'     => 'localhost',
        'porta'    => 3306,
        'nome'     => 'nome_database',
        'utente'   => 'utente_database',
        'password' => 'password_database',
    ],

    // Progetto Firebase usato per l'accesso (Console Firebase -> Impostazioni progetto -> Le tue app -> Configurazione).
    // Sono valori pubblici del progetto, non password.
    'firebase' => [
        'apiKey'     => '',
        'authDomain' => 'nome-progetto.firebaseapp.com',
        'projectId'  => 'nome-progetto',
    ],

    // Chi puo' entrare nell'area riservata: indirizzi Google, uno per riga. Elenco vuoto = non entra nessuno.
    'admin' => [
        // 'nome@esempio.it',
    ],
];

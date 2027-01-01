<?php
declare(strict_types=1);
require_once __DIR__ . '/DoniAttesa.php';

/** Chi vuole l'email quando esce una versione di prova delle app. Si cancella dopo 24 mesi o quando lo chiede. */
final class Avvisami
{
    const MESI = 24;
    /** Cambia se cambia il testo a cui si dice sì (sorgenti/avvisami.py): serve a provare il consenso. */
    const TESTO = '2026-12-29';
    /** Sì dato nel gioco, con la casella "Avvisami quando escono le app per Android e Quest (facoltativo)" (Iscrizione.cs, dalla 0.81). */
    const TESTO_GIOCO = 'gioco-0.81';

    public static function cancellaVecchi(Database $db): void
    {
        $db->esegui('DELETE FROM avvisami WHERE iscritto_il < :q', ['q' => date('Y-m-d H:i:s', strtotime('-' . self::MESI . ' months'))]);
        DoniAttesa::togliSenzaIscrizione($db);
    }

    public static function iscrivi(Database $db, string $email, array $dispositivi, string $lingua, bool $dalGioco = false): void
    {
        self::cancellaVecchi($db);
        $db->esegui('INSERT INTO avvisami (email, android, quest, lingua, testo, chiave, iscritto_il) VALUES (:e, :a, :q, :l, :t, :c, :i)
            ON DUPLICATE KEY UPDATE android = VALUES(android), quest = VALUES(quest), lingua = VALUES(lingua), testo = VALUES(testo), iscritto_il = VALUES(iscritto_il)',
            ['e' => $email, 'a' => (int)in_array('android', $dispositivi, true), 'q' => (int)in_array('quest', $dispositivi, true), 'l' => $lingua,
             't' => $dalGioco ? self::TESTO_GIOCO : self::TESTO, 'c' => bin2hex(random_bytes(16)), 'i' => date('Y-m-d H:i:s')]);
    }

    public static function togli(Database $db, string $email): void
    {
        $db->esegui('DELETE FROM avvisami WHERE email = :e', ['e' => $email]);
        DoniAttesa::togliSenzaIscrizione($db);
    }

    public static function togliConChiave(Database $db, string $chiave): void
    {
        $db->esegui('DELETE FROM avvisami WHERE chiave = :c', ['c' => $chiave]);
        DoniAttesa::togliSenzaIscrizione($db);
    }
}

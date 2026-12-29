-- Chi vuole l'email quando esce una versione di prova delle app (cms/Avvisami.php). Si cancella dopo 24 mesi o su richiesta.
CREATE TABLE IF NOT EXISTS `avvisami` (
  `email` VARCHAR(190) NOT NULL,
  `android` TINYINT(1) NOT NULL DEFAULT 0,
  `quest` TINYINT(1) NOT NULL DEFAULT 0,
  `lingua` CHAR(2) NOT NULL DEFAULT 'it',
  `testo` VARCHAR(10) NOT NULL,
  `chiave` CHAR(32) NOT NULL,
  `iscritto_il` DATETIME NOT NULL,
  PRIMARY KEY (`email`),
  UNIQUE KEY `chiave` (`chiave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

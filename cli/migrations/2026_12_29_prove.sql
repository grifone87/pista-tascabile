-- Quante volte viene provato il gioco nel browser: solo totali per giorno, nessun dato sulla persona.
CREATE TABLE IF NOT EXISTS `prove_gioco` (
  `giorno` DATE NOT NULL,
  `evento` VARCHAR(12) NOT NULL,
  `citta` VARCHAR(40) NOT NULL DEFAULT '',
  `lingua` CHAR(2) NOT NULL DEFAULT '',
  `dispositivo` VARCHAR(10) NOT NULL DEFAULT '',
  `n` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`giorno`, `evento`, `citta`, `lingua`, `dispositivo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

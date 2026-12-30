-- "Richiedi la tua città": nessun nome, email o indirizzo IP. Si cancellano dopo 24 mesi (cms/CittaRichieste.php).
CREATE TABLE IF NOT EXISTS `citta_richieste` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `giorno` DATE NOT NULL,
  `citta` VARCHAR(60) NOT NULL,
  `chiave` VARCHAR(60) NOT NULL,
  `lingua` CHAR(2) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `giorno` (`giorno`),
  KEY `chiave` (`chiave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pareri dei giocatori: nessun nome, email o indirizzo IP. Si cancellano dopo dodici mesi (cms/Pareri.php).
CREATE TABLE IF NOT EXISTS `pareri` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `giorno` DATE NOT NULL,
  `voto` TINYINT UNSIGNED NOT NULL,
  `testo` VARCHAR(600) NOT NULL DEFAULT '',
  `lingua` CHAR(2) NOT NULL DEFAULT '',
  `dispositivo` VARCHAR(10) NOT NULL DEFAULT '',
  `da` VARCHAR(8) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `giorno` (`giorno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

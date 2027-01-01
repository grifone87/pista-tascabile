-- Riassunti anonimi delle gare contro il computer (conta/gara.php, cms/GareFatte.php). Niente di chi gioca; del momento resta solo il giorno.
CREATE TABLE IF NOT EXISTS `gare_fatte` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `giorno` DATE NOT NULL,
  `versione` VARCHAR(12) NOT NULL,
  `piattaforma` VARCHAR(8) NOT NULL,
  `citta` VARCHAR(40) NOT NULL,
  `dati` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `giorno` (`giorno`),
  KEY `citta` (`citta`, `versione`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

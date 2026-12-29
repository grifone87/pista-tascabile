-- Passaggi dei robot dei motori e delle AI sugli articoli: solo totali per giorno.
CREATE TABLE IF NOT EXISTS `passaggi_robot` (
  `giorno` DATE NOT NULL,
  `robot` VARCHAR(30) NOT NULL,
  `n` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`giorno`, `robot`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

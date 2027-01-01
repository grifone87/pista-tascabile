-- Valori che il gioco legge all'avvio (conta/valori.php, cms/ValoriGioco.php). Le proposte arrivano dai task; in uso le mette solo chi entra nell'area riservata.
CREATE TABLE IF NOT EXISTS `valori_gioco` (
  `n` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `valori` TEXT NOT NULL,
  `nota` VARCHAR(300) NOT NULL DEFAULT '',
  `creato_il` DATETIME NOT NULL,
  PRIMARY KEY (`n`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `valori_in_uso` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `n` INT UNSIGNED NOT NULL,
  `dal` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

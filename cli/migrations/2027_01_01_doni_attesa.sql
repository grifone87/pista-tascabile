-- Premi vinti nell'assaggio sul telefono, tenuti da parte per chi entra in lista d'attesa (cms/DoniAttesa.php). Si cancellano con l'iscrizione.
CREATE TABLE IF NOT EXISTS `doni_attesa` (
  `email` VARCHAR(190) NOT NULL,
  `spazzole` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `dono` VARCHAR(20) NOT NULL DEFAULT '',
  `stelle` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `salvato_il` DATETIME NOT NULL,
  `ritirato_il` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Articoli del sito, registro dei task di deploy e registro degli avvisi ai motori di ricerca.
-- Idempotente: CREATE TABLE IF NOT EXISTS. Eseguibile piu' volte senza danni.

CREATE TABLE IF NOT EXISTS `articoli` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `gruppo` VARCHAR(80) NOT NULL COMMENT 'uguale per le traduzioni dello stesso articolo (hreflang)',
  `lingua` CHAR(2) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `titolo` VARCHAR(200) NOT NULL,
  `titolo_seo` VARCHAR(200) NOT NULL DEFAULT '',
  `descrizione` VARCHAR(320) NOT NULL DEFAULT '',
  `sommario` VARCHAR(600) NOT NULL DEFAULT '',
  `corpo` MEDIUMTEXT NOT NULL,
  `immagine` VARCHAR(255) NOT NULL DEFAULT '',
  `immagine_alt` VARCHAR(255) NOT NULL DEFAULT '',
  `parola_chiave` VARCHAR(120) NOT NULL DEFAULT '',
  `stato` VARCHAR(12) NOT NULL DEFAULT 'bozza',
  `pubblicato_il` DATETIME NULL,
  `creato_il` DATETIME NOT NULL,
  `aggiornato_il` DATETIME NOT NULL,
  `viste` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lingua_slug` (`lingua`, `slug`),
  KEY `gruppo` (`gruppo`),
  KEY `elenco` (`lingua`, `stato`, `pubblicato_il`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `deploy_tasks` (
  `nome` VARCHAR(190) NOT NULL,
  `tipo` VARCHAR(12) NOT NULL,
  `eseguito_il` DATETIME NOT NULL,
  `esito` VARCHAR(500) NOT NULL DEFAULT '',
  PRIMARY KEY (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `indexnow_pings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `url` VARCHAR(500) NOT NULL,
  `codice` SMALLINT NOT NULL DEFAULT 0,
  `risposta` VARCHAR(300) NOT NULL DEFAULT '',
  `quando` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `quando` (`quando`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

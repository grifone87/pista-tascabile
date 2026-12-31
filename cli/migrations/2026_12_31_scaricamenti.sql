-- Quante volte si scaricano le app: solo totali del giorno, nessun dato sulla persona.
CREATE TABLE IF NOT EXISTS scaricamenti (
  giorno DATE NOT NULL,
  app VARCHAR(10) NOT NULL,
  versione VARCHAR(12) NOT NULL,
  lingua CHAR(2) NOT NULL DEFAULT '',
  n INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (giorno, app, versione, lingua)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
